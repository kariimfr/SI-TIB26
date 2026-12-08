<?php

namespace Tests\Feature\Pelanggaran;

use App\Models\BuktiPelanggaran;
use App\Models\JenisPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Pengguna;
use App\Models\Siswa;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PelanggaranTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    private function pengguna(string $role): Pengguna
    {
        $pengguna = Pengguna::factory()->create();
        $pengguna->assignRole($role);

        return $pengguna;
    }

    private function data(array $overrides = []): array
    {
        $jenis = JenisPelanggaran::factory()->create(['poin' => 15]);
        $siswa = Siswa::factory()->create();

        return array_merge([
            'siswa_id' => $siswa->id,
            'jenis_pelanggaran_id' => $jenis->id,
            'tanggal_kejadian' => now()->subDay()->format('Y-m-d\TH:i'),
            'lokasi_kejadian' => 'Lapangan sekolah',
            'deskripsi' => 'Siswa melanggar tata tertib sekolah.',
        ], $overrides);
    }

    public function test_guru_dapat_membuat_laporan_dengan_status_menunggu(): void
    {
        $guru = $this->pengguna('guru');
        $data = $this->data();

        $this->actingAs($guru)
            ->post(route('pelanggaran.store'), $data)
            ->assertRedirect();

        $pelanggaran = Pelanggaran::firstOrFail();

        $this->assertSame('menunggu', $pelanggaran->status);
        $this->assertSame($data['jenis_pelanggaran_id'], $pelanggaran->jenis_pelanggaran_id);
        $this->assertSame($guru->id, $pelanggaran->pelapor_id);
        $this->assertNull($pelanggaran->poin_diberikan);
    }

    public function test_form_lapor_menggunakan_dropdown_master_jenis_pelanggaran(): void
    {
        $guru = $this->pengguna('guru');
        $jenis = JenisPelanggaran::factory()->create(['status' => 'aktif']);

        $this->actingAs($guru)
            ->get(route('pelanggaran.create'))
            ->assertOk()
            ->assertSee('name="jenis_pelanggaran_id"', false)
            ->assertSee('name="siswa_id"', false)
            ->assertSee('data-cari-siswa', false)
            ->assertSee('Pilih jenis pelanggaran')
            ->assertSee('Data siswa')
            ->assertSee('Detail kejadian')
            ->assertSee('Bukti pendukung')
            ->assertSee($jenis->nama_pelanggaran);
    }

    public function test_jenis_pelanggaran_harus_master_yang_aktif(): void
    {
        $guru = $this->pengguna('guru');
        $jenis = JenisPelanggaran::factory()->create(['status' => 'nonaktif']);

        $this->actingAs($guru)
            ->post(route('pelanggaran.store'), $this->data(['jenis_pelanggaran_id' => $jenis->id]))
            ->assertSessionHasErrors('jenis_pelanggaran_id');

        $this->assertDatabaseCount('pelanggaran', 0);
    }

    public function test_laporan_dapat_memiliki_beberapa_bukti(): void
    {
        Storage::fake('local');

        $guru = $this->pengguna('guru');

        $this->actingAs($guru)->post(route('pelanggaran.store'), $this->data() + [
            'bukti' => [
                UploadedFile::fake()->create('foto.jpg', 10, 'image/jpeg'),
                UploadedFile::fake()->create('surat.pdf', 10, 'application/pdf'),
            ],
        ])->assertRedirect();

        $pelanggaran = Pelanggaran::firstOrFail();

        $this->assertCount(2, $pelanggaran->buktiPelanggaran);

        foreach ($pelanggaran->buktiPelanggaran as $bukti) {
            Storage::disk('local')->assertExists($bukti->path_file);
            $this->assertSame($guru->id, $bukti->uploaded_by);
        }
    }

    public function test_verifikasi_menyimpan_snapshot_poin(): void
    {
        $admin = $this->pengguna('admin');
        $jenis = JenisPelanggaran::factory()->create(['poin' => 15]);
        $pelanggaran = Pelanggaran::factory()->create([
            'jenis_pelanggaran_id' => $jenis->id,
            'status' => 'menunggu',
        ]);

        $this->actingAs($admin)
            ->post(route('pelanggaran.verifikasi', $pelanggaran), ['keputusan' => 'setujui'])
            ->assertRedirect();

        $pelanggaran->refresh();

        $this->assertSame('disetujui', $pelanggaran->status);
        $this->assertSame(15, $pelanggaran->poin_diberikan);
        $this->assertSame($admin->id, $pelanggaran->validator_id);
        $this->assertNotNull($pelanggaran->tanggal_verifikasi);

        $jenis->update(['poin' => 40]);

        $this->assertSame(15, $pelanggaran->fresh()->poin_diberikan);
    }

    public function test_trigger_snapshot_poin_terisi_saat_status_disetujui_langsung(): void
    {
        $jenis = JenisPelanggaran::factory()->create(['poin' => 20]);
        $pelanggaran = Pelanggaran::factory()->create([
            'jenis_pelanggaran_id' => $jenis->id,
            'status' => 'menunggu',
            'poin_diberikan' => null,
        ]);

        // Update langsung ke database (tanpa lewat PelanggaranService) untuk
        // memastikan trigger DB yang mengisi snapshot poin.
        $pelanggaran->update(['status' => 'disetujui']);

        $this->assertSame(20, $pelanggaran->fresh()->poin_diberikan);
    }

    public function test_penolakan_wajib_memiliki_alasan_dan_tidak_menambah_poin(): void
    {
        $admin = $this->pengguna('admin');
        $pelanggaran = Pelanggaran::factory()->create(['status' => 'menunggu']);

        $this->actingAs($admin)
            ->post(route('pelanggaran.verifikasi', $pelanggaran), ['keputusan' => 'tolak'])
            ->assertSessionHasErrors('alasan_penolakan');

        $this->actingAs($admin)
            ->post(route('pelanggaran.verifikasi', $pelanggaran), [
                'keputusan' => 'tolak',
                'alasan_penolakan' => 'Bukti tidak lengkap.',
            ])
            ->assertRedirect();

        $pelanggaran->refresh();

        $this->assertSame('ditolak', $pelanggaran->status);
        $this->assertNull($pelanggaran->poin_diberikan);
        $this->assertSame('Bukti tidak lengkap.', $pelanggaran->alasan_penolakan);
        $this->assertSame($admin->id, $pelanggaran->validator_id);
    }

    public function test_laporan_yang_sudah_diproses_tidak_dapat_diverifikasi_ulang(): void
    {
        $admin = $this->pengguna('admin');
        $pelanggaran = Pelanggaran::factory()->create([
            'status' => 'disetujui',
            'poin_diberikan' => 10,
        ]);

        $this->actingAs($admin)
            ->post(route('pelanggaran.verifikasi', $pelanggaran), ['keputusan' => 'setujui'])
            ->assertSessionHasErrors('status');

        $this->assertSame(10, $pelanggaran->fresh()->poin_diberikan);
    }

    public function test_bukti_hanya_dapat_diunduh_oleh_pihak_berwenang(): void
    {
        Storage::fake('local');

        $pelapor = $this->pengguna('guru');
        $pelanggaran = Pelanggaran::factory()->create(['pelapor_id' => $pelapor->id]);
        $bukti = BuktiPelanggaran::factory()->create([
            'pelanggaran_id' => $pelanggaran->id,
            'uploaded_by' => $pelapor->id,
        ]);
        Storage::disk('local')->put($bukti->path_file, 'isi bukti');

        $url = route('pelanggaran.bukti', [$pelanggaran, $bukti]);

        $this->actingAs($this->pengguna('siswa'))->get($url)->assertForbidden();
        $this->actingAs($pelapor)->get($url)->assertOk();
    }

    public function test_siswa_hanya_melihat_laporan_dirinya(): void
    {
        $siswaPengguna = $this->pengguna('siswa');

        $siswaSaya = Siswa::factory()->create(['pengguna_id' => $siswaPengguna->id]);
        $siswaLain = Siswa::factory()->create();
        $laporanSaya = Pelanggaran::factory()->create(['siswa_id' => $siswaSaya->id]);
        $laporanLain = Pelanggaran::factory()->create(['siswa_id' => $siswaLain->id]);

        $this->actingAs($siswaPengguna)
            ->get(route('pelanggaran.show', $laporanSaya))
            ->assertOk()
            ->assertSee('Detail Laporan #'.$laporanSaya->id);

        $this->actingAs($siswaPengguna)
            ->get(route('pelanggaran.show', $laporanLain))
            ->assertForbidden();
    }

    public function test_scope_saya_membatasi_daftar_ke_siswa_milik_pengguna(): void
    {
        $pengguna = $this->pengguna('guru');

        $siswaSaya = Siswa::factory()->create(['pengguna_id' => $pengguna->id]);
        $siswaLain = Siswa::factory()->create();
        $laporanSaya = Pelanggaran::factory()->create(['siswa_id' => $siswaSaya->id]);
        $laporanLain = Pelanggaran::factory()->create(['siswa_id' => $siswaLain->id]);

        $this->actingAs($pengguna)
            ->get(route('pelanggaran.index', ['scope' => 'saya']))
            ->assertOk()
            ->assertViewHas('pelanggarans', fn ($paginator) => $paginator->pluck('id')->all() === [$laporanSaya->id]);

        $this->actingAs($pengguna)
            ->get(route('pelanggaran.index'))
            ->assertOk()
            ->assertViewHas('pelanggarans', fn ($paginator) => $paginator->pluck('id')->sort()->values()->all()
                    === collect([$laporanSaya->id, $laporanLain->id])->sort()->values()->all());
    }

    public function test_siswa_tetap_dapat_membuat_laporan_walaupun_kebijakan_mati(): void
    {
        config()->set('kebijakan.izinkan_siswa_lapor', false);

        $siswa = $this->pengguna('siswa');
        $siswaSaya = Siswa::factory()->create(['pengguna_id' => $siswa->id]);

        $this->actingAs($siswa)
            ->get(route('pelanggaran.create'))
            ->assertOk()
            ->assertSee('Laporan untuk siswa Anda sendiri')
            ->assertSee($siswaSaya->nama_siswa);

        $this->actingAs($siswa)
            ->post(route('pelanggaran.store'), $this->data(['siswa_id' => $siswaSaya->id]))
            ->assertRedirect();

        $this->assertDatabaseCount('pelanggaran', 1);
    }

    public function test_siswa_tidak_dapat_memilih_siswa_lain(): void
    {
        $siswa = $this->pengguna('siswa');
        $siswaSaya = Siswa::factory()->create(['pengguna_id' => $siswa->id]);
        $siswaLain = Siswa::factory()->create(['status' => 'aktif']);

        $this->actingAs($siswa)
            ->post(route('pelanggaran.store'), $this->data(['siswa_id' => $siswaLain->id]))
            ->assertSessionHasErrors('siswa_id');

        $this->actingAs($siswa)
            ->getJson(route('pelanggaran.cari-siswa', ['q' => $siswaSaya->nama_siswa]))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonMissing(['id' => $siswaLain->id]);

        $this->assertDatabaseCount('pelanggaran', 0);
    }

    public function test_akun_tanpa_permission_tidak_dapat_melihat_daftar_laporan(): void
    {
        $pengguna = Pengguna::factory()->create();

        $this->actingAs($pengguna)->get(route('pelanggaran.index'))->assertForbidden();
    }

    public function test_admin_dan_guru_dapat_mencari_siswa(): void
    {
        $siswa = Siswa::factory()->create(['nama_siswa' => 'Siswa Nonaktif', 'status' => 'nonaktif']);
        $siswaAktif = Siswa::factory()->create(['nama_siswa' => 'Siswa Aktif', 'status' => 'aktif']);

        foreach (['admin', 'guru'] as $role) {
            $this->actingAs($this->pengguna($role))
                ->getJson(route('pelanggaran.cari-siswa', ['q' => 'Siswa']))
                ->assertOk()
                ->assertJsonMissing(['id' => $siswa->id])
                ->assertJsonFragment(['id' => $siswaAktif->id]);
        }
    }

    public function test_akun_pending_dapat_membuat_laporan_untuk_siswa_sendiri(): void
    {
        $pengguna = Pengguna::factory()->create(['permintaan_role' => 'siswa']);
        $siswa = Siswa::factory()->create([
            'pengguna_id' => $pengguna->id,
            'status' => 'nonaktif',
        ]);

        $this->actingAs($pengguna)
            ->post(route('pelanggaran.store'), $this->data(['siswa_id' => $siswa->id]))
            ->assertRedirect();

        $this->assertDatabaseCount('pelanggaran', 1);
        $this->assertSame($pengguna->id, Pelanggaran::firstOrFail()->pelapor_id);
    }

    public function test_pengguna_tanpa_role_masih_dapat_melihat_laporan_yang_dibuatnya(): void
    {
        $pengguna = Pengguna::factory()->create(['permintaan_role' => 'siswa']);
        $pelanggaran = Pelanggaran::factory()->create(['pelapor_id' => $pengguna->id]);

        $this->actingAs($pengguna)
            ->get(route('pelanggaran.show', $pelanggaran))
            ->assertOk();
    }

    public function test_siswa_nonaktif_tidak_dapat_dipilih(): void
    {
        $guru = $this->pengguna('guru');
        $siswa = Siswa::factory()->create(['status' => 'nonaktif']);

        $this->actingAs($guru)
            ->post(route('pelanggaran.store'), $this->data(['siswa_id' => $siswa->id]))
            ->assertSessionHasErrors('siswa_id');

        $this->assertDatabaseCount('pelanggaran', 0);
    }

    public function test_kejadian_di_luar_sekolah_dapat_disetujui(): void
    {
        $admin = $this->pengguna('admin');
        $pelanggaran = Pelanggaran::factory()->create([
            'lokasi_kejadian' => 'Luar sekolah - pasar',
            'status' => 'menunggu',
        ]);

        $this->actingAs($admin)
            ->post(route('pelanggaran.verifikasi', $pelanggaran), ['keputusan' => 'setujui'])
            ->assertRedirect();

        $this->assertSame('disetujui', $pelanggaran->fresh()->status);
    }

    public function test_guru_tidak_dapat_memverifikasi_secara_default(): void
    {
        $guru = $this->pengguna('guru');
        $pelanggaran = Pelanggaran::factory()->create(['status' => 'menunggu']);

        $this->actingAs($guru)
            ->post(route('pelanggaran.verifikasi', $pelanggaran), ['keputusan' => 'setujui'])
            ->assertForbidden();
    }

    public function test_admin_dapat_mengunduh_export_excel(): void
    {
        $admin = $this->pengguna('admin');
        Pelanggaran::factory()->create();

        $this->actingAs($admin)
            ->get(route('pelanggaran.export.excel'))
            ->assertOk()
            ->assertDownload();
    }

    public function test_admin_dapat_mengunduh_export_pdf(): void
    {
        $admin = $this->pengguna('admin');
        Pelanggaran::factory()->create();

        $this->actingAs($admin)
            ->get(route('pelanggaran.export.pdf'))
            ->assertOk()
            ->assertDownload();
    }
}
