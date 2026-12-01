<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        // Sinkronkan qty jika stok produk berkurang di panel admin
        foreach ($cartItems as $item) {
            if (!$item->product || $item->product->stock <= 0) {
                $item->delete();
            } elseif ($item->quantity > $item->product->stock) {
                $item->update(['quantity' => $item->product->stock]);
            }
        }

        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $totalQty = $cartItems->sum('quantity');
        $totalPrice = $cartItems->sum(fn ($item) => $item->quantity * $item->product->price);

        $waLines = ["Halo Admin PokeStore, saya *{$this->buyerName()}* ingin memesan item dari keranjang:"];
        foreach ($cartItems as $idx => $item) {
            $subtotal = $item->quantity * $item->product->price;
            $waLines[] = ($idx + 1) . ". *{$item->product->name}* [{$item->product->code}] x{$item->quantity} = Rp " . number_format($subtotal, 0, ',', '.');
        }
        $waLines[] = "Total: *Rp " . number_format($totalPrice, 0, ',', '.') . "*";

        $waCheckoutUrl = 'https://wa.me/6282242320768?text=' . urlencode(implode("\n", $waLines));

        return view('cart.index', compact('cartItems', 'totalQty', 'totalPrice', 'waCheckoutUrl'));
    }

    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);

        if ($product->stock <= 0) {
            return back()->with('error', 'Maaf, stok produk ini sudah habis.');
        }

        $addQty = max(1, (int) $request->input('quantity', 1));
        $existing = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        $currentQty = $existing ? $existing->quantity : 0;
        $nextQty = min($product->stock, $currentQty + $addQty);

        if ($currentQty >= $product->stock) {
            return back()->with('error', 'Jumlah di keranjang sudah mencapai batas stok (' . $product->stock . ').');
        }

        CartItem::updateOrCreate(
            ['user_id' => Auth::id(), 'product_id' => $product->id],
            ['quantity' => $nextQty]
        );

        return back()->with('success', 'Produk *' . $product->name . '* berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, $id)
    {
        $item = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $maxStock = max(1, (int) $item->product->stock);
        $qty = min($maxStock, (int) $request->quantity);

        $item->update(['quantity' => $qty]);

        return back()->with('success', 'Jumlah item di keranjang diperbarui.');
    }

    public function destroy($id)
    {
        $item = CartItem::where('user_id', Auth::id())->findOrFail($id);
        $item->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function clear()
    {
        CartItem::where('user_id', Auth::id())->delete();

        return back()->with('success', 'Keranjang berhasil dikosongkan.');
    }

    private function buyerName(): string
    {
        return Auth::user()->name ?? 'Kolektor';
    }
}