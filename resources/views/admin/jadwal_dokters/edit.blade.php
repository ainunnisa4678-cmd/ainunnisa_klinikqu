@extends('layouts.app')

@section('title', 'Edit Jadwal Dokter')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white fw-bold">Edit Jadwal Dokter</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.jadwal-dokters.update', $jadwalDokter) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="dokter_id" class="form-label">Dokter</label>
                        <select id="dokter_id" name="dokter_id" class="form-select" required>
                            @foreach($dokters as $dokter)
                                <option value="{{ $dokter->id }}" @selected(old('dokter_id', $jadwalDokter->dokter_id) == $dokter->id)>
                                    {{ $dokter->nama_dokter }} ({{ $dokter->poli->nama_poli }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal Praktik</label>
                        <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $jadwalDokter->tanggal->format('Y-m-d')) }}" class="form-control" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="jam_mulai" class="form-label">Jam Mulai</label>
                            <input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai', substr($jadwalDokter->jam_mulai, 0, 5)) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="jam_selesai" class="form-label">Jam Selesai</label>
                            <input type="time" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', substr($jadwalDokter->jam_selesai, 0, 5)) }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="kuota_pasien" class="form-label">Kuota Pasien Harian</label>
                        <input type="number" id="kuota_pasien" name="kuota_pasien" value="{{ old('kuota_pasien', $jadwalDokter->kuota_pasien) }}" min="1" class="form-control" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('jadwal-dokters.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-klinik">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
