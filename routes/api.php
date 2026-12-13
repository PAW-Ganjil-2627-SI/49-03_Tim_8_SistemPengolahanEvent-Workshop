<?php

use App\Http\Controllers\Api\KategoriTiketApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('kategori-tiket', KategoriTiketApiController::class);
