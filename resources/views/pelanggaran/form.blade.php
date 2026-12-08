@extends('layouts.app')

@section('title', 'Buat Laporan Pelanggaran')

@section('content')
    @php
        $tanggalHariIni = now()->toDateString();
    @endphp

    <div class="mx-auto max-w-7xl space-y-6">

        {{-- HEADER HALAMAN --}}
        <div
            class="relative overflow-hidden rounded-3xl border border-emerald-200 bg-gradient-to-br from-white via-emerald-50 to-teal-50 p-5 sm:p-7">
            <div class="pointer-events-none absolute -right-10 -top-16 h-56 w-56 rounded-full bg-emerald-100/70 blur-3xl">
            </div>

            <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-4">
                    <span
                        class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-700 text-white shadow-lg shadow-emerald-900/10">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m2-15H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2Z" />
                        </svg>
                    </span>

                    <div>
                        <div class="mb-1 flex flex-wrap items-center gap-2">
                            <span
                                class="rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-emerald-800">
                                SI-TIB
                            </span>
                            <span class="text-xs text-slate-500">Formulir pelaporan</span>
                        </div>

                        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                            Buat Laporan Pelanggaran
                        </h1>

                        <p class="mt-1 max-w-2xl text-sm leading-relaxed text-slate-600">
                            Sampaikan informasi kejadian secara jelas dan lengkap agar pihak sekolah dapat melakukan
                            pemeriksaan.
                        </p>
                    </div>
                </div>

                <a href="{{ route('pelanggaran.index') }}"
                    class="inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-sm font-medium text-slate-700 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 18 9 12l6-6" />
                    </svg>
                    Kembali ke laporan
                </a>
            </div>
        </div>

        {{-- PESAN VALIDASI --}}
        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4" role="alert">
                <div class="flex items-start gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v4m0 4h.01M10.3 3.9 2.6 17a2 2 0 0 0 1.7 3h15.4a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" />
                        </svg>
                    </span>

                    <div>
                        <p class="font-semibold text-red-800">Ada data yang perlu diperiksa</p>
                        <p class="mt-1 text-sm text-red-700">Perbaiki beberapa isian berikut sebelum mengirim laporan.</p>

                        <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid items-start gap-6 lg:grid-cols-12">

            {{-- BAGIAN FORM --}}
            <div class="lg:col-span-8">
                <form method="POST" action="{{ route('pelanggaran.store') }}" enctype="multipart/form-data"
                    class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    @csrf

                    {{-- TAHAP 1: DATA SISWA --}}
                    <section class="space-y-5 p-5 sm:p-6">
                        <div class="flex items-start gap-3">
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-sm font-bold text-emerald-800">
                                01
                            </span>

                            <div>
                                <h2 class="text-base font-semibold text-slate-900">Data siswa</h2>
                                <p class="mt-1 text-sm text-slate-500">
                                    Masukkan identitas siswa yang melakukan pelanggaran.
                                </p>
                            </div>
                        </div>

                        <div>
                            <label for="nama-siswa-terlapor" class="mb-2 block text-sm font-semibold text-slate-700">
                                Nama siswa yang melanggar
                                <span class="text-red-600">*</span>
                            </label>

                            <input id="nama-siswa-terlapor" type="text" name="nama_siswa_terlapor"
                                value="{{ old('nama_siswa_terlapor') }}" placeholder="Contoh: Ahmad Fauzan" maxlength="150"
                                autocomplete="off" required
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 @error('nama_siswa_terlapor') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror">

                            <p class="mt-2 text-xs leading-relaxed text-slate-500">
                                Tuliskan nama lengkap sesuai data siswa di sekolah. Tidak perlu melakukan pencarian.
                            </p>

                            @error('nama_siswa_terlapor')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </section>

                    <div class="border-t border-slate-100"></div>

                    {{-- TAHAP 2: DETAIL KEJADIAN --}}
                    <section class="space-y-5 p-5 sm:p-6">
                        <div class="flex items-start gap-3">
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-sm font-bold text-emerald-800">
                                02
                            </span>

                            <div>
                                <h2 class="text-base font-semibold text-slate-900">Detail kejadian</h2>
                                <p class="mt-1 text-sm text-slate-500">
                                    Jelaskan jenis pelanggaran, waktu, tempat, dan kronologi kejadian.
                                </p>
                            </div>
                        </div>

                        {{-- JENIS PELANGGARAN --}}
                        <div>
                            <label for="jenis-pelanggaran" class="mb-2 block text-sm font-semibold text-slate-700">
                                Jenis pelanggaran
                                <span class="text-red-600">*</span>
                            </label>

                            <select id="jenis-pelanggaran" name="jenis_pelanggaran_id" required
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 @error('jenis_pelanggaran_id') border-red-400 @enderror">

                                <option value="">Pilih jenis pelanggaran</option>

                                @foreach ($jenisPelanggaran as $id => $nama)
                                    <option value="{{ $id }}" @selected(old('jenis_pelanggaran_id') == $id)>
                                        {{ $nama }}
                                    </option>
                                @endforeach
                            </select>

                            <div class="mt-2 flex items-start gap-2 rounded-xl bg-emerald-50 p-3">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-700" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 8h.01M11 12h1v4h1m8-4a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <p class="text-xs leading-relaxed text-emerald-800">
                                    Poin pelanggaran akan ditentukan saat laporan diverifikasi oleh pihak sekolah.
                                </p>
                            </div>

                            @error('jenis_pelanggaran_id')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- TANGGAL DAN LOKASI --}}
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="tanggal-kejadian" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Tanggal kejadian
                                    <span class="text-red-600">*</span>
                                </label>

                                <input id="tanggal-kejadian" type="date" name="tanggal_kejadian"
                                    value="{{ old('tanggal_kejadian') }}" max="{{ $tanggalHariIni }}" required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 @error('tanggal_kejadian') border-red-400 @enderror">

                                <p class="mt-2 text-xs text-slate-500">
                                    Gunakan tanggal saat kejadian berlangsung.
                                </p>

                                @error('tanggal_kejadian')
                                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="lokasi-kejadian" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Lokasi kejadian
                                    <span class="text-red-600">*</span>
                                </label>

                                <input id="lokasi-kejadian" type="text" name="lokasi_kejadian"
                                    value="{{ old('lokasi_kejadian') }}" placeholder="Contoh: Lapangan sekolah"
                                    maxlength="255" required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 @error('lokasi_kejadian') border-red-400 @enderror">

                                <p class="mt-2 text-xs text-slate-500">
                                    Tuliskan lokasi secara spesifik.
                                </p>

                                @error('lokasi_kejadian')
                                    <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- DESKRIPSI --}}
                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <label for="deskripsi" class="block text-sm font-semibold text-slate-700">
                                    Deskripsi kejadian
                                    <span class="text-red-600">*</span>
                                </label>

                                <span class="text-xs text-slate-400">
                                    <span id="jumlah-karakter">0</span>/2000
                                </span>
                            </div>

                            <textarea id="deskripsi" name="deskripsi" rows="6" minlength="10" maxlength="2000" required
                                placeholder="Ceritakan kronologi kejadian secara berurutan. Jelaskan apa yang terjadi, siapa yang terlibat, dan kondisi saat kejadian."
                                class="w-full resize-y rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm leading-relaxed text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-100 @error('deskripsi') border-red-400 @enderror">{{ old('deskripsi') }}</textarea>

                            <p class="mt-2 text-xs leading-relaxed text-slate-500">
                                Jelaskan berdasarkan kejadian yang diketahui. Minimal 10 dan maksimal 2000 karakter.
                            </p>

                            @error('deskripsi')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </section>

                    <div class="border-t border-slate-100"></div>

                    {{-- TAHAP 3: BUKTI --}}
                    <section class="space-y-5 p-5 sm:p-6">
                        <div class="flex items-start gap-3">
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-sm font-bold text-emerald-800">
                                03
                            </span>

                            <div>
                                <h2 class="text-base font-semibold text-slate-900">Bukti pendukung</h2>
                                <p class="mt-1 text-sm text-slate-500">
                                    Tambahkan file pendukung jika tersedia.
                                </p>
                            </div>
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between gap-2">
                                <label for="bukti" class="text-sm font-semibold text-slate-700">
                                    Lampiran bukti
                                    <span class="font-normal text-slate-400">(opsional)</span>
                                </label>
                            </div>

                            <label for="bukti"
                                class="group flex min-h-48 cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-emerald-200 bg-emerald-50/40 px-5 py-8 text-center transition hover:border-emerald-400 hover:bg-emerald-50">

                                <span
                                    class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-emerald-700 shadow-sm transition group-hover:scale-105">
                                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 16V4m0 0L7 9m5-5 5 5M5 16v3a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-3" />
                                    </svg>
                                </span>

                                <span class="mt-4 text-sm font-semibold text-slate-800">
                                    Klik untuk memilih file
                                </span>

                                <span class="mt-1 text-xs text-slate-500">
                                    JPG, JPEG, PNG, atau PDF
                                </span>

                                <span
                                    class="mt-2 rounded-full bg-white px-3 py-1 text-[11px] font-medium text-emerald-800">
                                    Maksimal 5 file · {{ $maksimumBukti }} KB per file
                                </span>

                                <input id="bukti" type="file" name="bukti[]" multiple
                                    accept=".jpg,.jpeg,.png,.pdf" class="sr-only" aria-describedby="daftar-bukti">
                            </label>

                            <div class="mt-3 flex items-start gap-2">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 8h.01M11 12h1v4h1m8-4a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <p id="daftar-bukti" class="text-xs leading-relaxed text-slate-500">
                                    Belum ada file yang dipilih. Pastikan file sesuai format yang diperbolehkan.
                                </p>
                            </div>

                            <div id="preview-bukti" class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3"></div>

                            @error('bukti')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror

                            @error('bukti.*')
                                <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </section>

                    {{-- TOMBOL FORM --}}
                    <div
                        class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50/80 p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <p class="text-xs leading-relaxed text-slate-500">
                            <span class="font-semibold text-red-600">*</span>
                            Wajib diisi sebelum laporan dikirim.
                        </p>

                        <div class="flex flex-col-reverse gap-2 sm:flex-row">
                            <a href="{{ route('pelanggaran.index') }}"
                                class="inline-flex h-11 items-center justify-center rounded-xl border border-slate-300 bg-white px-5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                                Batal
                            </a>

                            <button type="submit"
                                class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-emerald-700 px-6 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                </svg>
                                Kirim Laporan
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- PANEL INFORMASI SAMPING --}}
            <aside class="space-y-4 lg:col-span-4">

                {{-- ALUR LAPORAN --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <span
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                            </svg>
                        </span>

                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">Alur laporan</h2>
                            <p class="text-xs text-slate-500">Proses setelah laporan dikirim</p>
                        </div>
                    </div>

                    <div class="mt-5 space-y-4">
                        <div class="flex gap-3">
                            <span
                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-800">1</span>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">Laporan dikirim</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-slate-500">
                                    Informasi masuk ke sistem SI-TIB.
                                </p>
                            </div>
                        </div>

                        <div class="ml-3.5 h-4 border-l-2 border-dashed border-emerald-200"></div>

                        <div class="flex gap-3">
                            <span
                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-amber-100 text-xs font-bold text-amber-800">2</span>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">Menunggu verifikasi</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-slate-500">
                                    Pihak sekolah memeriksa informasi yang diberikan.
                                </p>
                            </div>
                        </div>

                        <div class="ml-3.5 h-4 border-l-2 border-dashed border-emerald-200"></div>

                        <div class="flex gap-3">
                            <span
                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-800">3</span>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">Hasil verifikasi</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-slate-500">
                                    Laporan mendapat keputusan dari pihak yang berwenang.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- PANDUAN PENGISIAN --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 18h.01M12 14a4 4 0 1 0-4-4m4 4v-1" />
                                <circle cx="12" cy="12" r="9" />
                            </svg>
                        </span>

                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">Panduan pengisian</h2>
                            <p class="text-xs text-slate-500">Perhatikan sebelum mengirim</p>
                        </div>
                    </div>

                    <ul class="mt-4 space-y-3">
                        <li class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                            </svg>
                            <p class="text-xs leading-relaxed text-slate-600">
                                Gunakan nama lengkap siswa yang dilaporkan.
                            </p>
                        </li>

                        <li class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                            </svg>
                            <p class="text-xs leading-relaxed text-slate-600">
                                Pilih jenis pelanggaran yang paling sesuai dengan kejadian.
                            </p>
                        </li>

                        <li class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                            </svg>
                            <p class="text-xs leading-relaxed text-slate-600">
                                Tuliskan kronologi berdasarkan fakta, bukan dugaan.
                            </p>
                        </li>

                        <li class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                            </svg>
                            <p class="text-xs leading-relaxed text-slate-600">
                                Periksa kembali seluruh informasi sebelum menekan tombol kirim.
                            </p>
                        </li>
                    </ul>
                </section>

                {{-- INFORMASI PENTING --}}
                <section class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                    <div class="flex items-start gap-3">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v4m0 4h.01M10.3 3.9 2.6 17a2 2 0 0 0 1.7 3h15.4a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" />
                            </svg>
                        </span>

                        <div>
                            <h2 class="text-sm font-semibold text-amber-900">Perhatikan informasi</h2>
                            <p class="mt-1 text-xs leading-relaxed text-amber-800">
                                Laporan yang dikirim akan diperiksa oleh pihak sekolah. Pengisian formulir tidak berarti
                                laporan langsung disetujui atau poin langsung diberikan.
                            </p>
                        </div>
                    </div>
                </section>

            </aside>
        </div>
    </div>

    {{-- JAVASCRIPT: PREVIEW FILE DAN HITUNG KARAKTER --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mengambil elemen yang dibutuhkan.
            const inputBukti = document.getElementById('bukti');
            const daftarBukti = document.getElementById('daftar-bukti');
            const previewBukti = document.getElementById('preview-bukti');

            const inputDeskripsi = document.getElementById('deskripsi');
            const jumlahKarakter = document.getElementById('jumlah-karakter');

            // Menghitung jumlah karakter deskripsi.
            function hitungKarakter() {
                if (inputDeskripsi && jumlahKarakter) {
                    jumlahKarakter.textContent = inputDeskripsi.value.length;
                }
            }

            if (inputDeskripsi) {
                inputDeskripsi.addEventListener('input', hitungKarakter);
                hitungKarakter();
            }

            // Menampilkan file yang dipilih.
            if (inputBukti && daftarBukti && previewBukti) {
                inputBukti.addEventListener('change', function() {
                    previewBukti.replaceChildren();

                    const files = Array.from(inputBukti.files);
                    const jumlahFile = files.length;

                    if (jumlahFile === 0) {
                        daftarBukti.textContent =
                            'Belum ada file yang dipilih. Pastikan file sesuai format yang diperbolehkan.';
                        return;
                    }

                    daftarBukti.textContent =
                        jumlahFile + ' file dipilih: ' +
                        files.map(file => file.name).join(', ');

                    files.forEach(function(file) {
                        const wrapper = document.createElement('div');
                        wrapper.className =
                            'overflow-hidden rounded-xl border border-slate-200 bg-white';

                        // Jika file berupa gambar, tampilkan preview.
                        if (file.type.startsWith('image/')) {
                            const image = document.createElement('img');

                            image.src = URL.createObjectURL(file);
                            image.alt = file.name;
                            image.className = 'h-32 w-full object-cover';

                            wrapper.appendChild(image);
                        } else {
                            // Jika PDF, tampilkan ikon dokumen.
                            const pdfBox = document.createElement('div');
                            pdfBox.className =
                                'flex h-32 flex-col items-center justify-center bg-rose-50 text-rose-700';

                            pdfBox.innerHTML = `
                                <svg class="h-9 w-9" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M14 3v5h5M8 15h8M8 18h6"/>
                                </svg>
                                <span class="mt-1 text-xs font-semibold">Dokumen PDF</span>
                            `;

                            wrapper.appendChild(pdfBox);
                        }

                        const caption = document.createElement('p');
                        caption.className =
                            'truncate border-t border-slate-100 p-2 text-xs text-slate-600';
                        caption.textContent = file.name;

                        wrapper.appendChild(caption);
                        previewBukti.appendChild(wrapper);
                    });
                });
            }
        });
    </script>
@endsection
