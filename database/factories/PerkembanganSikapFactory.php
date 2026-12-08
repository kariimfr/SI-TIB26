<?php

namespace Database\Factories;

use App\Models\Pengguna;
use App\Models\PerkembanganSikap;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

class PerkembanganSikapFactory extends Factory
{
    protected $model = PerkembanganSikap::class;

    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'tindak_lanjut_id' => null,
            'penilai_id' => Pengguna::factory(),
            'tanggal_penilaian' => fake()->date(),
            'aspek_sikap' => fake()->randomElement(['Kedisiplinan', 'Tanggung jawab', 'Kepatuhan terhadap tata tertib']),
            'catatan' => fake()->sentence(),
            'hasil_perkembangan' => fake()->randomElement(['belum terlihat perubahan', 'mulai menunjukkan perubahan', 'berkembang baik']),
        ];
    }
}
