<?php

namespace App\Http\Requests\Pelanggaran;

use App\Models\Siswa;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePelanggaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tipe = implode(',', config('kebijakan.bukti.tipe', ['jpg', 'jpeg', 'png', 'pdf']));
        $maksimum = (int) config('kebijakan.bukti.maksimum_kb', 5120);

        return [
            'nama_siswa_terlapor' => ['required', 'string', 'max:150'],
            'jenis_pelanggaran_id' => [
                'required',
                Rule::exists('jenis_pelanggaran', 'id')->where('status', 'aktif'),
            ],
            'tanggal_kejadian' => ['required', 'date', 'before_or_equal:now'],
            'lokasi_kejadian' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'min:10', 'max:2000'],
            'bukti' => ['sometimes', 'array', 'max:5'],
            'bukti.*' => ['file', "mimes:{$tipe}", "max:{$maksimum}"],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $nama = trim((string) $this->input('nama_siswa_terlapor'));

                if ($nama === '') {
                    return;
                }

                $siswa = Siswa::query()
                    ->whereRaw('LOWER(TRIM(nama_siswa)) = ?', [mb_strtolower($nama)])
                    ->get();

                if ($siswa->isEmpty()) {
                    $validator->errors()->add(
                        'nama_siswa_terlapor',
                        'Nama siswa tidak ditemukan. Periksa kembali nama lengkapnya.'
                    );

                    return;
                }

                if ($siswa->count() > 1) {
                    $validator->errors()->add(
                        'nama_siswa_terlapor',
                        'Nama siswa ditemukan lebih dari satu. Hubungi Admin untuk memastikan identitas siswa.'
                    );

                    return;
                }

                if ($siswa->first()->status !== 'aktif') {
                    $validator->errors()->add(
                        'nama_siswa_terlapor',
                        'Siswa tersebut berstatus nonaktif dan tidak dapat dilaporkan.'
                    );
                }
            },
        ];
    }
}
