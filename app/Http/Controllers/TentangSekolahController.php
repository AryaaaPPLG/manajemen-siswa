<?php

namespace App\Http\Controllers;

use App\Models\TentangSekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TentangSekolahController extends Controller
{
    public function index()
    {
        $tentang = TentangSekolah::first();
        return view('tentang.index', compact('tentang'));
    }

    public function edit()
    {
        $tentang = TentangSekolah::first();
        return view('tentang.edit', compact('tentang'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate(
            [
                'nama_sekolah'    => 'required|string|max:255',
                'tentang_sekolah' => 'required|string',
                'logo_sekolah'    => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
                'email'           => 'nullable|email|max:255',
                'telepon'         => 'nullable|string|max:20',
                'alamat'          => 'nullable|string',
            ],
            [
                'nama_sekolah.required'    => 'Nama Sekolah harus diisi dan tidak boleh kosong.',
                'nama_sekolah.max'         => 'Nama Sekolah tidak boleh lebih dari :max karakter.',
                'tentang_sekolah.required' => 'Deskripsi Tentang Sekolah harus diisi dan tidak boleh kosong.',
                'logo_sekolah.image'       => 'File Logo Sekolah harus berupa gambar.',
                'logo_sekolah.mimes'       => 'Format logo yang diizinkan: jpeg, png, jpg, webp, svg.',
                'logo_sekolah.max'         => 'Ukuran logo maksimal 2MB.',
                'email.email'              => 'Format Email tidak valid.',
                'email.max'                => 'Email tidak boleh lebih dari :max karakter.',
                'telepon.max'              => 'Telepon tidak boleh lebih dari :max karakter.',
            ]
        );

        $tentang = TentangSekolah::first();

        if ($request->hasFile('logo_sekolah')) {
            if ($tentang && $tentang->logo_sekolah) {
                Storage::disk('public')->delete($tentang->logo_sekolah);
            }
            $validated['logo_sekolah'] = $request->file('logo_sekolah')->store('sekolah', 'public');
        }

        if ($tentang) {
            $tentang->update($validated);
        } else {
            TentangSekolah::create($validated);
        }

        return redirect()->route('tentang.index')
            ->with('success', 'Profil sekolah berhasil diperbarui!');
    }
}
