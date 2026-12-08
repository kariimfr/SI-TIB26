@extends('layouts.app')

@section('title', 'Tambah Perkembangan Sikap')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">

        {{-- HEADER HALAMAN --}}
        <div>
            <a href="{{ route('perkembangan-sikap.index') }}"
                class="text-sm font-medium text-emerald-800 hover:text-emerald-900">
                ← Kembali ke Perkembangan Sikap
            </a>

            <h1 class="mt-3 text-2xl font-bold text-slate-800">
                Tambah Perkembangan Sikap
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Masukkan hasil pengamatan perkembangan sikap siswa.
            </p>
        </div>

        {{-- FORM TAMBAH DATA --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

            <form action="{{ route('perkembangan-sikap.store') }}" method="POST" class="space-y-6">
                @csrf

                {{-- PILIH SISWA --}}
                <div>
                    <label for="siswa_id" class="mb-2 block text-sm font-semibold text-slate-700">
                        Nama Siswa <span class="text-rose-500">*</span>
                    </label>

                    <select name="siswa_id" id="siswa_id"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100">

                        <option value="">-- Pilih Siswa --</option>

                        @foreach ($dataSiswa as $siswa)
                            <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nama_siswa }} - NIS: {{ $siswa->nis }}
                            </option>
                        @endforeach

                    </select>

                    @error('siswa_id')
                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PILIH TINDAK LANJUT --}}
                <div>
                    <label for="tindak_lanjut_id" class="mb-2 block text-sm font-semibold text-slate-700">
                        Tindak Lanjut
                    </label>

                    <select name="tindak_lanjut_id" id="tindak_lanjut_id"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100">

                        <option value="">-- Tidak Dikaitkan dengan Tindak Lanjut --</option>

                        @foreach ($dataTindakLanjut as $tindakLanjut)
                            <option value="{{ $tindakLanjut->id }}"
                                {{ old('tindak_lanjut_id') == $tindakLanjut->id ? 'selected' : '' }}>

                                {{ $tindakLanjut->pelanggaran->siswa->nama_siswa ?? 'Siswa tidak diketahui' }}
                                - {{ $tindakLanjut->jenis_tindak_lanjut }}

                            </option>
                        @endforeach

                    </select>

                    <p class="mt-1 text-xs text-slate-500">
                        Pilih tindak lanjut yang berhubungan dengan siswa tersebut jika ada.
                    </p>

                    @error('tindak_lanjut_id')
                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TANGGAL PENILAIAN --}}
                <div>
                    <label for="tanggal_penilaian" class="mb-2 block text-sm font-semibold text-slate-700">
                        Tanggal Penilaian <span class="text-rose-500">*</span>
                    </label>

                    <input type="date" name="tanggal_penilaian" id="tanggal_penilaian"
                        value="{{ old('tanggal_penilaian', now()->format('Y-m-d')) }}"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100">

                    @error('tanggal_penilaian')
                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ASPEK SIKAP --}}
                <div>
                    <label for="aspek_sikap" class="mb-2 block text-sm font-semibold text-slate-700">
                        Aspek Sikap <span class="text-rose-500">*</span>
                    </label>

                    <select name="aspek_sikap" id="aspek_sikap"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100">

                        <option value="">-- Pilih Aspek Sikap --</option>

                        @foreach (['Kedisiplinan', 'Tanggung Jawab', 'Kepatuhan Tata Tertib', 'Kesopanan', 'Kejujuran'] as $aspek)
                            <option value="{{ $aspek }}" {{ old('aspek_sikap') == $aspek ? 'selected' : '' }}>
                                {{ $aspek }}
                            </option>
                        @endforeach

                    </select>

                    @error('aspek_sikap')
                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- HASIL PERKEMBANGAN --}}
                <div>
                    <label for="hasil_perkembangan" class="mb-2 block text-sm font-semibold text-slate-700">
                        Hasil Perkembangan <span class="text-rose-500">*</span>
                    </label>

                    <select name="hasil_perkembangan" id="hasil_perkembangan"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100">

                        <option value="">-- Pilih Hasil Perkembangan --</option>

                        @foreach (['Meningkat', 'Tetap', 'Perlu Bimbingan'] as $hasil)
                            <option value="{{ $hasil }}"
                                {{ old('hasil_perkembangan') == $hasil ? 'selected' : '' }}>
                                {{ $hasil }}
                            </option>
                        @endforeach

                    </select>

                    @error('hasil_perkembangan')
                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- CATATAN --}}
                <div>
                    <label for="catatan" class="mb-2 block text-sm font-semibold text-slate-700">
                        Catatan Pengamatan
                    </label>

                    <textarea name="catatan" id="catatan" rows="4" placeholder="Tuliskan hasil pengamatan terhadap sikap siswa..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100">{{ old('catatan') }}</textarea>

                    @error('catatan')
                        <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TOMBOL --}}
                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">

                    <a href="{{ route('perkembangan-sikap.index') }}"
                        class="rounded-xl border border-slate-300 px-5 py-3 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Batal
                    </a>

                    <button type="submit"
                        class="rounded-xl bg-emerald-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-900">
                        Simpan Perkembangan
                    </button>

                </div>

            </form>
        </div>
    </div>
@endsection
