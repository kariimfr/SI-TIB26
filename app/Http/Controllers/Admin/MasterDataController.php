<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MasterDataRequest;
use App\Models\Guru;
use App\Models\JenisPelanggaran;
use App\Models\Kelas;
use App\Models\Pengguna;
use App\Models\Siswa;
use App\Models\TataTertib;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class MasterDataController extends Controller
{
    private function resources(): array
    {
        return [
            'pengguna' => [
                'model' => Pengguna::class,
                'label' => 'Pengguna',
                'columns' => ['nama', 'email', 'roles'],
                'fields' => [
                    'nama' => ['label' => 'Nama', 'type' => 'text'],
                    'email' => ['label' => 'Email', 'type' => 'email'],
                    'password' => ['label' => 'Kata sandi (kosongkan jika tidak diubah)', 'type' => 'password'],
                    'roles' => ['label' => 'Role', 'type' => 'roles', 'options' => ['admin', 'guru', 'siswa']],
                ],
            ],
            'siswa' => [
                'model' => Siswa::class,
                'label' => 'Siswa',
                'columns' => ['nis', 'rombel', 'nama_siswa', 'status'],
                'fields' => [
                    'pengguna_id' => ['label' => 'Akun', 'type' => 'select', 'options' => Pengguna::pluck('nama', 'id')],
                    'kelas_id' => ['label' => 'Kelas', 'type' => 'select', 'options' => Kelas::pluck('nama_kelas', 'id')],
                    'rombel' => ['label' => 'Rombel', 'type' => 'text'],
                    'nis' => ['label' => 'NIS', 'type' => 'text'],
                    'nisn' => ['label' => 'NISN', 'type' => 'text'],
                    'nama_siswa' => ['label' => 'Nama siswa', 'type' => 'text'],
                    'jenis_kelamin' => ['label' => 'Jenis kelamin', 'type' => 'select', 'options' => ['Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan']],
                    'alamat' => ['label' => 'Alamat', 'type' => 'textarea'],
                    'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['aktif' => 'aktif', 'nonaktif' => 'nonaktif']],
                ],
            ],
            'guru' => [
                'model' => Guru::class,
                'label' => 'Guru',
                'columns' => ['nip', 'nama_guru', 'jabatan'],
                'fields' => [
                    'pengguna_id' => ['label' => 'Akun', 'type' => 'select', 'options' => Pengguna::pluck('nama', 'id')],
                    'nip' => ['label' => 'NIP', 'type' => 'text'],
                    'nama_guru' => ['label' => 'Nama guru', 'type' => 'text'],
                    'jabatan' => ['label' => 'Jabatan', 'type' => 'text'],
                ],
            ],
            'kelas' => [
                'model' => Kelas::class,
                'label' => 'Kelas',
                'columns' => ['nama_kelas', 'tingkat', 'jurusan'],
                'fields' => [
                    'nama_kelas' => ['label' => 'Nama kelas', 'type' => 'text'],
                    'tingkat' => ['label' => 'Tingkat', 'type' => 'text'],
                    'jurusan' => ['label' => 'Jurusan', 'type' => 'text'],
                ],
            ],
            'tata_tertib' => [
                'model' => TataTertib::class,
                'label' => 'Tata Tertib',
                'columns' => ['nama_peraturan', 'status'],
                'fields' => [
                    'nama_peraturan' => ['label' => 'Nama peraturan', 'type' => 'text'],
                    'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea'],
                    'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['aktif' => 'aktif', 'nonaktif' => 'nonaktif']],
                ],
            ],
            'jenis_pelanggaran' => [
                'model' => JenisPelanggaran::class,
                'label' => 'Jenis Pelanggaran',
                'columns' => ['nama_pelanggaran', 'kategori', 'poin', 'status'],
                'fields' => [
                    'tata_tertib_id' => ['label' => 'Tata tertib', 'type' => 'select', 'options' => TataTertib::pluck('nama_peraturan', 'id')],
                    'nama_pelanggaran' => ['label' => 'Nama pelanggaran', 'type' => 'text'],
                    'kategori' => ['label' => 'Kategori', 'type' => 'text'],
                    'poin' => ['label' => 'Poin', 'type' => 'number'],
                    'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea'],
                    'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['aktif' => 'aktif', 'nonaktif' => 'nonaktif']],
                ],
            ],
        ];
    }

    private function resource(string $jenis): array
    {
        $resources = $this->resources();

        abort_unless(isset($resources[$jenis]), 404);

        return $resources[$jenis];
    }

    public function index(string $jenis): View
    {
        $config = $this->resource($jenis);
        $query = $config['model']::query();

        if ($config['model'] === Pengguna::class) {
            $query->with('roles');
        }

        return view('admin.master.index', [
            'jenis' => $jenis,
            'config' => $config,
            'fieldLabels' => collect($config['fields'])->mapWithKeys(fn(array $field, string $key): array => [$key => $field['label']])->all(),
            'items' => $query->latest()->paginate(15),
        ]);
    }

    public function create(string $jenis): View
    {
        $config = $this->resource($jenis);

        return view('admin.master.form', ['jenis' => $jenis, 'config' => $config, 'item' => null]);
    }

    public function store(MasterDataRequest $request, string $jenis): RedirectResponse
    {
        $config = $this->resource($jenis);
        $data = $request->validated();

        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        if ($config['model'] === Pengguna::class && empty($data['password'])) {
            unset($data['password']);
        }

        $item = $config['model']::create($data);

        if ($item instanceof Pengguna) {
            // syncRoles($roles) menyimpan role baru ke akun
            $item->syncRoles($roles);
        }

        return redirect()->route('admin.master.index', $jenis)->with('status', 'Data berhasil disimpan.');
    }

    public function show(string $jenis, string $master): View
    {
        // Halaman detail ini hanya untuk Tata Tertib.
        abort_unless($jenis === 'tata_tertib', 404);

        $config = $this->resource($jenis);
        $item = $config['model']::findOrFail($master);

        return view('admin.master.show', [
            'jenis' => $jenis,
            'config' => $config,
            'item' => $item,
        ]);
    }
    public function edit(string $jenis, string $master): View
    {
        $config = $this->resource($jenis);

        return view('admin.master.form', [
            'jenis' => $jenis,
            'config' => $config,
            'item' => $config['model']::findOrFail($master),
        ]);
    }

    public function update(MasterDataRequest $request, string $jenis, string $master): RedirectResponse
    {
        $config = $this->resource($jenis);
        $item = $config['model']::findOrFail($master);
        $data = $request->validated();

        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        if ($config['model'] === Pengguna::class && empty($data['password'])) {
            unset($data['password']);
        }

        $item->update($data);

        // menyimpan role baru ke akun 
        if ($item instanceof Pengguna) {
            $item->syncRoles($roles);

            if (! empty($roles)) {
                $item->update(['permintaan_role' => null]);

                if (in_array('siswa', $roles, true)) {
                    $item->siswa()->update(['status' => 'aktif']);
                }
            }
        }

        return redirect()->route('admin.master.index', $jenis)->with('status', 'Data berhasil diperbarui.');
    }

    public function destroy(string $jenis, string $master): RedirectResponse
    {
        $config = $this->resource($jenis);
        $item = $config['model']::findOrFail($master);

        if ($item instanceof Pengguna) {
            if ($item->pelanggaranDibuat()->exists() || $item->perkembanganSikap()->exists()) {
                return redirect()->route('admin.master.index', $jenis)->with('error', 'Akun tidak dapat dihapus karena memiliki laporan atau penilaian perkembangan sikap.');
            }
        } elseif (method_exists($item, 'pelanggaran') && $item->pelanggaran()->exists()) {
            return redirect()->route('admin.master.index', $jenis)->with('error', 'Data tidak dapat dihapus karena memiliki laporan.');
        }

        $item->delete();

        return redirect()->route('admin.master.index', $jenis)->with('status', 'Data berhasil dihapus.');
    }
}
