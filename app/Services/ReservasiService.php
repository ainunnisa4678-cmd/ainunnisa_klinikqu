<?php

namespace App\Services;

use App\Models\JadwalDokter;
use App\Models\Pasien;
use App\Models\Reservasi;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class ReservasiService
{
    public const DISK = 'local';

    /**
     * Membuat reservasi baru dengan penguncian transaksi untuk mencegah
     * pemesanan slot ganda dan pelampauan kuota harian dokter.
     */
    public function buatReservasi(
        Pasien $pasien,
        int $jadwalDokterId,
        ?string $keluhan = null,
        ?UploadedFile $suratRujukan = null
    ): Reservasi {
        $storedPath = null;

        try {
            return DB::transaction(function () use ($pasien, $jadwalDokterId, $keluhan, $suratRujukan, &$storedPath) {
                $jadwal = JadwalDokter::query()->lockForUpdate()->findOrFail($jadwalDokterId);

                // Kunci semua slot dokter pada tanggal yang sama untuk menjaga konsistensi kuota harian.
                $slotIdsHarian = JadwalDokter::query()
                    ->where('dokter_id', $jadwal->dokter_id)
                    ->whereDate('tanggal', $jadwal->tanggal)
                    ->lockForUpdate()
                    ->pluck('id');

                $slotTerisi = Reservasi::query()
                    ->where('jadwal_dokter_id', $jadwal->id)
                    ->where('status', '!=', Reservasi::STATUS_BATAL)
                    ->exists();

                if ($slotTerisi) {
                    throw ValidationException::withMessages([
                        'jadwal_dokter_id' => 'Slot jadwal dokter ini sudah dipesan oleh pasien lain.',
                    ]);
                }

                $jumlahAktifHarian = Reservasi::query()
                    ->whereIn('jadwal_dokter_id', $slotIdsHarian)
                    ->where('status', '!=', Reservasi::STATUS_BATAL)
                    ->count();

                if ($jumlahAktifHarian >= $jadwal->kuota_pasien) {
                    throw ValidationException::withMessages([
                        'jadwal_dokter_id' => 'Kuota pasien harian untuk dokter pada tanggal tersebut sudah penuh.',
                    ]);
                }

                $antrianTerakhir = (int) Reservasi::query()
                    ->whereIn('jadwal_dokter_id', $slotIdsHarian)
                    ->max('nomor_antrian');

                if ($suratRujukan !== null) {
                    $storedPath = $suratRujukan->store('surat-rujukan', self::DISK);
                }

                return Reservasi::query()->create([
                    'pasien_id' => $pasien->id,
                    'jadwal_dokter_id' => $jadwal->id,
                    'nomor_antrian' => $antrianTerakhir + 1,
                    'keluhan' => $keluhan,
                    'surat_rujukan' => $storedPath,
                    'status' => Reservasi::STATUS_MENUNGGU,
                ])->load(['pasien.user', 'jadwalDokter.dokter.poli']);
            });
        } catch (Throwable $e) {
            if ($storedPath !== null && Storage::disk(self::DISK)->exists($storedPath)) {
                Storage::disk(self::DISK)->delete($storedPath);
            }

            throw $e;
        }
    }

    public function ubahStatus(Reservasi $reservasi, string $statusBaru): Reservasi
    {
        if (! $reservasi->canTransitionTo($statusBaru)) {
            throw ValidationException::withMessages([
                'status' => "Perubahan status dari '{$reservasi->status}' ke '{$statusBaru}' tidak diperbolehkan.",
            ]);
        }

        $reservasi->update(['status' => $statusBaru]);

        return $reservasi->fresh(['pasien.user', 'jadwalDokter.dokter.poli']);
    }

    public function batalkanOlehPasien(Reservasi $reservasi): Reservasi
    {
        if ($reservasi->status !== Reservasi::STATUS_MENUNGGU) {
            throw ValidationException::withMessages([
                'status' => 'Hanya reservasi dengan status menunggu yang dapat dibatalkan.',
            ]);
        }

        $reservasi->update(['status' => Reservasi::STATUS_BATAL]);

        return $reservasi->fresh(['pasien.user', 'jadwalDokter.dokter.poli']);
    }

    public function perbaruiReservasi(
        Reservasi $reservasi,
        ?string $keluhan,
        ?UploadedFile $suratRujukan = null
    ): Reservasi {
        $oldPath = $reservasi->surat_rujukan;
        $newPath = $oldPath;

        if ($suratRujukan !== null) {
            $newPath = $suratRujukan->store('surat-rujukan', self::DISK);
        }

        $reservasi->update([
            'keluhan' => $keluhan,
            'surat_rujukan' => $newPath,
        ]);

        if ($suratRujukan !== null && $oldPath && $oldPath !== $newPath) {
            Storage::disk(self::DISK)->delete($oldPath);
        }

        return $reservasi->fresh(['pasien.user', 'jadwalDokter.dokter.poli']);
    }

    public function hapusReservasi(Reservasi $reservasi): void
    {
        $path = $reservasi->surat_rujukan;
        $reservasi->delete();

        if ($path && Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}
