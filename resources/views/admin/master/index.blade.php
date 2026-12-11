@extends('layouts.app')

@section('title', $config['label'])

@section('content')
    <div class="space-y-6">

        {{-- HEADER HALAMAN --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-emerald-800">
                    <span class="h-2 w-2 rounded-full bg-emerald-700"></span>
                    Master Data SI-TIB
                </div>

                <h1 class="ui-page-title text-emerald-800">
                    {{ $config['label'] }}
                </h1>

                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                    Kelola dan perbarui data {{ strtolower($config['label']) }}
                    yang digunakan dalam sistem pelaporan pelanggaran sekolah.
                </p>
            </div>

            {{-- <a href="{{ route('admin.master.create', $jenis) }}"
                class="ui-btn-primary inline-flex w-full items-center justify-center gap-2 sm:w-auto">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                Tambah Data
            </a> --}}
            <a href="{{ route('admin.master.create', $jenis) }}"
                class="ui-btn-primary inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded-lg bg-emerald-700 px-4 text-sm font-medium text-white shadow-xs transition hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                </svg>
                Tambah Data
            </a>
        </div>

        {{-- INFORMASI JUMLAH DATA --}}
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-100 bg-emerald-50/70 px-4 py-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-800 text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16M4 12h16M4 19h16M8 5v14" />
                </svg>
            </div>

            <div>
                <p class="text-sm font-medium text-emerald-900">
                    Data {{ $config['label'] }}
                </p>
                <p class="mt-0.5 text-xs text-emerald-700">
                    Menampilkan {{ $items->total() }} data yang tersimpan.
                </p>
            </div>
        </div>

        {{-- KONDISI DATA KOSONG --}}
        @if ($items->isEmpty())
            <div class="ui-empty rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-800">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16v14H4zM8 9h8M8 13h5" />
                    </svg>
                </div>

                <h2 class="mt-4 text-base font-semibold text-slate-800">
                    Belum Ada Data
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Belum ada data {{ strtolower($config['label']) }} yang tersimpan.
                </p>

                <a href="{{ route('admin.master.create', $jenis) }}"
                    class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-emerald-800 transition hover:text-emerald-950">
                    Tambahkan data pertama
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        @else
            {{-- TAMPILAN CARD MOBILE --}}
            <div class="space-y-3 md:hidden">
                @foreach ($items as $item)
                    <article
                        class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-emerald-200">

                        <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Data #{{ $items->firstItem() + $loop->index }}
                            </span>

                            <span class="text-xs text-slate-400">
                                ID: {{ $item->id }}
                            </span>
                        </div>

                        <dl class="space-y-3 text-sm">
                            @foreach ($config['columns'] as $column)
                                <div class="flex items-start justify-between gap-4">
                                    <dt class="text-slate-500">
                                        {{ $fieldLabels[$column] ?? Str::headline($column) }}
                                    </dt>

                                    <dd class="max-w-[60%] break-words text-right font-semibold text-slate-800">
                                        @if ($column === 'status')
                                            <span
                                                class="{{ $item->{$column} === 'aktif' ? 'ui-badge-approved' : 'ui-badge-neutral' }}">
                                                {{ $item->{$column} }}
                                            </span>
                                        @elseif ($column === 'roles')
                                            {{ $item->roles->pluck('name')->implode(', ') ?: '—' }}
                                        @else
                                            {{ $item->{$column} ?? '—' }}
                                        @endif
                                    </dd>
                                </div>
                            @endforeach
                        </dl>

                        <div class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4">
                            <a href="{{ route('admin.master.edit', [$jenis, $item->id]) }}"
                                class="ui-btn-secondary flex-1 text-center">
                                Ubah
                            </a>
                            @if ($jenis === 'tata_tertib')
                                <a href="{{ route('admin.master.show', [$jenis, $item->id]) }}"
                                    class="text-sm font-semibold text-emerald-800 hover:text-emerald-950">
                                    Detail
                                </a>
                            @endif

                            <form method="POST" action="{{ route('admin.master.destroy', [$jenis, $item->id]) }}"
                                class="flex-1" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="ui-btn-danger w-full">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- TAMPILAN TABEL DESKTOP --}}
            <div
                class="ui-table-wrap hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:block">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-sm font-semibold text-slate-800">
                        Daftar {{ $config['label'] }}
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Informasi data yang telah terdaftar di SI-TIB.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="ui-table w-full">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="ui-th w-16">No.</th>

                                @foreach ($config['columns'] as $column)
                                    <th class="ui-th">
                                        {{ $fieldLabels[$column] ?? Str::headline($column) }}
                                    </th>
                                @endforeach

                                <th class="ui-th text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach ($items as $item)
                                <tr class="transition hover:bg-emerald-50/40">
                                    <td class="ui-td text-slate-400">
                                        {{ $items->firstItem() + $loop->index }}
                                    </td>

                                    @foreach ($config['columns'] as $column)
                                        <td class="ui-td break-words">
                                            @if ($column === 'status')
                                                <span
                                                    class="{{ $item->{$column} === 'aktif' ? 'ui-badge-approved' : 'ui-badge-neutral' }}">
                                                    {{ $item->{$column} }}
                                                </span>
                                            @elseif ($column === 'roles')
                                                <span class="text-slate-700">
                                                    {{ $item->roles->pluck('name')->implode(', ') ?: '—' }}
                                                </span>
                                            @else
                                                <span class="text-slate-700">
                                                    {{ $item->{$column} ?? '—' }}
                                                </span>
                                            @endif
                                        </td>
                                    @endforeach

                                    <td class="ui-td whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-3">
                                            @if ($jenis === 'tata_tertib')
                                                <a href="{{ route('admin.master.show', [$jenis, $item->id]) }}"
                                                    class="rounded-lg bg-sky-50 px-2 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-100">
                                                    {{-- class="rounded-lg bg-sky-50 px-3 py-2 text-xs font-semibold text-sky-700 hover:bg-sky-100"> --}}
                                                    Detail
                                                </a>
                                                <span class="text-slate-200">|</span>
                                            @endif
                                            <a href="{{ route('admin.master.edit', [$jenis, $item->id]) }}"
                                                class="text-sm font-semibold text-emerald-800 transition hover:text-emerald-950">
                                                Ubah
                                            </a>

                                            <span class="text-slate-200">|</span>

                                            <form method="POST"
                                                action="{{ route('admin.master.destroy', [$jenis, $item->id]) }}"
                                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="text-sm font-semibold text-red-600 transition hover:text-red-800">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        @endif

        {{-- PAGINATION --}}
        @if ($items->hasPages())
            <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3">
                {{ $items->links() }}
            </div>
        @endif

    </div>
@endsection
