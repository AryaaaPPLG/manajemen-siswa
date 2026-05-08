<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index()
    {
        $jabatan = Jabatan::withCount('guru')->latest()->paginate(10);
        return view('jabatan.index', compact('jabatan'));
    }

    public function create()
    {
        return view('jabatan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            ['nama_jabatan' => 'required|string|max:255'],
            [
                'nama_jabatan.required' => 'Nama Jabatan harus diisi dan tidak boleh kosong.',
                'nama_jabatan.max'      => 'Nama Jabatan tidak boleh lebih dari :max karakter.',
            ]
        );

        Jabatan::create($validated);

        return redirect()->route('jabatan.index')
            ->with('success', 'Jabatan berhasil ditambahkan!');
    }

    public function edit(Jabatan $jabatan)
    {
        return view('jabatan.edit', compact('jabatan'));
    }

    public function update(Request $request, Jabatan $jabatan)
    {
        $validated = $request->validate(
            ['nama_jabatan' => 'required|string|max:255'],
            [
                'nama_jabatan.required' => 'Nama Jabatan harus diisi dan tidak boleh kosong.',
                'nama_jabatan.max'      => 'Nama Jabatan tidak boleh lebih dari :max karakter.',
            ]
        );

        $jabatan->update($validated);

        return redirect()->route('jabatan.index')
            ->with('success', 'Jabatan berhasil diperbarui!');
    }

    public function destroy(Jabatan $jabatan)
    {
        $jabatan->delete();
        return redirect()->route('jabatan.index')
            ->with('success', 'Jabatan berhasil dihapus!');
    }
}
