<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KlinikQ') — Sistem Reservasi Poliklinik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --klinik-primary: #0f766e;
            --klinik-primary-dark: #115e59;
            --klinik-accent: #14b8a6;
            --klinik-soft: #f0fdfa;
            --klinik-bg: #f1f5f9;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--klinik-bg);
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1 0 auto;
        }
        .navbar-klinik {
            background: linear-gradient(135deg, #0f766e 0%, #0d9488 55%, #0284c7 100%);
            box-shadow: 0 4px 20px rgba(15, 118, 110, 0.18);
        }
        .navbar-klinik .nav-link {
            color: rgba(255, 255, 255, 0.85);
            border-radius: 0.65rem;
            padding: 0.45rem 0.85rem;
            font-weight: 500;
            transition: all 0.15s ease;
        }
        .navbar-klinik .nav-link:hover,
        .navbar-klinik .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.18);
        }
        .btn-klinik {
            background: linear-gradient(135deg, var(--klinik-primary), #0d9488);
            border: none;
            color: #fff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(15, 118, 110, 0.22);
            transition: all 0.15s ease;
        }
        .btn-klinik:hover,
        .btn-klinik:focus {
            background: linear-gradient(135deg, var(--klinik-primary-dark), var(--klinik-primary));
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(15, 118, 110, 0.28);
        }
        .card {
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }
        .card-header {
            border-bottom: 1px solid #f1f5f9;
            border-top-left-radius: 1rem !important;
            border-top-right-radius: 1rem !important;
            padding: 1rem 1.25rem;
        }
        .stat-card {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.07);
        }
        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 0.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        .hero-banner {
            background: linear-gradient(135deg, #0f766e 0%, #0d9488 60%, #0ea5e9 100%);
            border-radius: 1.15rem;
            color: #fff;
            box-shadow: 0 10px 30px rgba(15, 118, 110, 0.2);
        }
        .avatar-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.22);
            color: #fff;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
        }
        .table > :not(caption) > * > * {
            padding: 0.85rem 1rem;
        }
        .table thead th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            font-weight: 700;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .form-control, .form-select {
            border-radius: 0.65rem;
            border-color: #cbd5e1;
            padding: 0.55rem 0.85rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--klinik-accent);
            box-shadow: 0 0 0 0.2rem rgba(20, 184, 166, 0.18);
        }
        .badge-soft-warning { background-color: #fef3c7; color: #92400e; }
        .badge-soft-info { background-color: #e0f2fe; color: #075985; }
        .badge-soft-success { background-color: #dcfce7; color: #166534; }
        .badge-soft-danger { background-color: #fee2e2; color: #991b1b; }
        .badge-soft-secondary { background-color: #f1f5f9; color: #475569; }
        .auth-panel {
            background: linear-gradient(155deg, #0f766e 0%, #115e59 55%, #0f172a 100%);
            color: #fff;
        }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-klinik sticky-top">
    <div class="container py-1">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 fs-5" href="{{ route('home') }}">
            <span class="bg-white bg-opacity-25 rounded-3 px-2 py-1 d-inline-flex align-items-center">
                <i class="bi bi-hospital"></i>
            </span>
            <span>KlinikQ</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            @auth
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1 ms-lg-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('*.dashboard') ? 'active' : '' }}"
                           href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('pasien.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('polis.*', 'admin.polis.*') ? 'active' : '' }}"
                           href="{{ route('polis.index') }}">
                            <i class="bi bi-building me-1"></i> Poli
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dokters.*', 'admin.dokters.*') ? 'active' : '' }}"
                           href="{{ route('dokters.index') }}">
                            <i class="bi bi-person-badge me-1"></i> Dokter
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jadwal-dokters.*', 'admin.jadwal-dokters.*') ? 'active' : '' }}"
                           href="{{ route('jadwal-dokters.index') }}">
                            <i class="bi bi-calendar-week me-1"></i> Jadwal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reservasis.*') ? 'active' : '' }}"
                           href="{{ route('reservasis.index') }}">
                            <i class="bi bi-clipboard2-pulse me-1"></i> Reservasi
                        </a>
                    </li>
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pasiens.*') ? 'active' : '' }}"
                               href="{{ route('admin.pasiens.index') }}">
                                <i class="bi bi-people me-1"></i> Pasien
                            </a>
                        </li>
                    @endif
                </ul>

                <ul class="navbar-nav ms-auto align-items-lg-center gap-2 mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                           href="{{ route('profile.edit') }}">
                            <span class="avatar-circle">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            <span>{{ auth()->user()->name }}</span>
                            <span class="badge rounded-pill bg-white text-dark text-uppercase" style="font-size: 0.68rem;">
                                {{ auth()->user()->role }}
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-light btn-sm fw-semibold rounded-3 px-3">
                                <i class="bi bi-box-arrow-right me-1"></i>Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            @else
                <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm text-dark fw-semibold rounded-3 px-3" href="{{ route('register') }}">
                            <i class="bi bi-person-plus me-1"></i>Daftar Pasien
                        </a>
                    </li>
                </ul>
            @endauth
        </div>
    </div>
</nav>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill fs-5 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center fw-bold mb-1">
                <i class="bi bi-exclamation-octagon-fill me-2"></i> Terjadi kesalahan validasi
            </div>
            <ul class="mb-0 ps-4 small">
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
    <div class="container d-flex flex-wrap justify-content-between align-items-center text-muted small">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-hospital text-success"></i>
            <span class="fw-semibold text-dark">KlinikQ</span>
            <span>&mdash; Sistem Reservasi Poliklinik</span>
        </div>
        <span>UAS Rekayasa Web &bull; Laravel &amp; Bootstrap 5</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
