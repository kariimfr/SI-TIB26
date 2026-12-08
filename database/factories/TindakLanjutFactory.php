<?php

namespace Database\Factories;

use App\Models\Pelanggaran;
use App\Models\Pengguna;
use App\Models\TindakLanjut;
use Illuminate\Database\Eloquent\Factories\Factory;

class TindakLanjutFactory extends Factory
{
    protected $model = TindakLanjut::class;

    public function definition(): array
    {
        return [
            'pelanggaran_id' => Pelanggaran::factory(),
            'penanggung_jawab_id' => Pengguna::factory(),
            'jenis_tindak_lanjut' => fake()->randomElement(['Teguran lisan', 'Teguran tertulis', 'Konseling BK']),
            'catatan' => fake()->sentence(),
            'tanggal_tindak_lanjut' => fake()->date(),
            'status' => 'menunggu',
        ];
    }
}
