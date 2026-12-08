@extends('layouts.app')

@section('title', ($item ? 'Ubah ' : 'Tambah ').$config['label'])

@section('content')
    <div class="max-w-4xl">
        <h1 class="ui-page-title">{{ $item ? 'Ubah' : 'Tambah' }} {{ $config['label'] }}</h1>

        <form method="POST" action="{{ $item ? route('admin.master.update', [$jenis, $item->id]) : route('admin.master.store', $jenis) }}" class="ui-card ui-card-pad mt-5">
            @csrf
            @if ($item)
                @method('PUT')
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                @foreach ($config['fields'] as $name => $field)
                    <div class="{{ in_array($name, ['alamat', 'deskripsi', 'roles']) ? 'sm:col-span-2' : '' }}">
                        @if ($field['type'] === 'roles')
                            <span class="ui-label">Role</span>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @php($selectedRoles = old('roles', $item?->roles->pluck('name')->toArray() ?? []))
                                @foreach ($field['options'] as $role)
                                    <label class="flex min-h-11 items-center gap-2 rounded-lg border border-slate-300 px-3 text-sm text-slate-700 transition hover:border-blue-300 hover:text-blue-800">
                                        <input type="checkbox" name="roles[]" value="{{ $role }}" @checked(in_array($role, $selectedRoles)) class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-600">
                                        {{ $role }}
                                    </label>
                                @endforeach
                            </div>
                            <p class="ui-help">Centang role yang diberikan. Permintaan role dari pendaftaran tetap ditampilkan sebagai catatan.</p>
                        @elseif ($field['type'] === 'readonly')
                            <span class="ui-label">{{ $field['label'] }}</span>
                            <p class="ui-card mt-1 bg-slate-50 px-3 py-2 text-sm text-slate-700">{{ old($name, $item?->{$name}) ?: '—' }}</p>
                        @elseif ($field['type'] === 'select')
                            <label for="{{ $name }}" class="ui-label">{{ $field['label'] }}</label>
                            <select id="{{ $name }}" name="{{ $name }}" class="ui-input">
                                <option value="">— Pilih —</option>
                                @foreach ($field['options'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old($name, $item?->{$name}) == $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        @elseif ($field['type'] === 'textarea')
                            <label for="{{ $name }}" class="ui-label">{{ $field['label'] }}</label>
                            <textarea id="{{ $name }}" name="{{ $name }}" rows="3" class="ui-input">{{ old($name, $item?->{$name}) }}</textarea>
                        @else
                            <label for="{{ $name }}" class="ui-label">{{ $field['label'] }}</label>
                            <input id="{{ $name }}" name="{{ $name }}" type="{{ $field['type'] }}" value="{{ old($name, $field['type'] === 'password' ? null : $item?->{$name}) }}" class="ui-input">
                            @if ($field['type'] === 'password')
                                <p class="ui-help">Kosongkan jika kata sandi tidak diubah.</p>
                            @endif
                        @endif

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
