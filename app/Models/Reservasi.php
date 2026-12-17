<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservasi extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DIKONFIRMASI = 'dikonfirmasi';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_BATAL = 'batal';

    public const STATUSES = [
        self::STATUS_MENUNGGU,
        self::STATUS_DIKONFIRMASI,
        self::STATUS_SELESAI,
        self::STATUS_BATAL,
    ];

    protected $fillable = [
        'pasien_id',
        'jadwal_dokter_id',
        'nomor_antrian',
        'keluhan',
        'surat_rujukan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'nomor_antrian' => 'integer',
        ];
    }

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class);
    }

    public function jadwalDokter(): BelongsTo
    {
        return $this->belongsTo(JadwalDokter::class);
    }

    public function canTransitionTo(string $newStatus): bool
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => in_array($newStatus, [self::STATUS_DIKONFIRMASI, self::STATUS_BATAL], true),
            self::STATUS_DIKONFIRMASI => $newStatus === self::STATUS_SELESAI,
            default => false,
        };
    }
}
