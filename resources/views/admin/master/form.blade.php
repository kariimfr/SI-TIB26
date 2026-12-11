@extends('layouts.app')

@section('title', ($item ? 'Ubah ' : 'Tambah ') . $config['label'])

@section('content')
    <div class="max-w-4xl">
        <h1 class="ui-page-title">{{ $item ? 'Ubah' : 'Tambah' }} {{ $config['label'] }}</h1>

        <form method="POST"
            action="{{ $item ? route('admin.master.update', [$jenis, $item->id]) : route('admin.master.store', $jenis) }}"
            class="ui-card ui-card-pad mt-5">
            @csrf
            @if ($item)
                @method('PUT')
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                @foreach ($config['fields'] as $name => $field)
                    @php
                        $kolomPenuh = in_array($name, ['alamat', 'deskripsi', 'roles']);
                    @endphp

                    <div class="{{ $kolomPenuh ? 'sm:col-span-2' : '' }}">

                        {{-- Pilihan role pengguna --}}
                        @if ($field['type'] === 'roles')
                            @php
                                // pluck() mengambil satu kolom tertentu dari sekumpulan data.
                                // old() mengambil kembali input yang tadi dikirim ke form
                                $roleTerpilih = old('roles', $item?->roles->pluck('name')->toArray() ?? []);
                            @endphp

                            <span class="ui-label">Role</span>

                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach ($field['options'] as $role)
                                    <label
                                        class="flex min-h-11 items-center gap-2 rounded-lg border border-slate-300 px-3 text-sm text-slate-700 transition hover:border-blue-300 hover:text-blue-800">
                                        <input type="checkbox" name="roles[]" value="{{ $role }}"
                                            @if (in_array($role, $roleTerpilih)) checked @endif
                                            class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-600">
                                        {{ $role }}
                                    </label>
                                @endforeach
                            </div>

                            <p class="ui-help">Centang role yang diberikan kepada pengguna.</p>

                            {{-- Data yang hanya ditampilkan dan tidak bisa diedit --}}
                        @elseif ($field['type'] === 'readonly')
                            @php
                                $nilai = old($name, $item?->{$name}) ?: '—';
                            @endphp

                            <span class="ui-label">{{ $field['label'] }}</span>
                            <p class="ui-card mt-1 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                                {{ $nilai }}
                            </p>

                            {{-- Pilihan dari daftar --}}
                        @elseif ($field['type'] === 'select')
                            <label for="{{ $name }}" class="ui-label">
                                {{ $field['label'] }}
                            </label>

                            <select id="{{ $name }}" name="{{ $name }}" class="ui-input">
                                <option value="">— Pilih —</option>

                                @foreach ($field['options'] as $value => $label)
                                    <option value="{{ $value }}" @if (old($name, $item?->{$name}) == $value) selected @endif>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>

                            {{-- Kotak untuk teks panjang --}}
                        @elseif ($field['type'] === 'textarea')
                            <label for="{{ $name }}" class="ui-label">
                                {{ $field['label'] }}
                            </label>

                            <textarea id="{{ $name }}" name="{{ $name }}" rows="3" class="ui-input">{{ old($name, $item?->{$name}) }}</textarea>

                            {{-- Input biasa, seperti nama, email, dan kata sandi --}}
                        @else
                            <label for="{{ $name }}" class="ui-label">
                                {{ $field['label'] }}
                            </label>

                            <input id="{{ $name }}" name="{{ $name }}" type="{{ $field['type'] }}"
                                @if ($field['type'] === 'password') value=""
                    @else
                        value="{{ old($name, $item?->{$name}) }}" @endif
                                class="ui-input">

                            @if ($field['type'] === 'password')
                                <p class="ui-help">Kosongkan jika kata sandi tidak diubah.</p>
                            @endif
                        @endif

                        {{-- Tampilkan pesan kesalahan untuk kolom ini, jika ada --}}
                        @error($name)
                            <p class="ui-error">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>
            <div class="mt-6 flex flex-col gap-3 border-t border-slate-200 pt-5 sm:flex-row">
                <button type="submit" class="ui-btn-primary w-full sm:w-auto">Simpan</button>
                <a href="{{ route('admin.master.index', $jenis) }}" class="ui-btn-secondary w-full sm:w-auto">Batal</a>
            </div>
        </form>
    </div>
@endsection
