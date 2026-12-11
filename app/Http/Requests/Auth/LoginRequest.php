<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function authenticate(): void
    {
        // attempt Mencoba login dengan email dan password; jika tidak cocok, tampilkan pesan gagal.
        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            // Hentikan proses dan tampilkan pesan jika login gagal.
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }
    }
}
