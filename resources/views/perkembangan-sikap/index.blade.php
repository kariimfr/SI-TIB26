@extends('layouts.app')

@section('title', 'Perkembangan Sikap')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">

        {{-- HEADER HALAMAN --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">
                    Perkembangan Sikap Siswa
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Kelola dan pantau perkembangan sikap siswa.
                </p>
            </div>

            <a href="{{ route('perkembangan-sikap.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-900">
                <span>+</span>
                Tambah Perkembangan
            </a>
        </div>

        {{-- PESAN SUKSES --}}
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- TABEL PERKEMBANGAN SIKAP --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="font-semibold text-slate-800">
                    Data Perkembangan Sikap
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Daftar catatan perkembangan sikap siswa.
                </p>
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
