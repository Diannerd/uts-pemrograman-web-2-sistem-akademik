<?php

use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Auth::routes(); 

// 3. Grup Route yang wajib LOGIN (Middleware Auth)
Route::middleware('auth')->group(function () {
    
    // Halaman Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Resource CRUD
    Route::resource('jurusan', JurusanController::class)->except(['show']);
    Route::resource('mahasiswa', MahasiswaController::class)->except(['show']);
    Route::resource('matakuliah', MatakuliahController::class)->except(['show']);
});

// proteksi halaman mahasiswa
Route::middleware('auth')->group(function () {

    Route::get('/mahasiswa/export-csv', [MahasiswaController::class, 'exportCsv'])
        ->name('mahasiswa.export-csv');

    Route::get('/mahasiswa/print', [MahasiswaController::class, 'print'])
->name('mahasiswa.print');

    Route::resource('mahasiswa', MahasiswaController::class);
});