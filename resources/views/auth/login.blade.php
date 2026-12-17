@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="row justify-content-center my-3 my-md-5">
    <div class="col-lg-10 col-xl-9">
        <div class="card overflow-hidden border-0 shadow-lg">
            <div class="row g-0">
                <div class="col-md-5 auth-panel p-4 p-lg-5 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-white bg-opacity-25 rounded-pill px-3 py-2 mb-3">
                            <i class="bi bi-shield-check me-1"></i> Layanan Poliklinik Online
                        </span>
                        <h3 class="fw-bold mb-3">Selamat Datang di KlinikQ</h3>
                        <p class="opacity-75 small mb-4">
                            Pesan jadwal dokter tanpa antre lama, pantau kuota praktik harian, dan kelola surat rujukan secara aman.
                        </p>
                    </div>
                    <div class="d-flex flex-column gap-2 small opacity-75">
                        <div><i class="bi bi-check2-circle me-2"></i>Cek slot dokter real-time</div>
                        <div><i class="bi bi-check2-circle me-2"></i>Nomor antrian otomatis</div>
                        <div><i class="bi bi-check2-circle me-2"></i>Unggah surat rujukan privat</div>
                    </div>
                </div>

                <div class="col-md-7 bg-white p-4 p-lg-5">
                    <h4 class="fw-bold mb-1">Masuk ke Akun</h4>
                    <p class="text-muted small mb-4">Silakan masukkan email dan password Anda.</p>

                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="nama@email.com" required autofocus>
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" id="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Masukkan password" required>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
                        </div>

                        <button type="submit" class="btn btn-klinik w-100 py-2 rounded-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                        </button>
                    </form>

                    <hr class="my-4">
                    <p class="text-center small text-muted mb-0">
                        Belum punya akun pasien?
                        <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color: var(--klinik-primary);">
                            Daftar di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
