@extends('layouts.app')

@section('title', 'Buat Reservasi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white d-flex align-items-center gap-3">
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-calendar-plus"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold">Formulir Reservasi Poliklinik</h5>
                    <div class="small text-muted">Pilih poli, dokter, dan slot jadwal yang masih tersedia.</div>
                </div>
            </div>
            <div class="card-body p-4">
                <form method="GET" action="{{ route('reservasis.create') }}" class="row g-2 mb-4 pb-4 border-bottom">
                    <div class="col-md-5">
                        <label for="filter_poli" class="form-label small fw-semibold text-muted mb-1">Filter Poli</label>
                        <select id="filter_poli" name="poli_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Poli</option>
                            @foreach($polis as $poli)
                                <option value="{{ $poli->id }}" @selected(request('poli_id') == $poli->id)>{{ $poli->nama_poli }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label for="filter_dokter" class="form-label small fw-semibold text-muted mb-1">Filter Dokter</label>
                        <select id="filter_dokter" name="dokter_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Dokter</option>
                            @foreach($polis->flatMap->dokters as $dokter)
                                <option value="{{ $dokter->id }}" @selected(request('dokter_id') == $dokter->id)>{{ $dokter->nama_dokter }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <a href="{{ route('reservasis.create') }}" class="btn btn-sm btn-outline-secondary w-100 rounded-3">Reset</a>
                    </div>
                </form>

                <form method="POST" action="{{ route('reservasis.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="jadwal_dokter_id" class="form-label fw-semibold small">Pilih Jadwal Dokter</label>
                        <select id="jadwal_dokter_id" name="jadwal_dokter_id" class="form-select" required>
                            <option value="">-- Pilih Slot Jadwal Tersedia --</option>
                            @foreach($jadwals as $jadwal)
                                @php
                                    $sisa = $jadwal->sisaKuotaHarian();
                                    $terisi = $jadwal->reservasi !== null;
                                    $penuh = $terisi || $sisa <= 0;
                                @endphp
                                <option value="{{ $jadwal->id }}"
                                        @selected(old('jadwal_dokter_id') == $jadwal->id)
                                        @disabled($penuh)>
                                    {{ $jadwal->dokter->poli->nama_poli }} | {{ $jadwal->dokter->nama_dokter }} |
                                    {{ $jadwal->tanggal->format('Y-m-d') }} ({{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }})
                                    — {{ $terisi ? 'Sudah Dipesan' : ($sisa <= 0 ? 'Kuota Penuh' : "Sisa Kuota: {$sisa}") }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="keluhan" class="form-label fw-semibold small">Keluhan</label>
                        <textarea id="keluhan" name="keluhan" rows="3" class="form-control" placeholder="Tuliskan keluhan kesehatan Anda...">{{ old('keluhan') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="surat_rujukan" class="form-label fw-semibold small">Surat Rujukan (Opsional, PDF/JPG maks. 2 MB)</label>
                        <input type="file" id="surat_rujukan" name="surat_rujukan" accept=".pdf,.jpg,.jpeg" class="form-control">
                        <div class="form-text"><i class="bi bi-shield-lock me-1"></i>Berkas disimpan di disk privat dan hanya dapat diakses oleh Anda dan Admin.</div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('reservasis.index') }}" class="btn btn-outline-secondary rounded-3">Kembali</a>
                        <button type="submit" class="btn btn-klinik px-4 rounded-3">
                            <i class="bi bi-send me-1"></i> Kirim Reservasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
