<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use App\Models\Jurusan;
use Illuminate\Http\Request;
// Import interface middleware untuk Laravel 12
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class MatakuliahController extends Controller implements HasMiddleware
{
    /**
     * Pengganti __construct untuk mendefinisikan middleware di Laravel 12.
     */
    public static function middleware(): array
    {
        return [
            // User wajib login untuk akses fitur matakuliah [cite: 1, 67-71]
            new Middleware('auth'),
        ];
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        // Eager loading relasi jurusan sesuai permintaan soal [cite: 1, 85]
        $matakuliahs = Matakuliah::with('jurusan')
            ->when($search, function ($q) use ($search) {
                $q->where('nama_matakuliah', 'like', "%$search%");
            })->paginate(10); // Menambahkan Pagination sebagai bonus [cite: 1, 114]

        return view('matakuliah.index', compact('matakuliahs', 'search'));
    }

    public function create()
    {
        $jurusans = Jurusan::all();
        return view('matakuliah.create', compact('jurusans'));
    }

    public function store(Request $request)
    {
        // Validasi form (Poin 7 Bonus) [cite: 1, 112]
        $request->validate([
            'nama_matakuliah' => 'required|string|max:255',
            'sks'             => 'required|integer|min:1|max:6',
            'id_jurusan'      => 'required|exists:jurusans,id_jurusan',
        ]);

        Matakuliah::create($request->only('nama_matakuliah', 'sks', 'id_jurusan'));

        return redirect()->route('matakuliah.index')->with('success', 'Matakuliah berhasil ditambahkan!');
    }

    public function edit(Matakuliah $matakuliah)
    {
        $jurusans = Jurusan::all();
        return view('matakuliah.edit', compact('matakuliah', 'jurusans'));
    }

    public function update(Request $request, Matakuliah $matakuliah)
    {
        $request->validate([
            'nama_matakuliah' => 'required|string|max:255',
            'sks'             => 'required|integer|min:1|max:6',
            'id_jurusan'      => 'required|exists:jurusans,id_jurusan',
        ]);

        $matakuliah->update($request->only('nama_matakuliah', 'sks', 'id_jurusan'));

        return redirect()->route('matakuliah.index')->with('success', 'Matakuliah berhasil diupdate!');
    }

    public function destroy(Matakuliah $matakuliah)
    {
        $matakuliah->delete();
        return redirect()->route('matakuliah.index')->with('success', 'Matakuliah berhasil dihapus!');
    }
}