<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $summary = [
            'total_poli' => Poli::query()->count(),
            'total_dokter' => Dokter::query()->count(),
            'total_jadwal' => JadwalDokter::query()->count(),
            'total_pasien' => Pasien::query()->count(),
            'total_reservasi' => Reservasi::query()->count(),
            'reservasi_menunggu' => Reservasi::query()->where('status', Reservasi::STATUS_MENUNGGU)->count(),
        ];

        return view('admin.dashboard', compact('summary'));
    }

    public function pasien(Request $request): View
    {
        $pasien = $request->user()->pasien;

        $summary = [
            'total_reservasi' => $pasien ? $pasien->reservasis()->count() : 0,
            'menunggu' => $pasien ? $pasien->reservasis()->where('status', Reservasi::STATUS_MENUNGGU)->count() : 0,
            'dikonfirmasi' => $pasien ? $pasien->reservasis()->where('status', Reservasi::STATUS_DIKONFIRMASI)->count() : 0,
            'selesai' => $pasien ? $pasien->reservasis()->where('status', Reservasi::STATUS_SELESAI)->count() : 0,
        ];

        return view('pasien.dashboard', compact('summary', 'pasien'));
    }
}
