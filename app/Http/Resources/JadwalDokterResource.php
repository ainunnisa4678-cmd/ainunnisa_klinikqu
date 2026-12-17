<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JadwalDokterResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $slotTerisi = $this->reservasi !== null;
        $sisaKuota = $this->sisaKuotaHarian();

        return [
            'id' => $this->id,
            'tanggal' => $this->tanggal?->format('Y-m-d'),
            'jam_mulai' => substr((string) $this->jam_mulai, 0, 5),
            'jam_selesai' => substr((string) $this->jam_selesai, 0, 5),
            'kuota_pasien' => $this->kuota_pasien,
            'sisa_kuota_harian' => $sisaKuota,
            'slot_tersedia' => ! $slotTerisi && $sisaKuota > 0,
            'dokter' => [
                'id' => $this->dokter?->id,
                'nama_dokter' => $this->dokter?->nama_dokter,
                'spesialisasi' => $this->dokter?->spesialisasi,
                'poli' => [
                    'id' => $this->dokter?->poli?->id,
                    'nama_poli' => $this->dokter?->poli?->nama_poli,
                ],
            ],
        ];
    }
}
