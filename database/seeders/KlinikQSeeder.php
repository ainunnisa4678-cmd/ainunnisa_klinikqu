<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\Reservasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KlinikQSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@klinikq.test'],
            [
                'name' => 'Admin KlinikQ',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        $pasienUser1 = User::query()->updateOrCreate(
            ['email' => 'budi@klinikq.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => User::ROLE_PASIEN,
                'email_verified_at' => now(),
            ]
        );

        $pasienUser2 = User::query()->updateOrCreate(
            ['email' => 'siti@klinikq.test'],
            [
                'name' => 'Siti Aminah',
                'password' => Hash::make('password'),
                'role' => User::ROLE_PASIEN,
                'email_verified_at' => now(),
            ]
        );

        $pasien1 = Pasien::query()->updateOrCreate(
            ['user_id' => $pasienUser1->id],
            [
                'no_identitas' => '3201010101900001',
                'tanggal_lahir' => '1990-01-01',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'Jl. Merdeka No. 12, Jakarta',
                'no_telepon' => '081234567890',
            ]
        );

        $pasien2 = Pasien::query()->updateOrCreate(
            ['user_id' => $pasienUser2->id],
            [
                'no_identitas' => '3201015505920002',
                'tanggal_lahir' => '1992-05-15',
                'jenis_kelamin' => 'Perempuan',
                'alamat' => 'Jl. Sudirman No. 45, Bandung',
                'no_telepon' => '081298765432',
            ]
        );

        $poliUmum = Poli::query()->firstOrCreate(
            ['nama_poli' => 'Poli Umum'],
            ['deskripsi' => 'Pelayanan pemeriksaan kesehatan umum dan konsultasi medis dasar.']
        );
        $poliGigi = Poli::query()->firstOrCreate(
            ['nama_poli' => 'Poli Gigi'],
            ['deskripsi' => 'Pelayanan kesehatan gigi, mulut, dan perawatan periodontal.']
        );
        $poliAnak = Poli::query()->firstOrCreate(
            ['nama_poli' => 'Poli Anak'],
            ['deskripsi' => 'Pelayanan kesehatan bayi, anak-anak, dan imunisasi.']
        );
        $poliDalam = Poli::query()->firstOrCreate(
            ['nama_poli' => 'Poli Penyakit Dalam'],
            ['deskripsi' => 'Pelayanan konsultasi dan penanganan penyakit dalam dewasa.']
        );

        $dokter1 = Dokter::query()->firstOrCreate(
            ['nama_dokter' => 'dr. Andi Wijaya'],
            [
                'poli_id' => $poliUmum->id,
                'spesialisasi' => 'Dokter Umum',
                'no_telepon' => '081111222333',
            ]
        );
        $dokter2 = Dokter::query()->firstOrCreate(
            ['nama_dokter' => 'drg. Rina Kusuma'],
            [
                'poli_id' => $poliGigi->id,
                'spesialisasi' => 'Dokter Gigi',
                'no_telepon' => '081111222444',
            ]
        );
        $dokter3 = Dokter::query()->firstOrCreate(
            ['nama_dokter' => 'dr. Hendra Pratama, Sp.A'],
            [
                'poli_id' => $poliAnak->id,
                'spesialisasi' => 'Spesialis Anak',
                'no_telepon' => '081111222555',
            ]
        );
        $dokter4 = Dokter::query()->firstOrCreate(
            ['nama_dokter' => 'dr. Maya Sari, Sp.PD'],
            [
                'poli_id' => $poliDalam->id,
                'spesialisasi' => 'Spesialis Penyakit Dalam',
                'no_telepon' => '081111222666',
            ]
        );

        $besok = Carbon::today()->addDay()->toDateString();
        $lusa = Carbon::today()->addDays(2)->toDateString();

        $slots = [
            ['dokter_id' => $dokter1->id, 'tanggal' => $besok, 'jam_mulai' => '08:00:00', 'jam_selesai' => '08:30:00', 'kuota_pasien' => 3],
            ['dokter_id' => $dokter1->id, 'tanggal' => $besok, 'jam_mulai' => '08:30:00', 'jam_selesai' => '09:00:00', 'kuota_pasien' => 3],
            ['dokter_id' => $dokter1->id, 'tanggal' => $besok, 'jam_mulai' => '09:00:00', 'jam_selesai' => '09:30:00', 'kuota_pasien' => 3],
            ['dokter_id' => $dokter2->id, 'tanggal' => $besok, 'jam_mulai' => '10:00:00', 'jam_selesai' => '10:30:00', 'kuota_pasien' => 2],
            ['dokter_id' => $dokter2->id, 'tanggal' => $besok, 'jam_mulai' => '10:30:00', 'jam_selesai' => '11:00:00', 'kuota_pasien' => 2],
            ['dokter_id' => $dokter3->id, 'tanggal' => $lusa, 'jam_mulai' => '09:00:00', 'jam_selesai' => '09:45:00', 'kuota_pasien' => 4],
            ['dokter_id' => $dokter4->id, 'tanggal' => $lusa, 'jam_mulai' => '13:00:00', 'jam_selesai' => '13:45:00', 'kuota_pasien' => 3],
        ];

        $jadwalModels = [];
        foreach ($slots as $slot) {
            $jadwalModels[] = JadwalDokter::query()->firstOrCreate(
                [
                    'dokter_id' => $slot['dokter_id'],
                    'tanggal' => $slot['tanggal'],
                    'jam_mulai' => $slot['jam_mulai'],
                ],
                [
                    'jam_selesai' => $slot['jam_selesai'],
                    'kuota_pasien' => $slot['kuota_pasien'],
                ]
            );
        }

        if (Reservasi::query()->count() === 0 && count($jadwalModels) >= 4) {
            Reservasi::query()->create([
                'pasien_id' => $pasien1->id,
                'jadwal_dokter_id' => $jadwalModels[0]->id,
                'nomor_antrian' => 1,
                'keluhan' => 'Demam dan batuk sejak dua hari lalu.',
                'status' => Reservasi::STATUS_DIKONFIRMASI,
            ]);

            Reservasi::query()->create([
                'pasien_id' => $pasien2->id,
                'jadwal_dokter_id' => $jadwalModels[3]->id,
                'nomor_antrian' => 1,
                'keluhan' => 'Sakit gigi geraham kanan bawah.',
                'status' => Reservasi::STATUS_MENUNGGU,
            ]);
        }
    }
}
