<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\SpeakerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SpeakerController::class, 'home'])->name('home');

// Rute Modul Pembicara / Speaker
Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->name('admin.login.store');
Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])
    ->middleware('admin')
    ->name('admin.logout');

Route::middleware('admin')->group(function () {
    Route::get('/pembicara', [SpeakerController::class, 'index'])->name('speakers.index');
    Route::get('/pembicara/tambah', [SpeakerController::class, 'create'])->name('speakers.create');
    Route::post('/pembicara', [SpeakerController::class, 'store'])->name('speakers.store');
    Route::get('/pembicara/{speaker}/edit', [SpeakerController::class, 'edit'])->name('speakers.edit');
    Route::put('/pembicara/{speaker}', [SpeakerController::class, 'update'])->name('speakers.update');
    Route::delete('/pembicara/{speaker}', [SpeakerController::class, 'destroy'])->name('speakers.destroy');
});

// Rute untuk pengguna yang BELUM login (Modul Peserta)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Rute untuk pengguna yang SUDAH login (Modul Peserta)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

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
});
