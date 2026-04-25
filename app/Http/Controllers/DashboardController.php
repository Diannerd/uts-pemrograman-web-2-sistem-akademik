<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
// Import middleware
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class DashboardController extends Controller implements HasMiddleware
{
    /**
     * Mendefinisikan middleware untuk dashboard.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
        ];
    }

    public function index()
    {
        // Mengambil total data untuk ditampilkan di view dashboard
        $totalJurusan    = Jurusan::count();
        $totalMahasiswa  = Mahasiswa::count();
        $totalMatakuliah = Matakuliah::count();

        return view('dashboard', compact('totalJurusan', 'totalMahasiswa', 'totalMatakuliah'));
    }
}