<?php

namespace App\Http\Controllers\Pelanggaran;

use App\Exports\PelanggaranExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pelanggaran\CariSiswaRequest;
use App\Http\Requests\Pelanggaran\StorePelanggaranRequest;
use App\Http\Requests\Pelanggaran\VerifikasiPelanggaranRequest;
use App\Models\BuktiPelanggaran;
use App\Models\JenisPelanggaran;
use App\Models\Pelanggaran;
use App\Services\PelanggaranService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class PelanggaranController extends Controller
{
    public function __construct(private PelanggaranService $service) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Pelanggaran::class);

        $pengguna = $request->user();
        $status = $request->input('status');
        $scope = $request->input('scope');

        // Admin tetap melihat seluruh laporan, walaupun akunnya juga punya role siswa.
        $hanyaSiswa = $pengguna->hasRole('siswa') && ! $pengguna->hasRole('admin');

        $query = Pelanggaran::query()
            ->with(['siswa', 'jenisPelanggaran', 'pelapor'])
            ->latest('tanggal_kejadian');

        if ($hanyaSiswa) {
            $query->where(function ($builder) use ($pengguna, $hanyaSiswa, $scope): void {
                // Laporan tentang siswa milik akun ini.
                $builder->whereHas('siswa', function ($siswa) use ($pengguna): void {
                    $siswa->where('pengguna_id', $pengguna->id);
                });

                // Di daftar utama, siswa juga melihat laporan yang ia buat sendiri.
                // "Riwayat Saya" (scope=saya) tetap hanya laporan tentang dirinya.
                if ($hanyaSiswa && $scope !== 'saya') {
                    $builder->orWhere('pelapor_id', $pengguna->id);
                }
            });
        }

        if (in_array($status, ['menunggu', 'disetujui', 'ditolak'], true)) {
            $query->where('status', $status);
        }

        if ($request->filled('siswa_id') && ! $hanyaSiswa) {
            $query->where('siswa_id', $request->integer('siswa_id'));
        }

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_kejadian', '>=', $request->input('dari'));
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_kejadian', '<=', $request->input('sampai'));
        }

        return view('pelanggaran.index', [
            // paginate() membagi daftar panjang menjadi beberapa halaman
            'pelanggarans' => $query->paginate(15)->withQueryString(),
            'jenisPelanggaran' => JenisPelanggaran::where('status', 'aktif')->pluck('nama_pelanggaran', 'id'),
            'filter' => $request->only(['status', 'siswa_id', 'dari', 'sampai']),
            'scope' => $scope,
        ]);
    }

    public function create(): View|RedirectResponse
    {
        $this->authorize('create', Pelanggaran::class);

        return view('pelanggaran.form', [
            'pelanggaran' => null,
            'siswaAwal' => null,
            'jenisPelanggaran' => JenisPelanggaran::where('status', 'aktif')->pluck('nama_pelanggaran', 'id'),
            'maksimumBukti' => (int) config('kebijakan.bukti.maksimum_kb', 5120),
        ]);
    }

    public function store(StorePelanggaranRequest $request): RedirectResponse
    {
        $this->authorize('create', Pelanggaran::class);

        $pelanggaran = $this->service->buat(
            $request->validated(),
            $request->user(),
            $request->file('bukti') ?? [],
        );

        return redirect()->route('pelanggaran.show', $pelanggaran)
            ->with('status', 'Laporan berhasil dibuat dan menunggu verifikasi.');
    }

    public function show(Pelanggaran $pelanggaran): View
    {
        $this->authorize('view', $pelanggaran);

        return view('pelanggaran.show', [
            'pelanggaran' => $pelanggaran->load(['siswa.kelas', 'jenisPelanggaran', 'pelapor', 'validator', 'buktiPelanggaran.uploadedBy']),
        ]);
    }

    public function cariSiswa(CariSiswaRequest $request): JsonResponse
    {
        return response()->json(
            $this->service->cariSiswa($request->input('q'), $request->user()),
        );
    }

    public function verifikasi(VerifikasiPelanggaranRequest $request, Pelanggaran $pelanggaran): RedirectResponse
    {
        $data = $request->validated();

        if ($data['keputusan'] === 'setujui') {
            $this->service->setujui($pelanggaran, $request->user());
            $pesan = 'Laporan disetujui dan poin tersimpan.';
        } else {
            $this->service->tolak($pelanggaran, $request->user(), $data['alasan_penolakan']);
            $pesan = 'Laporan ditolak.';
        }

        return redirect()->route('pelanggaran.show', $pelanggaran)->with('status', $pesan);
    }

    public function unduhBukti(Pelanggaran $pelanggaran, BuktiPelanggaran $bukti)
    {
        abort_unless($bukti->pelanggaran_id === $pelanggaran->id, 404);

        $this->authorize('downloadBukti', $pelanggaran);

        return Storage::disk('local')->download($bukti->path_file, $bukti->nama_file);
    }

    public function exportExcel(Request $request)
    {
        $this->authorize('viewAny', Pelanggaran::class);

        $pengguna = $request->user();

        // Mengambil filter yang digunakan pada halaman daftar laporan.
        $filter = $request->only([
            'status',
            'siswa_id',
            'dari',
            'sampai',
        ]);

        // Admin tetap mengekspor seluruh laporan, walaupun akunnya juga punya role siswa.
        $hanyaSiswa = $pengguna->hasRole('siswa') && ! $pengguna->hasRole('admin');
        $scopeSaya = $request->input('scope') === 'saya';

        // Siswa (atau mode riwayat "saya") hanya mengekspor laporan tentang dirinya.
        $penggunaId = ($hanyaSiswa || $scopeSaya) ? $pengguna->id : null;

        // Di daftar utama, laporan yang dibuat siswa sendiri juga ikut diekspor.
        $termasukLaporanDibuat = $hanyaSiswa && ! $scopeSaya;

        return Excel::download(
            new PelanggaranExport($filter, $penggunaId, $termasukLaporanDibuat),
            'laporan-pelanggaran-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $this->authorize('viewAny', Pelanggaran::class);

        $pengguna = $request->user();
        $filter = $request->only(['status', 'siswa_id', 'dari', 'sampai']);

        $hanyaSiswa = $pengguna->hasRole('siswa') && ! $pengguna->hasRole('admin');
        $scopeSaya = $request->input('scope') === 'saya';

        $penggunaId = ($hanyaSiswa || $scopeSaya) ? $pengguna->id : null;
        $termasukLaporanDibuat = $hanyaSiswa && ! $scopeSaya;

        $rows = (new PelanggaranExport($filter, $penggunaId, $termasukLaporanDibuat))->collection();

        return Pdf::loadView('exports.pelanggaran-pdf', [
            'rows' => $rows,
            'tanggalCetak' => now()->format('d-m-Y H:i'),
        ])->setPaper('a4', 'landscape')
            ->download('laporan-pelanggaran-' . now()->format('Y-m-d') . '.pdf');
    }
}
