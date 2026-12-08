<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('pengguna', 'email')],

            'role' => ['required', Rule::in(['guru', 'siswa'])],

            'nis' => [
                'nullable',
                'required_if:role,siswa',
                'string',
                'max:30',
                Rule::unique('siswa', 'nis'),
            ],

            'rombel' => [
                'nullable',
                'required_if:role,siswa',
                'string',
                'max:100',
            ],

            'password' => ['required', 'string', 'confirmed', Password::min(8)],
            'password_confirmation' => ['required', 'same:password'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email ini sudah digunakan.',
            'role.in' => 'Role hanya boleh guru atau siswa.',
            'nis.required_if' => 'NIS wajib diisi untuk siswa.',
            'nis.unique' => 'NIS ini sudah digunakan.',
            'rombel.required_if' => 'Rombel wajib diisi untuk siswa.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password_confirmation.same' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }
}
