@extends('layouts.app')

@section('title', 'Jadwal Dokter')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-calendar-week me-2 text-success"></i>Jadwal Praktik Dokter</h4>
        <p class="text-muted small mb-0">Cek ketersediaan slot praktik dan sisa kuota harian dokter.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <form method="GET" action="{{ route('jadwal-dokters.index') }}" class="d-flex gap-2">
            <select name="dokter_id" class="form-select form-select-sm">
                <option value="">Semua Dokter</option>
                @foreach($dokters as $dokter)
                    <option value="{{ $dokter->id }}" @selected(request('dokter_id') == $dokter->id)>{{ $dokter->nama_dokter }}</option>
                @endforeach
            </select>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control form-control-sm">
            <button type="submit" class="btn btn-sm btn-outline-secondary rounded-3">Filter</button>
        </form>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.jadwal-dokters.create') }}" class="btn btn-klinik btn-sm rounded-3 px-3">
                <i class="bi bi-plus-lg me-1"></i> Tambah Jadwal
            </a>
        @endif
    </div>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Dokter &amp; Poli</th>
                    <th>Tanggal</th>
                    <th>Jam Praktik</th>
                    <th>Kuota Harian</th>
                    <th>Status Slot</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwals as $jadwal)
                    @php
                        $sisaKuota = $jadwal->sisaKuotaHarian();
                        $slotTerisi = $jadwal->reservasi !== null;
                        $persen = $jadwal->kuota_pasien > 0 ? min(100, round((($jadwal->kuota_pasien - $sisaKuota) / $jadwal->kuota_pasien) * 100)) : 100;
                    @endphp
                    <tr>
                        <td class="text-muted">{{ $jadwals->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="fw-semibold">{{ $jadwal->dokter->nama_dokter }}</div>
                            <div class="small text-muted">{{ $jadwal->dokter->poli->nama_poli }}</div>
                        </td>
                        <td class="small fw-semibold">{{ $jadwal->tanggal->format('Y-m-d') }}</td>
                        <td class="small">{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</td>
                        <td style="min-width: 140px;">
                            <div class="d-flex justify-content-between small mb-1">
                                <span>Sisa {{ $sisaKuota }}</span>
                                <span class="text-muted">dari {{ $jadwal->kuota_pasien }}</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar {{ $sisaKuota <= 0 ? 'bg-danger' : 'bg-success' }}" style="width: {{ $persen }}%"></div>
                            </div>
                        </td>
                        <td>
                            @if($slotTerisi)
                                <span class="badge rounded-pill badge-soft-danger">Sudah Dipesan</span>
                            @elseif($sisaKuota <= 0)
                                <span class="badge rounded-pill badge-soft-warning">Kuota Penuh</span>
                            @else
                                <span class="badge rounded-pill badge-soft-success">Tersedia</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.jadwal-dokters.edit', $jadwal) }}" class="btn btn-sm btn-outline-primary rounded-3">Edit</a>
                                <form method="POST" action="{{ route('admin.jadwal-dokters.destroy', $jadwal) }}" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Hapus</button>
                                </form>
                            @elseif(!$slotTerisi && $sisaKuota > 0)
                                <a href="{{ route('reservasis.create', ['dokter_id' => $jadwal->dokter_id]) }}" class="btn btn-sm btn-klinik rounded-3">Pesan</a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">Belum ada jadwal dokter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($jadwals->hasPages())
        <div class="card-footer bg-white">{{ $jadwals->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
