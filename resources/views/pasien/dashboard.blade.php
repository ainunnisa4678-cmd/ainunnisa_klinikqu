@extends('layouts.app')

@section('title', 'Dashboard Pasien')

@section('content')
<div class="hero-banner p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="badge bg-white bg-opacity-25 rounded-pill px-3 py-1 mb-2">Portal Pasien KlinikQ</span>
            <h3 class="fw-bold mb-1">Halo, {{ auth()->user()->name }}</h3>
            <p class="mb-0 opacity-75 small">
                NIK: {{ $pasien?->no_identitas ?? '-' }} &bull; Kelola jadwal konsultasi dan pantau nomor antrian Anda.
            </p>
        </div>
        <a href="{{ route('reservasis.create') }}" class="btn btn-light fw-semibold rounded-3 px-4 py-2 shadow-sm">
            <i class="bi bi-calendar-plus me-1 text-success"></i> Buat Reservasi Baru
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
            <span class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-clipboard2-pulse"></i></span>
            <div>
                <div class="fs-3 fw-bold lh-1">{{ $summary['total_reservasi'] }}</div>
                <div class="text-muted small mt-1">Total Reservasi</div>
            </div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
            <span class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-hourglass-split"></i></span>
            <div>
                <div class="fs-3 fw-bold text-warning lh-1">{{ $summary['menunggu'] }}</div>
                <div class="text-muted small mt-1">Menunggu</div>
            </div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
            <span class="stat-icon bg-info-subtle text-info"><i class="bi bi-check2-square"></i></span>
            <div>
                <div class="fs-3 fw-bold text-info lh-1">{{ $summary['dikonfirmasi'] }}</div>
                <div class="text-muted small mt-1">Dikonfirmasi</div>
            </div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100"><div class="card-body d-flex align-items-center gap-3">
            <span class="stat-icon bg-success-subtle text-success"><i class="bi bi-patch-check"></i></span>
            <div>
                <div class="fs-3 fw-bold text-success lh-1">{{ $summary['selesai'] }}</div>
                <div class="text-muted small mt-1">Selesai</div>
            </div>
        </div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0 fw-bold">Riwayat Reservasi Saya</h6>
                    <small class="text-muted">Diambil langsung dari API KlinikQ</small>
                </div>
                <button id="refresh-pasien-api" type="button" class="btn btn-sm btn-outline-secondary rounded-3">
                    <i class="bi bi-arrow-clockwise me-1"></i> Muat Ulang
                </button>
            </div>
            <div class="card-body p-0">
                <div id="pasien-res-loading" class="text-center py-5">
                    <div class="spinner-border spinner-border-sm text-success" role="status"></div>
                    <span class="ms-2 text-muted small">Memuat reservasi Anda dari API...</span>
                </div>
                <div id="pasien-res-error" class="alert alert-danger d-none small m-3"></div>
                <div class="table-responsive d-none" id="pasien-res-wrapper">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Antrian</th>
                                <th>Jadwal</th>
                                <th>Dokter</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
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
                <h6 class="mb-0 fw-bold">Slot Jadwal Tersedia</h6>
                <small class="text-muted">Pilih slot dokter yang masih memiliki kuota</small>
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

    const badgeClass = (status) => {
        switch (status) {
            case 'menunggu': return 'badge rounded-pill badge-soft-warning text-uppercase';
            case 'dikonfirmasi': return 'badge rounded-pill badge-soft-info text-uppercase';
            case 'selesai': return 'badge rounded-pill badge-soft-success text-uppercase';
            case 'batal': return 'badge rounded-pill badge-soft-danger text-uppercase';
            default: return 'badge rounded-pill badge-soft-secondary text-uppercase';
        }
    };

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
                td.className = 'text-center text-muted py-4';
                td.textContent = 'Anda belum memiliki reservasi.';
                tr.appendChild(td);
                resBody.appendChild(tr);
            } else {
                items.forEach((item) => {
                    const tr = document.createElement('tr');

                    const tdAntrian = document.createElement('td');
                    tdAntrian.className = 'fw-bold text-success';
                    tdAntrian.textContent = item.nomor_antrian ? `#${item.nomor_antrian}` : '-';

                    const tdJadwal = document.createElement('td');
                    tdJadwal.className = 'small';
                    tdJadwal.textContent = `${item.jadwal?.tanggal || '-'} (${item.jadwal?.jam_mulai || '-'})`;

                    const tdDokter = document.createElement('td');
                    tdDokter.className = 'fw-semibold small';
                    tdDokter.textContent = item.jadwal?.dokter?.nama_dokter || '-';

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
                    item.className = 'list-group-item px-0 py-3 d-flex justify-content-between align-items-center';

                    const left = document.createElement('div');
                    const title = document.createElement('div');
                    title.className = 'fw-semibold small';
                    title.textContent = `${j.dokter?.nama_dokter || '-'} (${j.dokter?.poli?.nama_poli || '-'})`;
                    const sub = document.createElement('div');
                    sub.className = 'text-muted small';
                    sub.textContent = `${j.tanggal} | ${j.jam_mulai} - ${j.jam_selesai} • Sisa Kuota: ${j.sisa_kuota_harian}`;
                    left.append(title, sub);

                    const right = document.createElement('a');
                    right.href = `/reservasis/create?dokter_id=${j.dokter?.id || ''}`;
                    right.className = 'btn btn-sm btn-klinik rounded-3';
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
