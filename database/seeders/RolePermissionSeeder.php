<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'view_tata_tertib',
            'manage_pengguna',
            'manage_siswa',
            'manage_guru',
            'manage_kelas',
            'manage_tata_tertib',
            'manage_jenis_pelanggaran',
            'create_pelanggaran',
            'view_pelanggaran',
            'verify_pelanggaran',
            'manage_tindak_lanjut',
            'manage_perkembangan_sikap',
            'view_rekap',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        Role::findOrCreate('admin')->syncPermissions($permissions);

        $guru = [
            'view_tata_tertib',
            'create_pelanggaran',
            'view_pelanggaran',
            'manage_tindak_lanjut',
            'manage_perkembangan_sikap',
        ];

        if (config('kebijakan.guru_bisa_setujui')) {
            $guru[] = 'verify_pelanggaran';
        }

        Role::findOrCreate('guru')->syncPermissions($guru);

        $siswa = ['view_tata_tertib', 'view_pelanggaran'];

        if (config('kebijakan.izinkan_siswa_lapor')) {
            $siswa[] = 'create_pelanggaran';
        }

        Role::findOrCreate('siswa')->syncPermissions($siswa);
    }
}
