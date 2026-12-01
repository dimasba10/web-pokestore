<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Sinkronkan pesanan yang melewati batas waktu 24 jam:
     * ubah status ke 'expired' dan kembalikan stok produk yang sempat dikunci.
     */
    public static function expireStaleOrders(): void
    {
        $staleOrders = Order::with('items')
            ->where('status', 'pending_payment')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', Carbon::now())
            ->get();

        foreach ($staleOrders as $order) {
            DB::transaction(function () use ($order) {
                $lockedOrder = Order::lockForUpdate()->find($order->id);
                if (!$lockedOrder || $lockedOrder->status !== 'pending_payment') {
                    return;
                }

                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                    }
                }

                $lockedOrder->update([
                    'status' => 'expired',
                ]);
            });
        }
    }

    /**
     * Checkout seluruh isi keranjang user & buat tagihan QRIS berlaku 24 jam.
     */
    public function checkoutFromCart(Request $request)
    {
        self::expireStaleOrders();

        $userId = Auth::id();
        $cartItems = CartItem::with('product')->where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        try {
            $order = DB::transaction(function () use ($userId, $cartItems) {
                $totalAmount = 0;
                $preparedItems = [];

                foreach ($cartItems as $cartItem) {
                    $product = Product::lockForUpdate()->find($cartItem->product_id);

                    if (!$product) {
                        throw new \RuntimeException('Salah satu produk tidak ditemukan.');
                    }

                    if ($product->stock < $cartItem->quantity) {
                        throw new \RuntimeException(
                            "Stok '{$product->name}' tidak mencukupi (tersisa {$product->stock}). Item ini mungkin sedang di-checkout user lain atau stok sisa 1 sudah dikunci."
                        );
                    }

                    $subtotal = $cartItem->quantity * $product->price;
                    $totalAmount += $subtotal;

                    $preparedItems[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_code' => $product->code ?? ('PRD-' . $product->id),
                        'price' => $product->price,
                        'quantity' => $cartItem->quantity,
                        'subtotal' => $subtotal,
                    ];

                    // Kunci / kurangi stok saat QRIS dibuat (24 jam)
                    $product->decrement('stock', $cartItem->quantity);
                }

                $orderCode = 'PS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
                $expiresAt = now()->addHours(24);
                $qrisPayload = "POKESTORE|ORDER:{$orderCode}|TOTAL:{$totalAmount}|EXP:" . $expiresAt->timestamp;

                $createdOrder = Order::create([
                    'order_code' => $orderCode,
                    'user_id' => $userId,
                    'total_amount' => $totalAmount,
                    'status' => 'pending_payment',
                    'expires_at' => $expiresAt,
                    'qris_payload' => $qrisPayload,
                ]);

                foreach ($preparedItems as $pItem) {
                    $createdOrder->items()->create($pItem);
                }

                CartItem::where('user_id', $userId)->delete();

                return $createdOrder;
            });

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Pesanan ' . $order->order_code . ' dibuat! Segera bayar QRIS dalam 24 jam sebelum hangus.');
        } catch (\RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Halaman daftar "Pesanan Saya" milik user yang login.
     */
    public function myOrders()
    {
        self::expireStaleOrders();

        $orders = Order::with('items')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    /**
     * Detail pesanan + QRIS + countdown 24 jam + upload bukti bayar.
     */
    public function show($id)
    {
        self::expireStaleOrders();

        $order = Order::with('items', 'user')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    /**
     * User mengunggah bukti pembayaran QRIS sebelum batas waktu 24 jam.
     */
    public function uploadProof(Request $request, $id)
    {
        self::expireStaleOrders();

        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if ($order->status !== 'pending_payment') {
            return back()->with('error', 'Pesanan ini sudah tidak dalam status menunggu pembayaran.');
        }

        if ($order->isExpiredNow()) {
            $order->update(['status' => 'expired']);
            return back()->with('error', 'Waktu pembayaran 24 jam telah habis. QRIS hangus.');
        }

        $request->validate([
            'payment_proof' => ['required', 'image', 'max:3072'],
        ]);

        $path = $request->file('payment_proof')->store('payment_proofs', 'public');

        $order->update([
            'payment_proof_url' => $path,
            'status' => 'waiting_verification',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu konfirmasi admin.');
    }

    /**
     * Panel Admin: daftar semua pesanan untuk konfirmasi & input resi.
     */
    public function adminIndex()
    {
        self::expireStaleOrders();

        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $orders = Order::with('items', 'user')->latest()->get();

        return view('admin.orders', compact('orders'));
    }

    /**
     * Admin mengonfirmasi pembayaran & menginput nomor resi pengiriman.
     */
    public function confirmAndShip(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $order = Order::findOrFail($id);

        if ($order->status === 'expired') {
            return back()->with('error', 'Pesanan sudah hangus (lewat 24 jam).');
        }

        $request->validate([
            'courier' => ['required', 'string', 'max:50'],
            'tracking_number' => ['required', 'string', 'max:100'],
        ]);

        $order->update([
            'status' => 'shipped',
            'paid_at' => $order->paid_at ?? now(),
            'courier' => strtoupper($request->courier),
            'tracking_number' => strtoupper($request->tracking_number),
        ]);

        return back()->with('success', 'Pembayaran ' . $order->order_code . ' dikonfirmasi dan resi berhasil disimpan.');
    }

    /**
     * Halaman cetak resi pengiriman siap print.
     */
    public function printReceipt($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $order = Order::with('items', 'user')->findOrFail($id);

        return view('admin.receipt', compact('order'));
    }
}