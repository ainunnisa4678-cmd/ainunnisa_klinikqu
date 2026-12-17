<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReservasiWebTest extends TestCase
{
    use RefreshDatabase;

    private function createPasien(string $nik, string $email): array
    {
        $user = User::factory()->create([
            'email' => $email,
            'role' => User::ROLE_PASIEN,
        ]);
        $pasien = Pasien::query()->create([
            'user_id' => $user->id,
            'no_identitas' => $nik,
        ]);

        return [$user, $pasien];
    }

    private function createJadwal(int $kuota = 2, string $jamMulai = '08:00:00', string $jamSelesai = '08:30:00', ?Dokter $dokter = null): JadwalDokter
    {
        if (! $dokter) {
            $poli = Poli::query()->create(['nama_poli' => 'Poli Umum']);
            $dokter = Dokter::query()->create([
                'poli_id' => $poli->id,
                'nama_dokter' => 'dr. Andi Wijaya',
                'spesialisasi' => 'Dokter Umum',
            ]);
        }

        return JadwalDokter::query()->create([
            'dokter_id' => $dokter->id,
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'kuota_pasien' => $kuota,
        ]);
    }

    public function test_pasien_hanya_dapat_melihat_reservasi_miliknya_sendiri(): void
    {
        [$user1, $pasien1] = $this->createPasien('3201000000000001', 'p1@klinikq.test');
        [$user2, $pasien2] = $this->createPasien('3201000000000002', 'p2@klinikq.test');

        $jadwal1 = $this->createJadwal(3, '08:00:00', '08:30:00');
        $jadwal2 = $this->createJadwal(3, '09:00:00', '09:30:00', $jadwal1->dokter);

        $res1 = Reservasi::query()->create([
            'pasien_id' => $pasien1->id,
            'jadwal_dokter_id' => $jadwal1->id,
            'nomor_antrian' => 1,
            'keluhan' => 'Keluhan Pasien Satu',
            'status' => Reservasi::STATUS_MENUNGGU,
        ]);

        $res2 = Reservasi::query()->create([
            'pasien_id' => $pasien2->id,
            'jadwal_dokter_id' => $jadwal2->id,
            'nomor_antrian' => 2,
            'keluhan' => 'Keluhan Pasien Dua',
            'status' => Reservasi::STATUS_MENUNGGU,
        ]);

        $indexResp = $this->actingAs($user1)->get(route('reservasis.index'));
        $indexResp->assertOk();
        $indexResp->assertSee('#1');
        $indexResp->assertDontSee('#2');

        $this->actingAs($user1)->get(route('reservasis.show', $res1))->assertOk();
        $this->actingAs($user1)->get(route('reservasis.show', $res2))->assertForbidden();
        $this->actingAs($user1)->post(route('reservasis.cancel', $res2))->assertForbidden();
    }

    public function test_reservasi_berhasil_dibuat_beserta_surat_rujukan_di_disk_privat(): void
    {
        Storage::fake('local');

        [$user, $pasien] = $this->createPasien('3201000000000003', 'p3@klinikq.test');
        [$otherUser] = $this->createPasien('3201000000000004', 'p4@klinikq.test');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $jadwal = $this->createJadwal(3);
        $file = UploadedFile::fake()->create('rujukan.pdf', 512, 'application/pdf');

        $response = $this->actingAs($user)->post(route('reservasis.store'), [
            'jadwal_dokter_id' => $jadwal->id,
            'keluhan' => 'Demam tinggi',
            'surat_rujukan' => $file,
        ]);

        $reservasi = Reservasi::query()->firstOrFail();
        $response->assertRedirect(route('reservasis.show', $reservasi));
        $this->assertEquals(Reservasi::STATUS_MENUNGGU, $reservasi->status);
        $this->assertEquals(1, $reservasi->nomor_antrian);
        $this->assertNotNull($reservasi->surat_rujukan);
        Storage::disk('local')->assertExists($reservasi->surat_rujukan);

        // Pemilik dan admin boleh mengakses surat rujukan, pasien lain ditolak 403
        $this->actingAs($user)->get(route('reservasis.surat-rujukan', $reservasi))->assertOk();
        $this->actingAs($admin)->get(route('reservasis.surat-rujukan', $reservasi))->assertOk();
        $this->actingAs($otherUser)->get(route('reservasis.surat-rujukan', $reservasi))->assertForbidden();
    }

    public function test_sistem_menolak_reservasi_ganda_dan_kuota_penuh_serta_bebaskan_saat_batal(): void
    {
        [$user1] = $this->createPasien('3201000000000005', 'p5@klinikq.test');
        [$user2] = $this->createPasien('3201000000000006', 'p6@klinikq.test');
        [$user3] = $this->createPasien('3201000000000007', 'p7@klinikq.test');

        $jadwal1 = $this->createJadwal(1, '08:00:00', '08:30:00');
        $jadwal2 = $this->createJadwal(1, '09:00:00', '09:30:00', $jadwal1->dokter);

        // Pasien 1 memesan slot 1 -> berhasil
        $this->actingAs($user1)->post(route('reservasis.store'), [
            'jadwal_dokter_id' => $jadwal1->id,
            'keluhan' => 'Kontrol pertama',
        ])->assertRedirect();

        // Pasien 2 mencoba memesan slot 1 yang sama -> ditolak (slot ganda)
        $this->actingAs($user2)->from(route('reservasis.create'))->post(route('reservasis.store'), [
            'jadwal_dokter_id' => $jadwal1->id,
            'keluhan' => 'Coba slot sama',
        ])->assertSessionHasErrors('jadwal_dokter_id');

        // Pasien 2 mencoba memesan slot 2 pada dokter dan tanggal yang sama, kuota harian = 1 -> ditolak (kuota penuh)
        $this->actingAs($user2)->from(route('reservasis.create'))->post(route('reservasis.store'), [
            'jadwal_dokter_id' => $jadwal2->id,
            'keluhan' => 'Coba saat kuota penuh',
        ])->assertSessionHasErrors('jadwal_dokter_id');

        // Pasien 1 membatalkan reservasinya -> slot & kuota kembali tersedia
        $reservasi1 = Reservasi::query()->firstOrFail();
        $this->actingAs($user1)->post(route('reservasis.cancel', $reservasi1))->assertRedirect();
        $this->assertEquals(Reservasi::STATUS_BATAL, $reservasi1->fresh()->status);

        // Pasien 3 kini dapat memesan slot 1 tersebut
        $this->actingAs($user3)->post(route('reservasis.store'), [
            'jadwal_dokter_id' => $jadwal1->id,
            'keluhan' => 'Mengisi slot setelah batal',
        ])->assertRedirect();

        $this->assertEquals(2, Reservasi::query()->count());
        $this->assertEquals(1, Reservasi::query()->where('status', '!=', Reservasi::STATUS_BATAL)->count());
    }

    public function test_validasi_surat_rujukan_menolak_format_dan_ukuran_tidak_sesuai(): void
    {
        Storage::fake('local');

        [$user] = $this->createPasien('3201000000000008', 'p8@klinikq.test');
        $jadwal = $this->createJadwal(3);

        // Format tidak diizinkan (.txt)
        $badFormat = UploadedFile::fake()->create('rujukan.txt', 100, 'text/plain');
        $this->actingAs($user)->from(route('reservasis.create'))->post(route('reservasis.store'), [
            'jadwal_dokter_id' => $jadwal->id,
            'surat_rujukan' => $badFormat,
        ])->assertSessionHasErrors('surat_rujukan');

        // Ukuran melebihi 2 MB (3072 KB)
        $tooLarge = UploadedFile::fake()->create('rujukan-besar.pdf', 3072, 'application/pdf');
        $this->actingAs($user)->from(route('reservasis.create'))->post(route('reservasis.store'), [
            'jadwal_dokter_id' => $jadwal->id,
            'surat_rujukan' => $tooLarge,
        ])->assertSessionHasErrors('surat_rujukan');

        $this->assertDatabaseCount('reservasis', 0);
    }
}
