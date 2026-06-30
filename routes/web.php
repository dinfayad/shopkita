<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Dashboard / beranda
Route::get('/', [ProductController::class, 'dashboard'])->name('dashboard');

// Kategori tas
Route::get('/tas', [ProductController::class, 'tas'])->name('tas');

// Auth (hanya untuk tamu)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin panel (hanya untuk user dengan is_admin = true)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [ProductController::class, 'adminIndex'])->name('admin');
    Route::post('/admin/produk', [ProductController::class, 'store'])->name('admin.produk.store');
    Route::delete('/admin/produk/{product}', [ProductController::class, 'destroy'])->name('admin.produk.destroy');
});
