<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservasiRequest;
use App\Http\Resources\ReservasiResource;
use App\Models\JadwalDokter;
use App\Models\Reservasi;
use App\Services\ReservasiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservasiApiController extends Controller
{
    public function __construct(private readonly ReservasiService $reservasiService) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $perPage = min(50, max(1, $request->integer('per_page', 10)));

        $query = Reservasi::query()
            ->with(['pasien.user', 'jadwalDokter.dokter.poli'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')));

        if ($user->isPasien()) {
            $query->where('pasien_id', $user->pasien?->id ?? 0);
        } elseif ($request->filled('pasien_id')) {
            $query->where('pasien_id', $request->integer('pasien_id'));
        }

        $paginator = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Daftar reservasi berhasil diambil.',
            'data' => [
                'items' => ReservasiResource::collection($paginator->items()),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ],
        ], 200);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $reservasi = Reservasi::query()
            ->with(['pasien.user', 'jadwalDokter.dokter.poli'])
            ->find($id);

        if (! $reservasi) {
            return $this->notFoundResponse();
        }

        if (! $this->canAccess($request, $reservasi)) {
            return $this->forbiddenResponse();
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail reservasi berhasil diambil.',
            'data' => new ReservasiResource($reservasi),
        ], 200);
    }

    public function store(StoreReservasiRequest $request): JsonResponse
    {
        $pasien = $request->user()->pasien;
        if (! $pasien) {
            return $this->forbiddenResponse('Profil pasien belum tersedia.');
        }

        $reservasi = $this->reservasiService->buatReservasi(
            $pasien,
            $request->integer('jadwal_dokter_id'),
            $request->input('keluhan'),
            $request->file('surat_rujukan')
        );

        return response()->json([
            'success' => true,
            'message' => 'Reservasi berhasil dibuat.',
            'data' => new ReservasiResource($reservasi),
        ], 201);
    }

    public function bookSlot(Request $request, JadwalDokter $jadwalDokter): JsonResponse
    {
        if (! $request->user()->isPasien() || ! $request->user()->pasien) {
            return $this->forbiddenResponse('Hanya pasien yang dapat memesan slot reservasi.');
        }

        $validated = $request->validate([
            'keluhan' => ['nullable', 'string', 'max:2000'],
            'surat_rujukan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg', 'max:2048'],
        ], [
            'surat_rujukan.mimes' => 'Surat rujukan harus berformat PDF, JPG, atau JPEG.',
            'surat_rujukan.max' => 'Ukuran surat rujukan maksimal 2 MB.',
        ]);

        $reservasi = $this->reservasiService->buatReservasi(
            $request->user()->pasien,
            $jadwalDokter->id,
            $validated['keluhan'] ?? null,
            $request->file('surat_rujukan')
        );

        return response()->json([
            'success' => true,
            'message' => 'Reservasi slot jadwal berhasil dibuat.',
            'data' => new ReservasiResource($reservasi),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $reservasi = Reservasi::query()
            ->with(['pasien.user', 'jadwalDokter.dokter.poli'])
            ->find($id);

        if (! $reservasi) {
            return $this->notFoundResponse();
        }

        $user = $request->user();

        if ($user->isAdmin()) {
            $validated = $request->validate([
                'status' => ['required', Rule::in(Reservasi::STATUSES)],
            ], [
                'status.required' => 'Status wajib diisi.',
                'status.in' => 'Status reservasi tidak valid.',
            ]);

            $updated = $this->reservasiService->ubahStatus($reservasi, $validated['status']);

            return response()->json([
                'success' => true,
                'message' => 'Status reservasi berhasil diperbarui.',
                'data' => new ReservasiResource($updated),
            ], 200);
        }

        if (! $this->canAccess($request, $reservasi)) {
            return $this->forbiddenResponse();
        }

        $validated = $request->validate([
            'keluhan' => ['nullable', 'string', 'max:2000'],
            'surat_rujukan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg', 'max:2048'],
        ], [
            'surat_rujukan.mimes' => 'Surat rujukan harus berformat PDF, JPG, atau JPEG.',
            'surat_rujukan.max' => 'Ukuran surat rujukan maksimal 2 MB.',
        ]);

        $updated = $this->reservasiService->perbaruiReservasi(
            $reservasi,
            $validated['keluhan'] ?? $reservasi->keluhan,
            $request->file('surat_rujukan')
        );

        return response()->json([
            'success' => true,
            'message' => 'Data reservasi berhasil diperbarui.',
            'data' => new ReservasiResource($updated),
        ], 200);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $reservasi = Reservasi::query()->find($id);
        if (! $reservasi) {
            return $this->notFoundResponse();
        }

        $user = $request->user();
        if ($user->isAdmin()) {
            $this->reservasiService->hapusReservasi($reservasi);

            return response()->json([
                'success' => true,
                'message' => 'Reservasi berhasil dihapus.',
                'data' => null,
            ], 200);
        }

        if (! $this->canAccess($request, $reservasi)) {
            return $this->forbiddenResponse();
        }

        $cancelled = $this->reservasiService->batalkanOlehPasien($reservasi);

        return response()->json([
            'success' => true,
            'message' => 'Reservasi berhasil dibatalkan.',
            'data' => new ReservasiResource($cancelled),
        ], 200);
    }

    private function canAccess(Request $request, Reservasi $reservasi): bool
    {
        $user = $request->user();

        return $user->isAdmin() || ($user->pasien && $reservasi->pasien_id === $user->pasien->id);
    }

    private function notFoundResponse(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Data reservasi tidak ditemukan.',
            'data' => null,
        ], 404);
    }

    private function forbiddenResponse(string $message = 'Anda tidak berhak mengakses data ini.'): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
        ], 403);
    }
}
