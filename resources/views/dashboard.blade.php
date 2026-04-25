@extends('layouts.app')

@section('content')
<h4 class="fw-bold mb-4">Dashboard</h4>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-start border-primary border-4">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3">
                    <i class="bi bi-building text-primary fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Jurusan</div>
                    <div class="fw-bold fs-3">{{ $totalJurusan }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-start border-success border-4">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 p-3 rounded-3">
                    <i class="bi bi-people text-success fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Mahasiswa</div>
                    <div class="fw-bold fs-3">{{ $totalMahasiswa }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-start border-warning border-4">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 p-3 rounded-3">
                    <i class="bi bi-book text-warning fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Mata Kuliah</div>
                    <div class="fw-bold fs-3">{{ $totalMatakuliah }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center py-4">
                <i class="bi bi-building text-primary fs-1 mb-3"></i>
                <h6>Kelola Jurusan</h6>
                <p class="text-muted small">Tambah, edit, atau hapus data jurusan</p>
                <a href="{{ route('jurusan.index') }}" class="btn btn-primary btn-sm">Buka</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center py-4">
                <i class="bi bi-people text-success fs-1 mb-3"></i>
                <h6>Kelola Mahasiswa</h6>
                <p class="text-muted small">Tambah, edit, atau hapus data mahasiswa</p>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-success btn-sm">Buka</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center py-4">
                <i class="bi bi-book text-warning fs-1 mb-3"></i>
                <h6>Kelola Mata Kuliah</h6>
                <p class="text-muted small">Tambah, edit, atau hapus mata kuliah</p>
                <a href="{{ route('matakuliah.index') }}" class="btn btn-warning btn-sm">Buka</a>
            </div>
        </div>
    </div>
</div>
@endsection