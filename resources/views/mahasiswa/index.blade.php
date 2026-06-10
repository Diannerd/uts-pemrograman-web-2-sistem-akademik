@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Data Mahasiswa</h4>
    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Tambah Mahasiswa
    </a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group" style="max-width: 360px;">
        <input type="text" name="search" class="form-control" placeholder="Cari NIM / Nama..." value="{{ $search }}">
        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswas as $m)
                <tr>
                    <td>{{ $mahasiswas->firstItem() + $loop->index }}</td>
                    <td><code>{{ $m->nim }}</code></td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->jurusan->nama_jurusan ?? '-' }}</td>
                    <td>
                        <a href="{{ route('mahasiswa.edit', $m->id_mahasiswa) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('mahasiswa.destroy', $m->id_mahasiswa) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus mahasiswa ini?')">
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
<div class="mt-3">{{ $mahasiswas->withQueryString()->links() }}</div>
@endsection

<a href="{{route('mahasiswa.print') }}" target="_blank">
Export PDF
</a>

<a href="{{url('/mahasiswa/export-csv') }}" target="_blank">
Export Excel
</a>
</body>

</html>