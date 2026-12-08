@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('content')
    @php
        $statusInfo = [
            'menunggu' => [
                'label' => 'Menunggu Verifikasi',
                'class' => 'bg-amber-50 text-amber-700 ring-amber-200',
                'dot' => 'bg-amber-500',
                'icon' => '⏳',
                'description' => 'Laporan sedang menunggu pemeriksaan admin.',
            ],
            'disetujui' => [
                'label' => 'Disetujui',
                'class' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                'dot' => 'bg-emerald-500',
                'icon' => '✓',
                'description' => 'Laporan telah diverifikasi dan disetujui.',
            ],
            'ditolak' => [
                'label' => 'Ditolak',
                'class' => 'bg-red-50 text-red-700 ring-red-200',
                'dot' => 'bg-red-500',
                'icon' => '×',
                'description' => 'Laporan tidak disetujui oleh verifikator.',
            ],
        ];

        $status = $statusInfo[$pelanggaran->status] ?? [
            'label' => ucfirst($pelanggaran->status),
            'class' => 'bg-slate-100 text-slate-600 ring-slate-200',
            'dot' => 'bg-slate-400',
            'icon' => '•',
            'description' => 'Status laporan.',
        ];

        $jumlahBukti = $pelanggaran->buktiPelanggaran->count();
    @endphp

    <div class="space-y-6">

        {{-- HEADER --}}
        <section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2 text-sm text-slate-500">
                    <a href="{{ route('pelanggaran.index') }}" class="transition hover:text-emerald-700">
                        Daftar Laporan
                    </a>
                    <span>/</span>
                    <span class="font-medium text-emerald-700">Detail Laporan</span>
                </div>

                <h1 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">
                    Detail Laporan
                    <span class="text-emerald-600">#{{ $pelanggaran->id }}</span>
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Informasi lengkap laporan pelanggaran dan bukti yang dilampirkan.
                </p>
            </div>

            <a href="{{ route('pelanggaran.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                <span>←</span>
                Kembali ke Daftar
            </a>
        </section>

        {{-- STATUS LAPORAN --}}



        {{-- KONTEN UTAMA --}}
        <div class="grid gap-6 lg:grid-cols-2">

            {{-- CARD KIRI: INFORMASI LAPORAN --}}
            <section class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

                {{-- DATA SISWA --}}
                <div>
                    <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM5 21a7 7 0 0114 0H5z" />
                            </svg>
                        </div>

                        <div>
                            <h2 class="font-bold text-slate-800">Informasi Siswa</h2>
                            <p class="text-xs text-slate-500">Data siswa yang dilaporkan</p>
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Nama Siswa</p>
                            <p class="mt-1.5 font-semibold text-slate-800">
                                {{ $pelanggaran->siswa?->nama_siswa ?? 'Tidak tersedia' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">NIS</p>
                            <p class="mt-1.5 font-semibold text-slate-800">
                                {{ $pelanggaran->siswa?->nis ?? '—' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Kelas / Rombel</p>
                            <p class="mt-1.5 font-semibold text-slate-800">
                                {{ $pelanggaran->siswa?->rombel ?: $pelanggaran->siswa?->kelas?->nama_kelas ?? '—' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Jenis Pelanggaran</p>
                            <p class="mt-1.5 font-semibold text-slate-800">
                                {{ $pelanggaran->jenisPelanggaran?->nama_pelanggaran ?? 'Tidak tersedia' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- DETAIL KEJADIAN --}}
                <div class="border-t border-slate-100 pt-5">
                    <div class="mb-5 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                            </svg>
                        </div>

                        <div>
                            <h2 class="font-bold text-slate-800">Detail Kejadian</h2>
                            <p class="text-xs text-slate-500">Informasi waktu dan kronologi pelanggaran</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Tanggal dan Waktu
                                </p>
                                <p class="mt-1.5 font-semibold text-slate-800">
                                    {{ $pelanggaran->tanggal_kejadian?->format('d M Y, H:i') ?? '—' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Lokasi Kejadian
                                </p>
                                <p class="mt-1.5 font-semibold text-slate-800">
                                    {{ $pelanggaran->lokasi_kejadian ?: '—' }}
                                </p>
                            </div>
                        </div>

                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Deskripsi / Kronologi
                            </p>
                            <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-slate-700">
                                {{ $pelanggaran->deskripsi ?: 'Tidak ada deskripsi.' }}
                            </p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                    Poin Pelanggaran
                                </p>
                                <p class="mt-1.5 text-xl font-bold text-emerald-700">
                                    {{ $pelanggaran->poin_diberikan ?? '—' }}
                                    @if (!is_null($pelanggaran->poin_diberikan))
                                        <span class="text-sm font-medium text-slate-500">Poin</span>
                                    @endif
                                </p>
                            </div>

                            @unless (auth()->user()->hasRole('siswa'))
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                        Nama Pelapor
                                    </p>
                                    <p class="mt-1.5 font-semibold text-slate-800">
                                        {{ $pelanggaran->pelapor?->nama ?? 'Tidak tersedia' }}
                                    </p>
                                </div>
                            @endunless
                        </div>
                    </div>
                </div>

                {{-- INFORMASI VERIFIKASI --}}
                @if ($pelanggaran->validator || $pelanggaran->alasan_penolakan)
                    <div class="border-t border-slate-100 pt-5">
                        <h2 class="font-bold text-slate-800">Informasi Verifikasi</h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Catatan dari proses pemeriksaan laporan
                        </p>

                        <div class="mt-4 space-y-4">
                            @if ($pelanggaran->validator)
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                        Diverifikasi Oleh
                                    </p>
                                    <p class="mt-1.5 font-semibold text-slate-800">
                                        {{ $pelanggaran->validator->nama }}
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $pelanggaran->tanggal_verifikasi?->format('d M Y, H:i') ?? 'Waktu tidak tersedia' }}
                                    </p>
                                </div>
                            @endif

                            @if ($pelanggaran->alasan_penolakan)
                                <div class="rounded-xl border border-red-100 bg-red-50 p-4">
                                    <p class="text-sm font-semibold text-red-700">Alasan Penolakan</p>
                                    <p class="mt-2 whitespace-pre-line break-words text-sm leading-6 text-red-600">
                                        {{ $pelanggaran->alasan_penolakan }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </section>

            {{-- CARD KANAN: BUKTI DAN VERIFIKASI --}}
            <section class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

                {{-- BUKTI LAPORAN --}}
                <div>
                    <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 text-cyan-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M15.5 6.5l-7 7a2.12 2.12 0 003 3l7-7a4.24 4.24 0 00-6-6l-7 7a6.36 6.36 0 009 9l5-5" />
                            </svg>
                        </div>

                        <div>
                            <h2 class="font-bold text-slate-800">Bukti Laporan</h2>
                            <p class="text-xs text-slate-500">
                                {{ $jumlahBukti }} file terlampir
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @forelse ($pelanggaran->buktiPelanggaran as $bukti)
                            <a href="{{ route('pelanggaran.bukti', [$pelanggaran, $bukti]) }}"
                                class="group flex items-center gap-3 rounded-xl border border-slate-200 p-3 transition hover:border-emerald-300 hover:bg-emerald-50">

                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zM14 2v6h6M8 13h8M8 17h8" />
                                    </svg>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-slate-700 group-hover:text-emerald-700">
                                        {{ $bukti->nama_file }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ number_format($bukti->ukuran_file / 1024, 1) }} KB
                                    </p>
                                </div>

                                <span class="shrink-0 text-xs font-semibold text-emerald-600">
                                    Buka →
                                </span>
                            </a>
                        @empty
                            <div
                                class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center">
                                <p class="text-sm font-medium text-slate-500">
                                    Belum ada bukti laporan.
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    Pelapor tidak melampirkan file bukti.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- PANEL VERIFIKASI --}}
                @can('verify', $pelanggaran)
                    @if ($pelanggaran->status === 'menunggu')
                        <div class="border-t border-slate-100 pt-5">
                            <div class="mb-4">
                                <h2 class="font-bold text-slate-800">Verifikasi Laporan</h2>
                                <p class="mt-1 text-xs text-slate-500">
                                    Periksa informasi sebelum menentukan keputusan.
                                </p>
                            </div>

                            <form method="POST" action="{{ route('pelanggaran.verifikasi', $pelanggaran) }}"
                                class="space-y-5">
                                @csrf

                                <div>
                                    <label for="keputusan" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Keputusan Verifikasi
                                    </label>

                                    <select id="keputusan" name="keputusan"
                                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                        <option value="setujui" @selected(old('keputusan', 'setujui') === 'setujui')>
                                            Setujui Laporan
                                        </option>
                                        <option value="tolak" @selected(old('keputusan') === 'tolak')>
                                            Tolak Laporan
                                        </option>
                                    </select>
                                </div>

                                <div id="field-alasan" class="hidden">
                                    <label for="alasan-penolakan" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Alasan Penolakan
                                    </label>

                                    <textarea id="alasan-penolakan" name="alasan_penolakan" rows="4"
                                        placeholder="Tuliskan alasan mengapa laporan ditolak..."
                                        class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">{{ old('alasan_penolakan') }}</textarea>

                                    <p class="mt-1.5 text-xs text-slate-400">
                                        Alasan wajib diisi jika laporan ditolak.
                                    </p>

                                    @error('alasan_penolakan')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="rounded-xl bg-amber-50 p-3">
                                    <p class="text-xs leading-5 text-amber-700">
                                        Pastikan data siswa, kronologi, dan bukti sudah diperiksa sebelum menyimpan keputusan.
                                    </p>
                                </div>

                                <button type="submit"
                                    class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                                    Simpan Keputusan
                                </button>
                            </form>
                        </div>
                    @endif
                @endcan

                {{-- RINGKASAN --}}
                <div class="border-t border-slate-100 pt-5">
                    <h2 class="font-bold text-slate-800">Ringkasan Laporan</h2>

                    <div class="mt-4 space-y-4">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-sm text-slate-500">ID Laporan</span>
                            <span class="text-sm font-semibold text-slate-700">#{{ $pelanggaran->id }}</span>
                        </div>

                        <div class="h-px bg-slate-100"></div>

                        <div class="flex items-center justify-between gap-3">
                            <span class="text-sm text-slate-500">Status</span>
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $status['class'] }}">
                                {{ $status['label'] }}
                            </span>
                        </div>

                        <div class="h-px bg-slate-100"></div>

                        <div class="flex items-center justify-between gap-3">
                            <span class="text-sm text-slate-500">Jumlah Bukti</span>
                            <span class="text-sm font-semibold text-slate-700">{{ $jumlahBukti }} file</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>


        {{-- SCRIPT VERIFIKASI --}}
        @can('verify', $pelanggaran)
            @if ($pelanggaran->status === 'menunggu')
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const keputusan = document.getElementById('keputusan');
                        const fieldAlasan = document.getElementById('field-alasan');
                        const alasan = document.getElementById('alasan-penolakan');

                        if (!keputusan || !fieldAlasan || !alasan) {
                            return;
                        }

                        function perbaruiFieldAlasan() {
                            const ditolak = keputusan.value === 'tolak';

                            fieldAlasan.classList.toggle('hidden', !ditolak);
                            alasan.required = ditolak;
                        }

                        keputusan.addEventListener('change', perbaruiFieldAlasan);
                        perbaruiFieldAlasan();
                    });
                </script>
            @endif
        @endcan
    @endsection
