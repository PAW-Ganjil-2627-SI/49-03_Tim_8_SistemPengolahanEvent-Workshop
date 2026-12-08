<?php

/*
|--------------------------------------------------------------------------
| File: routes/api.php
| Tugas: Mengatur endpoint RESTful API (output JSON) untuk data kategori tiket.
| URL otomatis diawali "/api", misal: GET /api/kategori-tiket
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Api\KategoriTiketApiController;
use Illuminate\Support\Facades\Route;

// apiResource otomatis membuat 5 route standar REST: index, store, show, update, destroy
Route::apiResource('kategori-tiket', KategoriTiketApiController::class);
