<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SubscribeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminProductController;

/*
|--------------------------------------------------------------------------
| Web Routes - Bean Scene Coffee Shop
|--------------------------------------------------------------------------
*/

// 1. HALAMAN UTAMA CUSTOMER
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/subscribe', [SubscribeController::class, 'store'])->name('subscribe');

// 2. JALUR AUTENTIKASI ADMIN (Hanya bisa diakses kalau BELUM login)
Route::middleware('guest')->group(function () {
    // Jalur Halaman & Proses Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Jalur Halaman & Proses Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Jalur Logout (Bisa diakses kapan saja lewat POST)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. JALUR DASHBOARD MANAJEMEN CRUD (Wajib Login / Autentikasi Admin)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Tampilan Utama Dashboard (Read)
    Route::get('/dashboard', [AdminProductController::class, 'index'])->name('products');
    
    // Proses Tambah Produk Baru (Create)
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    
    // Proses Update/Edit Data Kopi (Update)
    Route::post('/products/update/{id}', [AdminProductController::class, 'update'])->name('products.update');
    
    // Proses Hapus Produk Kopi (Delete)
    Route::delete('/products/delete/{id}', [AdminProductController::class, 'destroy'])->name('products.delete');
});