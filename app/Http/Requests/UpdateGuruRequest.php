<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGuruRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $guruId = $this->route('guru')?->id;

        return [
            'nama_guru'     => 'required|string|max:255',
            'nip'           => 'required|string|unique:guru,nip,' . $guruId,
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat'        => 'required|string',
            'foto_guru'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'jabatan_id'    => 'required|exists:jabatan,id',
            'mapel'         => 'nullable|string|max:255',
            'instagram'     => 'nullable|string|max:100',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_guru'     => 'Nama Guru',
            'nip'           => 'NIP',
            'jenis_kelamin' => 'Jenis Kelamin',
            'alamat'        => 'Alamat',
            'foto_guru'     => 'Foto Guru',
            'jabatan_id'    => 'Jabatan',
            'mapel'         => 'Mata Pelajaran',
            'instagram'     => 'Instagram',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_guru.required'     => 'Nama Guru harus diisi dan tidak boleh kosong.',
            'nama_guru.max'          => 'Nama Guru tidak boleh lebih dari :max karakter.',
            'nip.required'           => 'NIP harus diisi dan tidak boleh kosong.',
            'nip.unique'             => 'NIP tersebut sudah terdaftar, gunakan NIP lain.',
            'jenis_kelamin.required' => 'Jenis Kelamin harus dipilih dan tidak boleh kosong.',
            'jenis_kelamin.in'       => 'Jenis Kelamin harus Laki-laki atau Perempuan.',
            'alamat.required'        => 'Alamat harus diisi dan tidak boleh kosong.',
            'jabatan_id.required'    => 'Jabatan harus dipilih dan tidak boleh kosong.',
            'jabatan_id.exists'      => 'Jabatan yang dipilih tidak valid.',
            'foto_guru.image'        => 'File Foto Guru harus berupa gambar.',
            'foto_guru.mimes'        => 'Format foto yang diizinkan: jpeg, png, jpg, webp.',
            'foto_guru.max'          => 'Ukuran foto maksimal 2MB.',
            'mapel.max'              => 'Mata Pelajaran tidak boleh lebih dari :max karakter.',
            'instagram.max'          => 'Instagram tidak boleh lebih dari :max karakter.',
        ];
    }
}
