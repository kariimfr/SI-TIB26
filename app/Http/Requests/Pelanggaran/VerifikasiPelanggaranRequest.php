<?php

namespace App\Http\Requests\Pelanggaran;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifikasiPelanggaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('verify', $this->route('pelanggaran'));
    }

    public function rules(): array
    {
        return [
            'keputusan' => ['required', Rule::in(['setujui', 'tolak'])],
            'alasan_penolakan' => [
                Rule::requiredIf($this->input('keputusan') === 'tolak'),
                'nullable',
                'string',
                'min:5',
                'max:1000',
            ],
        ];
    }
}
