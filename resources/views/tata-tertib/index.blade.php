@extends('layouts.public')

@section('title', 'Daftar Tata Tertib Sekolah')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto w-full max-w-6xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            <div class="max-w-2xl">
                <span class="ui-badge bg-blue-100 text-blue-800">Tata Tertib Sekolah</span>
                <h1 class="mt-4 text-3xl font-semibold tracking-tight text-blue-800 sm:text-4xl">
                    Daftar Peraturan Sekolah
                </h1>
                <p class="mt-4 text-base leading-7 text-slate-600">
                    Peraturan berikut menjadi acuan dalam pencatatan dan verifikasi pelanggaran. Hanya peraturan berstatus aktif yang ditampilkan.
                </p>
                <a href="{{ route('home') }}" class="ui-btn-secondary mt-6 w-full sm:w-auto">Kembali ke beranda</a>
            </div>
        </div>
    </section>

    <section class="bg-slate-50 py-12 sm:py-16">
        <div class="mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8">
            @if ($peraturan->isEmpty())
                <div class="ui-empty">
                    <p>Belum ada tata tertib yang dipublikasikan.</p>
                </div>
            @else
                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($peraturan as $item)
                        <article class="ui-card ui-card-pad">
                            <h2 class="text-base font-semibold text-slate-800">{{ $item->nama_peraturan }}</h2>
                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                {{ $item->deskripsi ?: 'Deskripsi belum tersedia.' }}
                            </p>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
