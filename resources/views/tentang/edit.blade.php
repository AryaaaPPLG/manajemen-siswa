@extends('layouts.app')
@section('title','Edit Profil Sekolah')
@section('content')

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Edit Profil Sekolah</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> <a href="{{ route('tentang.index') }}">Profil Sekolah</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Edit</div>
    </div>
    <a href="{{ route('tentang.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width:700px;">
    <div class="card-header"><div class="card-title"><i class="fas fa-school" style="color:var(--primary-light);margin-right:8px;"></i>Form Profil Sekolah</div></div>
    <div class="card-body">
        <form action="{{ route('tentang.update') }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label">Logo Sekolah</label>
                @if($tentang && $tentang->logo_sekolah)
                    <div style="margin-bottom:10px;"><img src="{{ Storage::url($tentang->logo_sekolah) }}" style="height:80px;border-radius:10px;border:1px solid var(--border);"></div>
                @endif
                <div class="file-upload-area">
                    <input type="file" name="logo_sekolah" accept="image/*,image/svg+xml" onchange="previewImage(this,'preview-logo')">
                    <i class="fas fa-school"></i>
                    <p>Upload logo sekolah (JPG, PNG, SVG — maks 2MB)</p>
                </div>
                <div class="file-preview" id="preview-logo"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Nama Sekolah <span style="color:var(--danger)">*</span></label>
                <input type="text" name="nama_sekolah" class="form-control @error('nama_sekolah') is-invalid @enderror"
                    value="{{ old('nama_sekolah', $tentang->nama_sekolah ?? '') }}" required placeholder="Contoh: SMA Negeri 1 Jakarta">
                @error('nama_sekolah')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $tentang->email ?? '') }}" placeholder="sekolah@email.com">
                </div>
                <div class="form-group">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $tentang->telepon ?? '') }}" placeholder="021-xxxx">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat sekolah lengkap">{{ old('alamat', $tentang->alamat ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Tentang Sekolah <span style="color:var(--danger)">*</span></label>
                <textarea name="tentang_sekolah" class="form-control summernote @error('tentang_sekolah') is-invalid @enderror" 
                    placeholder="Deskripsi sekolah, visi misi, sejarah...">{{ old('tentang_sekolah', $tentang->tentang_sekolah ?? '') }}</textarea>
                @error('tentang_sekolah')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="{{ route('tentang.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
