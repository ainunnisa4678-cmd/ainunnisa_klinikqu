<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KlinikQ') — Sistem Reservasi Poliklinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --klinik-primary: #0f766e;
            --klinik-primary-dark: #115e59;
        }
        body {
            background-color: #f8fafc;
            color: #1e293b;
        }
        .navbar-klinik {
            background: linear-gradient(135deg, #0f766e, #0d9488);
        }
        .btn-klinik {
            background-color: var(--klinik-primary);
            border-color: var(--klinik-primary);
            color: #fff;
        }
        .btn-klinik:hover {
            background-color: var(--klinik-primary-dark);
            border-color: var(--klinik-primary-dark);
            color: #fff;
        }
        .card {
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-klinik shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
            <i class="bi bi-hospital"></i>
            <span>KlinikQ</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            @auth
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('*.dashboard') ? 'active fw-semibold' : '' }}"
                           href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('pasien.dashboard') }}">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('polis.*', 'admin.polis.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('polis.index') }}">Poli</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dokters.*', 'admin.dokters.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('dokters.index') }}">Dokter</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jadwal-dokters.*', 'admin.jadwal-dokters.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('jadwal-dokters.index') }}">Jadwal</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reservasis.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('reservasis.index') }}">Reservasi</a>
                    </li>
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pasiens.*') ? 'active fw-semibold' : '' }}"
                               href="{{ route('admin.pasiens.index') }}">Pasien</a>
                        </li>
                    @endif
                </ul>

                <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active fw-semibold' : '' }}"
                           href="{{ route('profile.edit') }}">
                            <i class="bi bi-person-circle me-1"></i>
                            {{ auth()->user()->name }}
                            <span class="badge bg-light text-dark ms-1 text-uppercase">{{ auth()->user()->role }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i>Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            @else
                <ul class="navbar-nav ms-auto gap-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active fw-semibold' : '' }}" href="{{ route('login') }}">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm text-dark fw-semibold" href="{{ route('register') }}">Daftar Pasien</a>
                    </li>
                </ul>
            @endauth
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan validasi:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="border-top bg-white py-3 mt-5">
    <div class="container d-flex flex-wrap justify-content-between text-muted small">
        <span>KlinikQ &mdash; Sistem Reservasi Poliklinik</span>
        <span>UAS Rekayasa Web</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
