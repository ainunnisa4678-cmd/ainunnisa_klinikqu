@extends('layouts.app')

@section('title', 'Detail Reservasi')

@section('content')
@php
    $badge = match($reservasi->status) {
        'menunggu' => 'bg-warning text-dark',
        'dikonfirmasi' => 'bg-info text-dark',
        'selesai' => 'bg-success',
        'batal' => 'bg-danger',
        default => 'bg-secondary',
    };
@endphp

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Detail Reservasi #{{ $reservasi->nomor_antrian ?? $reservasi->id }}</h5>
                <span class="badge {{ $badge }} text-uppercase">{{ $reservasi->status }}</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Nama Pasien</dt>
                    <dd class="col-sm-8">{{ $reservasi->pasien->user->name }} ({{ $reservasi->pasien->no_identitas }})</dd>

                    <dt class="col-sm-4 text-muted">Poli</dt>
                    <dd class="col-sm-8">{{ $reservasi->jadwalDokter->dokter->poli->nama_poli }}</dd>

                    <dt class="col-sm-4 text-muted">Dokter</dt>
                    <dd class="col-sm-8">{{ $reservasi->jadwalDokter->dokter->nama_dokter }}</dd>

                    <dt class="col-sm-4 text-muted">Tanggal &amp; Jam</dt>
                    <dd class="col-sm-8">
                        {{ $reservasi->jadwalDokter->tanggal->format('Y-m-d') }} |
                        {{ substr($reservasi->jadwalDokter->jam_mulai, 0, 5) }} - {{ substr($reservasi->jadwalDokter->jam_selesai, 0, 5) }}
                    </dd>

                    <dt class="col-sm-4 text-muted">Nomor Antrian</dt>
                    <dd class="col-sm-8">{{ $reservasi->nomor_antrian ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Keluhan</dt>
                    <dd class="col-sm-8">{{ $reservasi->keluhan ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Surat Rujukan</dt>
                    <dd class="col-sm-8">
                        @if($reservasi->surat_rujukan)
                            <a href="{{ route('reservasis.surat-rujukan', $reservasi) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-file-earmark-arrow-down me-1"></i>Lihat / Unduh Surat Rujukan
                            </a>
                        @else
                            <span class="text-muted">Tidak diunggah</span>
                        @endif
                    </dd>
                </dl>

                <hr>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <a href="{{ route('reservasis.index') }}" class="btn btn-outline-secondary">Kembali ke Daftar</a>

                    <div class="d-flex flex-wrap gap-2">
                        @if(auth()->user()->isPasien() && $reservasi->status === 'menunggu')
                            <form method="POST" action="{{ route('reservasis.cancel', $reservasi) }}" onsubmit="return confirm('Batalkan reservasi ini?')">
                                @csrf
                                <button type="submit" class="btn btn-danger">Batalkan Reservasi</button>
                            </form>
                        @endif

                        @if(auth()->user()->isAdmin())
                            @if($reservasi->status === 'menunggu')
                                <form method="POST" action="{{ route('reservasis.status', $reservasi) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="dikonfirmasi">
                                    <button type="submit" class="btn btn-info">Konfirmasi</button>
                                </form>
                                <form method="POST" action="{{ route('reservasis.status', $reservasi) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="batal">
                                    <button type="submit" class="btn btn-warning">Batalkan</button>
                                </form>
                            @elseif($reservasi->status === 'dikonfirmasi')
                                <form method="POST" action="{{ route('reservasis.status', $reservasi) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="selesai">
                                    <button type="submit" class="btn btn-success">Tandai Selesai</button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('reservasis.destroy', $reservasi) }}" onsubmit="return confirm('Hapus permanen data reservasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Hapus</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
