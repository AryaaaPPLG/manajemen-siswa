<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJurusanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_jurusan'    => 'required|string|max:255',
            'logo_jurusan'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'tentang_jurusan' => 'required|string',
            'kelas'           => 'required|in:10,11,12',
            'siswa_ids'       => 'nullable|array',
            'siswa_ids.*'     => 'exists:siswa,id',
            'guru_ids'        => 'nullable|array',
            'guru_ids.*'      => 'exists:guru,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_jurusan'    => 'Nama Jurusan',
            'logo_jurusan'    => 'Logo Jurusan',
            'tentang_jurusan' => 'Tentang Jurusan',
            'kelas'           => 'Kelas',
            'siswa_ids'       => 'Data Siswa',
            'guru_ids'        => 'Data Guru',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_jurusan.required'    => 'Nama Jurusan harus diisi dan tidak boleh kosong.',
            'nama_jurusan.max'         => 'Nama Jurusan tidak boleh lebih dari :max karakter.',
            'tentang_jurusan.required' => 'Deskripsi Tentang Jurusan harus diisi dan tidak boleh kosong.',
            'kelas.required'           => 'Kelas harus dipilih dan tidak boleh kosong.',
            'kelas.in'                 => 'Kelas harus salah satu dari: 10, 11, atau 12.',
            'logo_jurusan.image'       => 'File Logo Jurusan harus berupa gambar.',
            'logo_jurusan.mimes'       => 'Format logo yang diizinkan: jpeg, png, jpg, webp.',
            'logo_jurusan.max'         => 'Ukuran logo maksimal 2MB.',
            'siswa_ids.array'          => 'Data Siswa tidak valid.',
            'siswa_ids.*.exists'       => 'Salah satu siswa yang dipilih tidak valid.',
            'guru_ids.array'           => 'Data Guru tidak valid.',
            'guru_ids.*.exists'        => 'Salah satu guru yang dipilih tidak valid.',
        ];
    }
}
