<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Pelanggaran;
use App\Models\PerkembanganSikap;
use App\Models\Siswa;
use App\Models\TindakLanjut;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pengguna = auth()->user();

        $bisaLihat = $pengguna->can('viewAny', Pelanggaran::class);

        // Admin tetap melihat seluruh laporan, walaupun akunnya juga punya role siswa.
        $hanyaSiswa = $pengguna->hasRole('siswa') && ! $pengguna->hasRole('admin');
        $lingkupSendiri = $hanyaSiswa || ! $bisaLihat;

        $siswaSendiri = ! $pengguna->hasRole('admin')
            && ($pengguna->hasRole('siswa')
                || $pengguna->permintaan_role === 'siswa'
                || $pengguna->siswa()->exists());

        $query = Pelanggaran::query()
            ->with(['siswa', 'jenisPelanggaran', 'pelapor']);

        if ($bisaLihat && $hanyaSiswa) {
            // Siswa melihat laporan tentang dirinya dan laporan yang ia buat sendiri.
            $query->where(function ($builder) use ($pengguna): void {
                $builder->where('pelapor_id', $pengguna->id)
                    ->orWhereHas('siswa', function ($siswa) use ($pengguna): void {
                        $siswa->where('pengguna_id', $pengguna->id);
                    });
            });
        } elseif (! $bisaLihat) {
            $query->where(function ($builder) use ($pengguna): void {
                $builder->where('pelapor_id', $pengguna->id)
                    ->orWhereHas(
                        'siswa',
                        fn($siswa) => $siswa->where('pengguna_id', $pengguna->id)
                    );
            });
        }

        $total = (clone $query)->count();
        $menunggu = (clone $query)->where('status', 'menunggu')->count();
        $disetujui = (clone $query)->where('status', 'disetujui')->count();

        $totalPoin = (clone $query)
            ->where('status', 'disetujui')
            ->sum('poin_diberikan');

        $terbaru = (clone $query)
            ->latest('tanggal_kejadian')
            ->latest('id')
            ->limit(5)
            ->get();

        // Data perkembangan sikap untuk dashboard siswa.
        $perkembangan = [];

        if ($siswaSendiri) {
            $milikSiswa = fn($builder) => $builder->where('pengguna_id', $pengguna->id);

            $tindakLanjutQuery = TindakLanjut::query()
                ->whereHas('pelanggaran.siswa', $milikSiswa);

            $penilaianQuery = PerkembanganSikap::query()
                ->whereHas('siswa', $milikSiswa);

            $distribusi = (clone $penilaianQuery)
                ->selectRaw('hasil_perkembangan, COUNT(*) as jumlah')
                ->groupBy('hasil_perkembangan')
                ->pluck('jumlah', 'hasil_perkembangan');

            $bobot = [
                'belum terlihat perubahan' => 0,
                'mulai menunjukkan perubahan' => 50,
                'berkembang baik' => 100,
            ];

            $totalPenilaian = $distribusi->sum();

            $nilaiPerkembangan = $distribusi->reduce(
                fn($carry, $jumlah, $hasil) => $carry + ($bobot[$hasil] ?? 0) * $jumlah,
                0
            );

            $perkembangan = [
                'tindak_lanjut_total' => (clone $tindakLanjutQuery)->count(),
                'tindak_lanjut_selesai' => (clone $tindakLanjutQuery)
                    ->where('status', 'selesai')
                    ->count(),
                'total_penilaian' => $totalPenilaian,
                'persentase' => $totalPenilaian > 0
                    ? (int) round($nilaiPerkembangan / $totalPenilaian)
                    : 0,
                'distribusi' => $distribusi,
                'terbaru' => (clone $penilaianQuery)
                    ->latest('tanggal_penilaian')
                    ->limit(3)
                    ->get([
                        'aspek_sikap',
                        'catatan',
                        'hasil_perkembangan',
                        'tanggal_penilaian',
                    ]),
            ];
        }

        // Analisis khusus dashboard Admin.
        $adminDashboard = null;

        if ($pengguna->hasRole('admin')) {
            $awalBulan = Carbon::now()->startOfMonth()->subMonths(5);

            $trenPelanggaran = collect(range(0, 5))->map(function ($index) use ($awalBulan) {
                $bulan = $awalBulan->copy()->addMonths($index);

                return [
                    'label' => $bulan->translatedFormat('M'),
                    'jumlah' => Pelanggaran::query()
                        ->whereYear('tanggal_kejadian', $bulan->year)
                        ->whereMonth('tanggal_kejadian', $bulan->month)
                        ->count(),
                ];
            });

            $jenisTerbanyak = Pelanggaran::query()
                ->select('jenis_pelanggaran_id')
                ->selectRaw('COUNT(*) as jumlah')
                ->with('jenisPelanggaran:id,nama_pelanggaran')
                ->groupBy('jenis_pelanggaran_id')
                ->orderByDesc('jumlah')
                ->limit(5)
                ->get();

            $adminDashboard = [
                'total_siswa' => Siswa::where('status', 'aktif')->count(),
                'total_guru' => Guru::count(),
                'tren' => $trenPelanggaran,
                'jenis_terbanyak' => $jenisTerbanyak,
                'maksimum_tren' => max(1, $trenPelanggaran->max('jumlah')),
            ];
        }

        return view('dashboard', compact(
            'total',
            'menunggu',
            'disetujui',
            'totalPoin',
            'terbaru',
            'lingkupSendiri',
            'siswaSendiri',
            'perkembangan',
            'adminDashboard',
        ));
    }
}
