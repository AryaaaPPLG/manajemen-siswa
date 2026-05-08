<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Artikel;
use App\Models\Jabatan;
use App\Models\TentangSekolah;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'siswa'   => Siswa::count(),
            'guru'    => Guru::count(),
            'jurusan' => Jurusan::count(),
            'artikel' => Artikel::count(),
            'jabatan' => Jabatan::count(),
        ];

        $recentSiswa   = Siswa::latest()->take(5)->get();
        $recentArtikel = Artikel::with('jurusan')->latest()->take(4)->get();
        $tentang       = TentangSekolah::first();

        return view('dashboard', compact('stats', 'recentSiswa', 'recentArtikel', 'tentang'));
    }
}
