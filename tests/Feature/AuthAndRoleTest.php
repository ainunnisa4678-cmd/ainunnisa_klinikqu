<?php

namespace Tests\Feature;

use App\Models\Pasien;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_berhasil_untuk_admin_dan_pasien(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@klinikq.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@klinikq.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post('/logout');
        $this->assertGuest();

        $pasienUser = User::factory()->create([
            'email' => 'pasien@klinikq.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_PASIEN,
        ]);
        Pasien::query()->create([
            'user_id' => $pasienUser->id,
            'no_identitas' => '3201010101900099',
        ]);

        $responsePasien = $this->post('/login', [
            'email' => 'pasien@klinikq.test',
            'password' => 'password',
        ]);

        $responsePasien->assertRedirect(route('pasien.dashboard'));
        $this->assertAuthenticatedAs($pasienUser);
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        User::factory()->create([
            'email' => 'user@klinikq.test',
            'password' => Hash::make('secret123'),
            'role' => User::ROLE_PASIEN,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'user@klinikq.test',
            'password' => 'salah',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_dapat_mengakses_halaman_admin_sedangkan_pasien_ditolak_403(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $pasien = User::factory()->create(['role' => User::ROLE_PASIEN]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.polis.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pasiens.index'))->assertOk();

        $this->actingAs($pasien)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($pasien)->get(route('admin.polis.create'))->assertForbidden();
        $this->actingAs($pasien)->get(route('admin.pasiens.index'))->assertForbidden();
    }

    public function test_registrasi_pasien_otomatis_membuat_user_dan_profil_pasien(): void
    {
        $response = $this->post('/register', [
            'name' => 'Andi Pasien',
            'email' => 'andi@klinikq.test',
            'no_identitas' => '3201010202950001',
            'no_telepon' => '081234500001',
            'jenis_kelamin' => 'Laki-laki',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('pasien.dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'andi@klinikq.test',
            'role' => User::ROLE_PASIEN,
        ]);
        $this->assertDatabaseHas('pasiens', [
            'no_identitas' => '3201010202950001',
        ]);
    }
}
