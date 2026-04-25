@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Data Mata Kuliah</h4>
    <a href="{{ route('matakuliah.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Tambah Mata Kuliah
    </a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group" style="max-width: 360px;">
        <input type="text" name="search" class="form-control" placeholder="Cari mata kuliah..." value="{{ $search }}">
        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Jurusan</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($matakuliahs as $mk)
                <tr>
                    <td>{{ $matakuliahs->firstItem() + $loop->index }}</td>
                    <td>{{ $mk->nama_matakuliah }}</td>
                    <td><span class="badge bg-secondary">{{ $mk->sks }} SKS</span></td>
                    <td>{{ $mk->jurusan->nama_jurusan ?? '-' }}</td>
                    <td>
                        <a href="{{ route('matakuliah.edit', $mk->id_matakuliah) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('matakuliah.destroy', $mk->id_matakuliah) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus mata kuliah ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $matakuliahs->withQueryString()->links() }}</div>
@endsection