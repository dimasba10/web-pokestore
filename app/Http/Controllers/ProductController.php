<?php

namespace App\Http\Controllers;

use App\Http\Controllers\OrderController;
use App\Models\Auction;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        OrderController::expireStaleOrders();

        $query = Product::query();

        if ($request->filled('category') && $request->category !== 'Semua') {
            $query->where('category', $request->category);
        }

        $products = $query->latest()->get();

        return view('index', compact('products'));
    }

    public function admin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        OrderController::expireStaleOrders();

        $products = Product::latest()->get();
        $auctions = Auction::with('highestBid.user')->latest()->get();
        $orders = Order::with('items', 'user')->latest()->get();

        return view('admin.index', compact('products', 'auctions', 'orders'));
    }

    public function store(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category' => ['required', 'string', 'max:100'],
            'condition' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:3072'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'category' => $validated['category'],
            'condition' => $validated['condition'] ?? 'New / Mint',
            'description' => $validated['description'] ?? null,
            'image_url' => $imagePath,
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan ke etalase.');
    }

    public function update(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category' => ['nullable', 'string', 'max:100'],
            'condition' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:3072'],
        ]);

        $data = [
            'code' => isset($validated['code']) ? strtoupper(trim($validated['code'])) : $product->code,
            'name' => $validated['name'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'category' => $validated['category'] ?? $product->category,
            'condition' => $validated['condition'] ?? $product->condition ?? 'New / Mint',
            'description' => $validated['description'] ?? $product->description,
        ];

        if ($request->hasFile('image')) {
            if ($product->image_url) {
                Storage::disk('public')->delete($product->image_url);
            }
            $data['image_url'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return back()->with('success', 'Data produk berhasil diperbarui.');
    }

    public function decrementStock($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $product = Product::findOrFail($id);

        if ($product->stock <= 0) {
            return back()->with('error', 'Stok produk sudah 0.');
        }

        $product->decrement('stock', 1);

        return back()->with('success', 'Stok ' . $product->name . ' dikurangi 1.');
    }

    public function destroy($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403);
        }

        $product = Product::findOrFail($id);

        if ($product->image_url) {
            Storage::disk('public')->delete($product->image_url);
        }

        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }
}