@extends('layouts.app')

@section('title', 'Dashboard Pasien')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard Pasien</h3>
        <p class="text-muted mb-0">Selamat datang, {{ auth()->user()->name }} (NIK: {{ $pasien?->no_identitas ?? '-' }}).</p>
    </div>
    <a href="{{ route('reservasis.create') }}" class="btn btn-klinik mt-2 mt-md-0">
        <i class="bi bi-calendar-plus me-1"></i> Buat Reservasi Baru
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card h-100"><div class="card-body">
            <div class="text-muted small">Total Reservasi</div>
            <div class="fs-3 fw-bold">{{ $summary['total_reservasi'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100 border-warning"><div class="card-body">
            <div class="text-muted small">Menunggu</div>
            <div class="fs-3 fw-bold text-warning">{{ $summary['menunggu'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100 border-info"><div class="card-body">
            <div class="text-muted small">Dikonfirmasi</div>
            <div class="fs-3 fw-bold text-info">{{ $summary['dikonfirmasi'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100 border-success"><div class="card-body">
            <div class="text-muted small">Selesai</div>
            <div class="fs-3 fw-bold text-success">{{ $summary['selesai'] }}</div>
        </div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Riwayat Reservasi Saya (via API)</h6>
                <button id="refresh-pasien-api" type="button" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-clockwise"></i> Muat Ulang
                </button>
            </div>
            <div class="card-body">
                <div id="pasien-res-loading" class="text-center py-4">
                    <div class="spinner-border spinner-border-sm text-success" role="status"></div>
                    <span class="ms-2 text-muted small">Memuat reservasi Anda dari API...</span>
                </div>
                <div id="pasien-res-error" class="alert alert-danger d-none small mb-0"></div>
                <div class="table-responsive d-none" id="pasien-res-wrapper">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Antrian</th>
                                <th>Jadwal</th>
                                <th>Dokter</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="pasien-res-body"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold">Slot Jadwal Tersedia (via API)</h6>
            </div>
            <div class="card-body">
                <div id="pasien-jad-loading" class="text-center py-4">
                    <div class="spinner-border spinner-border-sm text-success" role="status"></div>
                    <span class="ms-2 text-muted small">Memuat jadwal dokter dari API...</span>
                </div>
                <div id="pasien-jad-error" class="alert alert-danger d-none small mb-0"></div>
                <div class="list-group list-group-flush d-none" id="pasien-jad-list"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const resLoading = document.getElementById('pasien-res-loading');
    const resError = document.getElementById('pasien-res-error');
    const resWrapper = document.getElementById('pasien-res-wrapper');
    const resBody = document.getElementById('pasien-res-body');

    const jadLoading = document.getElementById('pasien-jad-loading');
    const jadError = document.getElementById('pasien-jad-error');
    const jadList = document.getElementById('pasien-jad-list');

    async function loadPasienApi() {
        resLoading.classList.remove('d-none');
        resError.classList.add('d-none');
        resWrapper.classList.add('d-none');

        jadLoading.classList.remove('d-none');
        jadError.classList.add('d-none');
        jadList.classList.add('d-none');

        try {
            const response = await fetch('/api/v1/reservasis?per_page=5', {
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            const payload = await response.json();
            if (!response.ok || !payload.success) {
                throw new Error(payload.message || 'Gagal memuat reservasi.');
            }

            resBody.innerHTML = '';
            const items = payload.data?.items || [];
            if (items.length === 0) {
                const tr = document.createElement('tr');
                const td = document.createElement('td');
                td.colSpan = 5;
                td.className = 'text-center text-muted py-3';
                td.textContent = 'Anda belum memiliki reservasi.';
                tr.appendChild(td);
                resBody.appendChild(tr);
            } else {
                items.forEach((item) => {
                    const tr = document.createElement('tr');

                    const tdAntrian = document.createElement('td');
                    tdAntrian.textContent = item.nomor_antrian ? `#${item.nomor_antrian}` : '-';

                    const tdJadwal = document.createElement('td');
                    tdJadwal.textContent = `${item.jadwal?.tanggal || '-'} (${item.jadwal?.jam_mulai || '-'})`;

                    const tdDokter = document.createElement('td');
                    tdDokter.textContent = item.jadwal?.dokter?.nama_dokter || '-';

                    const tdStatus = document.createElement('td');
                    const badge = document.createElement('span');
                    badge.className = 'badge bg-secondary text-uppercase';
                    badge.textContent = item.status;
                    tdStatus.appendChild(badge);

                    const tdLink = document.createElement('td');
                    const a = document.createElement('a');
                    a.href = `/reservasis/${item.id}`;
                    a.className = 'btn btn-sm btn-outline-primary';
                    a.textContent = 'Detail';
                    tdLink.appendChild(a);

                    tr.append(tdAntrian, tdJadwal, tdDokter, tdStatus, tdLink);
                    resBody.appendChild(tr);
                });
            }
            resWrapper.classList.remove('d-none');
        } catch (err) {
            resError.textContent = err.message;
            resError.classList.remove('d-none');
        } finally {
            resLoading.classList.add('d-none');
        }

        try {
            const response = await fetch('/api/v1/jadwal-dokters?tersedia=1&per_page=5', {
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            const payload = await response.json();
            if (!response.ok || !payload.success) {
                throw new Error(payload.message || 'Gagal memuat jadwal.');
            }

            jadList.innerHTML = '';
            const items = payload.data?.items || [];
            if (items.length === 0) {
                const div = document.createElement('div');
                div.className = 'text-center text-muted py-3';
                div.textContent = 'Belum ada slot tersedia saat ini.';
                jadList.appendChild(div);
            } else {
                items.forEach((j) => {
                    const item = document.createElement('div');
                    item.className = 'list-group-item px-0 d-flex justify-content-between align-items-center';

                    const left = document.createElement('div');
                    const title = document.createElement('div');
                    title.className = 'fw-semibold small';
                    title.textContent = `${j.dokter?.nama_dokter || '-'} (${j.dokter?.poli?.nama_poli || '-'})`;
                    const sub = document.createElement('div');
                    sub.className = 'text-muted small';
                    sub.textContent = `${j.tanggal} | ${j.jam_mulai} - ${j.jam_selesai} (Sisa Kuota: ${j.sisa_kuota_harian})`;
                    left.append(title, sub);

                    const right = document.createElement('a');
                    right.href = `/reservasis/create?dokter_id=${j.dokter?.id || ''}`;
                    right.className = 'btn btn-sm btn-klinik';
                    right.textContent = 'Pesan';

                    item.append(left, right);
                    jadList.appendChild(item);
                });
            }
            jadList.classList.remove('d-none');
        } catch (err) {
            jadError.textContent = err.message;
            jadError.classList.remove('d-none');
        } finally {
            jadLoading.classList.add('d-none');
        }
    }

    document.getElementById('refresh-pasien-api').addEventListener('click', loadPasienApi);
    loadPasienApi();
});
</script>
@endpush
