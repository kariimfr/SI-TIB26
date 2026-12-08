@php
    $laporanDemo = [
        [
            'jenis' => 'Terlambat masuk sekolah',
            'tanggal' => '28 Nov 2026',
            'status' => 'Disetujui',
            'poin' => 5,
            'warna' => 'border-emerald-100 bg-emerald-50 text-emerald-700',
        ],
        [
            'jenis' => 'Tidak menggunakan atribut lengkap',
            'tanggal' => '25 Nov 2026',
            'status' => 'Menunggu',
            'poin' => 3,
            'warna' => 'border-amber-100 bg-amber-50 text-amber-700',
        ],
    ];
@endphp

<div class="space-y-6">

    {{-- PROFIL SISWA --}}
    <section class="relative overflow-hidden rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm sm:p-6">
        <div class="pointer-events-none absolute -right-12 -top-16 h-44 w-44 rounded-full bg-emerald-100/60 blur-3xl">
        </div>

        <div class="relative flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div class="flex items-center gap-4">
                <div
                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-600 text-lg font-bold text-white shadow-md shadow-emerald-200">
                    KF
                </div>

                <div>
                    <span
                        class="inline-flex rounded-full border border-emerald-100 bg-emerald-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-700">
                        Siswa
                    </span>

                    <h2 class="mt-1 text-lg font-bold text-slate-900 sm:text-xl">
                        Halo, Kariim Faidlurrahman!
                    </h2>

                    <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                        PPLG XI - 2 <span class="mx-1 text-slate-300">|</span> NIS 123456
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 rounded-xl border border-emerald-100 bg-emerald-50/70 px-3 py-2">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                <span class="text-xs font-semibold text-emerald-800">Akun Siswa Aktif</span>
            </div>
        </div>

        <div class="relative mt-5 border-t border-slate-100 pt-4">
            <p class="text-sm leading-6 text-slate-500">
                Berikut ringkasan laporan pelanggaran, akumulasi poin, dan perkembangan sikap Anda.
            </p>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section>
        <div class="mb-3 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Ringkasan Aktivitas</h2>
                <p class="mt-1 text-xs text-slate-500">Informasi laporan dan poin siswa.</p>
            </div>
            <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Statistik</span>
        </div>

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ([['Laporan saya', '4', 'bg-emerald-50 text-emerald-700', 'border-emerald-100'], ['Menunggu', '1', 'bg-amber-50 text-amber-700', 'border-amber-100'], ['Disetujui', '3', 'bg-teal-50 text-teal-700', 'border-teal-100'], ['Total poin', '12', 'bg-slate-100 text-slate-700', 'border-slate-200']] as $item)
                <article
                    class="rounded-2xl border {{ $item[3] }} bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-medium text-slate-500">{{ $item[0] }}</p>
                        <span class="h-2 w-2 rounded-full {{ $item[2] }}"></span>
                    </div>

                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">
                        {{ $item[1] }}
                    </p>

                    <span
                        class="mt-2 inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold {{ $item[2] }}">
                        Ringkasan
                    </span>
                </article>
            @endforeach
        </div>
    </section>

    {{-- AKSI CEPAT --}}
    <section>
        <div class="mb-3">
            <h2 class="text-base font-bold text-slate-900">Aksi Cepat</h2>
            <p class="mt-1 text-xs text-slate-500">Akses fitur utama SI-TIB.</p>
        </div>

        <div class="grid gap-3 sm:grid-cols-2">
            <a href="{{ route('register') }}"
                class="group flex items-center justify-between gap-3 rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-md">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 transition group-hover:bg-emerald-600 group-hover:text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 5v14m-7-7h14" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-bold text-slate-800">Buat Laporan</p>
                        <p class="mt-1 text-xs text-slate-500">Laporkan pelanggaran baru.</p>
                    </div>
                </div>

                <svg class="h-4 w-4 shrink-0 text-slate-400 transition group-hover:translate-x-1 group-hover:text-emerald-700"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6" />
                </svg>
            </a>

            <a href="{{ route('register') }}"
                class="group flex items-center justify-between gap-3 rounded-2xl border border-emerald-100 bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-md">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-700 transition group-hover:bg-teal-600 group-hover:text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M8 7h12M8 12h12M8 17h12M4 7h.01M4 12h.01M4 17h.01" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-bold text-slate-800">Riwayat Saya</p>
                        <p class="mt-1 text-xs text-slate-500">Lihat riwayat laporan Anda.</p>
                    </div>
                </div>

                <svg class="h-4 w-4 shrink-0 text-slate-400 transition group-hover:translate-x-1 group-hover:text-emerald-700"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6" />
                </svg>
            </a>
        </div>
    </section>

    {{-- PERKEMBANGAN SIKAP --}}
    <section class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Perkembangan Sikap</h2>
                <p class="mt-1 text-xs text-slate-500">Pantau hasil pembinaan dan penilaian sikap.</p>
            </div>

            <span
                class="rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                5 Penilaian
            </span>
        </div>

        <div class="mt-6">
            <div class="flex items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-medium text-slate-500">Tingkat perkembangan</p>
                    <p class="mt-1 text-2xl font-bold text-emerald-800">80%</p>
                </div>
                <span class="text-xs font-semibold text-emerald-700">Baik</span>
            </div>

            <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full bg-gradient-to-r from-emerald-600 to-teal-500" style="width: 80%"></div>
            </div>
        </div>

        <div class="mt-5 grid grid-cols-3 gap-2">
            @foreach ([['Sangat Baik', '2', 'bg-emerald-50 text-emerald-700'], ['Baik', '2', 'bg-teal-50 text-teal-700'], ['Perlu Bimbingan', '1', 'bg-amber-50 text-amber-700']] as $hasil)
                <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3 text-center">
                    <p class="text-[10px] leading-4 text-slate-500 sm:text-xs">{{ $hasil[0] }}</p>
                    <p class="mt-2 text-lg font-bold {{ $hasil[2] }}">{{ $hasil[1] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- LAPORAN TERBARU --}}
    <section>
        <div class="mb-3 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Laporan Terbaru</h2>
                <p class="mt-1 text-xs text-slate-500">Ringkasan aktivitas pelaporan siswa.</p>
            </div>

            <span class="rounded-full bg-slate-100 px-3 py-1 text-[10px] font-semibold text-slate-600">
                2 Aktivitas
            </span>
        </div>

        <div class="space-y-3">
            @foreach ($laporanDemo as $laporan)
                <article
                    class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition duration-300 hover:border-emerald-200 hover:shadow-md">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-800">
                                {{ $laporan['jenis'] }}
                            </p>
                            <p class="mt-1.5 text-xs text-slate-500">
                                {{ $laporan['tanggal'] }}
                            </p>
                        </div>

                        <span
                            class="shrink-0 rounded-full border px-3 py-1 text-[10px] font-semibold {{ $laporan['warna'] }}">
                            {{ $laporan['status'] }}
                        </span>
                    </div>

                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                        <span class="text-xs text-slate-500">Poin pelanggaran</span>
                        <span class="rounded-lg bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-800">
                            {{ $laporan['poin'] }} Poin
                        </span>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- CTA DEMO --}}
    <div
        class="rounded-2xl border border-emerald-200 bg-gradient-to-r from-emerald-50 to-teal-50 p-5 text-center sm:p-6">
        <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-white text-emerald-700 shadow-sm">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M12 15v2m-6 4h12a2 2 0 002-2V9a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2zm3-14V5a3 3 0 016 0v2" />
            </svg>
        </div>

        <h3 class="mt-3 text-base font-bold text-slate-900">
            Akses Dashboard SI-TIB
        </h3>

        <p class="mx-auto mt-1 max-w-md text-xs leading-5 text-slate-500">
            Daftarkan akun untuk mulai menggunakan fitur pelaporan dan pemantauan kedisiplinan siswa.
        </p>

        <a href="{{ route('register') }}"
            class="mt-4 inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-2.5 text-xs font-semibold text-white shadow-md shadow-emerald-200/60 transition hover:-translate-y-0.5 hover:from-emerald-700 hover:to-teal-700">
            Daftar Sekarang
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6" />
            </svg>
        </a>
    </div>

</div>
