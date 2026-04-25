<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;
// Tambahkan dua baris use di bawah ini
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class JurusanController extends Controller implements HasMiddleware
{
    /**
     * Pengganti __construct untuk mendefinisikan middleware.
     */
    public static function middleware(): array
    {
        return [
            // Seluruh fungsi di controller ini wajib login (auth)
            new Middleware('auth'), 
        ];
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $jurusans = Jurusan::when($search, function ($q) use ($search) {
            $q->where('nama_jurusan', 'like', "%$search%")
              ->orWhere('akreditasi', 'like', "%$search%");
        })->paginate(10);

        return view('jurusan.index', compact('jurusans', 'search'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'akreditasi'   => 'required|string|max:5',
        ]);

        Jurusan::create($request->only('nama_jurusan', 'akreditasi'));

        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil ditambahkan!');
    }

    public function edit(Jurusan $jurusan)
    {
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, Jurusan $jurusan)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255',
            'akreditasi'   => 'required|string|max:5',
        ]);

        $jurusan->update($request->only('nama_jurusan', 'akreditasi'));

        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil diupdate!');
    }

    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();
        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil dihapus!');
    }
}