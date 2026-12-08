@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $pengguna = Auth::user();

        $roleLabel = $pengguna->hasRole('admin')
            ? 'Admin'
            : ($pengguna->hasRole('guru')
                ? 'Guru'
                : ($pengguna->hasRole('siswa')
                    ? 'Siswa'
                    : 'Menunggu persetujuan'));

        $inisial = mb_strtoupper(
            collect(explode(' ', trim($pengguna->nama)))
                ->filter()
                ->map(fn($bagian) => mb_substr($bagian, 0, 1))
                ->take(2)
                ->implode(''),
        );

        $statistik = [
            [
                'label' => $lingkupSendiri ? 'Laporan saya' : 'Total laporan',
                'value' => $total,
                'catatan' => $lingkupSendiri
                    ? 'Seluruh laporan yang terkait dengan Anda'
                    : 'Seluruh laporan yang tercatat',
                'warna' => 'bg-emerald-50 text-emerald-700',
                'ikon' => 'M9 12h6m-6 4h6m2-15H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2Z',
            ],
            [
                'label' => 'Menunggu verifikasi',
                'value' => $menunggu,
                'catatan' => 'Belum mendapat keputusan',
                'warna' => 'bg-amber-50 text-amber-700',
                'ikon' => 'M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
            ],
            [
                'label' => 'Disetujui',
                'value' => $disetujui,
                'catatan' => 'Sudah diverifikasi',
                'warna' => 'bg-emerald-50 text-emerald-700',
                'ikon' => 'M9 12.5 11.5 15 16 10m5 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
            ],
        ];

        if (!$siswaSendiri || config('kebijakan.siswa_lihat_poin')) {
            $statistik[] = [
                'label' => 'Total poin pelanggaran',
                'value' => $totalPoin,
                'catatan' => 'Dari laporan yang disetujui',
                'warna' => 'bg-stone-100 text-stone-700',
                'ikon' => 'M12 3 4 7v5c0 4.4 3.4 8.2 8 9 4.6-.8 8-4.6 8-9V7l-8-4Z',
            ];
        }

        $statusInfo = [
            'menunggu' => ['label' => 'Menunggu', 'kelas' => 'ui-badge-waiting', 'titik' => 'bg-amber-500'],
            'disetujui' => ['label' => 'Disetujui', 'kelas' => 'ui-badge-approved', 'titik' => 'bg-green-500'],
            'ditolak' => ['label' => 'Ditolak', 'kelas' => 'ui-badge-rejected', 'titik' => 'bg-red-500'],
        ];
    @endphp

    {{-- Nilai turunan untuk tampilan saja. Variabel dan logika di atas tidak diubah. --}}
    @php
        $statUtama = array_slice($statistik, 0, 3);
        $statPoin = $statistik[3] ?? null;
        $ditolak = max(0, $total - $menunggu - $disetujui);
        $persen = fn($jumlah) => $total > 0 ? round(($jumlah / $total) * 100) : 0;
        $tautanStat = [
            $lingkupSendiri ? route('pelanggaran.index', ['scope' => 'saya']) : route('pelanggaran.index'),
            route('pelanggaran.index', ['status' => 'menunggu']),
            route('pelanggaran.index', ['status' => 'disetujui']),
        ];
        $kartu = 'rounded-2xl border border-slate-200/80 bg-white shadow-xs';
    @endphp

    {{-- dashboard admin  --}}
    <div class="space-y-5">
        {{-- Header halaman & tombol aksi utama (+ Buat Laporan) --}}
        <div class="relative overflow-hidden rounded-3xl border border-emerald-200/70 bg-white/70 p-4 sm:p-6">
            <div
                class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-br from-emerald-100/80 via-teal-50/60 to-emerald-50/70">
            </div>

            <header class="relative z-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                        Dashboard · Halo, {{ $pengguna->nama }}
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Ringkasan {{ $lingkupSendiri ? 'laporan Anda' : 'seluruh laporan' }} dan aksi yang tersedia.
                    </p>
                    <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                        <span class="font-medium text-emerald-800">{{ $roleLabel }}</span>
                        @if ($pengguna->siswa)
                            <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                            <span>NIS {{ $pengguna->siswa->nis }}</span>
                            @if ($pengguna->siswa->rombel)
                                <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                <span>{{ $pengguna->siswa->rombel }}</span>
                            @endif
                        @endif
                        <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                        <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                    </div>
                </div>

                @unless ($pengguna->hasRole('admin'))
                    <a href="{{ route('pelanggaran.create') }}"
                        class="ui-btn-primary inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-lg bg-emerald-700 px-4 text-sm font-medium text-white shadow-xs transition hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                        </svg>
                        Buat Laporan
                    </a>
                @endunless
            </header>
        </div>

        {{-- Baris atas: Kartu ringkasan ala folder/kategori (kiri) + Ringkasan Status / Compliance (kanan) --}}
        <div class="grid gap-4 xl:grid-cols-12">
            <section class="grid grid-cols-1 gap-3 sm:grid-cols-3 xl:col-span-8" aria-label="Ringkasan laporan">
                @foreach ($statUtama as $item)
                    <article class="{{ $kartu }} ui-fade-in flex flex-col justify-between p-4">
                        <div class="flex items-start justify-between gap-2">
                            <span
                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200/80 bg-slate-50 {{ $item['warna'] }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['ikon'] }}" />
                                </svg>
                            </span>
                            @can('view_pelanggaran')
                                <a href="{{ $tautanStat[$loop->index] }}"
                                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-emerald-200 hover:bg-emerald-50/60 hover:text-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700"
                                    aria-label="Buka daftar: {{ $item['label'] }}">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9" />
                                    </svg>
                                </a>
                            @endcan
                        </div>

                        <div class="mt-5">
                            <p class="text-sm font-semibold text-slate-900">{{ $item['label'] }}</p>
                            <div class="mt-1 flex items-baseline gap-2 text-xs text-slate-500">
                                <span class="text-lg font-semibold text-slate-900">{{ $item['value'] }}</span>
                                <span>·</span>
                                <span class="truncate">{{ $item['catatan'] }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>

            {{-- Panel kanan atas: Ringkasan Status (gaya Document Compliance) --}}
            <section class="{{ $kartu }} ui-fade-in p-4 sm:p-5 xl:col-span-4" aria-labelledby="judul-status">
                <div class="flex items-center justify-between gap-2">
                    <h2 id="judul-status" class="text-sm font-semibold text-slate-900">Ringkasan Status</h2>
                    <span class="text-xs text-slate-500">{{ $total }} tercatat</span>
                </div>

                {{-- Persentase bar terbagi --}}
                <div class="mt-3 flex items-center justify-between text-xs font-medium text-slate-600">
                    <span>{{ $persen($menunggu) }}%</span>
                    <span>{{ $persen($disetujui) }}%</span>
                    <span>{{ $persen($ditolak) }}%</span>
                </div>
                <div class="mt-1.5 flex h-2 w-full gap-1 overflow-hidden rounded-full bg-slate-100" role="img"
                    aria-label="Menunggu {{ $menunggu }}, disetujui {{ $disetujui }}, ditolak {{ $ditolak }} dari {{ $total }} laporan">
                    @if ($total > 0)
                        @if ($menunggu > 0)
                            <span class="rounded-full bg-amber-400" style="flex: {{ $menunggu }} 1 0%"></span>
                        @endif
                        @if ($disetujui > 0)
                            <span class="rounded-full bg-emerald-600" style="flex: {{ $disetujui }} 1 0%"></span>
                        @endif
                        @if ($ditolak > 0)
                            <span class="rounded-full bg-rose-500" style="flex: {{ $ditolak }} 1 0%"></span>
                        @endif
                    @endif
                </div>

                <div class="mt-4 grid grid-cols-3 gap-2 border-t border-slate-100 pt-3">
                    @foreach ([['menunggu', $menunggu], ['disetujui', $disetujui], ['ditolak', $ditolak]] as [$kunci, $jumlah])
                        <div class="rounded-xl bg-slate-50/80 p-2.5">
                            <p class="flex items-center gap-1.5 text-[11px] font-medium text-slate-600">
                                <span class="h-2 w-2 rounded-full {{ $statusInfo[$kunci]['titik'] }}"></span>
                                {{ $statusInfo[$kunci]['label'] }}
                            </p>
                            <p class="mt-1 text-base font-semibold text-slate-900">{{ $jumlah }}</p>
                            <p class="text-[11px] text-slate-500">{{ $persen($jumlah) }}%</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                    <div>
                        <span class="text-lg font-semibold text-slate-900">{{ $disetujui }}</span>
                        <span class="ml-1 text-slate-500">Disetujui</span>
                    </div>
                    <div>
                        <span class="text-lg font-semibold text-slate-900">{{ $menunggu }}</span>
                        <span class="ml-1 text-slate-500">Menunggu</span>
                    </div>
                </div>
            </section>
        </div>


        {{-- ANALISIS KHUSUS ADMIN --}}
        @if ($adminDashboard)
            <section class="space-y-4">

                {{-- Statistik sekolah --}}
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <article class="{{ $kartu }} p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-medium text-slate-500">Siswa Aktif</p>
                                <p class="mt-2 text-2xl font-semibold text-slate-900">
                                    {{ number_format($adminDashboard['total_siswa']) }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Total siswa dengan status aktif
                                </p>
                            </div>
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm10 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                            </span>
                        </div>
                    </article>

                    <article class="{{ $kartu }} p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-medium text-slate-500">Total Guru</p>
                                <p class="mt-2 text-2xl font-semibold text-slate-900">
                                    {{ number_format($adminDashboard['total_guru']) }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Total data guru terdaftar
                                </p>
                            </div>
                            <span
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-50 text-violet-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 14a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-8 7a8 8 0 0 1 16 0M3 4h18M12 2v2" />
                                </svg>
                            </span>
                        </div>
                    </article>
                </div>

                {{-- Grafik dan jenis pelanggaran --}}
                <div class="grid gap-4 lg:grid-cols-12">

                    {{-- Tren pelanggaran --}}
                    <article class="{{ $kartu }} p-4 sm:p-5 lg:col-span-7">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h2 class="text-sm font-semibold text-slate-900">
                                    Tren Pelanggaran
                                </h2>
                                <p class="mt-1 text-xs text-slate-500">
                                    Jumlah laporan berdasarkan bulan
                                </p>
                            </div>
                            <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">
                                6 Bulan
                            </span>
                        </div>

                        <div class="mt-6 flex h-44 items-end justify-between gap-3 border-b border-slate-200 pb-2">
                            @foreach ($adminDashboard['tren'] as $bulan)
                                @php
                                    $tinggi =
                                        $bulan['jumlah'] > 0
                                            ? max(6, ($bulan['jumlah'] / $adminDashboard['maksimum_tren']) * 100)
                                            : 0;
                                @endphp

                                <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                                    <span class="text-[11px] font-semibold text-slate-700">
                                        {{ $bulan['jumlah'] }}
                                    </span>

                                    <div class="flex h-full w-full items-end justify-center">
                                        <div class="w-full max-w-10 rounded-t-lg bg-emerald-600 transition-all hover:bg-emerald-700"
                                            style="height: {{ $tinggi }}%">
                                        </div>
                                    </div>

                                    <span class="text-[11px] font-medium text-slate-500">
                                        {{ $bulan['label'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </article>

                    {{-- Jenis pelanggaran terbanyak --}}
                    <article class="{{ $kartu }} p-4 sm:p-5 lg:col-span-5">
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">
                                Jenis Pelanggaran Terbanyak
                            </h2>
                            <p class="mt-1 text-xs text-slate-500">
                                Berdasarkan seluruh laporan yang tercatat
                            </p>
                        </div>

                        @if ($adminDashboard['jenis_terbanyak']->isEmpty())
                            <div class="mt-5 rounded-xl border border-dashed border-slate-200 p-6 text-center">
                                <p class="text-sm font-medium text-slate-700">
                                    Belum ada data pelanggaran
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Data akan muncul setelah laporan tercatat.
                                </p>
                            </div>
                        @else
                            <div class="mt-5 space-y-4">
                                @foreach ($adminDashboard['jenis_terbanyak'] as $jenis)
                                    @php
                                        $persentaseJenis =
                                            $adminDashboard['jenis_terbanyak']->sum('jumlah') > 0
                                                ? ($jenis->jumlah / $adminDashboard['jenis_terbanyak']->sum('jumlah')) *
                                                    100
                                                : 0;
                                    @endphp

                                    <div>
                                        <div class="mb-1.5 flex items-center justify-between gap-3">
                                            <span class="truncate text-xs font-medium text-slate-700">
                                                {{ $jenis->jenisPelanggaran?->nama_pelanggaran ?? 'Jenis tidak tersedia' }}
                                            </span>
                                            <span class="shrink-0 text-xs font-semibold text-slate-900">
                                                {{ $jenis->jumlah }}
                                            </span>
                                        </div>

                                        <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                            <div class="h-full rounded-full bg-emerald-600"
                                                style="width: {{ $persentaseJenis }}%">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </article>
                </div>
            </section>
        @endif


        {{-- Grid utama bawah: Kiri (Tabel Laporan Terbaru & Perkembangan Sikap) | Kanan (Kartu Poin Forest & Aksi Cepat) --}}
        <div class="grid gap-4 xl:grid-cols-12 xl:items-start">
            <div class="space-y-4 xl:col-span-8">
                {{-- Laporan terbaru --}}
                <section class="{{ $kartu }} p-4 sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h2 class="text-base font-semibold text-slate-900">Laporan terbaru</h2>
                            <p class="text-xs text-slate-500">Lima laporan paling terkini.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            @can('view_pelanggaran')
                                <a href="{{ route('pelanggaran.index') }}"
                                    class="inline-flex h-9 items-center justify-center rounded-lg border border-slate-200 bg-white px-3.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                    Lihat semua
                                </a>
                            @endcan
                        </div>
                    </div>

                    @if ($terbaru->isEmpty())
                        <div
                            class="ui-empty-state mt-4 rounded-xl border border-dashed border-slate-200 bg-slate-50/60 p-8 text-center">
                            <svg class="mx-auto h-24 w-36" viewBox="0 0 200 140" fill="none" aria-hidden="true">
                                <path d="M8 70h36M156 70h36" stroke="#6ee7b7" stroke-dasharray="4 4" />
                                <rect x="45" y="14" width="110" height="112" rx="14" fill="#fff"
                                    stroke="#cbd5e1" />
                                <rect x="58" y="29" width="52" height="7" rx="3.5" fill="#cbd5e1" />
                                <rect x="58" y="46" width="84" height="38" rx="8" fill="#d1fae5" />
                                <path d="M58 78l22-18 16 12 12-9 34 15" stroke="#047857" stroke-width="2"
                                    stroke-linejoin="round" stroke-linecap="round" />
                                <circle cx="124" cy="58" r="5" fill="#34d399" />
                                <rect x="58" y="94" width="84" height="6" rx="3" fill="#e2e8f0" />
                                <rect x="58" y="106" width="56" height="6" rx="3" fill="#e2e8f0" />
                                <circle cx="150" cy="26" r="15" fill="#047857" />
                                <path d="M150 19v14M143 26h14" stroke="#fff" stroke-width="2.5"
                                    stroke-linecap="round" />
                            </svg>
                            <p class="mt-3 text-sm font-semibold text-slate-800">Belum ada laporan</p>
                            <p class="mx-auto mt-1 max-w-md text-xs text-slate-600">Laporan yang Anda buat akan tampil di
                                sini lengkap
                                dengan status dan poinnya.</p>
                            @unless ($pengguna->hasRole('admin'))
                                <a href="{{ route('pelanggaran.create') }}"
                                    class="ui-btn-primary mt-4 inline-flex h-9 items-center rounded-lg bg-emerald-700 px-4 text-xs font-medium text-white hover:bg-emerald-800">
                                    Buat laporan pertama
                                </a>
                            @endunless
                        </div>
                    @else
                        <div class="mt-3 space-y-2.5 md:hidden">
                            @foreach ($terbaru as $laporan)
                                @php($status = $statusInfo[$laporan->status] ?? ['label' => $laporan->status, 'kelas' => 'ui-badge-neutral', 'titik' => 'bg-slate-400'])
                                <article class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-3.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-slate-900">
                                                {{ $laporan->siswa->nama_siswa }}
                                            </p>
                                            <p class="mt-0.5 text-xs text-slate-600">
                                                {{ $laporan->jenisPelanggaran->nama_pelanggaran }}</p>
                                        </div>
                                        <span class="{{ $status['kelas'] }} inline-flex items-center gap-1.5 text-xs">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $status['titik'] }}"></span>
                                            {{ $status['label'] }}
                                        </span>
                                    </div>
                                    <dl class="mt-3 grid grid-cols-2 gap-2 text-xs">
                                        <div>
                                            <dt class="text-slate-500">Tanggal</dt>
                                            <dd class="mt-0.5 font-medium text-slate-800">
                                                {{ $laporan->tanggal_kejadian->format('d M Y') }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">Poin</dt>
                                            <dd class="mt-0.5 font-medium text-slate-800">
                                                {{ $laporan->poin_diberikan ?? '-' }}
                                            </dd>
                                        </div>
                                    </dl>
                                    <a href="{{ route('pelanggaran.show', $laporan) }}"
                                        class="mt-2.5 inline-flex items-center text-xs font-medium text-emerald-700 hover:text-emerald-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                        Lihat detail →
                                    </a>
                                </article>
                            @endforeach
                        </div>

                        <div class="mt-2 hidden overflow-x-auto md:block">
                            <table class="ui-table w-full text-left text-sm">
                                <thead class="border-b border-slate-100 text-xs font-medium text-slate-500">
                                    <tr>
                                        <th class="py-2.5 pr-3">Siswa</th>
                                        <th class="px-3 py-2.5">Jenis pelanggaran</th>
                                        <th class="px-3 py-2.5">Tanggal</th>
                                        <th class="px-3 py-2.5">Status</th>
                                        <th class="px-3 py-2.5">Poin</th>
                                        <th class="py-2.5 pl-3 text-right"><span class="sr-only">Aksi</span></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs">
                                    @foreach ($terbaru as $laporan)
                                        @php($status = $statusInfo[$laporan->status] ?? ['label' => $laporan->status, 'kelas' => 'ui-badge-neutral', 'titik' => 'bg-slate-400'])
                                        <tr class="transition hover:bg-slate-50/80">
                                            <td class="py-3 pr-3 font-medium text-slate-900">
                                                {{ $laporan->siswa->nama_siswa }}
                                            </td>
                                            <td class="px-3 py-3 text-slate-600">
                                                {{ $laporan->jenisPelanggaran->nama_pelanggaran }}</td>
                                            <td class="px-3 py-3 text-slate-600">
                                                {{ $laporan->tanggal_kejadian->format('d M Y') }}</td>
                                            <td class="px-3 py-3">
                                                <span class="{{ $status['kelas'] }} inline-flex items-center gap-1.5">
                                                    <span class="h-1.5 w-1.5 rounded-full {{ $status['titik'] }}"></span>
                                                    {{ $status['label'] }}
                                                </span>
                                            </td>
                                            <td class="px-3 py-3 font-medium text-slate-800">
                                                {{ $laporan->poin_diberikan ?? '-' }}</td>
                                            <td class="py-3 pl-3 text-right">
                                                <a href="{{ route('pelanggaran.show', $laporan) }}"
                                                    class="inline-flex items-center rounded-md px-2 py-1 font-medium text-emerald-700 hover:bg-emerald-50 hover:text-emerald-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                @if ($siswaSendiri)
                    @php($distribusi = $perkembangan['distribusi']->all())
                    <section class="{{ $kartu }} ui-fade-in p-4 sm:p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                            <div>
                                <h2 class="text-base font-semibold text-slate-900">Perkembangan Sikap</h2>
                                <p class="text-xs text-slate-500">Ringkasan dari penilaian dan tindak lanjut yang
                                    tercatat.</p>
                            </div>
                            <span
                                class="ui-badge rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-800">
                                {{ $perkembangan['total_penilaian'] }} penilaian
                            </span>
                        </div>

                        @if ($perkembangan['total_penilaian'] === 0 && $perkembangan['tindak_lanjut_total'] === 0)
                            <div
                                class="ui-empty-state mt-4 rounded-xl border border-dashed border-slate-200 bg-slate-50/60 p-6 text-center">
                                <span
                                    class="ui-icon-tile mx-auto inline-flex h-11 w-11 items-center justify-center rounded-xl bg-white text-slate-600 shadow-2xs">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4 19V9m5 10V5m5 14v-7m5 7V8" />
                                    </svg>
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-800">Belum ada perkembangan tercatat</p>
                                <p class="mx-auto mt-1 max-w-md text-xs text-slate-600">Penilaian sikap dan tindak lanjut
                                    akan muncul
                                    di sini setelah dicatat oleh pihak sekolah.</p>
                            </div>
                        @else
                            <div class="mt-4 grid gap-4 lg:grid-cols-[1.15fr_0.85fr]">
                                <div class="rounded-xl border border-slate-200/70 bg-slate-50/70 p-4">
                                    <div class="flex items-end justify-between gap-3">
                                        <div>
                                            <p class="text-xs font-medium text-slate-500">Tingkat perkembangan</p>
                                            <p class="mt-1 text-2xl font-semibold text-emerald-800">
                                                {{ $perkembangan['persentase'] }}%</p>
                                        </div>
                                        <p class="text-xs text-slate-500">Rata-rata {{ $perkembangan['total_penilaian'] }}
                                            penilaian</p>
                                    </div>
                                    <div class="ui-progress mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-200"
                                        role="progressbar" aria-valuenow="{{ $perkembangan['persentase'] }}"
                                        aria-valuemin="0" aria-valuemax="100" aria-label="Tingkat perkembangan">
                                        <div class="ui-progress-fill h-full rounded-full bg-emerald-700"
                                            style="width: {{ $perkembangan['persentase'] }}%"></div>
                                    </div>
                                    <div class="mt-3.5 grid gap-2 sm:grid-cols-3">
                                        @foreach (config('kebijakan.hasil_perkembangan') as $hasil)
                                            @php($jumlah = $distribusi[$hasil] ?? 0)
                                            <div
                                                class="flex items-center justify-between gap-2 rounded-lg border border-slate-200/60 bg-white px-2.5 py-2 text-xs">
                                                <span class="truncate text-slate-700">{{ $hasil }}</span>
                                                <span class="font-semibold text-slate-900">{{ $jumlah }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <div class="grid grid-cols-2 gap-2.5">
                                        <div class="rounded-xl border border-slate-200/70 bg-slate-50/70 p-3">
                                            <p class="text-xs text-slate-500">Tindak lanjut</p>
                                            <p class="mt-1 text-lg font-semibold text-slate-900">
                                                {{ $perkembangan['tindak_lanjut_total'] }}</p>
                                            <p class="text-[11px] text-slate-500">dicatat</p>
                                        </div>
                                        <div class="rounded-xl border border-slate-200/70 bg-slate-50/70 p-3">
                                            <p class="text-xs text-slate-500">Selesai</p>
                                            <p class="mt-1 text-lg font-semibold text-slate-900">
                                                {{ $perkembangan['tindak_lanjut_selesai'] }}</p>
                                            <p class="text-[11px] text-slate-500">tindak lanjut</p>
                                        </div>
                                    </div>

                                    @if ($perkembangan['terbaru']->isNotEmpty())
                                        <div class="space-y-2">
                                            @foreach ($perkembangan['terbaru'] as $catatan)
                                                <div class="rounded-xl border border-slate-200 bg-white px-3 py-2">
                                                    <div class="flex items-center justify-between gap-2">
                                                        <p class="text-xs font-semibold text-slate-800">
                                                            {{ $catatan->aspek_sikap }}
                                                        </p>
                                                        <p class="shrink-0 text-[11px] text-slate-500">
                                                            {{ $catatan->tanggal_penilaian?->format('d M Y') }}</p>
                                                    </div>
                                                    <p class="mt-0.5 text-xs font-medium text-emerald-700">
                                                        {{ $catatan->hasil_perkembangan }}
                                                    </p>
                                                    @if ($catatan->catatan)
                                                        <p class="mt-1 line-clamp-2 text-xs text-slate-600">
                                                            {{ $catatan->catatan }}</p>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </section>
                @endif
            </div>

            {{-- Kolom kanan bawah: Kartu Poin Gradasi Forest + Aksi Cepat --}}
            <div class="space-y-4 xl:col-span-4">
                @if ($statPoin)
                    <section
                        class="ui-fade-in rounded-2xl bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-900 p-5 text-white shadow-sm"
                        aria-labelledby="judul-poin">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h2 id="judul-poin" class="text-sm font-semibold text-white/95">{{ $statPoin['label'] }}
                                </h2>
                                <p class="mt-0.5 text-xs text-emerald-100">{{ $statPoin['catatan'] }}</p>
                            </div>
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/15 text-white"
                                aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $statPoin['ikon'] }}" />
                                </svg>
                            </span>
                        </div>

                        <div class="mt-5 flex items-baseline justify-between gap-4">
                            <p class="text-4xl font-semibold tracking-tight">{{ $statPoin['value'] }}</p>
                            <div class="space-y-1.5 text-right text-xs">
                                <div class="rounded-lg bg-white/15 px-2.5 py-1">
                                    <span class="font-semibold">{{ $disetujui }}</span>
                                    <span class="text-emerald-100">disetujui</span>
                                </div>
                                <div class="rounded-lg bg-white/15 px-2.5 py-1">
                                    <span class="font-semibold">{{ $menunggu }}</span>
                                    <span class="text-emerald-100">menunggu</span>
                                </div>
                            </div>
                        </div>
                    </section>
                @endif

                @unless ($pengguna->hasRole('admin'))
                    <section class="{{ $kartu }} p-3 sm:p-4" aria-labelledby="judul-aksi">
                        <section class="{{ $kartu }} p-3 sm:p-4" aria-labelledby="judul-aksi">
                            <div class="px-1.5 pb-2 pt-1">
                                <h2 id="judul-aksi" class="text-sm font-semibold text-slate-900">Aksi cepat</h2>
                                <p class="text-xs text-slate-500">Akses yang paling sering digunakan.</p>
                            </div>
                            <div class="space-y-1">
                                <a href="{{ route('pelanggaran.create') }}"
                                    class="flex min-h-12 items-center gap-3 rounded-xl p-2 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                    <span
                                        class="ui-icon-tile inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                                        </svg>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block text-xs font-semibold text-slate-900">Buat Laporan</span>
                                        <span class="block truncate text-[11px] text-slate-500">Laporkan pelanggaran baru dan
                                            unggah bukti.</span>
                                    </span>
                                </a>

                                @can('view_pelanggaran')
                                    <a href="{{ route('pelanggaran.index') }}"
                                        class="flex min-h-12 items-center gap-3 rounded-xl p-2 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                        <span
                                            class="ui-icon-tile inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-700">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M4 6h16M4 12h16M4 18h10" />
                                            </svg>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-xs font-semibold text-slate-900">Lihat Laporan</span>
                                            <span class="block truncate text-[11px] text-slate-500">Telusuri laporan dan filter
                                                statusnya.</span>
                                        </span>
                                    </a>

                                    <a href="{{ route('pelanggaran.index', ['scope' => 'saya']) }}"
                                        class="flex min-h-12 items-center gap-3 rounded-xl p-2 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                        <span
                                            class="ui-icon-tile inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-700">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM4 21a8 8 0 0 1 16 0" />
                                            </svg>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-xs font-semibold text-slate-900">Riwayat Saya</span>
                                            <span class="block truncate text-[11px] text-slate-500">Lihat laporan yang berkaitan
                                                dengan
                                                Anda.</span>
                                        </span>
                                    </a>
                                @endcan

                                @can('verify_pelanggaran')
                                    <a href="{{ route('pelanggaran.index', ['status' => 'menunggu']) }}"
                                        class="flex min-h-12 items-center gap-3 rounded-xl p-2 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                        <span
                                            class="ui-icon-tile inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M9 12.5 11.5 15 16 10m5 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-xs font-semibold text-slate-900">Verifikasi Laporan</span>
                                            <span class="block truncate text-[11px] text-slate-500">Tinjau laporan yang masih
                                                menunggu
                                                keputusan.</span>
                                        </span>
                                    </a>
                                @endcan
                            </div>
                        </section>
                    </section>
                @endunless
            </div>
        </div>
    </div>
@endsection
