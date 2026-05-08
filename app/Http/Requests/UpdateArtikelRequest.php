<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArtikelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul_artikel' => 'required|string|max:255',
            'jurusan_id'    => 'nullable|exists:jurusan,id',
            'isi_artikel'   => 'required|string',
            'gambar'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ];
    }

    public function attributes(): array
    {
        return [
            'judul_artikel' => 'Judul Artikel',
            'jurusan_id'    => 'Jurusan',
            'isi_artikel'   => 'Isi Artikel',
            'gambar'        => 'Gambar',
        ];
    }

    public function messages(): array
    {
        return [
            'judul_artikel.required' => 'Judul Artikel harus diisi dan tidak boleh kosong.',
            'judul_artikel.max'      => 'Judul Artikel tidak boleh lebih dari :max karakter.',
            'isi_artikel.required'   => 'Isi Artikel harus diisi dan tidak boleh kosong.',
            'jurusan_id.exists'      => 'Jurusan harus dipilih dan tidak boleh kosong.',
            'gambar.image'           => 'File Gambar harus berupa gambar.',
            'gambar.mimes'           => 'Format gambar yang diizinkan: jpeg, png, jpg, webp.',
            'gambar.max'             => 'Ukuran gambar maksimal 4MB.',
        ];
    }
}
