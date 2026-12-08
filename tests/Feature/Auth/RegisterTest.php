<?php

namespace Tests\Feature\Auth;

use App\Models\Guru;
use App\Models\Pengguna;
use App\Models\Siswa;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_can_be_rendered(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Buat Akun')
            ->assertSee('Daftar sebagai')
            ->assertSee('Pilih peran')
            ->assertSee('value="guru"', false)
            ->assertSee('value="siswa"', false)
            ->assertDontSee('value="admin"', false);
    }

    public function test_guru_registration_menghasilkan_role_dan_login_manual(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $this->post(route('register'), [
            'nama' => 'Guru Baru',
            'email' => 'guru@example.com',
            'role' => 'guru',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('login'));

        $pengguna = Pengguna::where('email', 'guru@example.com')->firstOrFail();

        $this->assertSame('Guru Baru', $pengguna->nama);
        $this->assertNull($pengguna->permintaan_role);
        $this->assertTrue($pengguna->hasRole('guru'));
        $this->assertTrue(Hash::check('rahasia123', $pengguna->password));
        $this->assertDatabaseHas('guru', [
            'pengguna_id' => $pengguna->id,
            'nama_guru' => 'Guru Baru',
        ]);
        $this->assertGuest();

        $this->post(route('login'), [
            'email' => 'guru@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($pengguna);
        $this->get(route('dashboard'))->assertOk();
    }

    public function test_siswa_registration_menghasilkan_role_dan_profil_aktif(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $this->post(route('register'), [
            'nama' => 'Siswa Baru',
            'email' => 'siswa@example.com',
            'role' => 'siswa',
            'nis' => '1234567890',
            'rombel' => 'XII IPA 1',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('login'));

        $pengguna = Pengguna::where('email', 'siswa@example.com')->firstOrFail();

        $this->assertNull($pengguna->permintaan_role);
        $this->assertTrue($pengguna->hasRole('siswa'));
        $this->assertDatabaseHas('siswa', [
            'pengguna_id' => $pengguna->id,
            'rombel' => 'XII IPA 1',
            'nis' => '1234567890',
            'nama_siswa' => 'Siswa Baru',
            'status' => 'aktif',
        ]);
        $this->assertGuest();

        $this->post(route('login'), [
            'email' => 'siswa@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($pengguna);
        $this->get(route('dashboard'))->assertOk();
    }

    public function test_nis_dan_rombel_wajib_untuk_siswa(): void
    {
        $this->post(route('register'), [
            'nama' => 'Siswa Baru',
            'email' => 'siswa@example.com',
            'role' => 'siswa',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors(['nis', 'rombel']);
    }

    public function test_nis_tidak_boleh_duplikat(): void
    {
        Siswa::factory()->create(['nis' => '1234567890']);

        $this->post(route('register'), [
            'nama' => 'Siswa Baru',
            'email' => 'siswa@example.com',
            'role' => 'siswa',
            'nis' => '1234567890',
            'rombel' => 'XII IPA 1',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('nis');
    }

    public function test_role_harus_guru_atau_siswa(): void
    {
        $this->post(route('register'), [
            'nama' => 'Admin Baru',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseCount('pengguna', 0);
        $this->assertGuest();
    }

    public function test_email_must_be_unique(): void
    {
        Pengguna::factory()->create(['email' => 'sudah@example.com']);

        $this->post(route('register'), [
            'nama' => 'Duplikat',
            'email' => 'sudah@example.com',
            'role' => 'guru',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('email');
    }

    public function test_password_confirmation_must_match(): void
    {
        $this->from(route('register'))
            ->followingRedirects()
            ->post(route('register'), [
                'nama' => 'Guru Baru',
                'email' => 'guru@example.com',
                'role' => 'guru',
                'password' => 'rahasia123',
                'password_confirmation' => 'berbeda123',
            ])
            ->assertOk()
            ->assertSee('Konfirmasi kata sandi tidak cocok.');

        $this->assertDatabaseCount('pengguna', 0);
        $this->assertGuest();
    }

    public function test_pendaftaran_guru_dan_siswa_tidak_dapat_mengakses_master_data(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $this->post(route('register'), [
            'nama' => 'Guru Baru',
            'email' => 'guru@example.com',
            'role' => 'guru',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('login'));

        $this->post(route('login'), [
            'email' => 'guru@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('admin.master.index', 'pengguna'))->assertForbidden();

        $this->post(route('logout'));

        $this->post(route('register'), [
            'nama' => 'Siswa Baru',
            'email' => 'siswa@example.com',
            'role' => 'siswa',
            'nis' => '1234567890',
            'rombel' => 'XII IPA 1',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('login'));

        $this->post(route('login'), [
            'email' => 'siswa@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('admin.master.index', 'pengguna'))->assertForbidden();
    }

    public function test_akun_lama_tetap_dapat_login_tanpa_perubahan_data(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $lama = Pengguna::factory()->create([
            'nama' => 'Guru Lama',
            'email' => 'lama@example.com',
            'permintaan_role' => 'guru',
            'password' => Hash::make('rahasia123'),
        ]);
        $lama->assignRole('guru');

        $this->post(route('login'), [
            'email' => 'lama@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($lama);

        $lama->refresh();

        $this->assertSame('Guru Lama', $lama->nama);
        $this->assertSame('guru', $lama->permintaan_role);
        $this->assertTrue($lama->hasRole('guru'));
    }

    public function test_registrasi_baru_tidak_mengubah_data_pengguna_lama(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $lama = Pengguna::factory()->create([
            'nama' => 'Akun Lama',
            'email' => 'lama@example.com',
            'permintaan_role' => 'siswa',
        ]);
        $lama->assignRole('siswa');

        $this->post(route('register'), [
            'nama' => 'Guru Baru',
            'email' => 'guru@example.com',
            'role' => 'guru',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('login'));

        $lama->refresh();

        $this->assertSame('Akun Lama', $lama->nama);
        $this->assertSame('siswa', $lama->permintaan_role);
        $this->assertTrue($lama->hasRole('siswa'));
        $this->assertDatabaseHas('pengguna', ['email' => 'guru@example.com', 'permintaan_role' => null]);
    }

    public function test_tidak_ada_role_wali_kelas(): void
    {
        $this->seed(RolePermissionSeeder::class);

        foreach (['admin', 'guru', 'siswa'] as $role) {
            $this->assertDatabaseHas('roles', ['name' => $role]);
        }

        $this->assertDatabaseMissing('roles', ['name' => 'wali_kelas']);
    }

    public function test_kegagalan_pembuatan_profil_mengrollback_pengguna_dan_role(): void
    {
        $this->seed(RolePermissionSeeder::class);

        Guru::creating(function (): void {
            throw new RuntimeException('Gagal membuat profil guru.');
        });

        $this->post(route('register'), [
            'nama' => 'Guru Gagal',
            'email' => 'gagal@example.com',
            'role' => 'guru',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertStatus(500);

        $this->assertDatabaseCount('pengguna', 0);
        $this->assertDatabaseCount('guru', 0);
        $this->assertDatabaseCount('model_has_roles', 0);
        $this->assertGuest();
    }

    public function test_role_yang_tidak_tersedia_mengrollback_pengguna_dan_profil(): void
    {
        $this->seed(RolePermissionSeeder::class);

        Role::where('name', 'guru')->delete();

        $this->post(route('register'), [
            'nama' => 'Guru Gagal',
            'email' => 'gagal@example.com',
            'role' => 'guru',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertStatus(500);

        $this->assertDatabaseCount('pengguna', 0);
        $this->assertDatabaseCount('guru', 0);
        $this->assertDatabaseCount('model_has_roles', 0);
        $this->assertGuest();
    }

    public function test_authenticated_user_cannot_register(): void
    {
        $this->actingAs(Pengguna::factory()->create())
            ->get(route('register'))
            ->assertRedirect(route('dashboard'));
    }
}
