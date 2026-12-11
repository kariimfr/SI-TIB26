@extends('layouts.app')

@section('title', 'Perkembangan Sikap')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">

        {{-- HEADER HALAMAN --}}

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
                        Perkembangan Sikap Siswa
                    </h1>

                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600">
                        Kelola dan pantau perkembangan sikap siswa berdasarkan hasil penilaian dan tanggal perkembangan.
                    </p>
                </div>

                <a href="{{ route('perkembangan-sikap.create') }}"
                    class="inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                    </svg>
                    Tambah Perkembangan
                </a>
            </div>
        </section>

        {{-- PESAN SUKSES --}}
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif


        {{-- FILTER PERKEMBANGAN SIKAP --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            {{-- PANEL FILTER --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div
                    class="flex flex-col gap-2 border-b border-slate-100 bg-slate-50/70 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16M7 12h10m-7 7h4" />
                            </svg>
                        </span>

                        <div>
                            <h2 class="text-sm font-semibold text-slate-900">
                                Filter Perkembangan Sikap
                            </h2>
                            <p class="text-xs text-slate-500">
                                Atur pencarian berdasarkan informasi perkembangan sikap.
                            </p>
                        </div>
                    </div>

                    @if (request()->filled('hasil_perkembangan') ||
                            request()->filled('siswa_id') ||
                            request()->filled('dari') ||
                            request()->filled('sampai'))
                        <span
                            class="inline-flex w-fit items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700 ring-1 ring-emerald-200">
                            Filter sedang digunakan
                        </span>
                    @endif
                </div>

                <form method="GET" action="{{ route('perkembangan-sikap.index') }}" class="space-y-4 p-4 sm:p-5">

                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

                        {{-- FILTER HASIL --}}
                        <div>
                            <label for="hasil_perkembangan" class="mb-1.5 block text-xs font-semibold text-slate-700">
                                Hasil Perkembangan
                            </label>

                            <select id="hasil_perkembangan" name="hasil_perkembangan"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">

                                <option value="">Semua hasil</option>

                                @foreach (['Meningkat', 'Tetap', 'Perlu Bimbingan'] as $opsi)
                                    <option value="{{ $opsi }}" @selected(request('hasil_perkembangan') === $opsi)>
                                        {{ $opsi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- FILTER SISWA --}}
                        <div>
                            <label for="siswa_id" class="mb-1.5 block text-xs font-semibold text-slate-700">
                                ID Siswa
                            </label>

                            <input id="siswa_id" type="number" name="siswa_id" value="{{ request('siswa_id') }}"
                                min="1" placeholder="Masukkan ID siswa"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                        </div>

                        {{-- TANGGAL AWAL --}}
                        <div>
                            <label for="dari" class="mb-1.5 block text-xs font-semibold text-slate-700">
                                Dari tanggal
                            </label>

                            <input id="dari" type="date" name="dari" value="{{ request('dari') }}"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                        </div>

                        {{-- TANGGAL AKHIR --}}
                        <div>
                            <label for="sampai" class="mb-1.5 block text-xs font-semibold text-slate-700">
                                Sampai tanggal
                            </label>

                            <input id="sampai" type="date" name="sampai" value="{{ request('sampai') }}"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                        </div>

                    </div>

                    {{-- TOMBOL FILTER --}}
                    <div
                        class="flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">

                        <a href="{{ route('perkembangan-sikap.index') }}"
                            class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">

                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M5.5 15a7 7 0 1 0 .5-7" />
                            </svg>

                            Reset Filter
                        </a>

                        <button type="submit"
                            class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-800">

                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16 16 4 4" />
                            </svg>

                            Terapkan Filter
                        </button>

                    </div>
                </form>
            </section>

        </div>


        {{-- judul daftar --}}
        {{-- <div
            class="flex flex-col gap-2 border-b border-slate-100 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div>
                <h2 class="text-base font-semibold text-slate-900">
                    Data Perkembangan Sikap
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Daftar catatan perkembangan sikap siswa.
                </p>
            </div>

            <span
                class="inline-flex w-fit items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                {{ number_format($dataPerkembangan->total()) }} data
            </span>
        </div> --}}

        {{-- TABEL PERKEMBANGAN SIKAP --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div
                class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <h2 class="font-semibold text-slate-800">
                        Data Perkembangan Sikap
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Daftar catatan perkembangan sikap siswa.
                    </p>
                </div>

                <span
                    class="inline-flex w-fit items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    {{ number_format($dataPerkembangan->total()) }} data
                </span>

            </div>



            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-4">No</th>
                            <th class="px-5 py-4">Nama Siswa</th>
                            <th class="px-5 py-4">Tanggal Penilaian</th>
                            <th class="px-5 py-4">Aspek Sikap</th>
                            <th class="px-5 py-4">Hasil Perkembangan</th>
                            <th class="px-5 py-4">Penilai</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($dataPerkembangan as $index => $perkembangan)
                            <tr class="transition hover:bg-slate-50">

                                {{-- NOMOR --}}
                                <td class="px-5 py-4 text-slate-500">
                                    {{ $dataPerkembangan->firstItem() + $index }}
                                </td>

                                {{-- NAMA SISWA --}}
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $perkembangan->siswa->nama_siswa ?? '-' }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-500">
                                        NIS: {{ $perkembangan->siswa->nis ?? '-' }}
                                    </p>
                                </td>

                                {{-- TANGGAL PENILAIAN --}}
                                <td class="px-5 py-4 text-slate-600">
                                    {{ $perkembangan->tanggal_penilaian->format('d/m/Y') }}
                                </td>

                                {{-- ASPEK SIKAP --}}
                                <td class="px-5 py-4 text-slate-600">
                                    {{ $perkembangan->aspek_sikap }}
                                </td>

                                {{-- HASIL PERKEMBANGAN --}}
                                <td class="px-5 py-4">
                                    @if ($perkembangan->hasil_perkembangan === 'Meningkat')
                                        <span
                                            class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Meningkat
                                        </span>
                                    @elseif ($perkembangan->hasil_perkembangan === 'Tetap')
                                        <span
                                            class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                            Tetap
                                        </span>
                                    @else
                                        <span
                                            class="rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700">
                                            {{ $perkembangan->hasil_perkembangan }}
                                        </span>
                                    @endif
                                </td>

                                {{-- PENILAI --}}
                                <td class="px-5 py-4 text-slate-600">
                                    {{ $perkembangan->penilai->nama ?? '-' }}
                                </td>

                                {{-- AKSI --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('perkembangan-sikap.show', $perkembangan->id) }}"
                                            class="rounded-lg bg-sky-50 px-3 py-2 text-xs font-semibold text-sky-700 hover:bg-sky-100">
                                            Detail
                                        </a>

                                        <a href="{{ route('perkembangan-sikap.edit', $perkembangan->id) }}"
                                            class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 hover:bg-amber-100">
                                            Edit
                                        </a>

                                        <form action="{{ route('perkembangan-sikap.destroy', $perkembangan->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus catatan perkembangan sikap ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="rounded-lg bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center">

                                    <p class="font-semibold text-slate-600">
                                        Belum Ada Data Perkembangan Sikap
                                    </p>

                                    <p class="mt-1 text-sm text-slate-400">
                                        Data perkembangan sikap siswa belum tersedia.
                                    </p>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($dataPerkembangan->hasPages())
                <div class="border-t border-slate-200 px-5 py-4">
                    {{ $dataPerkembangan->links() }}
                </div>
            @endif

        </div>
    </div>
@endsection
