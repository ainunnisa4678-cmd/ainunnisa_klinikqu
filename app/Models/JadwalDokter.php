<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class JadwalDokter extends Model
{
    use HasFactory;

    protected $fillable = [
        'dokter_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'kuota_pasien',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'kuota_pasien' => 'integer',
        ];
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class);
    }

    public function reservasi(): HasOne
    {
        return $this->hasOne(Reservasi::class)->where('status', '!=', Reservasi::STATUS_BATAL);
    }

    public function reservasis(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }

    /**
     * Hitung jumlah reservasi aktif dokter pada tanggal jadwal ini.
     */
    public function jumlahReservasiAktifHarian(): int
    {
        return Reservasi::query()
            ->where('status', '!=', Reservasi::STATUS_BATAL)
            ->whereHas('jadwalDokter', function ($query) {
                $query->where('dokter_id', $this->dokter_id)
                    ->whereDate('tanggal', $this->tanggal);
            })
            ->count();
    }

    public function sisaKuotaHarian(): int
    {
        return max(0, $this->kuota_pasien - $this->jumlahReservasiAktifHarian());
    }
}
