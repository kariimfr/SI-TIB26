<?php

namespace App\Services;

use App\Models\BuktiPelanggaran;
use App\Models\JenisPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Pengguna;
use App\Models\Siswa;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PelanggaranService
{
    public function cariSiswa(string $query, Pengguna $pengguna): Collection
    {
        $query = trim($query);

        if ($query === '') {
            return collect();
        }

        $siswa = Siswa::query()
            ->with('kelas')
            ->where('status', 'aktif')
            ->where(function ($builder) use ($query): void {
                $builder->where('nama_siswa', 'like', "%{$query}%")
                    ->orWhere('nis', 'like', "%{$query}%");
            });

        if ($pengguna->hasRole('siswa')) {
            $siswa->where('pengguna_id', $pengguna->id);
        }

        return $siswa->limit(10)
            ->get()
            ->map(fn(Siswa $item): array => [
                'id' => $item->id,
                'nama_siswa' => $item->nama_siswa,
                'nis' => $item->nis,
                'kelas' => $item->kelas?->nama_kelas,
            ]);
    }

    public function buat(array $data, Pengguna $pelapor, array $bukti = []): Pelanggaran
    {
        return DB::transaction(function () use ($data, $pelapor, $bukti): Pelanggaran {
            $nama = trim($data['nama_siswa_terlapor']);

            $hasilPencarian = Siswa::query()
                ->whereRaw('LOWER(TRIM(nama_siswa)) = ?', [mb_strtolower($nama)])
                ->get();

            if ($hasilPencarian->isEmpty()) {
                throw ValidationException::withMessages([
                    'nama_siswa_terlapor' => 'Nama siswa tidak ditemukan. Periksa kembali nama lengkapnya.',
                ]);
            }

            if ($hasilPencarian->count() > 1) {
                throw ValidationException::withMessages([
                    'nama_siswa_terlapor' => 'Nama siswa ditemukan lebih dari satu. Hubungi Admin untuk memastikan identitas siswa.',
                ]);
            }

            $siswa = $hasilPencarian->first();

            if ($siswa->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'nama_siswa_terlapor' => 'Siswa tersebut berstatus nonaktif dan tidak dapat dilaporkan.',
                ]);
            }

            $pelanggaran = Pelanggaran::create([
                'siswa_id' => $siswa->id,
                'jenis_pelanggaran_id' => $data['jenis_pelanggaran_id'],
                'pelapor_id' => $pelapor->id,
                'tanggal_kejadian' => $data['tanggal_kejadian'],
                'lokasi_kejadian' => $data['lokasi_kejadian'],
                'deskripsi' => $data['deskripsi'],
                'status' => 'menunggu',
            ]);

            foreach ($bukti as $file) {
                $this->simpanBukti($pelanggaran, $file, $pelapor);
            }

            if (
                $pelapor->hasRole('guru')
                && config('kebijakan.guru_bisa_setujui')
                && $pelapor->can('verify_pelanggaran')
            ) {
                $this->setujui($pelanggaran->fresh(), $pelapor);
            }

            return $pelanggaran->fresh();
        });
    }

    // trigger
    public function setujui(Pelanggaran $pelanggaran, Pengguna $validator): Pelanggaran
    {
        return DB::transaction(function () use ($pelanggaran, $validator): Pelanggaran {
            $terkunci = $this->kunciMenunggu($pelanggaran);
            $poin = JenisPelanggaran::whereKey($terkunci->jenis_pelanggaran_id)->value('poin');

            $terkunci->update([
                'status' => 'disetujui',
                'poin_diberikan' => $poin,
                'validator_id' => $validator->id,
                'tanggal_verifikasi' => now(),
                'alasan_penolakan' => null,
            ]);

            return $terkunci->fresh();
        });
    }

    public function tolak(Pelanggaran $pelanggaran, Pengguna $validator, string $alasan): Pelanggaran
    {
        return DB::transaction(function () use ($pelanggaran, $validator, $alasan): Pelanggaran {
            $terkunci = $this->kunciMenunggu($pelanggaran);

            $terkunci->update([
                'status' => 'ditolak',
                'poin_diberikan' => null,
                'validator_id' => $validator->id,
                'tanggal_verifikasi' => now(),
                'alasan_penolakan' => $alasan,
            ]);

            return $terkunci->fresh();
        });
    }

    private function kunciMenunggu(Pelanggaran $pelanggaran): Pelanggaran
    {
        $terkunci = Pelanggaran::whereKey($pelanggaran->id)
            ->where('status', 'menunggu')
            ->lockForUpdate()
            ->first();

        if (! $terkunci) {
            throw ValidationException::withMessages(['status' => 'Laporan tidak lagi menunggu verifikasi.']);
        }

        return $terkunci;
    }

    private function simpanBukti(Pelanggaran $pelanggaran, UploadedFile $file, Pengguna $uploader): BuktiPelanggaran
    {
        $path = $file->store('bukti', 'local');

        return $pelanggaran->buktiPelanggaran()->create([
            'nama_file' => Str::ascii(basename($file->getClientOriginalName())),
            'path_file' => $path,
            'tipe_file' => $file->getClientMimeType(),
            'ukuran_file' => $file->getSize(),
            'uploaded_by' => $uploader->id,
        ]);
    }
}
