@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard Admin</h3>
        <p class="text-muted mb-0">Ringkasan operasional KlinikQ dan pantauan reservasi terkini.</p>
    </div>
    <div class="d-flex gap-2 mt-2 mt-md-0">
        <a href="{{ route('admin.polis.create') }}" class="btn btn-outline-secondary btn-sm">+ Tambah Poli</a>
        <a href="{{ route('admin.dokters.create') }}" class="btn btn-outline-secondary btn-sm">+ Tambah Dokter</a>
        <a href="{{ route('admin.jadwal-dokters.create') }}" class="btn btn-klinik btn-sm">+ Tambah Jadwal</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card h-100"><div class="card-body">
            <div class="text-muted small">Total Poli</div>
            <div class="fs-3 fw-bold">{{ $summary['total_poli'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card h-100"><div class="card-body">
            <div class="text-muted small">Total Dokter</div>
            <div class="fs-3 fw-bold">{{ $summary['total_dokter'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card h-100"><div class="card-body">
            <div class="text-muted small">Total Jadwal</div>
            <div class="fs-3 fw-bold">{{ $summary['total_jadwal'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card h-100"><div class="card-body">
            <div class="text-muted small">Total Pasien</div>
            <div class="fs-3 fw-bold">{{ $summary['total_pasien'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card h-100"><div class="card-body">
            <div class="text-muted small">Total Reservasi</div>
            <div class="fs-3 fw-bold">{{ $summary['total_reservasi'] }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card h-100 border-warning"><div class="card-body">
            <div class="text-muted small">Menunggu</div>
            <div class="fs-3 fw-bold text-warning">{{ $summary['reservasi_menunggu'] }}</div>
        </div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Reservasi Terbaru (via API)</h6>
                <button id="refresh-admin-api" type="button" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-clockwise"></i> Muat Ulang
                </button>
            </div>
            <div class="card-body">
                <div id="api-reservasi-loading" class="text-center py-4">
                    <div class="spinner-border spinner-border-sm text-success" role="status"></div>
                    <span class="ms-2 text-muted small">Memuat data reservasi dari API...</span>
                </div>
                <div id="api-reservasi-error" class="alert alert-danger d-none small mb-0"></div>
                <div class="table-responsive d-none" id="api-reservasi-wrapper">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Antrian</th>
                                <th>Pasien</th>
                                <th>Dokter / Poli</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="api-reservasi-body"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold">Ketersediaan Jadwal Dokter (via API)</h6>
            </div>
            <div class="card-body">
                <div id="api-jadwal-loading" class="text-center py-4">
                    <div class="spinner-border spinner-border-sm text-success" role="status"></div>
                    <span class="ms-2 text-muted small">Memuat jadwal dokter dari API...</span>
                </div>
                <div id="api-jadwal-error" class="alert alert-danger d-none small mb-0"></div>
                <div class="list-group list-group-flush d-none" id="api-jadwal-list"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const resLoading = document.getElementById('api-reservasi-loading');
    const resError = document.getElementById('api-reservasi-error');
    const resWrapper = document.getElementById('api-reservasi-wrapper');
    const resBody = document.getElementById('api-reservasi-body');

    const jadLoading = document.getElementById('api-jadwal-loading');
    const jadError = document.getElementById('api-jadwal-error');
    const jadList = document.getElementById('api-jadwal-list');

    async function loadDashboardApi() {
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
                throw new Error(payload.message || 'Gagal memuat data reservasi.');
            }

            resBody.innerHTML = '';
            const items = payload.data?.items || [];
            if (items.length === 0) {
                const tr = document.createElement('tr');
                const td = document.createElement('td');
                td.colSpan = 5;
                td.className = 'text-center text-muted py-3';
                td.textContent = 'Belum ada data reservasi.';
                tr.appendChild(td);
                resBody.appendChild(tr);
            } else {
                items.forEach((item) => {
                    const tr = document.createElement('tr');

                    const tdAntrian = document.createElement('td');
                    tdAntrian.textContent = item.nomor_antrian ? `#${item.nomor_antrian}` : '-';

                    const tdPasien = document.createElement('td');
                    tdPasien.textContent = item.pasien?.nama || '-';

                    const tdDokter = document.createElement('td');
                    const dokterName = item.jadwal?.dokter?.nama_dokter || '-';
                    const poliName = item.jadwal?.dokter?.poli?.nama_poli || '-';
                    tdDokter.textContent = `${dokterName} (${poliName})`;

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

                    tr.append(tdAntrian, tdPasien, tdDokter, tdStatus, tdLink);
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
            const response = await fetch('/api/v1/jadwal-dokters?per_page=5', {
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            const payload = await response.json();
            if (!response.ok || !payload.success) {
                throw new Error(payload.message || 'Gagal memuat jadwal dokter.');
            }

            jadList.innerHTML = '';
            const items = payload.data?.items || [];
            if (items.length === 0) {
                const div = document.createElement('div');
                div.className = 'text-center text-muted py-3';
                div.textContent = 'Belum ada jadwal dokter.';
                jadList.appendChild(div);
            } else {
                items.forEach((j) => {
                    const item = document.createElement('div');
                    item.className = 'list-group-item px-0 d-flex justify-content-between align-items-center';

                    const left = document.createElement('div');
                    const title = document.createElement('div');
                    title.className = 'fw-semibold small';
                    title.textContent = `${j.dokter?.nama_dokter || '-'} — ${j.dokter?.poli?.nama_poli || '-'}`;
                    const sub = document.createElement('div');
                    sub.className = 'text-muted small';
                    sub.textContent = `${j.tanggal} | ${j.jam_mulai} - ${j.jam_selesai}`;
                    left.append(title, sub);

                    const right = document.createElement('span');
                    right.className = j.slot_tersedia ? 'badge bg-success' : 'badge bg-danger';
                    right.textContent = j.slot_tersedia ? `Tersedia (Sisa Kuota ${j.sisa_kuota_harian})` : 'Terisi / Penuh';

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

    document.getElementById('refresh-admin-api').addEventListener('click', loadDashboardApi);
    loadDashboardApi();
});
</script>
@endpush
