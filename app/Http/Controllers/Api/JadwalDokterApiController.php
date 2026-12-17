<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\JadwalDokterResource;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JadwalDokterApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = min(50, max(1, $request->integer('per_page', 10)));

        $query = JadwalDokter::query()
            ->with(['dokter.poli', 'reservasi'])
            ->when($request->filled('dokter_id'), fn ($q) => $q->where('dokter_id', $request->integer('dokter_id')))
            ->when($request->filled('poli_id'), function ($q) use ($request) {
                $q->whereHas('dokter', fn ($dq) => $dq->where('poli_id', $request->integer('poli_id')));
            })
            ->when($request->filled('tanggal'), fn ($q) => $q->whereDate('tanggal', $request->date('tanggal')))
            ->when($request->boolean('tersedia'), function ($q) {
                $q->whereDoesntHave('reservasi');
            })
            ->orderBy('tanggal')
            ->orderBy('jam_mulai');

        $paginator = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Daftar jadwal dokter berhasil diambil.',
            'data' => [
                'items' => JadwalDokterResource::collection($paginator->items()),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ],
        ], 200);
    }

    public function byDokter(Request $request, Dokter $dokter): JsonResponse
    {
        $jadwals = $dokter->jadwalDokters()
            ->with(['dokter.poli', 'reservasi'])
            ->when($request->filled('tanggal'), fn ($q) => $q->whereDate('tanggal', $request->date('tanggal')))
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar jadwal dokter berhasil diambil.',
            'data' => [
                'dokter' => [
                    'id' => $dokter->id,
                    'nama_dokter' => $dokter->nama_dokter,
                    'spesialisasi' => $dokter->spesialisasi,
                ],
                'jadwals' => JadwalDokterResource::collection($jadwals),
            ],
        ], 200);
    }
}
