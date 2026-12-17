@extends('layouts.app')

@section('title', 'Jadwal Dokter')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="fw-bold mb-0">Jadwal Praktik Dokter</h4>
    <div class="d-flex flex-wrap gap-2">
        <form method="GET" action="{{ route('jadwal-dokters.index') }}" class="d-flex gap-2">
            <select name="dokter_id" class="form-select form-select-sm">
                <option value="">Semua Dokter</option>
                @foreach($dokters as $dokter)
                    <option value="{{ $dokter->id }}" @selected(request('dokter_id') == $dokter->id)>{{ $dokter->nama_dokter }}</option>
                @endforeach
            </select>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control form-control-sm">
            <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
        </form>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.jadwal-dokters.create') }}" class="btn btn-klinik btn-sm">+ Tambah Jadwal</a>
        @endif
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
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
                    @endphp
                    <tr>
                        <td>{{ $jadwals->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="fw-semibold">{{ $jadwal->dokter->nama_dokter }}</div>
                            <div class="small text-muted">{{ $jadwal->dokter->poli->nama_poli }}</div>
                        </td>
                        <td>{{ $jadwal->tanggal->format('Y-m-d') }}</td>
                        <td>{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</td>
                        <td>{{ $sisaKuota }} / {{ $jadwal->kuota_pasien }}</td>
                        <td>
                            @if($slotTerisi)
                                <span class="badge bg-danger">Sudah Dipesan</span>
                            @elseif($sisaKuota <= 0)
                                <span class="badge bg-warning text-dark">Kuota Penuh</span>
                            @else
                                <span class="badge bg-success">Tersedia</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.jadwal-dokters.edit', $jadwal) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.jadwal-dokters.destroy', $jadwal) }}" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @elseif(!$slotTerisi && $sisaKuota > 0)
                                <a href="{{ route('reservasis.create', ['dokter_id' => $jadwal->dokter_id]) }}" class="btn btn-sm btn-klinik">Pesan</a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada jadwal dokter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($jadwals->hasPages())
        <div class="card-footer bg-white">{{ $jadwals->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
