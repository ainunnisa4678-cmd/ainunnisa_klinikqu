@extends('layouts.app')

@section('title', 'Data Dokter')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-person-badge me-2 text-success"></i>Daftar Dokter</h4>
        <p class="text-muted small mb-0">Tenaga medis dan spesialisasi masing-masing poliklinik.</p>
    </div>
    <div class="d-flex gap-2">
        <form method="GET" action="{{ route('dokters.index') }}" class="d-flex gap-2">
            <select name="poli_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Poli</option>
                @foreach($polis as $poli)
                    <option value="{{ $poli->id }}" @selected(request('poli_id') == $poli->id)>{{ $poli->nama_poli }}</option>
                @endforeach
            </select>
        </form>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dokters.create') }}" class="btn btn-klinik btn-sm rounded-3 px-3">
                <i class="bi bi-plus-lg me-1"></i> Tambah Dokter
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
                    <th>Nama Dokter</th>
                    <th>Poli</th>
                    <th>Spesialisasi</th>
                    <th>No. Telepon</th>
                    @if(auth()->user()->isAdmin())
                        <th class="text-end">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($dokters as $dokter)
                    <tr>
                        <td class="text-muted">{{ $dokters->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $dokter->nama_dokter }}</td>
                        <td><span class="badge rounded-pill badge-soft-info">{{ $dokter->poli->nama_poli }}</span></td>
                        <td class="small">{{ $dokter->spesialisasi }}</td>
                        <td class="small text-muted">{{ $dokter->no_telepon ?? '-' }}</td>
                        @if(auth()->user()->isAdmin())
                            <td class="text-end">
                                <a href="{{ route('admin.dokters.edit', $dokter) }}" class="btn btn-sm btn-outline-primary rounded-3">Edit</a>
                                <form method="POST" action="{{ route('admin.dokters.destroy', $dokter) }}" class="d-inline" onsubmit="return confirm('Hapus dokter ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">Belum ada data dokter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($dokters->hasPages())
        <div class="card-footer bg-white">{{ $dokters->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
