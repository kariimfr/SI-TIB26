<?php

namespace Database\Factories;

use App\Models\JenisPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Pengguna;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class PelanggaranFactory extends Factory
{
    protected $model = Pelanggaran::class;

    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'jenis_pelanggaran_id' => JenisPelanggaran::factory(),
            'pelapor_id' => Pengguna::factory(),
            'validator_id' => null,
            'tanggal_kejadian' => fake()->dateTimeBetween('-30 days'),
            'lokasi_kejadian' => fake()->address(),
            'deskripsi' => fake()->paragraph(),
            'poin_diberikan' => null,
            'status' => 'menunggu',
            'alasan_penolakan' => null,
            'tanggal_verifikasi' => null,
        ];
    }
}
