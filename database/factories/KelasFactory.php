<?php

namespace Database\Factories;

use App\Models\Kelas;
use Illuminate\Database\Eloquent\Factories\Factory;

class KelasFactory extends Factory
{
    protected $model = Kelas::class;

    public function definition(): array
    {
        return [
            'nama_kelas' => fake()->unique()->bothify('??? ###'),
            'tingkat' => fake()->randomElement(['X', 'XI', 'XII']),
            'jurusan' => fake()->randomElement(['PPLG', 'TJKT', 'MPLU']),
        ];
    }
}
