<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaApi;
use App\Http\Controllers\AuthController;

Route::ApiResource('mahasiswa', MahasiswaApi::class);
Route::put('/mahasiswa/{id}', [MahasiswaApi::class, 'update']);