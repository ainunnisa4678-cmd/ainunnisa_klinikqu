@extends('layouts.app')

@section('title', 'Edit Dokter')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white fw-bold">Edit Data Dokter</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.dokters.update', $dokter) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="poli_id" class="form-label">Poli</label>
                        <select id="poli_id" name="poli_id" class="form-select" required>
                            @foreach($polis as $poli)
                                <option value="{{ $poli->id }}" @selected(old('poli_id', $dokter->poli_id) == $poli->id)>{{ $poli->nama_poli }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="nama_dokter" class="form-label">Nama Dokter</label>
                        <input type="text" id="nama_dokter" name="nama_dokter" value="{{ old('nama_dokter', $dokter->nama_dokter) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="spesialisasi" class="form-label">Spesialisasi</label>
                        <input type="text" id="spesialisasi" name="spesialisasi" value="{{ old('spesialisasi', $dokter->spesialisasi) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="no_telepon" class="form-label">No. Telepon</label>
                        <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $dokter->no_telepon) }}" class="form-control">
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('dokters.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-klinik">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
