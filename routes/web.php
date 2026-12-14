<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\AuthController;

// Halaman Tamu
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Halaman Wajib Login (Bisa diakses Admin & User)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Menu Utama
    Route::get('/', [ProdukController::class, 'dashboard'])->name('dashboard');
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/produk/{id}/detail', [ProdukController::class, 'show'])->name('produk.show');
    Route::get('/menu-lain', [ProdukController::class, 'menuLain'])->name('menu.lain');
    Route::get('/monitoring', [ProdukController::class, 'monitoring'])->name('monitoring');

    // Khusus Admin (Kelola Semua Data & Manajemen User)
    Route::middleware('admin')->group(function () {
        Route::get('/admin', [ProdukController::class, 'adminPanel'])->name('admin.panel');
        Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
        Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
        Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    });
});
        // Khusus Admin (Kelola Produk & Kelola Admin/User)
    Route::middleware('admin')->group(function () {
        Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
        Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
        Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');

        // Fitur Kelola Role Admin (Maksimal 3) & Keluarkan User
        Route::post('/admin/angkat', [ProdukController::class, 'angkatAdmin'])->name('admin.angkat');
        Route::delete('/admin/user/{id}', [ProdukController::class, 'hapusUser'])->name('admin.user.hapus');
});
