<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BukuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $buku = $this->route('buku');

        return [
            'isbn' => ['nullable', 'string', 'max:20', Rule::unique('buku', 'isbn')->ignore($buku?->getKey())],
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'penerbit_id' => ['required', 'exists:penerbit,id'],
            'tahun_terbit' => ['nullable', 'integer', 'between:1000,'.(date('Y') + 1)],
            'bahasa' => ['required', 'string', 'max:50'],
            'stok' => ['required', 'integer', 'min:0', 'max:100000'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'sampul' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' => 'Judul buku wajib diisi.',
            'penulis.required' => 'Nama penulis wajib diisi.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'penerbit_id.required' => 'Penerbit wajib dipilih.',
            'penerbit_id.exists' => 'Penerbit yang dipilih tidak ditemukan.',
            'stok.required' => 'Stok buku wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka bulat.',
            'stok.min' => 'Stok tidak boleh kurang dari nol.',
            'sampul.image' => 'File sampul harus berupa gambar.',
            'sampul.mimes' => 'Sampul hanya boleh berformat JPG atau PNG.',
            'sampul.max' => 'Ukuran sampul maksimal 2 MB.',
        ];
    }
}
