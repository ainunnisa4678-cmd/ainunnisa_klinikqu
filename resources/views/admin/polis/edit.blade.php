@extends('layouts.app')

@section('title', 'Edit Poli')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white fw-bold">Edit Data Poli</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.polis.update', $poli) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="nama_poli" class="form-label">Nama Poli</label>
                        <input type="text" id="nama_poli" name="nama_poli" value="{{ old('nama_poli', $poli->nama_poli) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $poli->deskripsi) }}</textarea>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('polis.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-klinik">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
