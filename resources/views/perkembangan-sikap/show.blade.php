@extends('layouts.app')

@section('title', 'Detail Perkembangan Sikap')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">

        {{-- HEADER HALAMAN --}}
        <div>
            <a href="{{ route('perkembangan-sikap.index') }}"
                class="text-sm font-medium text-emerald-800 hover:text-emerald-900">
                ← Kembali ke Perkembangan Sikap
            </a>

            <div class="mt-3 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">
                        Detail Perkembangan Sikap
                    </h1>

                    <p class="mt-1 text-sm text-slate-500">
                        Informasi lengkap hasil pengamatan sikap siswa.
                    </p>
                </div>

                <a href="{{ route('perkembangan-sikap.edit', $perkembanganSikap->id) }}"
                    class="inline-flex items-center justify-center rounded-xl bg-emerald-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-900">
                    Edit Data
                </a>
            </div>
        </div>

        {{-- INFORMASI SISWA --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-800">
                Informasi Siswa
            </h2>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">

                <div>
                    <p class="text-xs font-medium text-slate-500">Nama Siswa</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $perkembanganSikap->siswa->nama_siswa ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500">NIS</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $perkembanganSikap->siswa->nis ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500">Rombel</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $perkembanganSikap->siswa->rombel ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500">Tanggal Penilaian</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $perkembanganSikap->tanggal_penilaian->format('d F Y') }}
                    </p>
                </div>

            </div>
        </div>

        {{-- HASIL PERKEMBANGAN --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-800">
                Hasil Pengamatan Sikap
            </h2>

            <div class="mt-5 space-y-5">

                <div>
                    <p class="text-xs font-medium text-slate-500">Aspek Sikap</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $perkembanganSikap->aspek_sikap }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500">Hasil Perkembangan</p>

                    <div class="mt-2">
                        @if ($perkembanganSikap->hasil_perkembangan === 'Meningkat')
                            <span class="rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                Meningkat
                            </span>
                        @elseif ($perkembanganSikap->hasil_perkembangan === 'Tetap')
                            <span class="rounded-full bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-700">
                                Tetap
                            </span>
                        @else
                            <span class="rounded-full bg-rose-100 px-3 py-1.5 text-xs font-semibold text-rose-700">
                                {{ $perkembanganSikap->hasil_perkembangan }}
                            </span>
                        @endif
                    </div>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500">Catatan Pengamatan</p>

                    <div class="mt-2 rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-700">
                        {{ $perkembanganSikap->catatan ?: 'Tidak ada catatan pengamatan.' }}
                    </div>
                </div>

            </div>
        </div>

        {{-- INFORMASI TINDAK LANJUT --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-800">
                Tindak Lanjut Terkait
            </h2>

            @if ($perkembanganSikap->tindakLanjut)
                <div class="mt-5 space-y-4">

                    <div>
                        <p class="text-xs font-medium text-slate-500">Jenis Tindak Lanjut</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $perkembanganSikap->tindakLanjut->jenis_tindak_lanjut }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-slate-500">Catatan Tindak Lanjut</p>
                        <p class="mt-1 text-sm text-slate-700">
                            {{ $perkembanganSikap->tindakLanjut->catatan ?: '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-slate-500">Status Tindak Lanjut</p>
                        <p class="mt-1 text-sm font-semibold text-slate-700">
                            {{ ucfirst($perkembanganSikap->tindakLanjut->status) }}
                        </p>
                    </div>

                </div>
            @else
                <p class="mt-4 rounded-xl bg-slate-50 p-4 text-sm text-slate-500">
                    Catatan perkembangan sikap ini tidak dikaitkan dengan tindak lanjut tertentu.
                </p>
            @endif
        </div>

        {{-- INFORMASI PENILAI --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-slate-800">
                Informasi Penilai
            </h2>

            <div class="mt-4">
                <p class="text-xs font-medium text-slate-500">Nama Penilai</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $perkembanganSikap->penilai->nama ?? '-' }}
                </p>
            </div>
        </div>

        {{-- TOMBOL HAPUS --}}
        <div class="flex justify-end border-t border-slate-200 pt-5">
            <form action="{{ route('perkembangan-sikap.destroy', $perkembanganSikap->id) }}" method="POST"
                onsubmit="return confirm('Yakin ingin menghapus catatan perkembangan sikap ini?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                    class="rounded-xl border border-rose-200 px-5 py-3 text-sm font-semibold text-rose-600 transition hover:bg-rose-50">
                    Hapus Catatan
                </button>
            </form>
        </div>

    </div>
@endsection
