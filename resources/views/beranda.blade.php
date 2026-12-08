<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SI-TIB')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>


@extends('layouts.public')

@section('title', 'SI-TIB')

@section('content')
    {{-- HERO SECTION & DASHBOARD PREVIEW --}}
    <section class="relative overflow-hidden pb-10 pt-8 sm:pb-14 sm:pt-12">
        <div
            class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[420px] bg-gradient-to-br from-emerald-100/80 via-teal-50/60 to-emerald-50/70">
        </div>

        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-emerald-200/80 bg-white/90 px-3.5 py-1 text-xs font-semibold text-emerald-800 shadow-xs backdrop-blur">
                    <span class="h-2 w-2 rounded-full bg-emerald-700"></span>
                    Sistem Kedisiplinan & Pelaporan Siswa
                </span>

                <h1 class="mt-5 text-3xl font-bold tracking-tight text-slate-900 sm:text-5xl sm:leading-[1.12]">
                    Pencatatan Disiplin Siswa Lebih <span class="text-emerald-800">Rapi</span> dan Terkendali
                </h1>

                <p class="mx-auto mt-4 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base sm:leading-7">
                    Kelola laporan pelanggaran tata tertib, lampirkan bukti foto atau video, pantau validasi pihak sekolah,
                    dan catat perkembangan poin secara terpusat.
                </p>

                <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="ui-btn-primary">Buka Dashboard</a>
                    @else
                        <a href="{{ route('register') }}"
                            class="rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-emerald-200/60 transition hover:-translate-y-0.5 hover:from-emerald-700 hover:to-teal-700 hover:shadow-lg">
                            Mulai Laporkan
                        </a>

                        <a href="{{ route('login') }}"
                            class="rounded-xl border border-emerald-200 bg-white px-5 py-3 text-sm font-semibold text-emerald-700 transition hover:border-emerald-300 hover:bg-emerald-50">
                            Masuk Akun
                        </a>
                    @endauth
                </div>
            </div>


            {{-- Showcase Frame: Demo Dashboard Siswa --}}
            <div
                class="mt-12 rounded-3xl border border-emerald-200/60 bg-gradient-to-b from-white/90 to-slate-50/90 p-3 shadow-2xl shadow-emerald-950/10 sm:p-6">

                {{-- Area Dashboard yang Bisa Di-scroll --}}
                <div style="height: 520px; max-height: 520px;" class="overflow-y-auto overscroll-auto rounded-2xl">
                    {{-- <div class="h-[520px] overflow-y-auto overscroll-auto rounded-2xl"> --}}
                    {{-- Header Preview --}}
                    <div
                        class="flex shrink-0 items-center justify-between gap-3 border-b border-slate-100 bg-white px-4 py-4 sm:px-6">
                        <div>
                            <p class="text-xs font-medium text-slate-400">
                                Preview Dashboard
                            </p>
                            <h3 class="text-sm font-bold text-slate-800 sm:text-base">
                                Dashboard Siswa
                            </h3>
                        </div>

                        <a href="{{ route('register') }}"
                            class="rounded-lg bg-emerald-800 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-900">
                            Daftar Akun
                        </a>
                    </div>

                    {{-- Konten Dashboard dengan Scroll Internal --}}
                    <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain bg-slate-50/50 p-4 sm:p-6">
                        @include('partials.dashboard-siswa-demo')
                    </div>

                </div>
            </div>



        </div>
    </section>

    {{-- 3 PILAR UTAMA --}}
    <section id="alur-pelaporan" class="scroll-mt-16 border-y border-slate-200/80 bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-semibold uppercase tracking-widest text-emerald-800">Alur Pelaporan</p>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Operasional Kedisiplinan Lebih Terarah
                </h2>
            </div>

            <div class="mt-12 grid gap-8 md:grid-cols-3">

                {{-- CARD 1 --}}
                <div
                    class="rounded-2xl border border-emerald-100 bg-white p-6 text-center shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg">
                    <div
                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-600 to-teal-600 text-sm font-bold text-white shadow-md shadow-emerald-200/60">
                        01
                    </div>

                    <h3 class="mt-4 text-base font-bold text-slate-900">Pelaporan Cepat & Jelas</h3>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Catat kejadian pelanggaran lengkap dengan detail waktu, lokasi, dan unggah bukti foto atau video.
                    </p>
                </div>

                {{-- CARD 2 --}}
                <div
                    class="rounded-2xl border border-emerald-100 bg-white p-6 text-center shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg">
                    <div
                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-600 to-teal-600 text-sm font-bold text-white shadow-md shadow-emerald-200/60">
                        02
                    </div>

                    <h3 class="mt-4 text-base font-bold text-slate-900">Pemeriksaan & Validasi</h3>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Setiap laporan diperiksa secara internal oleh pihak sekolah sebelum status dan poin ditetapkan.
                    </p>
                </div>

                {{-- CARD 3 --}}
                <div
                    class="rounded-2xl border border-emerald-100 bg-white p-6 text-center shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg">
                    <div
                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-600 to-teal-600 text-sm font-bold text-white shadow-md shadow-emerald-200/60">
                        03
                    </div>

                    <h3 class="mt-4 text-base font-bold text-slate-900">Pemantauan & Pembinaan</h3>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Riwayat laporan dan poin siswa tersimpan rapi untuk mendukung proses pembinaan berkelanjutan.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- GRID LAYANAN UTAMA --}}

    {{-- GRID LAYANAN UTAMA --}}
    <section id="layanan" class="scroll-mt-16 bg-slate-50/60 py-10 sm:py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mx-auto max-w-2xl text-center">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-emerald-100 bg-white px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-emerald-800 shadow-sm">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                    Layanan Utama
                </span>

                <h1 class="mt-3 text-xl font-bold tracking-tight text-slate-900 sm:text-2xl lg:text-3xl">
                    Semua yang Dibutuhkan untuk
                    <span class="text-emerald-700">Mengelola Disiplin</span>
                </h1>

                <p class="mx-auto mt-1 max-w-xl text-xs leading-6 text-slate-600 sm:text-sm">
                    SI-TIB menyediakan berbagai fitur terintegrasi untuk membantu proses pelaporan,
                    pemantauan, dan pengelolaan kedisiplinan siswa.
                </p>
            </div>

            {{-- DAFTAR LAYANAN --}}
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:gap-5">

                {{-- FITUR 01 --}}
                <article
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-900/5 sm:p-5">

                    <div class="flex items-center justify-between">
                        <span
                            class="rounded-md bg-emerald-50 px-2.5 py-1 text-[10px] font-bold tracking-wider text-emerald-700">
                            01
                        </span>

                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 transition duration-300 group-hover:bg-emerald-600 group-hover:text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M4 16.5V19a1 1 0 001 1h14a1 1 0 001-1v-2.5M12 15V3m0 12l-4-4m4 4l4-4" />
                            </svg>
                        </div>
                    </div>

                    {{-- PREVIEW --}}
                    <div
                        class="mt-4 rounded-xl border border-emerald-100 bg-gradient-to-br from-emerald-50/80 to-teal-50/40 p-3">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <div
                                    class="flex h-7 w-7 items-center justify-center rounded-md bg-white text-emerald-700 shadow-sm">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M4 16.5V19a1 1 0 001 1h14a1 1 0 001-1v-2.5M12 15V3m0 12l-4-4m4 4l4-4" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold text-slate-700">Dokumentasi Laporan</p>
                                    <p class="text-[9px] text-slate-500">Lampiran bukti kejadian</p>
                                </div>
                            </div>

                            <span class="rounded-full bg-emerald-100 px-2 py-1 text-[9px] font-bold text-emerald-700">
                                Terlampir
                            </span>
                        </div>

                        <div class="mt-3 flex gap-2">
                            <div class="flex flex-1 items-center gap-2 rounded-lg border border-white bg-white/80 p-2">
                                <svg class="h-3.5 w-3.5 text-emerald-700" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M4 5h16v14H4zM8 9h.01M4 16l5-5 4 4 3-3 4 4" />
                                </svg>
                                <span class="text-[9px] font-medium text-slate-600">Foto</span>
                            </div>

                            <div class="flex flex-1 items-center gap-2 rounded-lg border border-white bg-white/80 p-2">
                                <svg class="h-3.5 w-3.5 text-emerald-700" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M15 10l5-3v10l-5-3M4 6h11v12H4z" />
                                </svg>
                                <span class="text-[9px] font-medium text-slate-600">Video</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h3 class="text-base font-bold text-slate-900">
                            Dokumentasi Bukti Kejadian
                        </h3>

                        <p class="mt-1.5 text-xs leading-5 text-slate-600">
                            Mempermudah peninjauan laporan dengan lampiran bukti foto atau video
                            yang tersimpan secara terstruktur.
                        </p>
                    </div>
                </article>

                {{-- FITUR 02 --}}
                <article
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-900/5 sm:p-5">

                    <div class="flex items-center justify-between">
                        <span
                            class="rounded-md bg-emerald-50 px-2.5 py-1 text-[10px] font-bold tracking-wider text-emerald-700">
                            02
                        </span>

                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-teal-50 text-teal-700 transition duration-300 group-hover:bg-teal-600 group-hover:text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M9 12l2 2 4-4m5 2a8 8 0 11-16 0 8 8 0 0116 0z" />
                            </svg>
                        </div>
                    </div>

                    {{-- PREVIEW --}}
                    <div
                        class="mt-4 rounded-xl border border-emerald-100 bg-gradient-to-br from-emerald-50/80 to-teal-50/40 p-3">
                        <div class="flex items-center justify-between">
                            <p class="text-[11px] font-bold text-slate-700">Status Laporan</p>
                            <span class="text-[9px] font-medium text-slate-500">Proses validasi</span>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <span
                                class="rounded-full border border-amber-100 bg-amber-50 px-2.5 py-1 text-[9px] font-bold text-amber-700">
                                Menunggu
                            </span>

                            <svg class="h-3 w-3 text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 12h14m-5-5l5 5-5 5" />
                            </svg>

                            <span
                                class="rounded-full border border-emerald-100 bg-emerald-50 px-2.5 py-1 text-[9px] font-bold text-emerald-700">
                                Disetujui
                            </span>
                        </div>

                        <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-white">
                            <div class="h-full w-2/3 rounded-full bg-gradient-to-r from-emerald-600 to-teal-500"></div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h3 class="text-base font-bold text-slate-900">
                            Pelacakan Status Laporan
                        </h3>

                        <p class="mt-1.5 text-xs leading-5 text-slate-600">
                            Pelapor dapat mengetahui perkembangan laporan, mulai dari proses
                            pemeriksaan hingga keputusan pihak sekolah.
                        </p>
                    </div>
                </article>

                {{-- FITUR 03 --}}
                <article
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-900/5 sm:p-5">

                    <div class="flex items-center justify-between">
                        <span
                            class="rounded-md bg-emerald-50 px-2.5 py-1 text-[10px] font-bold tracking-wider text-emerald-700">
                            03
                        </span>

                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 transition duration-300 group-hover:bg-emerald-600 group-hover:text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>

                    {{-- PREVIEW --}}
                    <div
                        class="mt-4 rounded-xl border border-emerald-100 bg-gradient-to-br from-emerald-50/80 to-teal-50/40 p-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[11px] font-bold text-slate-700">Akumulasi Poin</p>
                                <p class="mt-1 text-[9px] text-slate-500">Ringkasan pelanggaran disetujui</p>
                            </div>

                            <div class="text-right">
                                <p class="text-xl font-bold text-emerald-800">12</p>
                                <p class="text-[9px] font-semibold text-emerald-700">Total Poin</p>
                            </div>
                        </div>

                        <div class="mt-3 flex h-1.5 overflow-hidden rounded-full bg-white">
                            <div class="w-2/5 bg-emerald-600"></div>
                            <div class="w-1/5 bg-teal-500"></div>
                            <div class="w-2/5 bg-slate-200"></div>
                        </div>

                        <div class="mt-2.5 flex justify-between text-[9px] text-slate-500">
                            <span>Ringan</span>
                            <span>Sedang</span>
                            <span>Berat</span>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h3 class="text-base font-bold text-slate-900">
                            Rekap Poin & Riwayat Siswa
                        </h3>

                        <p class="mt-1.5 text-xs leading-5 text-slate-600">
                            Membantu wali kelas dan kesiswaan memantau akumulasi poin
                            serta riwayat kedisiplinan siswa.
                        </p>
                    </div>
                </article>

                {{-- FITUR 04 --}}
                <article
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg hover:shadow-emerald-900/5 sm:p-5">

                    <div class="flex items-center justify-between">
                        <span
                            class="rounded-md bg-emerald-50 px-2.5 py-1 text-[10px] font-bold tracking-wider text-emerald-700">
                            04
                        </span>

                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-teal-50 text-teal-700 transition duration-300 group-hover:bg-teal-600 group-hover:text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2V9a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2zm3-14V5a3 3 0 016 0v2" />
                            </svg>
                        </div>
                    </div>

                    {{-- PREVIEW --}}
                    <div
                        class="mt-4 rounded-xl border border-emerald-100 bg-gradient-to-br from-emerald-50/80 to-teal-50/40 p-3">
                        <p class="text-[11px] font-bold text-slate-700">Hak Akses Pengguna</p>

                        <div class="mt-3 grid grid-cols-3 gap-2">
                            <div class="rounded-lg border border-white bg-white/80 p-2 text-center">
                                <p class="text-[9px] font-bold text-emerald-700">Siswa</p>
                                <p class="mt-1 text-[8px] text-slate-500">Pelaporan</p>
                            </div>

                            <div class="rounded-lg border border-white bg-white/80 p-2 text-center">
                                <p class="text-[9px] font-bold text-teal-700">Guru</p>
                                <p class="mt-1 text-[8px] text-slate-500">Pemantauan</p>
                            </div>

                            <div class="rounded-lg border border-white bg-white/80 p-2 text-center">
                                <p class="text-[9px] font-bold text-slate-700">Admin</p>
                                <p class="mt-1 text-[8px] text-slate-500">Pengelolaan</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h3 class="text-base font-bold text-slate-900">
                            Akses Berbasis Peran
                        </h3>

                        <p class="mt-1.5 text-xs leading-5 text-slate-600">
                            Mengatur hak akses siswa, guru, dan admin agar setiap pengguna
                            dapat menjalankan tugas sesuai kewenangannya.
                        </p>
                    </div>
                </article>

            </div>
        </div>
    </section>



    {{-- TATA TERTIB / KATEGORI POIN --}}


    <section id="tata-tertib" class="scroll-mt-16 border-t border-slate-200/80 bg-slate-50/50 py-12 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            <!-- Header Section -->
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">
                        Tata Tertib
                    </p>

                    <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        Kategori Pelanggaran & Bobot Poin
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        Saring contoh jenis pelanggaran berdasarkan tingkat kategori
                        untuk melihat acuan poin yang berlaku.
                    </p>
                </div>

                <!-- Filter Kategori -->
                <div class="inline-flex flex-wrap rounded-xl border border-emerald-100 bg-white p-1.5 shadow-sm"
                    id="category-filter">

                    <button type="button" data-category="all"
                        class="cat-btn rounded-lg bg-gradient-to-r from-emerald-600 to-teal-600 px-4 py-2 text-xs font-semibold text-white shadow-sm">
                        Semua
                    </button>

                    <button type="button" data-category="ringan"
                        class="cat-btn rounded-lg px-4 py-2 text-xs font-semibold text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700">
                        Ringan
                    </button>

                    <button type="button" data-category="sedang"
                        class="cat-btn rounded-lg px-4 py-2 text-xs font-semibold text-slate-600 transition hover:bg-amber-50 hover:text-amber-700">
                        Sedang
                    </button>

                    <button type="button" data-category="berat"
                        class="cat-btn rounded-lg px-4 py-2 text-xs font-semibold text-slate-600 transition hover:bg-rose-50 hover:text-rose-700">
                        Berat
                    </button>
                </div>
            </div>

            <!-- Daftar Kategori -->
            <div class="mt-9 grid gap-5 sm:grid-cols-2 lg:grid-cols-3" id="category-list">

                <!-- 1. Terlambat Masuk Sekolah -->
                <div class="cat-item group rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-md"
                    data-category="ringan">

                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <div
                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 transition-colors duration-300 group-hover:bg-emerald-600 group-hover:text-white">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M12 8v4l2.5 2.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>

                            <span
                                class="rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                Ringan
                            </span>
                        </div>

                        <span class="shrink-0 text-sm font-bold text-emerald-700">
                            5 Poin
                        </span>
                    </div>

                    <h3 class="mt-4 text-sm font-bold leading-5 text-slate-900">
                        Terlambat Masuk Sekolah
                    </h3>

                    <p class="mt-2 text-xs leading-5 text-slate-600">
                        Hadir melewati batas jam masuk tanpa keterangan resmi.
                    </p>
                </div>

                <!-- 2. Atribut Tidak Lengkap -->
                <div class="cat-item group rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-md"
                    data-category="ringan">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <div
                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 transition-colors duration-300 group-hover:bg-emerald-600 group-hover:text-white">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z" />
                                </svg>
                            </div>

                            <span
                                class="rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                Ringan
                            </span>
                        </div>

                        <span class="shrink-0 text-sm font-bold text-emerald-700">
                            5 Poin
                        </span>
                    </div>

                    <h3 class="mt-4 text-sm font-bold leading-5 text-slate-900">
                        Atribut Tidak Lengkap
                    </h3>

                    <p class="mt-2 text-xs leading-5 text-slate-600">
                        Kelengkapan seragam tidak sesuai ketentuan hari efektif.
                    </p>
                </div>

                <!-- 3. Keluar Kelas Tanpa Izin -->
                <div class="cat-item group rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-md"
                    data-category="sedang">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <div
                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700 transition-colors duration-300 group-hover:bg-amber-500 group-hover:text-white">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M12 9v4m0 4h.01M10.3 3.9L2.6 17.2A2 2 0 004.3 20h15.4a2 2 0 001.7-2.8L13.7 3.9a2 2 0 00-3.4 0z" />
                                </svg>
                            </div>

                            <span
                                class="rounded-full border border-amber-100 bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">
                                Sedang
                            </span>
                        </div>

                        <span class="shrink-0 text-sm font-bold text-amber-700">
                            15 Poin
                        </span>
                    </div>

                    <h3 class="mt-4 text-sm font-bold leading-5 text-slate-900">
                        Keluar Kelas Tanpa Izin
                    </h3>

                    <p class="mt-2 text-xs leading-5 text-slate-600">
                        Meninggalkan ruang kelas saat KBM berlangsung tanpa izin.
                    </p>
                </div>

                <!-- 4. Penggunaan Gawai Tidak Sesuai -->
                <div class="cat-item group rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-md"
                    data-category="sedang">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <div
                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700 transition-colors duration-300 group-hover:bg-amber-500 group-hover:text-white">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M9 3h6l1 3h4v14H4V6h4l1-3zM9 11h6m-6 4h6" />
                                </svg>
                            </div>

                            <span
                                class="rounded-full border border-amber-100 bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">
                                Sedang
                            </span>
                        </div>

                        <span class="shrink-0 text-sm font-bold text-amber-700">
                            20 Poin
                        </span>
                    </div>

                    <h3 class="mt-4 text-sm font-bold leading-5 text-slate-900">
                        Penggunaan Gawai Tidak Sesuai
                    </h3>

                    <p class="mt-2 text-xs leading-5 text-slate-600">
                        Menggunakan gawai di luar keperluan belajar saat jam pelajaran.
                    </p>
                </div>

                <!-- 5. Tindakan Perundungan -->
                <div class="cat-item group rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-md"
                    data-category="berat">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <div
                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-rose-700 transition-colors duration-300 group-hover:bg-rose-500 group-hover:text-white">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M12 9v4m0 4h.01M10.3 3.9L2.6 17.2A2 2 0 004.3 20h15.4a2 2 0 001.7-2.8L13.7 3.9a2 2 0 00-3.4 0z" />
                                </svg>
                            </div>

                            <span
                                class="rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700">
                                Berat
                            </span>
                        </div>

                        <span class="shrink-0 text-sm font-bold text-rose-700">
                            50 Poin
                        </span>
                    </div>

                    <h3 class="mt-4 text-sm font-bold leading-5 text-slate-900">
                        Tindakan Perundungan
                    </h3>

                    <p class="mt-2 text-xs leading-5 text-slate-600">
                        Intimidasi atau perundungan baik secara langsung maupun daring.
                    </p>
                </div>

                <!-- 6. Perusakan Fasilitas -->
                <div class="cat-item group rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-emerald-200 hover:shadow-md"
                    data-category="berat">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <div
                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-rose-700 transition-colors duration-300 group-hover:bg-rose-500 group-hover:text-white">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M3 21h18M5 21V7l8-4v18m0-14h6v14M8 10h2m-2 4h2m-2 4h2m6-4h1m-1 4h1" />
                                </svg>
                            </div>

                            <span
                                class="rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700">
                                Berat
                            </span>
                        </div>

                        <span class="shrink-0 text-sm font-bold text-rose-700">
                            75 Poin
                        </span>
                    </div>

                    <h3 class="mt-4 text-sm font-bold leading-5 text-slate-900">
                        Perusakan Fasilitas
                    </h3>

                    <p class="mt-2 text-xs leading-5 text-slate-600">
                        Merusak sarana atau prasarana sekolah secara sengaja.
                    </p>
                </div>

            </div>
        </div>
    </section>


    {{-- CTA BANNER DENGAN NUansa GRADIENT --}}

    <section class="pb-16 pt-6 sm:pb-24">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            <div
                class="relative isolate overflow-hidden rounded-[2.5rem] border border-emerald-200/80 bg-gradient-to-br from-emerald-50 via-white to-teal-50 px-6 py-14 text-center shadow-sm sm:px-12 sm:py-16">

                <!-- Dekorasi Background -->
                <div
                    class="pointer-events-none absolute -right-16 -top-20 -z-10 h-64 w-64 rounded-full bg-emerald-200/30 blur-3xl">
                </div>
                <div
                    class="pointer-events-none absolute -bottom-24 -left-16 -z-10 h-64 w-64 rounded-full bg-teal-200/30 blur-3xl">
                </div>

                <!-- Label -->
                <div
                    class="mx-auto inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-white/80 px-4 py-1.5 text-xs font-bold text-emerald-700 shadow-sm">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    SI-TIB · Sistem Informasi Tata Tertib
                </div>

                <!-- Judul -->
                <h2 class="mx-auto mt-5 max-w-2xl text-2xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                    Kelola Laporan Disiplin Lebih Tertib
                    <span class="text-emerald-700">Mulai Hari Ini</span>
                </h2>

                <!-- Deskripsi -->
                <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-slate-600 sm:text-base">
                    Masuk ke akun sekolah Anda untuk mengajukan laporan baru,
                    memantau perkembangan, atau memeriksa status validasi laporan
                    secara lebih mudah.
                </p>

                <!-- Tombol -->
                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-3 text-sm font-semibold text-white shadow-md shadow-emerald-200/60 transition duration-300 hover:-translate-y-0.5 hover:from-emerald-700 hover:to-teal-700 hover:shadow-lg">

                            Buka Dashboard

                            <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 12h14m-6-6l6 6-6 6" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-3 text-sm font-semibold text-white shadow-md shadow-emerald-200/60 transition duration-300 hover:-translate-y-0.5 hover:from-emerald-700 hover:to-teal-700 hover:shadow-lg">

                            Masuk Sekarang

                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 12h14m-6-6l6 6-6 6" />
                            </svg>
                        </a>

                        <a href="{{ route('register') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-emerald-200 bg-white px-6 py-3 text-sm font-semibold text-emerald-700 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:border-emerald-300 hover:bg-emerald-50 hover:shadow-md">

                            Daftar Akun
                        </a>
                    @endauth
                </div>

                <!-- Informasi Tambahan -->
                <div
                    class="mx-auto mt-9 flex flex-wrap items-center justify-center gap-x-6 gap-y-3 text-xs font-medium text-slate-500">
                    <span class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Pelaporan lebih terstruktur
                    </span>

                    <span class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Pemantauan status laporan
                    </span>
                </div>

            </div>
        </div>
    </section>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const rangeStats = {
                minggu: {
                    rate: '92%',
                    width: 'w-[92%]',
                    terverifikasi: '18',
                    tinjau: '4',
                    ditolak: '2'
                },
                bulan: {
                    rate: '95%',
                    width: 'w-[95%]',
                    terverifikasi: '76',
                    tinjau: '5',
                    ditolak: '3'
                }
            };

            const rangeBtns = document.querySelectorAll('.range-btn');
            rangeBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    rangeBtns.forEach(b => {
                        b.classList.remove('bg-white', 'font-semibold', 'text-emerald-800',
                            'shadow-2xs');
                        b.classList.add('font-medium', 'text-slate-600');
                    });
                    btn.classList.add('bg-white', 'font-semibold', 'text-emerald-800',
                        'shadow-2xs');
                    btn.classList.remove('font-medium', 'text-slate-600');

                    const st = rangeStats[btn.dataset.range];
                    document.getElementById('metric-rate').textContent = st.rate;
                    const bar = document.getElementById('metric-bar');
                    bar.className =
                        `h-full ${st.width} rounded-full bg-emerald-800 transition-all duration-300`;
                    document.getElementById('stat-terverifikasi').textContent = st.terverifikasi;
                    document.getElementById('stat-tinjau').textContent = st.tinjau;
                    document.getElementById('stat-ditolak').textContent = st.ditolak;
                });
            });

            const catBtns = document.querySelectorAll('.cat-btn');
            const catItems = document.querySelectorAll('.cat-item');
            catBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    catBtns.forEach(b => {
                        b.classList.remove('bg-emerald-800', 'text-white');
                        b.classList.add('text-slate-600');
                    });
                    btn.classList.add('bg-emerald-800', 'text-white');
                    btn.classList.remove('text-slate-600');

                    const target = btn.dataset.category;
                    catItems.forEach(item => {
                        if (target === 'all' || item.dataset.category === target) {
                            item.classList.remove('hidden');
                        } else {
                            item.classList.add('hidden');
                        }
                    });
                });
            });
        });
    </script>
@endsection
