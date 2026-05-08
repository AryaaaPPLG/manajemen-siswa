<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuruRequest;
use App\Http\Requests\UpdateGuruRequest;
use App\Models\Guru;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = Guru::with('jabatan');

        if ($request->search) {
            $query->where('nama_guru', 'like', "%{$request->search}%")
                  ->orWhere('nip', 'like', "%{$request->search}%");
        }

        $guru = $query->latest()->paginate(12);

        return view('guru.index', compact('guru'));
    }

    public function create()
    {
        $jabatan = Jabatan::all();

        return view('guru.create', compact('jabatan'));
    }

    public function store(StoreGuruRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('foto_guru')) {
            $validated['foto_guru'] = $request->file('foto_guru')->store('guru', 'public');
        }

        Guru::create($validated);

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil ditambahkan!');
    }

    public function show(Guru $guru)
    {
        return view('guru.show', compact('guru'));
    }

    public function edit(Guru $guru)
    {
        $jabatan = Jabatan::all();

        return view('guru.edit', compact('guru', 'jabatan'));
    }

    public function update(UpdateGuruRequest $request, Guru $guru)
    {
        $validated = $request->validated();

        if ($request->hasFile('foto_guru')) {
            if ($guru->foto_guru) {
                Storage::disk('public')->delete($guru->foto_guru);
            }
            $validated['foto_guru'] = $request->file('foto_guru')->store('guru', 'public');
        }

        $guru->update($validated);

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil diperbarui!');
    }

    public function destroy(Guru $guru)
    {
        if ($guru->foto_guru) {
            Storage::disk('public')->delete($guru->foto_guru);
        }

        $guru->delete();

        return redirect()->route('guru.index')
            ->with('success', 'Data guru berhasil dihapus!');
    }
}
