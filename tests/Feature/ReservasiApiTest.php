<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ReservasiApiTest extends TestCase
{
    use RefreshDatabase;

    private function seedDokterDanJadwal(): array
    {
        $poli = Poli::query()->create(['nama_poli' => 'Poli Umum']);
        $dokter = Dokter::query()->create([
            'poli_id' => $poli->id,
            'nama_dokter' => 'dr. Maya',
            'spesialisasi' => 'Dokter Umum',
        ]);
        $jadwal1 = JadwalDokter::query()->create([
            'dokter_id' => $dokter->id,
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '08:30:00',
            'kuota_pasien' => 2,
        ]);
        $jadwal2 = JadwalDokter::query()->create([
            'dokter_id' => $dokter->id,
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '08:30:00',
            'jam_selesai' => '09:00:00',
            'kuota_pasien' => 2,
        ]);

        return [$dokter, $jadwal1, $jadwal2];
    }

    public function test_endpoint_api_mengembalikan_401_jika_belum_terautentikasi(): void
    {
        $this->getJson('/api/v1/reservasis')
            ->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Autentikasi diperlukan.',
            ]);
    }

    public function test_alur_lengkap_api_reservasi_dan_kode_status_tepat(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin-api@klinikq.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        $userPasien1 = User::factory()->create([
            'email' => 'pasien1-api@klinikq.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_PASIEN,
        ]);
        $pasien1 = Pasien::query()->create([
            'user_id' => $userPasien1->id,
            'no_identitas' => '3201111111110001',
        ]);

        $userPasien2 = User::factory()->create([
            'email' => 'pasien2-api@klinikq.test',
            'role' => User::ROLE_PASIEN,
        ]);
        Pasien::query()->create([
            'user_id' => $userPasien2->id,
            'no_identitas' => '3201111111110002',
        ]);

        [$dokter, $jadwal1, $jadwal2] = $this->seedDokterDanJadwal();

        // Login API Sanctum
        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'pasien1-api@klinikq.test',
            'password' => 'password',
        ]);
        $loginResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['token', 'token_type', 'user']]);

        Sanctum::actingAs($userPasien1);

        // Daftar jadwal dokter & jadwal milik dokter
        $this->getJson('/api/v1/jadwal-dokters')
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->getJson("/api/v1/dokters/{$dokter->id}/jadwal")
            ->assertStatus(200)
            ->assertJsonPath('data.dokter.id', $dokter->id);

        // Buat reservasi via POST /api/v1/reservasis -> 201
        $createResp = $this->postJson('/api/v1/reservasis', [
            'jadwal_dokter_id' => $jadwal1->id,
            'keluhan' => 'Demam ringan',
        ]);
        $createResp->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', Reservasi::STATUS_MENUNGGU);

        $reservasiId = $createResp->json('data.id');

        // Pesan slot yang sama via POST /api/v1/jadwal-dokters/{id}/reservasi -> 422
        $this->postJson("/api/v1/jadwal-dokters/{$jadwal1->id}/reservasi", [
            'keluhan' => 'Coba pesan ganda',
        ])->assertStatus(422)
            ->assertJsonPath('success', false);

        // Pesan slot lain yang tersedia -> 201
        $this->postJson("/api/v1/jadwal-dokters/{$jadwal2->id}/reservasi", [
            'keluhan' => 'Slot kedua',
        ])->assertStatus(201)
            ->assertJsonPath('data.nomor_antrian', 2);

        // Detail & daftar reservasi -> 200
        $this->getJson('/api/v1/reservasis')
            ->assertStatus(200)
            ->assertJsonPath('data.meta.total', 2);

        $this->getJson("/api/v1/reservasis/{$reservasiId}")
            ->assertStatus(200)
            ->assertJsonPath('data.id', $reservasiId);

        // Data tidak ditemukan -> 404
        $this->getJson('/api/v1/reservasis/999999')
            ->assertStatus(404)
            ->assertJsonPath('success', false);

        // Pasien lain dilarang melihat reservasi milik pasien 1 -> 403
        Sanctum::actingAs($userPasien2);
        $this->getJson("/api/v1/reservasis/{$reservasiId}")
            ->assertStatus(403)
            ->assertJsonPath('success', false);

        // Admin mengubah status reservasi -> 200
        Sanctum::actingAs($admin);
        $this->patchJson("/api/v1/reservasis/{$reservasiId}", [
            'status' => Reservasi::STATUS_DIKONFIRMASI,
        ])->assertStatus(200)
            ->assertJsonPath('data.status', Reservasi::STATUS_DIKONFIRMASI);

        // Pasien membatalkan reservasi yang masih menunggu (slot kedua) -> 200
        $reservasi2Id = Reservasi::query()->where('jadwal_dokter_id', $jadwal2->id)->value('id');
        Sanctum::actingAs($userPasien1);
        $this->deleteJson("/api/v1/reservasis/{$reservasi2Id}")
            ->assertStatus(200)
            ->assertJsonPath('data.status', Reservasi::STATUS_BATAL);
    }
}
