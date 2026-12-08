<?php

namespace Tests\Feature;

use App\Models\BuktiPelanggaran;
use App\Models\JenisPelanggaran;
use App\Models\Kelas;
use App\Models\Pelanggaran;
use App\Models\Pengguna;
use App\Models\PerkembanganSikap;
use App\Models\Siswa;
use App\Models\TindakLanjut;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_siswa_terhubung_ke_akun_dan_kelas(): void
    {
        $kelas = Kelas::factory()->create();
        $pengguna = Pengguna::factory()->create();
        $siswa = Siswa::factory()->create(['kelas_id' => $kelas->id, 'pengguna_id' => $pengguna->id]);

        $this->assertTrue($siswa->kelas->is($kelas));
        $this->assertTrue($siswa->pengguna->is($pengguna));
        $this->assertTrue($kelas->siswa->first()->is($siswa));
        $this->assertTrue($pengguna->siswa->is($siswa));
    }

    public function test_pelanggaran_memiliki_relasi_pelapor_validator_dan_master(): void
    {
        $pelapor = Pengguna::factory()->create();
        $validator = Pengguna::factory()->create();
        $jenis = JenisPelanggaran::factory()->create(['poin' => 10]);
        $pelanggaran = Pelanggaran::factory()->create([
            'pelapor_id' => $pelapor->id,
            'validator_id' => $validator->id,
            'jenis_pelanggaran_id' => $jenis->id,
        ]);

        $bukti = BuktiPelanggaran::factory()->create(['pelanggaran_id' => $pelanggaran->id]);
        $tindakLanjut = TindakLanjut::factory()->create(['pelanggaran_id' => $pelanggaran->id]);

        $this->assertTrue($pelanggaran->pelapor->is($pelapor));
        $this->assertTrue($pelanggaran->validator->is($validator));
        $this->assertTrue($pelanggaran->jenisPelanggaran->is($jenis));
        $this->assertTrue($pelanggaran->buktiPelanggaran->first()->is($bukti));
        $this->assertTrue($pelanggaran->tindakLanjut->first()->is($tindakLanjut));
        $this->assertTrue($pelapor->pelanggaranDibuat->first()->is($pelanggaran));
        $this->assertTrue($validator->pelanggaranDivalidasi->first()->is($pelanggaran));
    }

    public function test_perkembangan_sikap_terhubung_ke_siswa_tindak_lanjut_dan_penilai(): void
    {
        $siswa = Siswa::factory()->create();
        $penilai = Pengguna::factory()->create();
        $tindakLanjut = TindakLanjut::factory()->create();
        $catatan = PerkembanganSikap::factory()->create([
            'siswa_id' => $siswa->id,
            'penilai_id' => $penilai->id,
            'tindak_lanjut_id' => $tindakLanjut->id,
        ]);

        $this->assertTrue($catatan->siswa->is($siswa));
        $this->assertTrue($catatan->penilai->is($penilai));
        $this->assertTrue($catatan->tindakLanjut->is($tindakLanjut));
        $this->assertTrue($tindakLanjut->perkembanganSikap->first()->is($catatan));
        $this->assertTrue($siswa->perkembanganSikap->first()->is($catatan));
        $this->assertTrue($penilai->perkembanganSikap->first()->is($catatan));
    }

    public function test_perubahan_poin_master_tidak_mengubah_snapshot_laporan(): void
    {
        $jenis = JenisPelanggaran::factory()->create(['poin' => 10]);
        $pelanggaran = Pelanggaran::factory()->create([
            'jenis_pelanggaran_id' => $jenis->id,
            'status' => 'disetujui',
            'poin_diberikan' => 10,
        ]);

        $jenis->update(['poin' => 25]);

        $this->assertSame(10, $pelanggaran->fresh()->poin_diberikan);
    }
}
