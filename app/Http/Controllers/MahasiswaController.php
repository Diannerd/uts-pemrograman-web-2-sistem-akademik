<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Jurusan;
use Illuminate\Http\Request;
// Tambahkan import middleware
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class MahasiswaController extends Controller implements HasMiddleware
{
    /**
     * Pengganti __construct untuk Laravel 12.
     */
    public static function middleware(): array
    {
        return [
            // Memastikan user harus login terlebih dahulu sesuai syarat UTS (Poin 3)
            new Middleware('auth'), 
        ];
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        
        // Menggunakan with('jurusan') untuk memanggil relasi sesuai soal (Poin 4.2)
        $mahasiswas = Mahasiswa::with('jurusan')
            ->when($search, function ($q) use ($search) {
                $q->where('nama', 'like', "%$search%")
                  ->orWhere('nim', 'like', "%$search%");
            })->paginate(10); // Menambahkan Pagination (Poin 7 Bonus)

        return view('mahasiswa.index', compact('mahasiswas', 'search'));
    }

    public function create()
    {
        // Mengambil data jurusan untuk dropdown pilihan di form create mahasiswa
        $jurusans = Jurusan::all();
        return view('mahasiswa.create', compact('jurusans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'        => 'required|string|unique:mahasiswas,nim',
            'nama'       => 'required|string|max:255',
            'id_jurusan' => 'required|exists:jurusans,id_jurusan',
        ]);

        Mahasiswa::create($request->only('nim', 'nama', 'id_jurusan'));

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambahkan!');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $jurusans = Jurusan::all();
        return view('mahasiswa.edit', compact('mahasiswa', 'jurusans'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            // Validasi unik NIM kecuali untuk data yang sedang diedit
            'nim'        => 'required|string|unique:mahasiswas,nim,' . $mahasiswa->id_mahasiswa . ',id_mahasiswa',
            'nama'       => 'required|string|max:255',
            'id_jurusan' => 'required|exists:jurusans,id_jurusan',
        ]);

        $mahasiswa->update($request->only('nim', 'nama', 'id_jurusan'));

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil diupdate!');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil dihapus!');
    }

    // Print CSV
    public function exportCsv()
    {
        $filename= 'mahasiswas.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'. $filename . '"',
        ];

        $callback = function() {

            $file = fopen('php://output', 'w');

            // Tmbahkan BOM agar karakter UTF-8 bisa terbaca dengan baik di Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header Kolom
            fputcsv($file, [
                'ID',
                'NIM', 
                'Nama', 
                'Jurusan'], ';' );

           $mahasiswas = Mahasiswa::with('jurusan')->get();

            foreach ($mahasiswas as $item) {
                    fputcsv($file, [
                        $item->id_mahasiswa ?? $item->id,
                        $item->nim,
                        $item->nama,
                        $item->jurusan->nama_jurusan ?? '',
                    ], ';' );
                }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Print PDF
    public function print()
    {
        $mahasiswas = Mahasiswa::with('jurusan')->get();

        return view('mahasiswa.print', compact('mahasiswas'));
    }

    // Print Excel
    public function exportExcel()
    {
        $mahasiswas = Mahasiswa::with('jurusan')->get();

        return response()
            ->view('mahasiswa.excel', compact('mahasiswas'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="mahasiswas.xls"');
    }
}