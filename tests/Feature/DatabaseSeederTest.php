<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Pengguna;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_hanya_membuat_satu_admin_tanpa_profil_guru(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = Pengguna::where('email', 'rm@gmail.com')->firstOrFail();

        $this->assertSame(1, Pengguna::count());
        $this->assertSame('Kariim Faidlurrahman', $admin->nama);
        $this->assertTrue($admin->hasRole('admin'));
        $this->assertSame(0, Guru::count());
        $this->assertDatabaseHas('roles', ['name' => 'admin']);
        $this->assertDatabaseHas('roles', ['name' => 'guru']);
        $this->assertDatabaseHas('roles', ['name' => 'siswa']);
    }

    public function test_seeder_dapat_dijalankan_ulang_tanpa_duplikat(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, Pengguna::where('email', 'rm@gmail.com')->count());
        $this->assertSame(0, Guru::count());
    }
}
