@extends('layouts.app')

@section('title', 'Daftar Reservasi')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0">
            <i class="bi bi-clipboard2-pulse me-2 text-success"></i>
            {{ auth()->user()->isAdmin() ? 'Seluruh Data Reservasi' : 'Riwayat Reservasi Saya' }}
        </h4>
        <p class="text-muted small mb-0">Pantau status kunjungan, nomor antrian, dan berkas surat rujukan.</p>
    </div>
    <div class="d-flex gap-2">
        <form method="GET" action="{{ route('reservasis.index') }}" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                @foreach(['menunggu', 'dikonfirmasi', 'selesai', 'batal'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
        </form>
        @if(auth()->user()->isPasien())
            <a href="{{ route('reservasis.create') }}" class="btn btn-klinik btn-sm rounded-3 px-3">
                <i class="bi bi-plus-lg me-1"></i> Buat Reservasi
            </a>
        @endif
    </div>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Antrian</th>
                    @if(auth()->user()->isAdmin())
                        <th>Pasien</th>
                    @endif
                    <th>Poli &amp; Dokter</th>
                    <th>Jadwal</th>
                    <th>Surat Rujukan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasis as $reservasi)
                    @php
                        $badge = match($reservasi->status) {
                            'menunggu' => 'badge-soft-warning',
                            'dikonfirmasi' => 'badge-soft-info',
                            'selesai' => 'badge-soft-success',
                            'batal' => 'badge-soft-danger',
                            default => 'badge-soft-secondary',
                        };
                    @endphp
                    <tr>
                        <td class="fw-bold text-success">#{{ $reservasi->nomor_antrian ?? '-' }}</td>
                        @if(auth()->user()->isAdmin())
                            <td>
                                <div class="fw-semibold">{{ $reservasi->pasien->user->name }}</div>
                                <div class="small text-muted">{{ $reservasi->pasien->no_identitas }}</div>
                            </td>
                        @endif
                        <td>
                            <div class="fw-semibold">{{ $reservasi->jadwalDokter->dokter->nama_dokter }}</div>
                            <div class="small text-muted">{{ $reservasi->jadwalDokter->dokter->poli->nama_poli }}</div>
                        </td>
                        <td>
                            <div class="small fw-semibold">{{ $reservasi->jadwalDokter->tanggal->format('Y-m-d') }}</div>
                            <div class="small text-muted">
                                {{ substr($reservasi->jadwalDokter->jam_mulai, 0, 5) }} - {{ substr($reservasi->jadwalDokter->jam_selesai, 0, 5) }}
                            </div>
                        </td>
                        <td>
                            @if($reservasi->surat_rujukan)
                                <a href="{{ route('reservasis.surat-rujukan', $reservasi) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-3">
                                    <i class="bi bi-file-earmark-arrow-down me-1"></i> Unduh
                                </a>
                            @else
                                <span class="text-muted small">Tidak ada</span>
                            @endif
                        </td>
                        <td><span class="badge rounded-pill {{ $badge }} text-uppercase">{{ $reservasi->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('reservasis.show', $reservasi) }}" class="btn btn-sm btn-outline-primary rounded-3">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">Belum ada data reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reservasis->hasPages())
        <div class="card-footer bg-white">{{ $reservasis->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
