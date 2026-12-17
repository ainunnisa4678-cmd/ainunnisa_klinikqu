<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservasiRequest;
use App\Http\Requests\UpdateReservasiStatusRequest;
use App\Models\JadwalDokter;
use App\Models\Poli;
use App\Models\Reservasi;
use App\Services\ReservasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReservasiController extends Controller
{
    public function __construct(private readonly ReservasiService $reservasiService) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Reservasi::query()
            ->with(['pasien.user', 'jadwalDokter.dokter.poli'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')));

        if ($user->isPasien()) {
            $pasienId = $user->pasien?->id ?? 0;
            $query->where('pasien_id', $pasienId);
        }

        $reservasis = $query->latest()->paginate(10)->withQueryString();

        return view('reservasis.index', compact('reservasis'));
    }

    public function create(Request $request): View
    {
        $polis = Poli::query()->with('dokters')->orderBy('nama_poli')->get();

        $jadwals = JadwalDokter::query()
            ->with(['dokter.poli', 'reservasi'])
            ->when($request->filled('poli_id'), function ($q) use ($request) {
                $q->whereHas('dokter', fn ($dq) => $dq->where('poli_id', $request->integer('poli_id')));
            })
            ->when($request->filled('dokter_id'), fn ($q) => $q->where('dokter_id', $request->integer('dokter_id')))
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        return view('reservasis.create', compact('polis', 'jadwals'));
    }

    public function store(StoreReservasiRequest $request): RedirectResponse
    {
        $pasien = $request->user()->pasien;
        if (! $pasien) {
            abort(403, 'Profil pasien belum tersedia.');
        }

        $reservasi = $this->reservasiService->buatReservasi(
            $pasien,
            $request->integer('jadwal_dokter_id'),
            $request->input('keluhan'),
            $request->file('surat_rujukan')
        );

        return redirect()->route('reservasis.show', $reservasi)
            ->with('success', 'Reservasi berhasil dibuat dengan status menunggu.');
    }

    public function show(Request $request, Reservasi $reservasi): View
    {
        $this->authorizeView($request, $reservasi);

        $reservasi->load(['pasien.user', 'jadwalDokter.dokter.poli']);

        return view('reservasis.show', compact('reservasi'));
    }

    public function updateStatus(UpdateReservasiStatusRequest $request, Reservasi $reservasi): RedirectResponse
    {
        $this->reservasiService->ubahStatus($reservasi, $request->string('status')->toString());

        return redirect()->route('reservasis.show', $reservasi)
            ->with('success', 'Status reservasi berhasil diperbarui.');
    }

    public function cancel(Request $request, Reservasi $reservasi): RedirectResponse
    {
        $pasien = $request->user()->pasien;
        if (! $pasien || $reservasi->pasien_id !== $pasien->id) {
            abort(403, 'Anda tidak berhak membatalkan reservasi ini.');
        }

        $this->reservasiService->batalkanOlehPasien($reservasi);

        return redirect()->route('reservasis.show', $reservasi)
            ->with('success', 'Reservasi berhasil dibatalkan.');
    }

    public function downloadSuratRujukan(Request $request, Reservasi $reservasi): StreamedResponse
    {
        $this->authorizeView($request, $reservasi);

        if (! $reservasi->surat_rujukan || ! Storage::disk(ReservasiService::DISK)->exists($reservasi->surat_rujukan)) {
            abort(404, 'Berkas surat rujukan tidak ditemukan.');
        }

        return Storage::disk(ReservasiService::DISK)->response($reservasi->surat_rujukan);
    }

    public function destroy(Reservasi $reservasi): RedirectResponse
    {
        $this->reservasiService->hapusReservasi($reservasi);

        return redirect()->route('reservasis.index')
            ->with('success', 'Reservasi berhasil dihapus.');
    }

    private function authorizeView(Request $request, Reservasi $reservasi): void
    {
        $user = $request->user();
        if ($user->isAdmin()) {
            return;
        }

        if (! $user->pasien || $reservasi->pasien_id !== $user->pasien->id) {
            abort(403, 'Anda tidak berhak mengakses reservasi ini.');
        }
    }
}
