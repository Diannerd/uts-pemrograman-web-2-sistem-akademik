@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Data Jurusan</h4>
    <a href="{{ route('jurusan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Tambah Jurusan
    </a>
</div>

<!-- Search -->
<form method="GET" class="mb-3">
    <div class="input-group" style="max-width: 360px;">
        <input type="text" name="search" class="form-control" placeholder="Cari jurusan..." value="{{ $search }}">
        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th>Nama Jurusan</th>
                    <th>Akreditasi</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jurusans as $j)
                <tr>
                    <td>{{ $jurusans->firstItem() + $loop->index }}</td>
                    <td>{{ $j->nama_jurusan }}</td>
                    <td><span class="badge bg-primary">{{ $j->akreditasi }}</span></td>
                    <td>
                        <a href="{{ route('jurusan.edit', $j->id_jurusan) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('jurusan.destroy', $j->id_jurusan) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus jurusan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $jurusans->withQueryString()->links() }}</div>
@endsection