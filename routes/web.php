<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PenjualanController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UlasanController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== POV USER (terbuka untuk umum) ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('user.katalog');
Route::get('/katalog/{produk}', [HomeController::class, 'show'])->name('user.produk.show');

// Produk Favorit
Route::get('/favorit', [CartController::class, 'favorit'])->name('user.favorit');
Route::post('/favorit/toggle/{produk}', [CartController::class, 'toggleFavorit'])->name('user.favorit.toggle');

// ===== HALAMAN KHUSUS USER / PEMBELI (wajib login DAN role user) ===== //
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/keranjang', [CartController::class, 'index'])->name('user.keranjang');
    Route::post('/keranjang/tambah/{produk}', [CartController::class, 'tambah'])->name('user.keranjang.tambah');
    Route::patch('/keranjang/update/{produk}', [CartController::class, 'update'])->name('user.keranjang.update');
    Route::delete('/keranjang/hapus/{produk}', [CartController::class, 'hapus'])->name('user.keranjang.hapus');
    Route::post('/keranjang/checkout', [CartController::class, 'checkout'])->name('user.keranjang.checkout');
    Route::get('/pesanan-saya', [CartController::class, 'pesanan'])->name('user.pesanan');
});

// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');

// ===== PROFIL & ULASAN (semua yang sudah login) ===== //
Route::middleware('auth')->group(function () {
    Route::post('/katalog/{produk}/ulasan', [UlasanController::class, 'store'])->name('user.ulasan.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== POV ADMIN (wajib login DAN role admin) ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('produk', ProdukController::class);
    Route::resource('kategori', KategoriController::class)->except('show');
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::get('/penjualan/{penjualan}', [PenjualanController::class, 'show'])->name('penjualan.show');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});

// ===== ROUTE LOGIN, REGISTER, LOGOUT, LUPA PASSWORD (dari Breeze) ===== //
require __DIR__.'/auth.php';
