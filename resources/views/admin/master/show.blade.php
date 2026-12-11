@extends('layouts.app')

@section('title', 'Detail Tata Tertib')

@section('content')
    <div class="space-y-5">
        <div class="flex items-center justify-between">
            <h1 class="ui-page-title">Detail Tata Tertib</h1>

            <a href="{{ route('admin.master.index', 'tata_tertib') }}" class="ui-btn-secondary">
                Kembali
            </a>
        </div>

        <div class="ui-table-wrap overflow-x-auto rounded-2xl border border-slate-200 bg-white">
            <table class="ui-table w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="ui-th">NAMA PERATURAN</th>
                        <th class="ui-th">DESKRIPSI</th>
                        <th class="ui-th">STATUS</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="ui-td">{{ $item->nama_peraturan }}</td>
                        <td class="ui-td whitespace-pre-line">
                            {{ $item->deskripsi ?: 'Deskripsi belum tersedia.' }}
                        </td>
                        <td class="ui-td">{{ ucfirst($item->status) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
