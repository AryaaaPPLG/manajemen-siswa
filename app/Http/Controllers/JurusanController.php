<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJurusanRequest;
use App\Http\Requests\UpdateJurusanRequest;
use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusan = Jurusan::withCount(['siswa', 'guru'])->latest()->paginate(6);

        return view('jurusan.index', compact('jurusan'));
    }

    public function create()
    {
        $siswa = Siswa::all();
        $guru  = Guru::with('jabatan')->get();

        return view('jurusan.create', compact('siswa', 'guru'));
    }

    public function store(StoreJurusanRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('logo_jurusan')) {
            $validated['logo_jurusan'] = $request->file('logo_jurusan')->store('jurusan', 'public');
        }

        $jurusan = Jurusan::create($validated);

        $jurusan->siswa()->sync($request->siswa_ids ?? []);
        $jurusan->guru()->sync($request->guru_ids ?? []);

        return redirect()->route('jurusan.index')
            ->with('success', 'Jurusan berhasil ditambahkan!');
    }

    public function show(Jurusan $jurusan)
    {
        $jurusan->load(['siswa', 'guru.jabatan', 'artikel']);

        return view('jurusan.show', compact('jurusan'));
    }

    public function edit(Jurusan $jurusan)
    {
        $siswa = Siswa::all();
        $guru  = Guru::with('jabatan')->get();
        $jurusan->load(['siswa', 'guru']);

        return view('jurusan.edit', compact('jurusan', 'siswa', 'guru'));
    }

    public function update(UpdateJurusanRequest $request, Jurusan $jurusan)
    {
        $validated = $request->validated();

        if ($request->hasFile('logo_jurusan')) {
            if ($jurusan->logo_jurusan) {
                Storage::disk('public')->delete($jurusan->logo_jurusan);
            }
            $validated['logo_jurusan'] = $request->file('logo_jurusan')->store('jurusan', 'public');
        }

        $jurusan->update($validated);
        $jurusan->siswa()->sync($request->siswa_ids ?? []);
        $jurusan->guru()->sync($request->guru_ids ?? []);

        return redirect()->route('jurusan.index')
            ->with('success', 'Jurusan berhasil diperbarui!');
    }

    public function destroy(Jurusan $jurusan)
    {
        if ($jurusan->logo_jurusan) {
            Storage::disk('public')->delete($jurusan->logo_jurusan);
        }

        $jurusan->delete();

        return redirect()->route('jurusan.index')
            ->with('success', 'Jurusan berhasil dihapus!');
    }
}
