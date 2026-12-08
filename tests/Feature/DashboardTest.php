<?php

namespace Tests\Feature;

use App\Models\Pelanggaran;
use App\Models\Pengguna;
use App\Models\PerkembanganSikap;
use App\Models\Siswa;
use App\Models\TindakLanjut;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_guru_melihat_ringkasan_dan_aksi_lapor(): void
    {
        $guru = Pengguna::factory()->create();
        $guru->assignRole('guru');

        $siswa = Siswa::factory()->create();
        Pelanggaran::factory()->count(2)->create([
            'siswa_id' => $siswa->id,
            'status' => 'disetujui',
            'poin_diberikan' => 10,
        ]);
        Pelanggaran::factory()->create([
            'siswa_id' => $siswa->id,
            'status' => 'menunggu',
            'poin_diberikan' => 99,
        ]);

        $this->actingAs($guru)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('total', 3)
            ->assertViewHas('menunggu', 1)
            ->assertViewHas('disetujui', 2)
            ->assertViewHas('totalPoin', 20)
            ->assertViewHas('terbaru', fn ($items) => $items->count() === 3)
            ->assertSee('Laporan terbaru')
            ->assertSee('Buat Laporan')
            ->assertSee(route('pelanggaran.create'), false);
    }

    public function test_admin_melihat_aksi_verifikasi_dan_master_data(): void
    {
        $admin = Pengguna::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Verifikasi Laporan')
            ->assertSee('Kelola Master Data')
            ->assertSee(route('pelanggaran.index', ['status' => 'menunggu']), false);
    }

    public function test_siswa_hanya_melihat_ringkasan_laporannya_sendiri(): void
    {
        $pengguna = Pengguna::factory()->create();
        $pengguna->assignRole('siswa');

        $siswa = Siswa::factory()->create(['pengguna_id' => $pengguna->id]);
        $siswaLain = Siswa::factory()->create();

        Pelanggaran::factory()->create([
            'siswa_id' => $siswa->id,
            'status' => 'menunggu',
        ]);
        Pelanggaran::factory()->create([
            'siswa_id' => $siswaLain->id,
            'status' => 'disetujui',
            'poin_diberikan' => 50,
        ]);

        $this->actingAs($pengguna)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('total', 1)
            ->assertViewHas('menunggu', 1)
            ->assertViewHas('disetujui', 0)
            ->assertViewHas('totalPoin', 0)
            ->assertViewHas('terbaru', fn ($items) => $items->count() === 1)
            ->assertSee('Laporan terbaru')
            ->assertSee('Laporan saya')
            ->assertSee('Riwayat Saya')
            ->assertSee('Buat Laporan')
            ->assertSee('Perkembangan Sikap')
            ->assertSee('Belum ada perkembangan tercatat')
            ->assertDontSee('Kelola Master Data');
    }

    public function test_total_poin_siswa_disembunyikan_saat_kebijakan_dinonaktifkan(): void
    {
        config()->set('kebijakan.siswa_lihat_poin', false);

        $pengguna = Pengguna::factory()->create();
        $pengguna->assignRole('siswa');

        Siswa::factory()->create(['pengguna_id' => $pengguna->id]);

        $this->actingAs($pengguna)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Total poin pelanggaran');
    }

    public function test_siswa_melihat_perkembangan_dari_data_sendiri_saja(): void
    {
        $pengguna = Pengguna::factory()->create();
        $pengguna->assignRole('siswa');

        $siswa = Siswa::factory()->create(['pengguna_id' => $pengguna->id]);
        $siswaLain = Siswa::factory()->create();
        $pelanggaran = Pelanggaran::factory()->create(['siswa_id' => $siswa->id]);
        $tindakLanjut = TindakLanjut::factory()->create([
            'pelanggaran_id' => $pelanggaran->id,
            'status' => 'selesai',
        ]);

        PerkembanganSikap::factory()->create([
            'siswa_id' => $siswa->id,
            'tindak_lanjut_id' => $tindakLanjut->id,
            'aspek_sikap' => 'Kedisiplinan',
            'hasil_perkembangan' => 'berkembang baik',
            'catatan' => 'Sikap siswa membaik.',
        ]);
        PerkembanganSikap::factory()->create([
            'siswa_id' => $siswa->id,
            'hasil_perkembangan' => 'mulai menunjukkan perubahan',
        ]);
        PerkembanganSikap::factory()->create([
            'siswa_id' => $siswaLain->id,
            'hasil_perkembangan' => 'belum terlihat perubahan',
            'catatan' => 'Catatan siswa lain.',
        ]);

        $this->actingAs($pengguna)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('perkembangan', fn ($data) => $data['tindak_lanjut_total'] == 1
                && $data['tindak_lanjut_selesai'] == 1
                && $data['total_penilaian'] == 2
                && $data['persentase'] === 75)
            ->assertSee('Perkembangan Sikap')
            ->assertSee('75%')
            ->assertSee('Sikap siswa membaik.')
            ->assertDontSee('Catatan siswa lain.');
    }

    public function test_akun_pending_melihat_ringkasan_dan_laporan_yang_dibuatnya(): void
    {
        $pengguna = Pengguna::factory()->create(['permintaan_role' => 'guru']);
        $siswa = Siswa::factory()->create();

        $laporanSaya = Pelanggaran::factory()->create([
            'pelapor_id' => $pengguna->id,
            'siswa_id' => $siswa->id,
            'status' => 'menunggu',
        ]);
        Pelanggaran::factory()->create(['status' => 'disetujui', 'poin_diberikan' => 25]);

        $this->actingAs($pengguna)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('total', 1)
            ->assertViewHas('menunggu', 1)
            ->assertViewHas('disetujui', 0)
            ->assertViewHas('totalPoin', 0)
            ->assertViewHas('terbaru', fn ($items) => $items->count() === 1 && $items->first()->id === $laporanSaya->id)
            ->assertSee('Laporan saya')
            ->assertSee('Laporan terbaru')
            ->assertDontSee('Kelola Master Data');
    }
}
