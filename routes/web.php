<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\StokMenipisController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman perkenalan. Pengguna yang sudah masuk langsung ke dasbor.
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('landing.index');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

Route::middleware('pemilik.toko')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // STR-002: Manajemen Kategori & Produk (Anggota 2 - Luqman)
    Route::resource('kategori', KategoriController::class)
        ->parameters(['kategori' => 'kategori'])
        ->except(['show']);

    Route::resource('produk', ProdukController::class)
        ->parameters(['produk' => 'produk']);

    // STR-004: Transaksi Penjualan (Anggota 3 - Evan)
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/buat', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])->name('transaksi.show');

    // STR-006: Peringatan Stok Menipis (Anggota 1 - Dhio)
    Route::get('/stok-menipis', [StokMenipisController::class, 'index'])->name('stok-menipis.index');
});