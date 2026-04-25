@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center mb-4 gap-3">
    <a href="{{ route('jurusan.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0">Tambah Jurusan</h4>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form action="{{ route('jurusan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Jurusan</label>
                <input type="text" name="nama_jurusan" class="form-control @error('nama_jurusan') is-invalid @enderror"
                    value="{{ old('nama_jurusan') }}" placeholder="Teknik Informatika">
                @error('nama_jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Akreditasi</label>
                <select name="akreditasi" class="form-select @error('akreditasi') is-invalid @enderror">
                    <option value="">-- Pilih Akreditasi --</option>
                    <option value="A" {{ old('akreditasi') == 'A' ? 'selected' : '' }}>A</option>
                    <option value="B" {{ old('akreditasi') == 'B' ? 'selected' : '' }}>B</option>
                    <option value="C" {{ old('akreditasi') == 'C' ? 'selected' : '' }}>C</option>
                    <option value="Unggul" {{ old('akreditasi') == 'Unggul' ? 'selected' : '' }}>Unggul</option>
                    <option value="Baik Sekali" {{ old('akreditasi') == 'Baik Sekali' ? 'selected' : '' }}>Baik Sekali</option>
                </select>
                @error('akreditasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>Simpan
            </button>
        </form>
    </div>
</div>
@endsection