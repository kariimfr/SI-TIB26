<?php

namespace App\Http\Controllers\Pelanggaran;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pelanggaran\CariSiswaRequest;
use App\Http\Requests\Pelanggaran\StorePelanggaranRequest;
use App\Http\Requests\Pelanggaran\VerifikasiPelanggaranRequest;
use App\Models\BuktiPelanggaran;
use App\Models\JenisPelanggaran;
use App\Models\Pelanggaran;
use App\Services\PelanggaranService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PelanggaranController extends Controller
{
    public function __construct(private PelanggaranService $service) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Pelanggaran::class);

        $pengguna = $request->user();
        $status = $request->input('status');

        $query = Pelanggaran::query()
            ->with(['siswa', 'jenisPelanggaran', 'pelapor'])
            ->latest('tanggal_kejadian');

        if ($pengguna->hasRole('siswa')) {
            $query->whereHas('siswa', fn($builder) => $builder->where('pengguna_id', $pengguna->id));
        }

        if (in_array($status, ['menunggu', 'disetujui', 'ditolak'], true)) {
            $query->where('status', $status);
        }

        if ($request->filled('siswa_id') && ! $pengguna->hasRole('siswa')) {
            $query->where('siswa_id', $request->integer('siswa_id'));
        }

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_kejadian', '>=', $request->input('dari'));
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_kejadian', '<=', $request->input('sampai'));
        }

        return view('pelanggaran.index', [
            'pelanggarans' => $query->paginate(15)->withQueryString(),
            'jenisPelanggaran' => JenisPelanggaran::where('status', 'aktif')->pluck('nama_pelanggaran', 'id'),
            'filter' => $request->only(['status', 'siswa_id', 'dari', 'sampai']),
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
}
