<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MasterDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('master');

        return match ($this->route('jenis')) {
            'pengguna' => [
                'nama' => ['required', 'string', 'max:150'],
                'email' => ['required', 'email', 'max:150', Rule::unique('pengguna', 'email')->ignore($id)],
                'password' => ['sometimes', 'nullable', 'string', 'min:8'],
                'roles' => ['sometimes', 'array'],
                'roles.*' => [Rule::in(['admin', 'guru', 'siswa'])],
            ],
            'siswa' => [
                'pengguna_id' => ['nullable', 'exists:pengguna,id'],
                'kelas_id' => ['nullable', 'exists:kelas,id'],
                'rombel' => ['nullable', 'string', 'max:100'],
                'nis' => ['required', 'string', 'max:30', Rule::unique('siswa', 'nis')->ignore($id)],
                'nisn' => ['nullable', 'string', 'max:30', Rule::unique('siswa', 'nisn')->ignore($id)],
                'nama_siswa' => ['required', 'string', 'max:150'],
                'jenis_kelamin' => ['nullable', 'string', 'max:20'],
                'alamat' => ['nullable', 'string'],
                'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            ],
            'guru' => [
                'pengguna_id' => ['required', 'exists:pengguna,id', Rule::unique('guru', 'pengguna_id')->ignore($id)],
                'nip' => ['nullable', 'string', 'max:40', Rule::unique('guru', 'nip')->ignore($id)],
                'nama_guru' => ['required', 'string', 'max:150'],
                'jabatan' => ['nullable', 'string', 'max:100'],
            ],
            'kelas' => [
                'nama_kelas' => ['required', 'string', 'max:50'],
                'tingkat' => ['nullable', 'string', 'max:20'],
                'jurusan' => ['nullable', 'string', 'max:100'],
            ],
            'tata_tertib' => [
                'nama_peraturan' => ['required', 'string', 'max:150'],
                'deskripsi' => ['nullable', 'string'],
                'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            ],
            'jenis_pelanggaran' => [
                'tata_tertib_id' => ['required', 'exists:tata_tertib,id'],
                'nama_pelanggaran' => ['required', 'string', 'max:150'],
                'kategori' => ['required', 'string', 'max:50'],
                'poin' => ['required', 'integer', 'min:0'],
                'deskripsi' => ['nullable', 'string'],
                'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            ],
            default => abort(404),
        };
    }
}
