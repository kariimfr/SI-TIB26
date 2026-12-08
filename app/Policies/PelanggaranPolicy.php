<?php

namespace App\Policies;

use App\Models\Pelanggaran;
use App\Models\Pengguna;

class PelanggaranPolicy
{
    public function viewAny(Pengguna $pengguna): bool
    {
        return $pengguna->can('view_pelanggaran');
    }

    public function view(Pengguna $pengguna, Pelanggaran $pelanggaran): bool
    {
        if ($pelanggaran->pelapor_id === $pengguna->id) {
            return true;
        }

        if ($pengguna->hasRole('siswa')) {
            return $pengguna->can('view_pelanggaran')
                && $pelanggaran->siswa?->pengguna_id === $pengguna->id;
        }

        return $pengguna->can('view_pelanggaran');
    }

    public function create(Pengguna $pengguna): bool
    {
        return true;
    }

    public function verify(Pengguna $pengguna, Pelanggaran $pelanggaran): bool
    {
        return $pengguna->can('verify_pelanggaran') && $this->view($pengguna, $pelanggaran);
    }

    public function downloadBukti(Pengguna $pengguna, Pelanggaran $pelanggaran): bool
    {
        return $this->view($pengguna, $pelanggaran);
    }
}
