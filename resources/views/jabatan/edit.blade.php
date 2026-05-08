@extends('layouts.app')
@section('title','Edit Jabatan')
@section('content')

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Edit Jabatan</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> <a href="{{ route('jabatan.index') }}">Jabatan</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Edit</div>
    </div>
    <a href="{{ route('jabatan.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width:500px;">
    <div class="card-header"><div class="card-title">Form Edit Jabatan</div></div>
    <div class="card-body">
        <form action="{{ route('jabatan.update', $jabatan) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Jabatan</label>
                <input type="text" name="nama_jabatan" class="form-control @error('nama_jabatan') is-invalid @enderror"
                    value="{{ old('nama_jabatan', $jabatan->nama_jabatan) }}" required>
                @error('nama_jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="{{ route('jabatan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection
