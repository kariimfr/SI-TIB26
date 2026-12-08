<?php

namespace Database\Factories;

use App\Models\JenisPelanggaran;
use App\Models\TataTertib;
use Illuminate\Database\Eloquent\Factories\Factory;

class JenisPelanggaranFactory extends Factory
{
    protected $model = JenisPelanggaran::class;

    public function definition(): array
    {
        return [
            'tata_tertib_id' => TataTertib::factory(),
            'nama_pelanggaran' => fake()->unique()->sentence(2),
            'kategori' => fake()->randomElement(['ringan', 'sedang', 'berat']),
            'poin' => fake()->numberBetween(1, 25),
            'deskripsi' => fake()->sentence(),
            'status' => 'aktif',
        ];
    }
}
