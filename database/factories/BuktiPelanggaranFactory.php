<?php

namespace Database\Factories;

use App\Models\BuktiPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Pengguna;
use Illuminate\Database\Eloquent\Factories\Factory;

class BuktiPelanggaranFactory extends Factory
{
    protected $model = BuktiPelanggaran::class;

    public function definition(): array
    {
        return [
            'pelanggaran_id' => Pelanggaran::factory(),
            'nama_file' => fake()->word().'.jpg',
            'path_file' => 'bukti/'.fake()->uuid().'.jpg',
            'tipe_file' => 'image/jpeg',
            'ukuran_file' => fake()->numberBetween(1024, 102400),
            'uploaded_by' => Pengguna::factory(),
        ];
    }
}
