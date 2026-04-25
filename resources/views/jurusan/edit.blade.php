@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center mb-4 gap-3">
    <a href="{{ route('jurusan.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0">Edit Jurusan</h4>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form action="{{ route('jurusan.update', $jurusan->id_jurusan) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Jurusan</label>
                <input type="text" name="nama_jurusan" class="form-control @error('nama_jurusan') is-invalid @enderror"
                    value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}">
                @error('nama_jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Akreditasi</label>
                <select name="akreditasi" class="form-select @error('akreditasi') is-invalid @enderror">
                    @foreach(['A','B','C','Unggul','Baik Sekali'] as $akr)
                        <option value="{{ $akr }}" {{ old('akreditasi', $jurusan->akreditasi) == $akr ? 'selected' : '' }}>{{ $akr }}</option>
                    @endforeach
                </select>
                @error('akreditasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-warning">
                <i class="bi bi-pencil me-1"></i>Update
            </button>
        </form>
    </div>
</div>
@endsection