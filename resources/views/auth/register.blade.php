@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')
    <div class="relative min-h-screen w-full overflow-hidden bg-white">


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

                {{-- LOGO --}}
                <div class="relative z-10 flex items-center gap-3">
                    <img src="{{ asset('images/est.jpg') }}" alt="Logo SI-TIB"
                        class="h-11 w-11 rounded-xl object-cover shadow-lg shadow-emerald-10">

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
                        Bergabung Bersama SI-TIB
                    </span>

                    <h1 class="mt-6 text-4xl font-bold leading-tight tracking-tight">
                        Mulai Langkah
                        <span class="text-emerald-200">Perubahan</span>
                        Bersama.
                    </h1>

                    <p class="mt-5 max-w-sm text-sm leading-7 text-emerald-50/90">
                        Buat akun SI-TIB untuk mengakses sistem pelaporan pelanggaran dan pemantauan tata tertib sekolah
                        secara terintegrasi.
                    </p>

                    {{-- FITUR --}}
                    <div class="mt-9 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 text-sm">✓</div>
                            <p class="text-sm text-emerald-50">Pendaftaran akun Guru dan Siswa</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 text-sm">✓</div>
                            <p class="text-sm text-emerald-50">Akses sistem sesuai peran pengguna</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 text-sm">✓</div>
                            <p class="text-sm text-emerald-50">Pengelolaan disiplin sekolah terintegrasi</p>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 border-t border-white/20 pt-5">
                    <p class="text-xs text-emerald-100">
                        SI-TIB &copy; {{ date('Y') }} · Sistem Informasi Tata Tertib Sekolah
                    </p>
                </div>
            </div>

            {{-- form daftar - kanan --}}
            <div class="relative z-10 flex min-h-screen items-center justify-center px-6 py-10 sm:px-10 lg:px-12">

                {{-- TOMBOL KEMBALI KE BERANDA --}}
                <a href="{{ route('home') }}" title="Kembali ke halaman utama" aria-label="Kembali ke halaman utama"
                    class="absolute right-6 top-6 z-30 flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>

                <div class="w-full max-w-md">

                    {{-- HEADER MOBILE --}}
                    <div class="mb-8 flex items-center gap-3 lg:hidden">
                        <img src="{{ asset('images/est.jpg') }}" alt="Logo SI-TIB"
                            class="h-11 w-11 rounded-xl object-cover shadow-lg shadow-emerald-10">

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
                            Pendaftaran Pengguna
                        </span>

                        <h1 class="mt-5 text-3xl font-bold tracking-tight text-slate-800">
                            Buat Akun Baru
                        </h1>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Daftar sebagai guru atau siswa untuk mulai menggunakan sistem SI-TIB.
                        </p>
                    </div>

                    {{-- ERROR VALIDASI --}}
                    @if ($errors->any())
                        <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-red-800" role="alert">
                            <p class="text-sm font-semibold">Periksa kembali isian Anda</p>

                            <ul class="mt-2 list-inside list-disc space-y-1 text-xs">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- FORM --}}
                    <form method="POST" action="{{ route('register') }}" class="mt-7 space-y-4">
                        @csrf

                        {{-- NAMA --}}
                        <div>
                            <label for="nama" class="mb-2 block text-sm font-semibold text-slate-700">
                                Nama Lengkap
                            </label>

                            <input id="nama" name="nama" type="text" value="{{ old('nama') }}"
                                placeholder="Masukkan nama lengkap" required autofocus autocomplete="name"
                                aria-invalid="@error('nama') true @else false @enderror"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100">

                            @error('nama')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- EMAIL --}}
                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                                Alamat Email
                            </label>

                            <input id="email" name="email" type="email" value="{{ old('email') }}"
                                placeholder="nama@email.com" required autocomplete="username"
                                aria-invalid="@error('email') true @else false @enderror"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100">

                            @error('email')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- ROLE --}}
                        <div>
                            <label for="role" class="mb-2 block text-sm font-semibold text-slate-700">
                                Daftar Sebagai
                            </label>

                            <select id="role" name="role" required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100"
                                aria-invalid="@error('role') true @else false @enderror">

                                <option value="" disabled @selected(old('role') === null)>Pilih peran</option>
                                <option value="guru" @selected(old('role') === 'guru')>Guru</option>
                                <option value="siswa" @selected(old('role') === 'siswa')>Siswa</option>
                            </select>

                            @error('role')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- DATA SISWA --}}
                        <div id="field-siswa"
                            class="grid gap-4 rounded-xl border border-emerald-100 bg-emerald-50/60 p-4 sm:grid-cols-2">

                            <div>
                                <label for="nis" class="mb-2 block text-sm font-semibold text-slate-700">
                                    NIS
                                </label>

                                <input id="nis" name="nis" type="text" value="{{ old('nis') }}"
                                    placeholder="Masukkan NIS" autocomplete="off"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100">

                                <p class="mt-1.5 text-xs text-slate-500">Wajib untuk pendaftaran siswa.</p>

                                @error('nis')
                                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="rombel" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Rombel
                                </label>

                                <input id="rombel" name="rombel" type="text" value="{{ old('rombel') }}"
                                    placeholder="Contoh: PPLG XI 2" autocomplete="off"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100">

                                <p class="mt-1.5 text-xs text-slate-500">Isi kelas atau rombel saat ini.</p>

                                @error('rombel')
                                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- PASSWORD --}}
                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                                Kata Sandi
                            </label>

                            <div class="relative">
                                <input id="password" name="password" type="password" placeholder="Minimal 8 karakter"
                                    required autocomplete="new-password"
                                    aria-invalid="@error('password') true @else false @enderror"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 pr-24 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100">

                                <button type="button" data-password-toggle data-password-target="password"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 px-4 text-xs font-semibold text-emerald-700 transition hover:text-emerald-900">
                                    Tampilkan
                                </button>
                            </div>

                            <p class="mt-1.5 text-xs text-slate-500">Minimal 8 karakter.</p>

                            @error('password')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- KONFIRMASI PASSWORD --}}
                        <div>
                            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                                Konfirmasi Kata Sandi
                            </label>

                            <div class="relative">
                                <input id="password_confirmation" name="password_confirmation" type="password"
                                    placeholder="Ulangi kata sandi" required autocomplete="new-password"
                                    aria-invalid="@error('password_confirmation') true @else false @enderror"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 pr-24 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-100">

                                <button type="button" data-password-toggle data-password-target="password_confirmation"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 px-4 text-xs font-semibold text-emerald-700 transition hover:text-emerald-900">
                                    Tampilkan
                                </button>
                            </div>

                            @error('password_confirmation')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- TOMBOL DAFTAR --}}
                        <button type="submit"
                            class="group flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-emerald-200/70 transition duration-200 hover:-translate-y-0.5 hover:from-emerald-700 hover:to-teal-700 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-emerald-100">

                            Buat Akun

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition group-hover:translate-x-1"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 12h14m-6-6l6 6-6 6" />
                            </svg>
                        </button>
                    </form>

                    {{-- LOGIN --}}
                    <div class="mt-7 border-t border-slate-100 pt-6 text-center">
                        <p class="text-sm text-slate-500">
                            Sudah memiliki akun?
                            <a href="{{ route('login') }}"
                                class="font-bold text-emerald-700 transition hover:text-emerald-900">
                                Masuk di sini
                            </a>
                        </p>
                    </div>

                    <p class="mt-6 text-center text-xs text-slate-400 lg:hidden">
                        SI-TIB &copy; {{ date('Y') }} · Sistem Informasi Tata Tertib
                    </p>

                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT PILIH ROLE --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const role = document.getElementById('role');
            const siswa = document.getElementById('field-siswa');
            const nis = document.getElementById('nis');
            const rombel = document.getElementById('rombel');

            if (!role || !siswa) return;

            function perbarui() {
                const isSiswa = role.value === 'siswa';

                siswa.classList.toggle('hidden', !isSiswa);

                nis.required = isSiswa;
                rombel.required = isSiswa;
            }

            role.addEventListener('change', perbarui);
            perbarui();
        });
    </script>
@endsection
