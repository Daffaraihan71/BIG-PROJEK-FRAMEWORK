<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Bisa diakses tanpa login)
Route::get('/', [ProductController::class, 'catalog'])->name('home');
Route::get('/katalog/{product}', [ProductController::class, 'show'])->name('products.show');

// Autentikasi Guest (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute Wajib Login (Customer & Admin)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Checkout, Konfirmasi Pembayaran, Terima Barang, & Riwayat Pesanan
    Route::post('/orders/{order}/pay', [OrderController::class, 'confirmPayment'])->name('orders.pay');
    Route::post('/orders/{order}/receive', [OrderController::class, 'confirmReceived'])->name('orders.receive');
    Route::resource('orders', OrderController::class);
});

// Rute Khusus Admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class)->except(['show']);
});