@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-people me-2 text-success"></i>Daftar Pasien</h4>
        <p class="text-muted small mb-0">Kelola profil dan data identitas pasien terdaftar.</p>
    </div>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>NIK</th>
                    <th>No. Telepon</th>
                    <th>Reservasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pasiens as $pasien)
                    <tr>
                        <td class="text-muted">{{ $pasiens->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $pasien->user->name }}</td>
                        <td class="small">{{ $pasien->user->email }}</td>
                        <td class="small">{{ $pasien->no_identitas }}</td>
                        <td class="small text-muted">{{ $pasien->no_telepon ?? '-' }}</td>
                        <td><span class="badge rounded-pill badge-soft-secondary">{{ $pasien->reservasis_count }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.pasiens.edit', $pasien) }}" class="btn btn-sm btn-outline-primary rounded-3">Edit</a>
                            <form method="POST" action="{{ route('admin.pasiens.destroy', $pasien) }}" class="d-inline" onsubmit="return confirm('Hapus akun pasien ini beserta seluruh reservasinya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">Belum ada data pasien.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pasiens->hasPages())
        <div class="card-footer bg-white">{{ $pasiens->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
