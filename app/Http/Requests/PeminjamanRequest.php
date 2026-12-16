<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'anggota';
    }

    public function rules(): array
    {
        return ['buku_id' => ['required', 'integer', 'exists:buku,id']];
    }

    public function messages(): array
    {
        return [
            'buku_id.required' => 'Buku wajib dipilih.',
            'buku_id.exists' => 'Buku yang dipilih tidak ditemukan.',
        ];
    }
}
