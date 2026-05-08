@extends('layouts.app')
@section('title','Edit Artikel')
@section('content')

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Edit Artikel</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> <a href="{{ route('artikel.index') }}">Artikel</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Edit</div>
    </div>
    <a href="{{ route('artikel.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width:800px;">
    <div class="card-header"><div class="card-title"><i class="fas fa-newspaper" style="color:var(--warning);margin-right:8px;"></i>Edit Artikel</div></div>
    <div class="card-body">
        <form action="{{ route('artikel.update', $artikel) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label">Judul Artikel <span style="color:var(--danger)">*</span></label>
                <input type="text" name="judul_artikel" class="form-control @error('judul_artikel') is-invalid @enderror" value="{{ old('judul_artikel', $artikel->judul_artikel) }}" required>
                @error('judul_artikel')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Jurusan (opsional)</label>
                <select name="jurusan_id" class="form-control">
                    <option value="">-- Artikel Umum --</option>
                    @foreach($jurusan as $j)
                        <option value="{{ $j->id }}" {{ old('jurusan_id',$artikel->jurusan_id)==$j->id?'selected':'' }}>{{ $j->nama_jurusan }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Gambar Cover</label>
                @if($artikel->gambar)
                    <div style="margin-bottom:10px;"><img src="{{ Storage::url($artikel->gambar) }}" style="height:120px;border-radius:10px;border:1px solid var(--border);"></div>
                @endif
                <div class="file-upload-area">
                    <input type="file" name="gambar" accept="image/*" onchange="previewImage(this,'preview-gambar')">
                    <i class="fas fa-image"></i>
                    <p>Upload gambar baru (kosongkan untuk tidak mengubah)</p>
                </div>
                <div class="file-preview" id="preview-gambar"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Isi Artikel <span style="color:var(--danger)">*</span></label>
                <textarea name="isi_artikel" class="form-control summernote @error('isi_artikel') is-invalid @enderror">{{ old('isi_artikel', $artikel->isi_artikel) }}</textarea>
                @error('isi_artikel')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
                <a href="{{ route('artikel.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
