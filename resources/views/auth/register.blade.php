@extends('layouts.app')

@section('title', 'Registrasi Pasien')

@section('content')
<div class="row justify-content-center my-2 my-md-4">
    <div class="col-lg-10">
        <div class="card overflow-hidden border-0 shadow-lg">
            <div class="row g-0">
                <div class="col-md-4 auth-panel p-4 p-lg-5 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-white bg-opacity-25 rounded-pill px-3 py-2 mb-3">
                            <i class="bi bi-person-vcard me-1"></i> Pendaftaran Pasien
                        </span>
                        <h3 class="fw-bold mb-3">Buat Akun Pasien Baru</h3>
                        <p class="opacity-75 small">
                            Satu akun untuk melihat jadwal seluruh poliklinik, memesan slot konsultasi, dan memantau status antrian Anda.
                        </p>
                    </div>
                    <div class="p-3 rounded-4 bg-white bg-opacity-10 small">
                        <div class="fw-semibold mb-1"><i class="bi bi-lock me-1"></i> Privasi Terjaga</div>
                        <div class="opacity-75">Data identitas dan berkas rujukan Anda hanya dapat diakses oleh Anda dan admin klinik.</div>
                    </div>
                </div>

                <div class="col-md-8 bg-white p-4 p-lg-5">
                    <h4 class="fw-bold mb-1">Formulir Registrasi Pasien</h4>
                    <p class="text-muted small mb-4">Isi data diri dengan benar sesuai kartu identitas Anda.</p>

                    <form method="POST" action="{{ route('register.post') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold small">Nama Lengkap</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold small">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="no_identitas" class="form-label fw-semibold small">Nomor Identitas (NIK/KTP)</label>
                                <input type="text" id="no_identitas" name="no_identitas" value="{{ old('no_identitas') }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="no_telepon" class="form-label fw-semibold small">Nomor Telepon</label>
                                <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon') }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal_lahir" class="form-label fw-semibold small">Tanggal Lahir</label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="jenis_kelamin" class="form-label fw-semibold small">Jenis Kelamin</label>
                                <select id="jenis_kelamin" name="jenis_kelamin" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki" @selected(old('jenis_kelamin') === 'Laki-laki')>Laki-laki</option>
                                    <option value="Perempuan" @selected(old('jenis_kelamin') === 'Perempuan')>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="alamat" class="form-label fw-semibold small">Alamat</label>
                                <textarea id="alamat" name="alamat" rows="2" class="form-control">{{ old('alamat') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold small">Password</label>
                                <input type="password" id="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-klinik w-100 py-2 rounded-3 mt-4">
                            <i class="bi bi-person-check me-1"></i> Daftar Sekarang
                        </button>
                    </form>

                    <hr class="my-4">
                    <p class="text-center small text-muted mb-0">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: var(--klinik-primary);">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
