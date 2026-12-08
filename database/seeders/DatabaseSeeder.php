<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        $admin = Pengguna::updateOrCreate(
            ['email' => 'rm@gmail.com'],
            [
                'nama' => 'Kariim Faidlurrahman',
                'password' => Hash::make('0987654321'),
            ],
        );

        $admin->assignRole('admin');
    }
}
