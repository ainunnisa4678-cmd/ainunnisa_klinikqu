@extends('layouts.app')

@section('title', 'Data Poli')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Daftar Poliklinik</h4>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.polis.create') }}" class="btn btn-klinik btn-sm">+ Tambah Poli</a>
    @endif
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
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
                        <td>{{ $polis->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $poli->nama_poli }}</td>
                        <td>{{ $poli->deskripsi ?? '-' }}</td>
                        <td><span class="badge bg-info text-dark">{{ $poli->dokters_count }} Dokter</span></td>
                        @if(auth()->user()->isAdmin())
                            <td class="text-end">
                                <a href="{{ route('admin.polis.edit', $poli) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.polis.destroy', $poli) }}" class="d-inline" onsubmit="return confirm('Hapus poli ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data poli.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($polis->hasPages())
        <div class="card-footer bg-white">{{ $polis->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
