<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

// 1. RUTE PUBLIK
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/lelang', [AuctionController::class, 'index'])->name('auction.index');

// 2. RUTE AUTENTIKASI (TAMU / BELUM LOGIN)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// 3. RUTE TERAUTENTIKASI (SUDAH LOGIN)
Route::middleware(['auth'])->group(function () {
    // Keranjang Belanja User
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/tambah/{productId}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/keranjang/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::delete('/keranjang', [CartController::class, 'clear'])->name('cart.clear');

    // Checkout QRIS & Cek Pesanan Saya (User)
    Route::post('/keranjang/checkout', [OrderController::class, 'checkoutFromCart'])->name('orders.checkout');
    Route::get('/pesanan-saya', [OrderController::class, 'myOrders'])->name('orders.index');
    Route::get('/pesanan-saya/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan-saya/{id}/bukti-bayar', [OrderController::class, 'uploadProof'])->name('orders.proof');

    // Panel Admin: Produk, Lelang, Konfirmasi & Cetak Resi
    Route::get('/admin', [ProductController::class, 'admin'])->name('admin');
    Route::post('/admin/product', [ProductController::class, 'store'])->name('product.store');
    Route::put('/admin/product/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::patch('/admin/product/{id}/decrement', [ProductController::class, 'decrementStock'])->name('product.decrement');
    Route::delete('/admin/product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');

    Route::post('/admin/auction', [AuctionController::class, 'store'])->name('auction.store');
    Route::delete('/admin/auction/{id}', [AuctionController::class, 'destroy'])->name('auction.destroy');

    Route::get('/admin/pesanan', [OrderController::class, 'adminIndex'])->name('admin.orders');
    Route::post('/admin/pesanan/{id}/konfirmasi-resi', [OrderController::class, 'confirmAndShip'])->name('admin.orders.ship');
    Route::get('/admin/pesanan/{id}/cetak-resi', [OrderController::class, 'printReceipt'])->name('admin.orders.receipt');

    // Bid Lelang oleh User
    Route::post('/auction/{id}/bid', [AuctionController::class, 'placeBid'])->name('auction.bid');
});