@extends('layouts.guest')

@section('title', 'Masuk')
@section('hideNavbar', true)

@section('content')
    <div class="relative left-1/2 min-h-screen w-screen -translate-x-1/2 overflow-hidden">

        {{-- DEKORASI BACKGROUND --}}
        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-emerald-100/70 blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-teal-100/70 blur-3xl"></div>

        <div class="relative grid min-h-screen w-full lg:grid-cols-2">

            {{-- PANEL KIRI --}}
            <div
                class="relative hidden min-h-screen flex-col justify-between overflow-hidden bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-700 p-10 text-white lg:flex">

                <div class="absolute -right-24 top-20 h-72 w-72 rounded-full border border-white/10"></div>
                <div class="absolute -right-16 top-28 h-56 w-56 rounded-full border border-white/10"></div>
                <div class="absolute -bottom-28 -left-20 h-72 w-72 rounded-full bg-white/5"></div>

                {{-- LOGO DAN NAMA --}}
                <div class="relative z-10 flex items-center gap-3">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 text-xl font-bold ring-1 ring-white/20">
                        ST
                    </div>

                    <div>
                        <h2 class="text-xl font-bold tracking-wide">SI-TIB</h2>
                        <p class="text-xs text-emerald-100">Sistem Informasi Tata Tertib</p>
                    </div>
                </div>

                {{-- KONTEN PANEL --}}
                <div class="relative z-10 my-12">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-medium text-emerald-50">
                        <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                        Platform Disiplin Sekolah
                    </span>

                    <h1 class="mt-6 text-4xl font-bold leading-tight tracking-tight">
                        Bangun Budaya
                        <span class="text-emerald-200">Disiplin</span>
                        Bersama.
                    </h1>

                    <p class="mt-5 max-w-sm text-sm leading-7 text-emerald-50/90">
                        Kelola pelaporan pelanggaran, pantau perkembangan siswa, dan wujudkan lingkungan sekolah yang lebih
                        tertib melalui satu sistem terintegrasi.
                    </p>

                    {{-- FITUR --}}
                    <div class="mt-9 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 text-sm">
                                ✓
                            </div>
                            <p class="text-sm text-emerald-50">Pelaporan pelanggaran lebih terstruktur</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 text-sm">
                                ✓
                            </div>
                            <p class="text-sm text-emerald-50">Pemantauan poin dan riwayat siswa</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 text-sm">
                                ✓
                            </div>
                            <p class="text-sm text-emerald-50">Verifikasi dan tindak lanjut terintegrasi</p>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 border-t border-white/20 pt-5">
                    <p class="text-xs text-emerald-100">
                        SI-TIB &copy; {{ date('Y') }} · Sistem Informasi Tata Tertib Sekolah
                    </p>
                </div>
            </div>

            {{-- PANEL FORM LOGIN --}}
            <div class="relative z-10 flex min-h-screen items-center justify-center p-6 sm:p-10 lg:p-12">
                <a href="{{ route('home') }}" title="Kembali ke halaman utama" aria-label="Kembali ke halaman utama"
                    class="absolute right-6 top-6 z-30 flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>

                <div class="w-full max-w-md">

                    {{-- HEADER MOBILE --}}
                    <div class="mb-9 flex items-center gap-3 lg:hidden">
                        <div
                            class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-600 text-lg font-bold text-white shadow-lg shadow-emerald-200">
                            ST
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-slate-800">SI-TIB</h2>
                            <p class="text-xs text-slate-500">Sistem Informasi Tata Tertib</p>
                        </div>
                    </div>

                    {{-- HEADER FORM --}}
                    <div>
                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Selamat Datang Kembali
                        </span>

                        <h1 class="mt-5 text-3xl font-bold tracking-tight text-slate-800">
                            Masuk ke Akun
                        </h1>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Silakan masukkan email dan kata sandi untuk melanjutkan ke dashboard SI-TIB.
                        </p>
                    </div>

                    {{-- FORM --}}
                    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                        @csrf

                        {{-- EMAIL --}}
                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                                Alamat Email
                            </label>

                            <div class="relative">
                                <div
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                            d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>

                                <input id="email" name="email" type="email" value="{{ old('email') }}"
                                    placeholder="nama@email.com" required autofocus autocomplete="username"
                                    aria-invalid="@error('email') true @else false @enderror"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3.5 pl-11 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                            </div>

                            @error('email')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- PASSWORD --}}
                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                                Kata Sandi
                            </label>

                            <div class="relative">
                                <div
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                            d="M7 10V7a5 5 0 0110 0v3m-11 0h12a2 2 0 012 2v7a2 2 0 01-2 2H6a2 2 0 01-2-2v-7a2 2 0 012-2z" />
                                    </svg>
                                </div>

                                <input id="password" name="password" type="password" placeholder="Masukkan kata sandi"
                                    required autocomplete="current-password"
                                    aria-invalid="@error('password') true @else false @enderror"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3.5 pl-11 pr-24 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100">

                                <button type="button" data-password-toggle data-password-target="password"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 px-4 text-xs font-semibold text-emerald-700 transition hover:text-emerald-900">
                                    Tampilkan
                                </button>
                            </div>

                            @error('password')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- TOMBOL MASUK --}}
                        <button type="submit"
                            class="group flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-200/70 transition duration-200 hover:-translate-y-0.5 hover:from-emerald-700 hover:to-teal-700 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-emerald-100">
                            Masuk


                        </button>
                    </form>

                    {{-- REGISTER --}}
                    <div class="mt-8 border-t border-slate-100 pt-6 text-center">
                        <p class="text-sm text-slate-500">
                            Belum memiliki akun?
                            <a href="{{ route('register') }}"
                                class="font-bold text-emerald-700 transition hover:text-emerald-900">
                                Daftar sekarang
                            </a>
                        </p>
                    </div>

                    <p class="mt-7 text-center text-xs text-slate-400 lg:hidden">
                        SI-TIB &copy; {{ date('Y') }} · Sistem Informasi Tata Tertib
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
