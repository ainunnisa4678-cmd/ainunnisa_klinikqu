@extends('layouts.app')

@section('title', 'Detail Reservasi')

@section('content')
@php
    $badge = match($reservasi->status) {
        'menunggu' => 'badge-soft-warning',
        'dikonfirmasi' => 'badge-soft-info',
        'selesai' => 'badge-soft-success',
        'batal' => 'badge-soft-danger',
        default => 'badge-soft-secondary',
    };
    $step = match($reservasi->status) {
        'menunggu' => 1,
        'dikonfirmasi' => 2,
        'selesai' => 3,
        default => 0,
    };
@endphp

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-bold">Detail Reservasi #{{ $reservasi->nomor_antrian ?? $reservasi->id }}</h5>
                    <small class="text-muted">Dibuat pada {{ $reservasi->created_at->format('d M Y, H:i') }}</small>
                </div>
                <span class="badge rounded-pill {{ $badge }} text-uppercase px-3 py-2">{{ $reservasi->status }}</span>
            </div>
            <div class="card-body p-4">
                @if($step > 0)
                    <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded-4 bg-light">
                        <div class="small fw-semibold {{ $step >= 1 ? 'text-success' : 'text-muted' }}">
                            <i class="bi bi-1-circle-fill me-1"></i> Menunggu
                        </div>
                        <div class="flex-grow-1 mx-2 border-top border-2 {{ $step >= 2 ? 'border-success' : '' }}"></div>
                        <div class="small fw-semibold {{ $step >= 2 ? 'text-success' : 'text-muted' }}">
                            <i class="bi bi-2-circle-fill me-1"></i> Dikonfirmasi
                        </div>
                        <div class="flex-grow-1 mx-2 border-top border-2 {{ $step >= 3 ? 'border-success' : '' }}"></div>
                        <div class="small fw-semibold {{ $step >= 3 ? 'text-success' : 'text-muted' }}">
                            <i class="bi bi-3-circle-fill me-1"></i> Selesai
                        </div>
                    </div>
                @else
                    <div class="alert alert-danger rounded-4 border-0 small mb-4">
                        <i class="bi bi-x-circle me-1"></i> Reservasi ini telah dibatalkan. Slot jadwal kembali tersedia untuk pasien lain.
                    </div>
                @endif

                <dl class="row mb-0 g-2">
                    <dt class="col-sm-4 text-muted small">Nama Pasien</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $reservasi->pasien->user->name }} <span class="text-muted fw-normal">({{ $reservasi->pasien->no_identitas }})</span></dd>

                    <dt class="col-sm-4 text-muted small">Poli</dt>
                    <dd class="col-sm-8">{{ $reservasi->jadwalDokter->dokter->poli->nama_poli }}</dd>

                    <dt class="col-sm-4 text-muted small">Dokter</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $reservasi->jadwalDokter->dokter->nama_dokter }}</dd>

                    <dt class="col-sm-4 text-muted small">Tanggal &amp; Jam</dt>
                    <dd class="col-sm-8">
                        {{ $reservasi->jadwalDokter->tanggal->format('Y-m-d') }} &bull;
                        {{ substr($reservasi->jadwalDokter->jam_mulai, 0, 5) }} - {{ substr($reservasi->jadwalDokter->jam_selesai, 0, 5) }}
                    </dd>

                    <dt class="col-sm-4 text-muted small">Nomor Antrian</dt>
                    <dd class="col-sm-8 fw-bold text-success">#{{ $reservasi->nomor_antrian ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted small">Keluhan</dt>
                    <dd class="col-sm-8">{{ $reservasi->keluhan ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted small">Surat Rujukan</dt>
                    <dd class="col-sm-8">
                        @if($reservasi->surat_rujukan)
                            <a href="{{ route('reservasis.surat-rujukan', $reservasi) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-3">
                                <i class="bi bi-file-earmark-arrow-down me-1"></i>Lihat / Unduh Surat Rujukan
                            </a>
                        @else
                            <span class="text-muted">Tidak diunggah</span>
                        @endif
                    </dd>
                </dl>

                <hr class="my-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <a href="{{ route('reservasis.index') }}" class="btn btn-outline-secondary rounded-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                    </a>

                    <div class="d-flex flex-wrap gap-2">
                        @if(auth()->user()->isPasien() && $reservasi->status === 'menunggu')
                            <form method="POST" action="{{ route('reservasis.cancel', $reservasi) }}" onsubmit="return confirm('Batalkan reservasi ini?')">
                                @csrf
                                <button type="submit" class="btn btn-danger rounded-3">Batalkan Reservasi</button>
                            </form>
                        @endif

                        @if(auth()->user()->isAdmin())
                            @if($reservasi->status === 'menunggu')
                                <form method="POST" action="{{ route('reservasis.status', $reservasi) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="dikonfirmasi">
                                    <button type="submit" class="btn btn-info text-dark fw-semibold rounded-3">Konfirmasi</button>
                                </form>
                                <form method="POST" action="{{ route('reservasis.status', $reservasi) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="batal">
                                    <button type="submit" class="btn btn-warning rounded-3">Batalkan</button>
                                </form>
                            @elseif($reservasi->status === 'dikonfirmasi')
                                <form method="POST" action="{{ route('reservasis.status', $reservasi) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="selesai">
                                    <button type="submit" class="btn btn-success rounded-3">Tandai Selesai</button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('reservasis.destroy', $reservasi) }}" onsubmit="return confirm('Hapus permanen data reservasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger rounded-3">Hapus</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
