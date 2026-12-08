<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $pengguna = $request->user();

        if ($pengguna && method_exists($pengguna, 'loadMissing')) {
            $pengguna->loadMissing(['siswa', 'guru']);
        }

        return view('profile.edit', compact('pengguna'));
    }

    public function update(Request $request): RedirectResponse
    {
        $pengguna = $request->user();

        abort_unless($pengguna, 403);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique($pengguna->getTable(), 'email')
                    ->ignore($pengguna->getKey(), $pengguna->getKeyName()),
            ],
        ]);

        $pengguna->forceFill($validated)->save();

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Profil berhasil diperbarui.');
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $pengguna = $request->user();

        abort_unless($pengguna, 403);

        $validated = $request->validateWithBag('updatePhoto', [
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($pengguna->foto && Storage::disk('public')->exists($pengguna->foto)) {
            Storage::disk('public')->delete($pengguna->foto);
        }

        $path = $validated['foto']->store('avatars', 'public');

        $pengguna->forceFill([
            'foto' => $path,
        ])->save();

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Foto profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $pengguna = $request->user();

        abort_unless($pengguna, 403);

        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $pengguna->forceFill([
            'password' => Hash::make($validated['password']),
        ])->save();

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Kata sandi berhasil diperbarui.');
    }
}
