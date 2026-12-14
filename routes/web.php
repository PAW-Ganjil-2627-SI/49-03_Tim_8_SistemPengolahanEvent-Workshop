<?php

/*
|--------------------------------------------------------------------------
| File: routes/web.php
| Tugas: Mengatur semua alamat URL halaman web dan membagi hak akses:
| - guest      : hanya bisa diakses sebelum login (register & login)
| - user       : pelanggan (beli tiket & bayar/konfirmasi pembayaran)
| - admin      : pengelola (kelola kategori tiket, edit & hapus pemesanan)
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriTiketController;
use App\Http\Controllers\PemesananController;

// belum login
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// pengguna terautentifikasi (bisa admin bisa user)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// RUTE YANG BUTUH LOGIN (auth) + ROLE USER ATAU ADMIN
Route::middleware(['auth', 'role:user,admin'])->group(function () {

    // Halaman utama: user melihat form beli & pesanannya, admin melihat semua pesanan
    Route::get('/', [PemesananController::class, 'index'])->name('tiket.index');
});

// user aja (pelanggan yang beli & bayar tiket)
Route::middleware(['auth', 'role:user'])->group(function () {

    // User bisa pesan tiket baru
    Route::post('/tiket', [PemesananController::class, 'store'])->name('tiket.store');

    // User bisa bayar pesanannya sendiri
    Route::get('/pembayaran/{id}', [PemesananController::class, 'pembayaran'])->name('pembayaran.show');
    Route::post('/pembayaran/{id}', [PemesananController::class, 'prosesPembayaran'])->name('pembayaran.update');
    Route::post('/pembayaran/{id}/konfirmasi', [PemesananController::class, 'konfirmasiPembayaran'])->name('pembayaran.konfirmasi');
});

// admin aja
Route::middleware(['auth', 'role:admin'])->group(function () {

    // cuman admin yang bisa edit & hapus pemesanan
    Route::put('/tiket/{id}', [PemesananController::class, 'update'])->name('tiket.update');
    Route::delete('/tiket/{id}', [PemesananController::class, 'destroy'])->name('tiket.destroy');

    // admin kelola kategori tiket (tipe, harga, kuota, benefit)
    Route::get('/kategori', [KategoriTiketController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriTiketController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{id}', [KategoriTiketController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [KategoriTiketController::class, 'destroy'])->name('kategori.destroy');
});

// Endpoint API untuk praktikum deployment
Route::get('/api/kategori', function () {
    return \App\Models\KategoriTiket::all();
});