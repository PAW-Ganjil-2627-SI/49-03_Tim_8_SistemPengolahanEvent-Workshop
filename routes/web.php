<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\KategoriTiketController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\SpeakerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EventController::class, 'index'])->name('home');
Route::get('/event', [EventController::class, 'index'])->name('events.index');
Route::get('/acara', [EventController::class, 'acara'])->name('events.acara');
Route::get('/bisnis', [EventController::class, 'bisnis'])->name('events.bisnis');
Route::get('/tampil-event', [EventController::class, 'tampil'])->name('events.tampil');
Route::post('/event', [EventController::class, 'store'])->name('events.store');
Route::post('/tampilandata', [EventController::class, 'store'])->name('events.store.alias');
Route::get('/event/{id}/edit', [EventController::class, 'edit'])->name('events.edit');
Route::put('/event/{id}', [EventController::class, 'update'])->name('events.update');
Route::delete('/event/{id}', [EventController::class, 'destroy'])->name('events.destroy');
Route::get('/event/{id}/hapus', [EventController::class, 'destroy'])->name('events.destroy.get');

Route::get('/pembicara-info', [SpeakerController::class, 'home'])->name('speakers.home');

Route::redirect('/admin/login', '/login')->name('admin.login');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('admin')->group(function () {
    Route::get('/pembicara', [SpeakerController::class, 'index'])->name('speakers.index');
    Route::get('/pembicara/tambah', [SpeakerController::class, 'create'])->name('speakers.create');
    Route::post('/pembicara', [SpeakerController::class, 'store'])->name('speakers.store');
    Route::get('/pembicara/{speaker}/edit', [SpeakerController::class, 'edit'])->name('speakers.edit');
    Route::put('/pembicara/{speaker}', [SpeakerController::class, 'update'])->name('speakers.update');
    Route::delete('/pembicara/{speaker}', [SpeakerController::class, 'destroy'])->name('speakers.destroy');
});

Route::middleware('auth')->group(function () {
    Route::middleware('role:admin')->group(function () {
        Route::get('/peserta/create', [PesertaController::class, 'create'])->name('peserta.create');
        Route::post('/peserta', [PesertaController::class, 'store'])->name('peserta.store');
        Route::get('/peserta/{peserta}/edit', [PesertaController::class, 'edit'])->name('peserta.edit');
        Route::put('/peserta/{peserta}', [PesertaController::class, 'update'])->name('peserta.update');
        Route::delete('/peserta/{peserta}', [PesertaController::class, 'destroy'])->name('peserta.destroy');
    });

    Route::get('/peserta', [PesertaController::class, 'index'])->name('peserta.index');
    Route::get('/peserta/{peserta}', [PesertaController::class, 'show'])->name('peserta.show');
});

Route::middleware(['auth', 'role:user,admin'])->group(function () {
    Route::get('/tiket', [PemesananController::class, 'index'])->name('tiket.index');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::post('/tiket', [PemesananController::class, 'store'])->name('tiket.store');
    Route::get('/pembayaran/{id}', [PemesananController::class, 'pembayaran'])->name('pembayaran.show');
    Route::post('/pembayaran/{id}', [PemesananController::class, 'prosesPembayaran'])->name('pembayaran.update');
    Route::post('/pembayaran/{id}/konfirmasi', [PemesananController::class, 'konfirmasiPembayaran'])->name('pembayaran.konfirmasi');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::put('/tiket/{id}', [PemesananController::class, 'update'])->name('tiket.update');
    Route::delete('/tiket/{id}', [PemesananController::class, 'destroy'])->name('tiket.destroy');

    Route::get('/kategori', [KategoriTiketController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriTiketController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{id}', [KategoriTiketController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [KategoriTiketController::class, 'destroy'])->name('kategori.destroy');
});

Route::get('/api/events', function () {
    return \App\Models\Event::all();
});

Route::get('/api/peserta', function () {
    return \App\Models\Peserta::all();
});