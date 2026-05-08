<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\TentangSekolahController;
use App\Http\Controllers\JabatanController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('siswa', SiswaController::class);
Route::resource('guru', GuruController::class);
Route::resource('jurusan', JurusanController::class);
Route::resource('artikel', ArtikelController::class);
Route::resource('jabatan', JabatanController::class);

Route::get('/tentang', [TentangSekolahController::class, 'index'])->name('tentang.index');
Route::get('/tentang/edit', [TentangSekolahController::class, 'edit'])->name('tentang.edit');
Route::put('/tentang', [TentangSekolahController::class, 'update'])->name('tentang.update');
