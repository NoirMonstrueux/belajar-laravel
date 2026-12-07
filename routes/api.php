<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MahasiswaApiController;
use App\Http\Controllers\Api\BukuApiController;

Route::apiResource('mahasiswa', MahasiswaApiController::class);

Route::apiResource('buku', BukuApiController::class);
