<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $siswaId = $this->route('siswa')?->id;

        return [
            'nama_siswa'    => 'required|string|max:255',
            'nisn'          => 'required|string|unique:siswa,nisn,' . $siswaId,
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat'        => 'required|string',
            'foto_siswa'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'instagram'     => 'nullable|string|max:100',
            'quotes'        => 'nullable|string|max:500',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_siswa'    => 'Nama Siswa',
            'nisn'          => 'NISN',
            'jenis_kelamin' => 'Jenis Kelamin',
            'alamat'        => 'Alamat',
            'foto_siswa'    => 'Foto Siswa',
            'instagram'     => 'Instagram',
            'quotes'        => 'Quotes',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_siswa.required'    => 'Nama Siswa harus diisi dan tidak boleh kosong.',
            'nama_siswa.max'         => 'Nama Siswa tidak boleh lebih dari :max karakter.',
            'nisn.required'          => 'NISN harus diisi dan tidak boleh kosong.',
            'nisn.unique'            => 'NISN tersebut sudah terdaftar, gunakan NISN lain.',
            'jenis_kelamin.required' => 'Jenis Kelamin harus dipilih dan tidak boleh kosong.',
            'jenis_kelamin.in'       => 'Jenis Kelamin harus Laki-laki atau Perempuan.',
            'alamat.required'        => 'Alamat harus diisi dan tidak boleh kosong.',
            'foto_siswa.image'       => 'File Foto Siswa harus berupa gambar.',
            'foto_siswa.mimes'       => 'Format foto yang diizinkan: jpeg, png, jpg, webp.',
            'foto_siswa.max'         => 'Ukuran foto maksimal 2MB.',
            'instagram.max'          => 'Instagram tidak boleh lebih dari :max karakter.',
            'quotes.max'             => 'Quotes tidak boleh lebih dari :max karakter.',
        ];
    }
}
