@extends('layouts.app')

@section('title', ($scope ?? null) === 'saya' ? 'Riwayat Saya' : 'Daftar Laporan')

@section('content')
    @php
        $modeRiwayat = ($scope ?? null) === 'saya';

        // Mengatur warna dan nama untuk setiap status laporan.
        $daftarStatus = [
            'menunggu' => [
                'label' => 'Menunggu',
                'badge' => 'bg-amber-50 text-amber-700 ring-amber-200',
                'titik' => 'bg-amber-500',
            ],
            'disetujui' => [
                'label' => 'Disetujui',
                'badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                'titik' => 'bg-emerald-500',
            ],
            'ditolak' => [
                'label' => 'Ditolak',
                'badge' => 'bg-rose-50 text-rose-700 ring-rose-200',
                'titik' => 'bg-rose-500',
            ],
        ];

        // Menghitung jumlah laporan yang sedang ditampilkan.
        $jumlahDitampilkan = $pelanggarans->count();
        $jumlahSemua = $pelanggarans->total();

        // Mengetahui apakah ada filter yang sedang digunakan.
        $filterAktif = collect($filter ?? [])
            ->filter(fn($nilai) => $nilai !== null && $nilai !== '')
            ->isNotEmpty();
    @endphp

    <div class="space-y-5">

        {{-- HEADER HALAMAN --}}
        <section class="relative overflow-hidden rounded-3xl border border-emerald-200/70 bg-white p-5 shadow-sm sm:p-6">
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-emerald-50 via-white to-teal-50"></div>

            <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div
                        class="mb-2 inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">
                        <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                        Sistem Pelaporan SI-TIB
                    </div>

                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                        @if ($modeRiwayat && auth()->user()->hasRole('guru'))
                            Riwayat Siswa
                        @elseif ($modeRiwayat)
                            Riwayat Saya
                        @else
                            Daftar Laporan
                        @endif
                    </h1>

                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600">
                        @if ($modeRiwayat && auth()->user()->hasRole('guru'))
                            Riwayat laporan pelanggaran siswa.
                        @elseif ($modeRiwayat)
                            Riwayat laporan pelanggaran yang berkaitan dengan Anda.
                        @else
                            Lihat dan kelola laporan pelanggaran siswa berdasarkan status,
                            identitas siswa, dan tanggal kejadian.
                        @endif
                    </p>
                </div>

                @unless (auth()->user()->hasRole('admin'))
                    @can('create', App\Models\Pelanggaran::class)
                        <a href="{{ route('pelanggaran.create') }}"
                            @unless ($modeRiwayat)
                            class="inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                            </svg>
                            Buat Laporan
                            @endunless
                            </a>
                        @endcan
                    @endunless
            </div>
        </section>

        {{-- INFORMASI JUMLAH LAPORAN --}}

        {{-- PANEL FILTER --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div
                class="flex flex-col gap-2 border-b border-slate-100 bg-slate-50/70 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <div class="flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16M7 12h10m-7 7h4" />
                        </svg>
                    </span>

                    <div>
                        <h2 class="text-sm font-semibold text-slate-900">Filter Laporan</h2>
                        <p class="text-xs text-slate-500">Atur pencarian berdasarkan informasi laporan.</p>
                    </div>
                </div>

                @if ($filterAktif)
                    <span
                        class="inline-flex w-fit items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-200">
                        Filter sedang digunakan
                    </span>
                @endif
            </div>

            <form method="GET" action="{{ route('pelanggaran.index') }}" class="space-y-4 p-4 sm:p-5">
                @if (($scope ?? null) === 'saya')
                    <input type="hidden" name="scope" value="saya">
                @endif
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                    {{-- Filter status --}}
                    <div>
                        <label for="filter-status" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Status laporan
                        </label>

                        <select id="filter-status" name="status"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                            <option value="">Semua status</option>

                            @foreach (['menunggu', 'disetujui', 'ditolak'] as $opsi)
                                <option value="{{ $opsi }}" @selected(($filter['status'] ?? '') === $opsi)>
                                    {{ ucfirst($opsi) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter siswa --}}
                    @unless (auth()->user()->hasRole('siswa'))
                        <div>
                            <label for="filter-siswa" class="mb-1.5 block text-xs font-semibold text-slate-700">
                                ID Siswa
                            </label>

                            <input id="filter-siswa" type="number" name="siswa_id" value="{{ $filter['siswa_id'] ?? '' }}"
                                placeholder="Masukkan ID siswa"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                        </div>
                    @endunless

                    {{-- Filter tanggal awal --}}
                    <div>
                        <label for="filter-dari" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Dari tanggal
                        </label>

                        <input id="filter-dari" type="date" name="dari" value="{{ $filter['dari'] ?? '' }}"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    </div>

                    {{-- Filter tanggal akhir --}}
                    <div>
                        <label for="filter-sampai" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Sampai tanggal
                        </label>

                        <input id="filter-sampai" type="date" name="sampai" value="{{ $filter['sampai'] ?? '' }}"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    </div>
                </div>

                {{-- Tombol filter --}}
                <div
                    class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                    {{-- <a href="{{ route('pelanggaran.index') }}"
                        class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M5.5 15a7 7 0 1 0 .5-7" />
                        </svg>
                        Reset Filter
                    </a> --}}
                    <a href="{{ auth()->user()->hasRole('guru') && $modeRiwayat
                        ? route('pelanggaran.index', ['scope' => 'saya'])
                        : route('pelanggaran.index') }}"
                        class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M5.5 15a7 7 0 1 0 .5-7" />
                        </svg>Reset Filter
                    </a>

                    <button type="submit"
                        class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16 16 4 4" />
                        </svg>
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </section>

        {{-- DAFTAR LAPORAN --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- Judul daftar --}}
            <div
                class="flex flex-col gap-2 border-b border-slate-100 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">
                        {{ $modeRiwayat ? 'Data Riwayat Pelanggaran' : 'Data Laporan Pelanggaran' }}</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Daftar laporan yang dapat Anda akses.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('pelanggaran.export.excel', request()->query()) }}"
                        class="inline-flex h-9 items-center rounded-lg border border-slate-200 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-50">Unduh
                        Excel</a>
                    <a href="{{ route('pelanggaran.export.pdf', request()->query()) }}"
                        class="inline-flex h-9 items-center rounded-lg bg-emerald-700 px-3 text-xs font-semibold text-white hover:bg-emerald-800">Unduh
                        PDF</a>
                    <span
                        class="inline-flex w-fit items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        {{ number_format($jumlahSemua) }} data
                    </span>
                </div>
            </div>

            @if ($pelanggarans->isEmpty())

                {{-- Tampilan jika belum ada laporan --}}
                <div class="px-5 py-12 text-center">
                    <span
                        class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m2-15H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2Z" />
                        </svg>
                    </span>

                    <h3 class="mt-4 text-base font-semibold text-slate-900">
                        Belum ada laporan
                    </h3>

                    <p class="mx-auto mt-1 max-w-md text-sm text-slate-500">
                        Belum ada data laporan yang dapat ditampilkan.
                        Jika menggunakan filter, coba ubah atau hapus filter tersebut.
                    </p>

                    <div class="mt-5 flex flex-col justify-center gap-2 sm:flex-row">
                        @if ($filterAktif)
                            <a href="{{ route('pelanggaran.index') }}"
                                class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 px-4 text-sm font-medium text-slate-700 hover:bg-slate-50">
                                Hapus Filter
                            </a>
                        @endif

                        @unless (auth()->user()->hasRole('admin'))
                            @can('create', App\Models\Pelanggaran::class)
                                <a href="{{ route('pelanggaran.create') }}"
                                    class="inline-flex h-10 items-center justify-center rounded-xl bg-emerald-700 px-4 text-sm font-semibold text-white hover:bg-emerald-800">
                                    Buat Laporan
                                </a>
                            @endcan
                        @endunless
                    </div>
                </div>
            @else
                {{-- KARTU LAPORAN UNTUK HP --}}
                <div class="space-y-3 p-3 md:hidden">
                    @foreach ($pelanggarans as $pelanggaran)
                        @php
                            $status = $daftarStatus[$pelanggaran->status] ?? [
                                'label' => ucfirst($pelanggaran->status),
                                'badge' => 'bg-slate-100 text-slate-600 ring-slate-200',
                                'titik' => 'bg-slate-400',
                            ];
                        @endphp

                        <article
                            class="rounded-xl border border-slate-200 bg-white p-4 transition hover:border-emerald-200 hover:bg-emerald-50/20">

                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900">
                                        {{ $pelanggaran->siswa?->nama_siswa ?? 'Nama siswa tidak tersedia' }}
                                    </p>

                                    <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                        {{ $pelanggaran->jenisPelanggaran?->nama_pelanggaran ?? 'Jenis pelanggaran tidak tersedia' }}
                                    </p>
                                </div>

                                <span
                                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 {{ $status['badge'] }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $status['titik'] }}"></span>
                                    {{ $status['label'] }}
                                </span>
                            </div>

                            <div class="mt-4 grid grid-cols-2 gap-3 border-t border-slate-100 pt-3">
                                <div>
                                    <p class="text-[11px] text-slate-500">Tanggal kejadian</p>
                                    <p class="mt-1 text-xs font-semibold text-slate-800">
                                        {{ $pelanggaran->tanggal_kejadian?->format('d M Y') ?? '—' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-[11px] text-slate-500">Poin pelanggaran</p>
                                    <p class="mt-1 text-xs font-semibold text-slate-800">
                                        {{ $pelanggaran->poin_diberikan ?? '—' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-3 border-t border-slate-100 pt-3">
                                <a href="{{ route('pelanggaran.show', $pelanggaran) }}"
                                    class="inline-flex min-h-9 w-full items-center justify-center gap-2 rounded-lg bg-emerald-50 px-3 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100">
                                    Lihat Detail Laporan
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- TABEL LAPORAN UNTUK DESKTOP --}}
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-100 bg-slate-50/80 text-xs font-semibold text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Siswa</th>
                                <th class="px-4 py-3.5">Jenis Pelanggaran</th>
                                <th class="px-4 py-3.5">Tanggal Kejadian</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-4 py-3.5">Poin</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach ($pelanggarans as $pelanggaran)
                                @php
                                    $status = $daftarStatus[$pelanggaran->status] ?? [
                                        'label' => ucfirst($pelanggaran->status),
                                        'badge' => 'bg-slate-100 text-slate-600 ring-slate-200',
                                        'titik' => 'bg-slate-400',
                                    ];
                                @endphp

                                <tr class="transition hover:bg-emerald-50/30">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-800">
                                            {{ $pelanggaran->siswa?->nama_siswa ?? 'Nama siswa tidak tersedia' }}
                                        </p>
                                    </td>

                                    <td class="px-4 py-4 text-slate-600">
                                        {{ $pelanggaran->jenisPelanggaran?->nama_pelanggaran ?? 'Jenis tidak tersedia' }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-slate-600">
                                        {{ $pelanggaran->tanggal_kejadian?->format('d M Y') ?? '—' }}
                                    </td>

                                    <td class="px-4 py-4">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 {{ $status['badge'] }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $status['titik'] }}"></span>
                                            {{ $status['label'] }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 font-semibold text-slate-700">
                                        {{ $pelanggaran->poin_diberikan ?? '—' }}
                                    </td>

                                    <td class="px-5 py-4 text-right">
                                        <a href="{{ route('pelanggaran.show', $pelanggaran) }}"
                                            class="inline-flex items-center gap-1 rounded-lg px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50 hover:text-emerald-900">
                                            Detail
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M7 17 17 7M8 7h9v9" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @endif
        </section>

        {{-- INFORMASI DAN NAVIGASI HALAMAN --}}
        @if ($pelanggarans->hasPages())
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div
                    class="mb-3 flex flex-col gap-1 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                    <p>
                        Menampilkan
                        <span class="font-semibold text-slate-800">{{ $pelanggarans->firstItem() }}</span>
                        sampai
                        <span class="font-semibold text-slate-800">{{ $pelanggarans->lastItem() }}</span>
                        dari
                        <span class="font-semibold text-slate-800">{{ $jumlahSemua }}</span>
                        laporan
                    </p>

                    <p>Halaman {{ $pelanggarans->currentPage() }} dari {{ $pelanggarans->lastPage() }}</p>
                </div>

                {{ $pelanggarans->links() }}
            </div>
        @endif

    </div>
@endsection
