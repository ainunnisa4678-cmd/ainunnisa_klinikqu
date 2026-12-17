@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white d-flex align-items-center gap-3">
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-person-gear"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold">Profil Pengguna</h5>
                    <div class="small text-muted">Perbarui informasi akun dan keamanan Anda.</div>
                </div>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold small">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold small">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                        </div>

                        @if($user->isPasien())
                            <div class="col-md-6">
                                <label for="no_identitas" class="form-label fw-semibold small">Nomor Identitas (NIK)</label>
                                <input type="text" id="no_identitas" name="no_identitas"
                                       value="{{ old('no_identitas', $user->pasien?->no_identitas) }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="no_telepon" class="form-label fw-semibold small">Nomor Telepon</label>
                                <input type="text" id="no_telepon" name="no_telepon"
                                       value="{{ old('no_telepon', $user->pasien?->no_telepon) }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal_lahir" class="form-label fw-semibold small">Tanggal Lahir</label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                                       value="{{ old('tanggal_lahir', optional($user->pasien?->tanggal_lahir)->format('Y-m-d')) }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="jenis_kelamin" class="form-label fw-semibold small">Jenis Kelamin</label>
                                <select id="jenis_kelamin" name="jenis_kelamin" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki" @selected(old('jenis_kelamin', $user->pasien?->jenis_kelamin) === 'Laki-laki')>Laki-laki</option>
                                    <option value="Perempuan" @selected(old('jenis_kelamin', $user->pasien?->jenis_kelamin) === 'Perempuan')>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="alamat" class="form-label fw-semibold small">Alamat</label>
                                <textarea id="alamat" name="alamat" rows="2" class="form-control">{{ old('alamat', $user->pasien?->alamat) }}</textarea>
                            </div>
                        @endif

                        <div class="col-12 mt-4 pt-3 border-top">
                            <h6 class="fw-bold mb-1">Ubah Password (Opsional)</h6>
                            <p class="text-muted small mb-0">Kosongkan kedua kolom di bawah jika tidak ingin mengganti password.</p>
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold small">Password Baru</label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end">
                        <button type="submit" class="btn btn-klinik px-4">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
