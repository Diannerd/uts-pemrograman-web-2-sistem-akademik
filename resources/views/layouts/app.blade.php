<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Akademik - UTB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #1a237e; }
        .sidebar a { color: #c5cae9; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { color: #fff; background: rgba(255,255,255,0.1); border-radius: 6px; }
        .navbar-brand { font-weight: 700; }
        .card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
    </style>
</head>
<body>

@auth
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar p-3" style="width: 240px; min-width: 240px;">
        <div class="text-white fw-bold fs-5 mb-4 text-center">
            <i class="bi bi-mortarboard-fill me-2"></i>Sistem Akademik
        </div>
        <nav class="nav flex-column gap-1">
            <a href="{{ route('dashboard') }}" class="nav-link px-3 py-2 {{ request()->routeIs('dashboard') ? 'active text-white' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a href="{{ route('jurusan.index') }}" class="nav-link px-3 py-2 {{ request()->routeIs('jurusan.*') ? 'active text-white' : '' }}">
                <i class="bi bi-building me-2"></i>Jurusan
            </a>
            <a href="{{ route('mahasiswa.index') }}" class="nav-link px-3 py-2 {{ request()->routeIs('mahasiswa.*') ? 'active text-white' : '' }}">
                <i class="bi bi-people me-2"></i>Mahasiswa
            </a>
            <a href="{{ route('matakuliah.index') }}" class="nav-link px-3 py-2 {{ request()->routeIs('matakuliah.*') ? 'active text-white' : '' }}">
                <i class="bi bi-book me-2"></i>Mata Kuliah
            </a>
        </nav>
        <div class="mt-auto pt-5">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-light w-100 btn-sm">
                    <i class="bi bi-box-arrow-left me-2"></i>Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1">
        <nav class="navbar navbar-light bg-white border-bottom px-4">
            <span class="navbar-brand mb-0 h6 text-muted">
                Selamat datang, <strong>{{ Auth::user()->name }}</strong>
            </span>
        </nav>
        <div class="p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
@else
    @yield('content')
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>