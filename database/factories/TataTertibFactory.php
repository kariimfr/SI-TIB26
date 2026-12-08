<?php

namespace Database\Factories;

use App\Models\TataTertib;
use Illuminate\Database\Eloquent\Factories\Factory;

class TataTertibFactory extends Factory
{
    protected $model = TataTertib::class;

    public function definition(): array
    {
        return [
            'nama_peraturan' => fake()->unique()->sentence(3),
            'deskripsi' => fake()->paragraph(),
            'status' => 'aktif',
        ];
    }
}
