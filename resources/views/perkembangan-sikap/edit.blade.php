@extends('layouts.app')

@section('title', 'Edit Perkembangan Sikap')

@section('content')
    <div class="mx-auto max-w-4xl">

        {{-- HEADER --}}
        <div class="mb-6">
            <a href="{{ route('perkembangan-sikap.index') }}"
                class="mb-3 inline-flex items-center gap-2 text-sm text-slate-500 hover:text-emerald-700">
                ← Kembali ke Perkembangan Sikap
            </a>

            <h1 class="text-2xl font-bold text-slate-800">
                Edit Perkembangan Sikap
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Perbarui catatan perkembangan sikap siswa.
            </p>
        </div>

        {{-- FORM EDIT --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <form action="{{ route('perkembangan-sikap.update', $perkembanganSikap->id) }}" method="POST">

                @csrf
                @method('PUT')

                {{-- NAMA SISWA --}}
                <div class="mb-5">
                    <label for="siswa_id" class="mb-2 block text-sm font-semibold text-slate-700">
                        Nama Siswa
                    </label>

                    <select name="siswa_id" id="siswa_id"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-emerald-600 focus:outline-none"
                        required>

                        <option value="">Pilih Siswa</option>

                        @foreach ($dataSiswa as $siswa)
                            <option value="{{ $siswa->id }}"
                                {{ old('siswa_id', $perkembanganSikap->siswa_id) == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nama_siswa }} - {{ $siswa->nis }}
                            </option>
                        @endforeach
                    </select>

                    @error('siswa_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TINDAK LANJUT --}}
                <div class="mb-5">
                    <label for="tindak_lanjut_id" class="mb-2 block text-sm font-semibold text-slate-700">
                        Tindak Lanjut
                    </label>

                    <select name="tindak_lanjut_id" id="tindak_lanjut_id"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-emerald-600 focus:outline-none">

                        <option value="">Tidak dikaitkan dengan tindak lanjut</option>

                        @foreach ($dataTindakLanjut as $tindakLanjut)
                            <option value="{{ $tindakLanjut->id }}"
                                {{ old('tindak_lanjut_id', $perkembanganSikap->tindak_lanjut_id) == $tindakLanjut->id ? 'selected' : '' }}>

                                {{ $tindakLanjut->pelanggaran->siswa->nama_siswa ?? 'Siswa tidak ditemukan' }}
                                - {{ $tindakLanjut->jenis_tindak_lanjut }}

                            </option>
                        @endforeach
                    </select>

                    @error('tindak_lanjut_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TANGGAL PENILAIAN --}}
                <div class="mb-5">
                    <label for="tanggal_penilaian" class="mb-2 block text-sm font-semibold text-slate-700">
                        Tanggal Penilaian
                    </label>

                    <input type="date" name="tanggal_penilaian" id="tanggal_penilaian"
                        value="{{ old('tanggal_penilaian', $perkembanganSikap->tanggal_penilaian->format('Y-m-d')) }}"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-emerald-600 focus:outline-none"
                        required>

                    @error('tanggal_penilaian')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ASPEK SIKAP --}}
                <div class="mb-5">
                    <label for="aspek_sikap" class="mb-2 block text-sm font-semibold text-slate-700">
                        Aspek Sikap
                    </label>

                    <select name="aspek_sikap" id="aspek_sikap"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-emerald-600 focus:outline-none"
                        required>

                        <option value="">Pilih Aspek Sikap</option>

                        @foreach (['Kedisiplinan', 'Tanggung Jawab', 'Kepatuhan Tata Tertib', 'Kesopanan', 'Kejujuran'] as $aspek)
                            <option value="{{ $aspek }}"
                                {{ old('aspek_sikap', $perkembanganSikap->aspek_sikap) == $aspek ? 'selected' : '' }}>
                                {{ $aspek }}
                            </option>
                        @endforeach
                    </select>

                    @error('aspek_sikap')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- HASIL PERKEMBANGAN --}}
                <div class="mb-5">
                    <label for="hasil_perkembangan" class="mb-2 block text-sm font-semibold text-slate-700">
                        Hasil Perkembangan
                    </label>

                    <select name="hasil_perkembangan" id="hasil_perkembangan"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-emerald-600 focus:outline-none"
                        required>

                        <option value="">Pilih Hasil Perkembangan</option>

                        @foreach (['Meningkat', 'Tetap', 'Perlu Bimbingan'] as $hasil)
                            <option value="{{ $hasil }}"
                                {{ old('hasil_perkembangan', $perkembanganSikap->hasil_perkembangan) == $hasil ? 'selected' : '' }}>
                                {{ $hasil }}
                            </option>
                        @endforeach
                    </select>

                    @error('hasil_perkembangan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- CATATAN --}}
                <div class="mb-6">
                    <label for="catatan" class="mb-2 block text-sm font-semibold text-slate-700">
                        Catatan
                        <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>

                    <textarea name="catatan" id="catatan" rows="4"
                        placeholder="Tuliskan catatan mengenai perkembangan sikap siswa..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-emerald-600 focus:outline-none">{{ old('catatan', $perkembanganSikap->catatan) }}</textarea>

                    @error('catatan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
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
                        Simpan Perubahan
                    </button>

                </div>

            </form>
        </div>
    </div>
@endsection
