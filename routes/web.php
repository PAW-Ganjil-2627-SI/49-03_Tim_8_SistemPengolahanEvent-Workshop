<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\SpeakerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SpeakerController::class, 'home'])->name('home');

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
