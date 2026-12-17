@extends('layouts.app')

@section('title', 'Data Poli')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-building me-2 text-success"></i>Daftar Poliklinik</h4>
        <p class="text-muted small mb-0">Layanan poliklinik yang tersedia di KlinikQ.</p>
    </div>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.polis.create') }}" class="btn btn-klinik btn-sm rounded-3 px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Poli
        </a>
    @endif
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Poli</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Dokter</th>
                    @if(auth()->user()->isAdmin())
                        <th class="text-end">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($polis as $poli)
                    <tr>
                        <td class="text-muted">{{ $polis->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $poli->nama_poli }}</td>
                        <td class="text-muted small">{{ $poli->deskripsi ?? '-' }}</td>
                        <td><span class="badge rounded-pill badge-soft-info">{{ $poli->dokters_count }} Dokter</span></td>
                        @if(auth()->user()->isAdmin())
                            <td class="text-end">
                                <a href="{{ route('admin.polis.edit', $poli) }}" class="btn btn-sm btn-outline-primary rounded-3">Edit</a>
                                <form method="POST" action="{{ route('admin.polis.destroy', $poli) }}" class="d-inline" onsubmit="return confirm('Hapus poli ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-5">Belum ada data poli.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($polis->hasPages())
        <div class="card-footer bg-white">{{ $polis->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
