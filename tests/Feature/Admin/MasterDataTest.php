<?php

namespace Tests\Feature\Admin;

use App\Models\Kelas;
use App\Models\Pelanggaran;
use App\Models\Pengguna;
use App\Models\PerkembanganSikap;
use App\Models\Siswa;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    private function admin(): Pengguna
    {
        $pengguna = Pengguna::factory()->create();
        $pengguna->assignRole('admin');

        return $pengguna;
    }

    public function test_admin_dapat_membuka_setiap_halaman_master(): void
    {
        foreach (['pengguna', 'siswa', 'guru', 'kelas', 'tata_tertib', 'jenis_pelanggaran'] as $jenis) {
            $this->actingAs($this->admin())
                ->get(route('admin.master.index', $jenis))
                ->assertOk();
        }
    }

    public function test_form_master_dapat_dirender(): void
    {
        $admin = $this->admin();
        $kelas = Kelas::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.master.create', 'pengguna'))
            ->assertOk()
            ->assertSee('Role');

        $this->actingAs($admin)
            ->get(route('admin.master.create', 'siswa'))
            ->assertOk()
            ->assertSee('NIS')
            ->assertSee('Rombel');

        $this->actingAs($admin)
            ->get(route('admin.master.edit', ['kelas', $kelas->id]))
            ->assertOk();
    }

    public function test_pengguna_tanpa_role_tidak_dapat_mengakses_master(): void
    {
        $this->actingAs(Pengguna::factory()->create())
            ->get(route('admin.master.index', 'kelas'))
            ->assertForbidden();
    }

    public function test_guru_tidak_dapat_mengakses_master(): void
    {
        $guru = Pengguna::factory()->create();
        $guru->assignRole('guru');

        $this->actingAs($guru)
            ->get(route('admin.master.index', 'kelas'))
            ->assertForbidden();
    }

    public function test_admin_dapat_membuat_kelas(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.master.store', 'kelas'), [
                'nama_kelas' => 'XI PPLG 1',
                'tingkat' => 'XI',
                'jurusan' => 'PPLG',
            ])
            ->assertRedirect(route('admin.master.index', 'kelas'));

        $this->assertDatabaseHas('kelas', ['nama_kelas' => 'XI PPLG 1']);
    }

    public function test_admin_dapat_mengubah_kelas(): void
    {
        $kelas = Kelas::factory()->create(['nama_kelas' => 'X PPLG 1']);

        $this->actingAs($this->admin())
            ->put(route('admin.master.update', ['kelas', $kelas->id]), [
                'nama_kelas' => 'X PPLG 2',
            ])
            ->assertRedirect(route('admin.master.index', 'kelas'));

        $this->assertSame('X PPLG 2', $kelas->fresh()->nama_kelas);
    }

    public function test_admin_dapat_menghapus_kelas(): void
    {
        $kelas = Kelas::factory()->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.master.destroy', ['kelas', $kelas->id]))
            ->assertRedirect(route('admin.master.index', 'kelas'));

        $this->assertDatabaseMissing('kelas', ['id' => $kelas->id]);
    }

    public function test_siswa_wajib_memiliki_kelas_yang_valid(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.master.store', 'siswa'), [
                'kelas_id' => 99999,
                'nis' => '1234567890',
                'nama_siswa' => 'Siswa Contoh',
                'status' => 'aktif',
            ])
            ->assertSessionHasErrors('kelas_id');
    }

    public function test_admin_dapat_menyimpan_rombel_siswa(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.master.store', 'siswa'), [
                'rombel' => 'XII IPS 2',
                'nis' => '9876543210',
                'nama_siswa' => 'Siswa Rombel',
                'status' => 'aktif',
            ])
            ->assertRedirect(route('admin.master.index', 'siswa'));

        $this->assertDatabaseHas('siswa', ['rombel' => 'XII IPS 2']);
    }

    public function test_role_dapat_ditetapkan_saat_membuat_akun(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.master.store', 'pengguna'), [
                'nama' => 'Guru Baru',
                'email' => 'guru-baru@example.com',
                'password' => 'rahasia123',
                'roles' => ['guru'],
            ])
            ->assertRedirect(route('admin.master.index', 'pengguna'));

        $pengguna = Pengguna::where('email', 'guru-baru@example.com')->firstOrFail();
        $this->assertTrue($pengguna->hasRole('guru'));
    }

    public function test_email_akun_tidak_boleh_duplikat(): void
    {
        Pengguna::factory()->create(['email' => 'sudah@example.com']);

        $this->actingAs($this->admin())
            ->post(route('admin.master.store', 'pengguna'), [
                'nama' => 'Duplikat',
                'email' => 'sudah@example.com',
                'password' => 'rahasia123',
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_siswa_yang_mempunyai_laporan_tidak_dapat_dihapus(): void
    {
        $siswa = Siswa::factory()->create();
        Pelanggaran::factory()->create(['siswa_id' => $siswa->id]);

        $this->actingAs($this->admin())
            ->delete(route('admin.master.destroy', ['siswa', $siswa->id]))
            ->assertRedirect(route('admin.master.index', 'siswa'))
            ->assertSessionHas('error', 'Data tidak dapat dihapus karena memiliki laporan.');

        $this->assertDatabaseHas('siswa', ['id' => $siswa->id]);
    }

    public function test_pengguna_yang_mempunyai_laporan_tidak_dapat_dihapus(): void
    {
        $pengguna = Pengguna::factory()->create();
        Pelanggaran::factory()->create(['pelapor_id' => $pengguna->id]);

        $this->actingAs($this->admin())
            ->delete(route('admin.master.destroy', ['pengguna', $pengguna->id]))
            ->assertRedirect(route('admin.master.index', 'pengguna'))
            ->assertSessionHas('error', 'Akun tidak dapat dihapus karena memiliki laporan atau penilaian perkembangan sikap.');

        $this->assertDatabaseHas('pengguna', ['id' => $pengguna->id]);
    }

    public function test_pengguna_yang_menilai_perkembangan_sikap_tidak_dapat_dihapus(): void
    {
        $pengguna = Pengguna::factory()->create();
        PerkembanganSikap::factory()->create(['penilai_id' => $pengguna->id]);

        $this->actingAs($this->admin())
            ->delete(route('admin.master.destroy', ['pengguna', $pengguna->id]))
            ->assertRedirect(route('admin.master.index', 'pengguna'))
            ->assertSessionHas('error', 'Akun tidak dapat dihapus karena memiliki laporan atau penilaian perkembangan sikap.');

        $this->assertDatabaseHas('pengguna', ['id' => $pengguna->id]);
    }

    public function test_pesan_gagal_hapus_tampil_di_halaman_master_data(): void
    {
        $pesan = 'Akun tidak dapat dihapus karena memiliki laporan atau penilaian perkembangan sikap.';

        $this->actingAs($this->admin())
            ->withSession(['error' => $pesan])
            ->get(route('admin.master.index', 'pengguna'))
            ->assertOk()
            ->assertSee('Gagal')
            ->assertSee($pesan);
    }

    public function test_admin_dapat_menghapus_pengguna_yang_tidak_memiliki_laporan(): void
    {
        $pengguna = Pengguna::factory()->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.master.destroy', ['pengguna', $pengguna->id]))
            ->assertRedirect(route('admin.master.index', 'pengguna'))
            ->assertSessionHas('status', 'Data berhasil dihapus.');

        $this->assertDatabaseMissing('pengguna', ['id' => $pengguna->id]);
    }

    public function test_admin_dapat_menyetujui_permintaan_role_siswa(): void
    {
        $kelas = Kelas::factory()->create();
        $pengguna = Pengguna::factory()->create(['permintaan_role' => 'siswa']);
        $siswa = Siswa::factory()->create([
            'pengguna_id' => $pengguna->id,
            'kelas_id' => $kelas->id,
            'status' => 'nonaktif',
        ]);

        $this->actingAs($this->admin())
            ->put(route('admin.master.update', ['pengguna', $pengguna->id]), [
                'nama' => $pengguna->nama,
                'email' => $pengguna->email,
                'roles' => ['siswa'],
            ])
            ->assertRedirect(route('admin.master.index', 'pengguna'));

        $this->assertTrue($pengguna->fresh()->hasRole('siswa'));
        $this->assertNull($pengguna->fresh()->permintaan_role);
        $this->assertSame('aktif', $siswa->fresh()->status);
    }

    public function test_halaman_pengguna_menampilkan_role_aktual(): void
    {
        $pengguna = Pengguna::factory()->create(['nama' => 'Guru Kesiswaan']);
        $pengguna->assignRole('guru');

        $this->actingAs($this->admin())
            ->get(route('admin.master.index', 'pengguna'))
            ->assertOk()
            ->assertSee('Guru Kesiswaan')
            ->assertSeeText('guru');
    }

    public function test_role_dan_dashboard_berubah_menjadi_admin_setelah_diedit(): void
    {
        $pengguna = Pengguna::factory()->create([
            'nama' => 'Guru Kesiswaan',
            'email' => 'kesiswaan@example.com',
        ]);
        $pengguna->assignRole('guru');

        $this->actingAs($this->admin())
            ->put(route('admin.master.update', ['pengguna', $pengguna->id]), [
                'nama' => $pengguna->nama,
                'email' => $pengguna->email,
                'roles' => ['admin'],
            ])
            ->assertRedirect(route('admin.master.index', 'pengguna'));

        $pengguna->refresh();

        $this->assertTrue($pengguna->hasRole('admin'));
        $this->assertFalse($pengguna->hasRole('guru'));

        $this->actingAs($pengguna)
            ->get(route('admin.master.index', 'pengguna'))
            ->assertOk()
            ->assertSeeText('admin');

        $this->actingAs($pengguna)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('adminDashboard', fn ($value) => $value !== null);
    }
}
