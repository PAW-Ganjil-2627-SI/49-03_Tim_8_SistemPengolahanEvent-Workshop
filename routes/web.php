<?php

<<<<<<< HEAD
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\SpeakerController;
use Illuminate\Support\Facades\Route;

// Halaman Utama: Master Event (Page 1)
Route::get('/', [EventController::class, 'index'])->name('home');
Route::get('/event', [EventController::class, 'index'])->name('events.index');
Route::get('/acara', [EventController::class, 'acara'])->name('events.acara');
Route::get('/bisnis', [EventController::class, 'bisnis'])->name('events.bisnis');
Route::get('/tampil-event', [EventController::class, 'tampil'])->name('events.tampil');
Route::post('/event', [EventController::class, 'store'])->name('events.store');
Route::post('/tampilandata', [EventController::class, 'store'])->name('events.store.alias');
Route::delete('/event/{id}', [EventController::class, 'destroy'])->name('events.destroy');
Route::get('/event/{id}/hapus', [EventController::class, 'destroy'])->name('events.destroy.get');

// Beranda Pembicara (Publik)
Route::get('/pembicara-info', [SpeakerController::class, 'home'])->name('speakers.home');

// Login tunggal untuk semua role (Admin & Peserta)
Route::redirect('/admin/login', '/login')->name('admin.login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Rute Modul Pembicara / Speaker
Route::middleware('admin')->group(function () {
    Route::get('/pembicara', [SpeakerController::class, 'index'])->name('speakers.index');
    Route::get('/pembicara/tambah', [SpeakerController::class, 'create'])->name('speakers.create');
    Route::post('/pembicara', [SpeakerController::class, 'store'])->name('speakers.store');
    Route::get('/pembicara/{speaker}/edit', [SpeakerController::class, 'edit'])->name('speakers.edit');
    Route::put('/pembicara/{speaker}', [SpeakerController::class, 'update'])->name('speakers.update');
    Route::delete('/pembicara/{speaker}', [SpeakerController::class, 'destroy'])->name('speakers.destroy');
});

// Rute untuk pengguna yang SUDAH login (Modul Peserta)
Route::middleware('auth')->group(function () {

    // Khusus role 'admin' yang boleh menambah, mengubah, dan menghapus data peserta
    Route::middleware('role:admin')->group(function () {
        Route::get('/peserta/create', [PesertaController::class, 'create'])->name('peserta.create');
        Route::post('/peserta', [PesertaController::class, 'store'])->name('peserta.store');
        Route::get('/peserta/{peserta}/edit', [PesertaController::class, 'edit'])->name('peserta.edit');
        Route::put('/peserta/{peserta}', [PesertaController::class, 'update'])->name('peserta.update');
        Route::delete('/peserta/{peserta}', [PesertaController::class, 'destroy'])->name('peserta.destroy');
    });

    // Semua user yang sudah login bisa melihat daftar & detail peserta
    Route::get('/peserta', [PesertaController::class, 'index'])->name('peserta.index');
    Route::get('/peserta/{peserta}', [PesertaController::class, 'show'])->name('peserta.show');
=======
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
>>>>>>> origin/Modul_Tiket_dan_Kategori
});
