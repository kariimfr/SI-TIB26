<?php

namespace Database\Factories;

use App\Models\Guru;
use App\Models\Pengguna;
use Illuminate\Database\Eloquent\Factories\Factory;

class GuruFactory extends Factory
{
    protected $model = Guru::class;

    public function definition(): array
    {
        return [
            'pengguna_id' => Pengguna::factory(),
            'nip' => fake()->unique()->numerify('################'),
            'nama_guru' => fake()->name(),
            'jabatan' => fake()->randomElement(['Guru Piket', 'Wali Kelas', 'Guru BK']),
        ];
    }
}
