<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\AuthController;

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
    // Panel Admin: Produk & Lelang
    Route::get('/admin', [ProductController::class, 'admin'])->name('admin');
    Route::post('/admin/product', [ProductController::class, 'store'])->name('product.store');
    Route::put('/admin/product/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::patch('/admin/product/{id}/decrement', [ProductController::class, 'decrementStock'])->name('product.decrement');
    Route::delete('/admin/product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');

    Route::post('/admin/auction', [AuctionController::class, 'store'])->name('auction.store');
    Route::delete('/admin/auction/{id}', [AuctionController::class, 'destroy'])->name('auction.destroy');

    // Bid Lelang oleh User
    Route::post('/auction/{id}/bid', [AuctionController::class, 'placeBid'])->name('auction.bid');
});