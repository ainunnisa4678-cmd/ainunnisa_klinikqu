<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservasiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nomor_antrian' => $this->nomor_antrian,
            'keluhan' => $this->keluhan,
            'status' => $this->status,
            'surat_rujukan_url' => $this->surat_rujukan
                ? route('reservasis.surat-rujukan', $this->id)
                : null,
            'pasien' => [
                'id' => $this->pasien?->id,
                'nama' => $this->pasien?->user?->name,
                'email' => $this->pasien?->user?->email,
                'no_identitas' => $this->pasien?->no_identitas,
            ],
            'jadwal' => new JadwalDokterResource($this->whenLoaded('jadwalDokter')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
