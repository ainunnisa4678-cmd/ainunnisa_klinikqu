@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="hero-banner p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="badge bg-white bg-opacity-25 rounded-pill px-3 py-1 mb-2">Panel Administrator</span>
            <h3 class="fw-bold mb-1">Dashboard Admin KlinikQ</h3>
            <p class="mb-0 opacity-75 small">Pantau ringkasan poliklinik, kuota dokter harian, dan antrian reservasi pasien.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.polis.create') }}" class="btn btn-light btn-sm fw-semibold rounded-3 px-3">
                <i class="bi bi-plus-lg me-1"></i> Poli
            </a>
            <a href="{{ route('admin.dokters.create') }}" class="btn btn-light btn-sm fw-semibold rounded-3 px-3">
                <i class="bi bi-plus-lg me-1"></i> Dokter
            </a>
            <a href="{{ route('admin.jadwal-dokters.create') }}" class="btn btn-dark btn-sm fw-semibold rounded-3 px-3">
                <i class="bi bi-calendar-plus me-1"></i> Jadwal Dokter
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-building"></i></span>
            </div>
            <div class="fs-3 fw-bold">{{ $summary['total_poli'] }}</div>
            <div class="text-muted small">Total Poli</div>
        </div></div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="stat-icon bg-info-subtle text-info"><i class="bi bi-person-badge"></i></span>
            </div>
            <div class="fs-3 fw-bold">{{ $summary['total_dokter'] }}</div>
            <div class="text-muted small">Total Dokter</div>
        </div></div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="stat-icon bg-success-subtle text-success"><i class="bi bi-calendar-week"></i></span>
            </div>
            <div class="fs-3 fw-bold">{{ $summary['total_jadwal'] }}</div>
            <div class="text-muted small">Total Jadwal</div>
        </div></div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="stat-icon bg-secondary-subtle text-secondary"><i class="bi bi-people"></i></span>
            </div>
            <div class="fs-3 fw-bold">{{ $summary['total_pasien'] }}</div>
            <div class="text-muted small">Total Pasien</div>
        </div></div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="stat-icon bg-dark-subtle text-dark"><i class="bi bi-clipboard2-pulse"></i></span>
            </div>
            <div class="fs-3 fw-bold">{{ $summary['total_reservasi'] }}</div>
            <div class="text-muted small">Total Reservasi</div>
        </div></div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card stat-card h-100 border-warning border-opacity-50"><div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-hourglass-split"></i></span>
            </div>
            <div class="fs-3 fw-bold text-warning">{{ $summary['reservasi_menunggu'] }}</div>
            <div class="text-muted small">Menunggu</div>
        </div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0 fw-bold">Reservasi Terbaru</h6>
                    <small class="text-muted">Data sinkronisasi langsung dari REST API</small>
                </div>
                <button id="refresh-admin-api" type="button" class="btn btn-sm btn-outline-secondary rounded-3">
                    <i class="bi bi-arrow-clockwise me-1"></i> Muat Ulang
                </button>
            </div>
            <div class="card-body p-0">
                <div id="api-reservasi-loading" class="text-center py-5">
                    <div class="spinner-border spinner-border-sm text-success" role="status"></div>
                    <span class="ms-2 text-muted small">Memuat data reservasi dari API...</span>
                </div>
                <div id="api-reservasi-error" class="alert alert-danger d-none small m-3"></div>
                <div class="table-responsive d-none" id="api-reservasi-wrapper">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Antrian</th>
                                <th>Pasien</th>
                                <th>Dokter / Poli</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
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
                <h6 class="mb-0 fw-bold">Ketersediaan Jadwal Dokter</h6>
                <small class="text-muted">Status slot dan sisa kuota harian (via API)</small>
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

    const badgeClass = (status) => {
        switch (status) {
            case 'menunggu': return 'badge rounded-pill badge-soft-warning text-uppercase';
            case 'dikonfirmasi': return 'badge rounded-pill badge-soft-info text-uppercase';
            case 'selesai': return 'badge rounded-pill badge-soft-success text-uppercase';
            case 'batal': return 'badge rounded-pill badge-soft-danger text-uppercase';
            default: return 'badge rounded-pill badge-soft-secondary text-uppercase';
        }
    };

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
                td.className = 'text-center text-muted py-4';
                td.textContent = 'Belum ada data reservasi.';
                tr.appendChild(td);
                resBody.appendChild(tr);
            } else {
                items.forEach((item) => {
                    const tr = document.createElement('tr');

                    const tdAntrian = document.createElement('td');
                    tdAntrian.className = 'fw-bold text-success';
                    tdAntrian.textContent = item.nomor_antrian ? `#${item.nomor_antrian}` : '-';

                    const tdPasien = document.createElement('td');
                    tdPasien.className = 'fw-semibold';
                    tdPasien.textContent = item.pasien?.nama || '-';

                    const tdDokter = document.createElement('td');
                    const docDiv = document.createElement('div');
                    docDiv.className = 'small fw-semibold';
                    docDiv.textContent = item.jadwal?.dokter?.nama_dokter || '-';
                    const poliDiv = document.createElement('div');
                    poliDiv.className = 'small text-muted';
                    poliDiv.textContent = item.jadwal?.dokter?.poli?.nama_poli || '-';
                    tdDokter.append(docDiv, poliDiv);

                    const tdStatus = document.createElement('td');
                    const badge = document.createElement('span');
                    badge.className = badgeClass(item.status);
                    badge.textContent = item.status;
                    tdStatus.appendChild(badge);

                    const tdLink = document.createElement('td');
                    tdLink.className = 'text-end';
                    const a = document.createElement('a');
                    a.href = `/reservasis/${item.id}`;
                    a.className = 'btn btn-sm btn-outline-primary rounded-3';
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
                    item.className = 'list-group-item px-0 py-3 d-flex justify-content-between align-items-center';

                    const left = document.createElement('div');
                    const title = document.createElement('div');
                    title.className = 'fw-semibold small';
                    title.textContent = `${j.dokter?.nama_dokter || '-'} — ${j.dokter?.poli?.nama_poli || '-'}`;
                    const sub = document.createElement('div');
                    sub.className = 'text-muted small';
                    sub.textContent = `${j.tanggal} | ${j.jam_mulai} - ${j.jam_selesai}`;
                    left.append(title, sub);

                    const right = document.createElement('span');
                    right.className = j.slot_tersedia
                        ? 'badge rounded-pill badge-soft-success'
                        : 'badge rounded-pill badge-soft-danger';
                    right.textContent = j.slot_tersedia ? `Tersedia (Sisa ${j.sisa_kuota_harian})` : 'Terisi / Penuh';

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
