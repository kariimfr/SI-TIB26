<?php

namespace App\Exports;

use App\Models\Pelanggaran;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

// FromCollection: mengambil data dalam bentuk Collection.
// WithHeadings: menambahkan judul kolom Excel.
class PelanggaranExport implements FromCollection, WithHeadings
{
    public function __construct(
        private array $filter = [],
        private ?int $penggunaId = null,
        private bool $termasukLaporanDibuat = false,
    ) {}

    public function collection(): Collection
    {
        $query = Pelanggaran::query()
            // with(): mengambil relasi siswa, jenis pelanggaran, dan pelapor.
            ->with(['siswa', 'jenisPelanggaran', 'pelapor'])
            ->latest('tanggal_kejadian');

        // Batasi laporan siswa sesuai akun yang sedang login.
        if ($this->penggunaId !== null) {
            $query->where(function ($builder) {
                // Laporan tentang siswa milik akun ini.
                $builder->whereHas('siswa', function ($siswa) {
                    $siswa->where('pengguna_id', $this->penggunaId);
                });

                // Laporan yang dibuat sendiri ikut diambil, kecuali mode "Riwayat Saya".
                if ($this->termasukLaporanDibuat) {
                    $builder->orWhere('pelapor_id', $this->penggunaId);
                }
            });
        }

        // Filter status.
        if (in_array($this->filter['status'] ?? null, [
            'menunggu',
            'disetujui',
            'ditolak',
        ], true)) {
            $query->where('status', $this->filter['status']);
        }

        // Filter siswa.
        if (! empty($this->filter['siswa_id']) && $this->penggunaId === null) {
            $query->where('siswa_id', $this->filter['siswa_id']);
        }

        // Filter tanggal awal.
        if (! empty($this->filter['dari'])) {
            $query->whereDate('tanggal_kejadian', '>=', $this->filter['dari']);
        }

        // Filter tanggal akhir.
        if (! empty($this->filter['sampai'])) {
            $query->whereDate('tanggal_kejadian', '<=', $this->filter['sampai']);
        }

        return $query->get()->map(function ($pelanggaran, $index) {
            return [
                'no' => $index + 1,
                'nama_siswa' => $pelanggaran->siswa?->nama_siswa ?? '-',
                'jenis_pelanggaran' => $pelanggaran->jenisPelanggaran?->nama_pelanggaran ?? '-',
                'tanggal_kejadian' => $pelanggaran->tanggal_kejadian?->format('d-m-Y H:i') ?? '-',
                'lokasi' => $pelanggaran->lokasi_kejadian,
                'poin' => $pelanggaran->poin_diberikan ?? '-',
                'status' => ucfirst($pelanggaran->status),
                'pelapor' => $pelanggaran->pelapor?->nama ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No.',
            'Nama Siswa',
            'Jenis Pelanggaran',
            'Tanggal Kejadian',
            'Lokasi',
            'Poin',
            'Status',
            'Pelapor',
        ];
    }
}
