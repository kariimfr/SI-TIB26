@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    @php
        $pengguna = $pengguna ?? Auth::user();
        $inisial = mb_strtoupper(
            collect(explode(' ', trim($pengguna->nama)))
                ->filter()
                ->map(fn($bagian) => mb_substr($bagian, 0, 1))
                ->take(2)
                ->implode(''),
        );
        $peran = $pengguna->hasRole('admin')
            ? 'Admin'
            : ($pengguna->hasRole('guru')
                ? 'Guru'
                : ($pengguna->hasRole('siswa')
                    ? 'Siswa'
                    : 'Menunggu persetujuan'));
        $fotoUrl = $pengguna->foto ? asset('storage/' . $pengguna->foto) : null;
        $tanggalBergabung = optional($pengguna->created_at)->translatedFormat('d M Y');
        $hasPhotoErrors = isset($errors) && $errors->updatePhoto->any();
        $hasPasswordErrors = isset($errors) && $errors->updatePassword->any();
        $hasProfileErrors = $errors->has('nama') || $errors->has('email');
        $defaultTab = $hasPasswordErrors ? 'keamanan' : 'profil';
    @endphp

    <div x-data="{
        tab: '{{ $defaultTab }}',
        editProfil: {{ $hasProfileErrors ? 'true' : 'false' }},
        editFoto: {{ $hasPhotoErrors ? 'true' : 'false' }},
        previewFoto: @js($fotoUrl)
    }" class="space-y-6">
        <section class="ui-card overflow-hidden">
            <div class="px-5 pt-6 pb-4 sm:px-7 sm:pt-7">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-4 sm:gap-5">
                        <form method="POST" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data">
                            @csrf

                            <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp"
                                class="hidden">

                            <label for="foto" class="relative block shrink-0 cursor-pointer"
                                title="Klik untuk ganti foto profil">
                                @if ($pengguna->foto)
                                    <img src="{{ asset('storage/' . $pengguna->foto) }}" alt="Foto {{ $pengguna->nama }}"
                                        class="h-16 w-16 rounded-full object-cover ring-4 ring-emerald-50 sm:h-20 sm:w-20">
                                @else
                                    <span
                                        class="flex h-16 w-16 items-center justify-center rounded-full bg-emerald-700 text-xl font-semibold text-white ring-4 ring-emerald-50 sm:h-20 sm:w-20 sm:text-2xl">
                                        {{ $inisial }}
                                    </span>
                                @endif

                                <span
                                    class="absolute -right-1 -bottom-1 flex h-8 w-8 items-center justify-center rounded-full border border-emerald-200 bg-white text-emerald-700 shadow-xs transition hover:bg-emerald-50"
                                    title="Ganti foto profil" aria-hidden="true">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
                                    </svg>
                                </span>
                            </label>

                            @error('foto', 'updatePhoto')
                                <p class="ui-error mt-2">{{ $message }}</p>
                            @enderror
                        </form>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 class="truncate text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">
                                    {{ $pengguna->nama }}
                                </h1>
                                <span
                                    class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800">
                                    {{ $peran }}
                                </span>
                            </div>

                            <p class="mt-0.5 truncate text-sm text-slate-500">
                                {{ $pengguna->email }}
                            </p>

                            <div class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500">
                                @if ($tanggalBergabung)
                                    <span>Terdaftar sejak {{ $tanggalBergabung }}</span>
                                    <span aria-hidden="true">&bull;</span>
                                @endif
                                <span class="inline-flex items-center gap-1.5 font-medium text-emerald-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    Aktif
                                </span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('dashboard') }}" class="ui-btn-secondary self-start sm:self-center">
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>

            <div class="border-t border-slate-100 px-5 sm:px-7">
                <nav class="-mb-px flex gap-6 overflow-x-auto" aria-label="Tab profil">
                    <button type="button" @click="tab = 'profil'"
                        :class="tab === 'profil'
                            ?
                            'border-emerald-700 text-emerald-700 font-semibold' :
                            'border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300'"
                        class="shrink-0 border-b-2 py-3.5 text-sm transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                        Profil &amp; Akun
                    </button>

                    <button type="button" @click="tab = 'keamanan'"
                        :class="tab === 'keamanan'
                            ?
                            'border-emerald-700 text-emerald-700 font-semibold' :
                            'border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300'"
                        class="shrink-0 border-b-2 py-3.5 text-sm transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700">
                        Keamanan &amp; Sandi
                    </button>
                </nav>
            </div>
        </section>

        <div x-show="tab === 'profil'" x-cloak class="grid gap-5 lg:grid-cols-2">
            <section class="ui-card ui-card-pad">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-base font-semibold text-slate-900">Informasi Akun</h2>
                    <button type="button" @click="editProfil = !editProfil"
                        class="rounded-lg p-1.5 text-slate-400 transition hover:bg-emerald-50 hover:text-emerald-700"
                        title="Edit profil" aria-label="Edit profil">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                        </svg>
                    </button>
                </div>

                <div x-show="!editProfil" class="mt-5 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-slate-400">Nama Lengkap</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $pengguna->nama }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Peran</p>
                        <p class="mt-1 text-sm font-semibold text-emerald-700">{{ $peran }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs text-slate-400">Email</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $pengguna->email }}</p>
                    </div>
                </div>

                <form x-show="editProfil" x-cloak method="POST" action="{{ route('profile.update') }}"
                    class="mt-5 space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="nama" class="ui-label">Nama Lengkap</label>
                        <input id="nama" name="nama" type="text" value="{{ old('nama', $pengguna->nama) }}"
                            class="ui-input @error('nama') ui-input-error @enderror" required>
                        @error('nama')
                            <p class="ui-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="ui-label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $pengguna->email) }}"
                            class="ui-input @error('email') ui-input-error @enderror" required>
                        @error('email')
                            <p class="ui-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <button type="submit" class="ui-btn-primary">Simpan Perubahan</button>
                        <button type="button" @click="editProfil = false" class="ui-btn-secondary">Batal</button>
                    </div>
                </form>
            </section>

            <section class="ui-card ui-card-pad">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-base font-semibold text-slate-900">Detail Identitas</h2>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-slate-400">Status Akun</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">Aktif</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Tingkat Akses</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800">{{ $peran }}</p>
                    </div>

                    @if ($pengguna->siswa)
                        <div>
                            <p class="text-xs text-slate-400">NIS</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800">{{ $pengguna->siswa->nis ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400">Rombel</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800">{{ $pengguna->siswa->rombel ?? '-' }}</p>
                        </div>
                    @elseif ($pengguna->guru)
                        <div>
                            <p class="text-xs text-slate-400">NIP</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800">{{ $pengguna->guru->nip ?? '-' }}</p>
                        </div>
                    @endif
                </div>
            </section>
        </div>

        <div x-show="tab === 'keamanan'" x-cloak class="grid gap-5 lg:grid-cols-2">
            <section class="ui-card ui-card-pad">
                <h2 class="text-base font-semibold text-slate-900">Ubah Kata Sandi</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Gunakan kata sandi saat ini untuk mengonfirmasi perubahan.
                </p>

                <form method="POST" action="{{ route('profile.password.update') }}" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="ui-label">Kata Sandi Saat Ini</label>
                        <input id="current_password" name="current_password" type="password"
                            autocomplete="current-password"
                            class="ui-input @error('current_password', 'updatePassword') ui-input-error @enderror"
                            required>
                        @error('current_password', 'updatePassword')
                            <p class="ui-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="ui-label">Kata Sandi Baru</label>
                        <input id="password" name="password" type="password" autocomplete="new-password"
                            class="ui-input @error('password', 'updatePassword') ui-input-error @enderror" required>
                        @error('password', 'updatePassword')
                            <p class="ui-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="ui-label">Konfirmasi Kata Sandi Baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                            autocomplete="new-password"
                            class="ui-input @error('password_confirmation', 'updatePassword') ui-input-error @enderror"
                            required>
                        @error('password_confirmation', 'updatePassword')
                            <p class="ui-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-1">
                        <button type="submit" class="ui-btn-primary">
                            Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </section>

            <section class="ui-card ui-card-pad">
                <h2 class="text-base font-semibold text-slate-900">Catatan Keamanan</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Tips menjaga keamanan akun pada aplikasi SI-TIB.
                </p>

                <ul class="mt-4 space-y-3 text-sm text-slate-600">
                    <li class="flex items-start gap-2.5 border-b border-slate-100 pb-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-600"></span>
                        <span>Gunakan kombinasi huruf dan angka yang tidak dipakai di akun lain.</span>
                    </li>
                    <li class="flex items-start gap-2.5 border-b border-slate-100 pb-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-600"></span>
                        <span>Pastikan keluar (*logout*) setelah memakai perangkat bersama.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-600"></span>
                        <span>Jika ada perubahan data NIS, rombel, atau peran, hubungi admin master data.</span>
                    </li>
                </ul>
            </section>
        </div>
    </div>

    {{-- Modal Crop Foto Profil --}}
    <div id="crop-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-5 shadow-xl">
            <h3 class="text-base font-semibold text-slate-900">Sesuaikan Foto Profil</h3>
            <p class="mt-0.5 text-xs text-slate-500">Geser atau perbesar gambar sesuai kotak yang diinginkan.</p>

            <div class="mt-4 h-64 w-full overflow-hidden rounded-xl bg-slate-100">
                <img id="crop-image" src="" alt="Preview crop" class="block max-h-full max-w-full">
            </div>

            <div class="mt-4 flex justify-end gap-2">
                <button type="button" id="crop-cancel" class="ui-btn-secondary">Batal</button>
                <button type="button" id="crop-save" class="ui-btn-primary">Simpan Foto</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputFoto = document.getElementById('foto');
            const modal = document.getElementById('crop-modal');
            const cropImage = document.getElementById('crop-image');
            const btnCancel = document.getElementById('crop-cancel');
            const btnSave = document.getElementById('crop-save');
            let cropper = null;

            function tutupModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
                inputFoto.value = '';
            }

            inputFoto.addEventListener('change', function() {
                const file = this.files[0];
                if (!file) return;

                cropImage.src = URL.createObjectURL(file);
                modal.classList.remove('hidden');
                modal.classList.add('flex');

                if (cropper) cropper.destroy();
                cropper = new Cropper(cropImage, {
                    aspectRatio: 1,
                    viewMode: 1,
                });
            });

            btnCancel.addEventListener('click', tutupModal);

            btnSave.addEventListener('click', function() {
                if (!cropper) return;

                btnSave.disabled = true;
                btnSave.textContent = 'Menyimpan...';

                cropper.getCroppedCanvas({
                    width: 400,
                    height: 400
                }).toBlob(function(blob) {
                    const formData = new FormData();
                    formData.append('_token', '{{ csrf_token() }}');
                    formData.append('foto', blob, 'profil.jpg');

                    fetch('{{ route('profile.photo.update') }}', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(() => window.location.reload())
                        .catch(() => {
                            btnSave.disabled = false;
                            btnSave.textContent = 'Simpan Foto';
                            alert('Gagal mengunggah foto.');
                        });
                }, 'image/jpeg', 0.9);
            });
        });
    </script>
@endsection
