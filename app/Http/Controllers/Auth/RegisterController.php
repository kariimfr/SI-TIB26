<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Guru;
use App\Models\Pengguna;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $role = $data['role'];
        $nis = $data['nis'] ?? null;
        $rombel = $data['rombel'] ?? null;

        unset($data['role'], $data['nis'], $data['rombel']);

        $pengguna = DB::transaction(function () use ($data, $role, $nis, $rombel): Pengguna {
            $pengguna = Pengguna::create($data + ['permintaan_role' => null]);

            if ($role === 'siswa') {
                Siswa::create([
                    'pengguna_id' => $pengguna->id,
                    'rombel' => $rombel,
                    'nis' => $nis,
                    'nama_siswa' => $pengguna->nama,
                    'status' => 'aktif',
                ]);
            } else {
                Guru::create([
                    'pengguna_id' => $pengguna->id,
                    'nama_guru' => $pengguna->nama,
                ]);
            }

            $pengguna->assignRole($role);

            return $pengguna;
        });

        // Kalau kamu ingin pengguna harus login secara manual setelah mendaftar, ubah bagian akhir store() menjadi:
        return redirect()
            ->route('login')
            ->with('status', 'Registrasi berhasil! Silakan login menggunakan akun Anda.');

        return redirect()->intended(route('dashboard'));
    }
}
