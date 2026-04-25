@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center mb-4 gap-3">
    <a href="{{ route('matakuliah.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">Edit Mata Kuliah</h4>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form action="{{ route('matakuliah.update', $matakuliah->id_matakuliah) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Mata Kuliah</label>
                <input type="text" name="nama_matakuliah" class="form-control @error('nama_matakuliah') is-invalid @enderror"
                    value="{{ old('nama_matakuliah', $matakuliah->nama_matakuliah) }}">
                @error('nama_matakuliah')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">SKS</label>
                <select name="sks" class="form-select @error('sks') is-invalid @enderror">
                    @foreach([1,2,3,4,5,6] as $s)
                        <option value="{{ $s }}" {{ old('sks', $matakuliah->sks) == $s ? 'selected' : '' }}>{{ $s }} SKS</option>
                    @endforeach
                </select>
                @error('sks')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Jurusan</label>
                <select name="id_jurusan" class="form-select @error('id_jurusan') is-invalid @enderror">
                    @foreach($jurusans as $j)
                        <option value="{{ $j->id_jurusan }}" {{ old('id_jurusan', $matakuliah->id_jurusan) == $j->id_jurusan ? 'selected' : '' }}>
                            {{ $j->nama_jurusan }}
                        </option>
                    @endforeach
                </select>
                @error('id_jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-warning"><i class="bi bi-pencil me-1"></i>Update</button>
        </form>
    </div>
</div>
@endsection