<?php

namespace App\Http\Controllers;

use App\Models\PerkembanganSikap;
use App\Models\Siswa;
use App\Models\TindakLanjut;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PerkembanganSikapController extends Controller
{
    /**
     * Menampilkan semua data perkembangan sikap.
     */

    /**
     * Menampilkan data perkembangan sikap beserta filter.
     */
    public function index(Request $request): View
    {
        $query = PerkembanganSikap::with([
            'siswa.pengguna',
            'tindakLanjut',
            'penilai',
        ])->latest('tanggal_penilaian');

        // Filter hasil perkembangan.
        if ($request->filled('hasil_perkembangan')) {
            $query->where(
                'hasil_perkembangan',
                $request->input('hasil_perkembangan')
            );
        }

        // Filter berdasarkan ID siswa.
        if ($request->filled('siswa_id')) {
            $query->where('siswa_id', $request->integer('siswa_id'));
        }

        // Filter tanggal awal penilaian.
        if ($request->filled('dari')) {
            $query->whereDate(
                'tanggal_penilaian',
                '>=',
                $request->input('dari')
            );
        }

        // Filter tanggal akhir penilaian.
        if ($request->filled('sampai')) {
            $query->whereDate(
                'tanggal_penilaian',
                '<=',
                $request->input('sampai')
            );
        }

        // Menampilkan data dengan pagination.
        $dataPerkembangan = $query
            ->paginate(10)
            ->withQueryString();

        return view('perkembangan-sikap.index', compact(
            'dataPerkembangan'
        ));
    }


    /**
     * Menampilkan form untuk menambahkan perkembangan sikap.
     */
    public function create(): View
    {
        // Mengambil semua data siswa.
        $dataSiswa = Siswa::with('pengguna')
            ->orderBy('id')
            ->get();

        // Mengambil tindak lanjut dari pelanggaran yang disetujui.
        $dataTindakLanjut = TindakLanjut::with([
            'pelanggaran.siswa.pengguna',
        ])
            ->whereHas('pelanggaran', function ($query) {
                $query->where('status', 'disetujui');
            })
            ->latest()
            ->get();

        return view('perkembangan-sikap.create', compact(
            'dataSiswa',
            'dataTindakLanjut'
        ));
    }

    /**
     * Menyimpan data perkembangan sikap.
     */
    public function store(Request $request): RedirectResponse
    {
        // Memeriksa data yang dikirim dari form.
        $data = $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id'],
            'tindak_lanjut_id' => ['nullable', 'exists:tindak_lanjut,id'],
            'tanggal_penilaian' => ['required', 'date'],
            'aspek_sikap' => ['required', 'string', 'max:100'],
            'catatan' => ['nullable', 'string'],
            'hasil_perkembangan' => ['required', 'string', 'max:100'],
        ]);

        // Memastikan tindak lanjut sesuai dengan siswa yang dipilih.
        if (! empty($data['tindak_lanjut_id'])) {
            $tindakLanjutValid = TindakLanjut::where('id', $data['tindak_lanjut_id'])
                ->whereHas('pelanggaran', function ($query) use ($data) {
                    $query->where('siswa_id', $data['siswa_id'])
                        ->where('status', 'disetujui');
                })
                ->exists();

            if (! $tindakLanjutValid) {
                throw ValidationException::withMessages([
                    'tindak_lanjut_id' => 'Tindak lanjut tidak sesuai dengan siswa yang dip qilih.',
                ]);
            }
        }

        // Mengambil ID pengguna yang sedang login sebagai penilai.
        $data['penilai_id'] = auth()->id();

        PerkembanganSikap::create($data);

        return redirect()
            ->route('perkembangan-sikap.index')
            ->with('success', 'Catatan perkembangan sikap berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail perkembangan sikap.
     */
    public function show(PerkembanganSikap $perkembanganSikap): View
    {
        $perkembanganSikap->load([
            'siswa.pengguna',
            'tindakLanjut',
            'penilai',
        ]);

        return view('perkembangan-sikap.show', compact('perkembanganSikap'));
    }

    /**
     * Menampilkan form untuk mengedit perkembangan sikap.
     */
    public function edit(PerkembanganSikap $perkembanganSikap): View
    {
        $dataSiswa = Siswa::with('pengguna')
            ->orderBy('id')
            ->get();

        $dataTindakLanjut = TindakLanjut::with([
            'pelanggaran.siswa.pengguna',
        ])
            ->whereHas('pelanggaran', function ($query) {
                $query->where('status', 'disetujui');
            })
            ->latest()
            ->get();

        return view('perkembangan-sikap.edit', compact(
            'perkembanganSikap',
            'dataSiswa',
            'dataTindakLanjut'
        ));
    }

    /**
     * Memperbarui data perkembangan sikap.
     */
    public function update(Request $request, PerkembanganSikap $perkembanganSikap): RedirectResponse
    {
        $data = $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id'],
            'tindak_lanjut_id' => ['nullable', 'exists:tindak_lanjut,id'],
            'tanggal_penilaian' => ['required', 'date'],
            'aspek_sikap' => ['required', 'string', 'max:100'],
            'catatan' => ['nullable', 'string'],
            'hasil_perkembangan' => ['required', 'string', 'max:100'],
        ]);

        // Memastikan tindak lanjut sesuai dengan siswa yang dipilih.
        if (! empty($data['tindak_lanjut_id'])) {
            $tindakLanjutValid = TindakLanjut::where('id', $data['tindak_lanjut_id'])
                ->whereHas('pelanggaran', function ($query) use ($data) {
                    $query->where('siswa_id', $data['siswa_id'])
                        ->where('status', 'disetujui');
                })
                ->exists();

            if (! $tindakLanjutValid) {
                throw ValidationException::withMessages([
                    'tindak_lanjut_id' => 'Tindak lanjut tidak sesuai dengan siswa yang dipilih.',
                ]);
            }
        }

        // Memperbarui data tanpa mengubah penilai awal.
        $perkembanganSikap->update($data);

        return redirect()
            ->route('perkembangan-sikap.index')
            ->with('success', 'Catatan perkembangan sikap berhasil diperbarui.');
    }

    /**
     * Menghapus data perkembangan sikap.
     */
    public function destroy(
        PerkembanganSikap $perkembanganSikap
    ): RedirectResponse {
        $perkembanganSikap->delete();

        return redirect()
            ->route('perkembangan-sikap.index')
            ->with('success', 'Catatan perkembangan sikap berhasil dihapus.');
    }
}
