@extends('layouts.app')
@section('title','Tulis Artikel')
@section('content')

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Tulis Artikel</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> <a href="{{ route('artikel.index') }}">Artikel</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Tambah</div>
    </div>
    <a href="{{ route('artikel.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width:800px;">
    <div class="card-header"><div class="card-title"><i class="fas fa-newspaper" style="color:var(--warning);margin-right:8px;"></i>Form Artikel</div></div>
    <div class="card-body">
        <form action="{{ route('artikel.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-row">
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">Judul Artikel <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="judul_artikel" class="form-control @error('judul_artikel') is-invalid @enderror"
                        value="{{ old('judul_artikel') }}" placeholder="Judul artikel yang menarik...">
                    @error('judul_artikel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Jurusan (opsional)</label>
                <select name="jurusan_id" class="form-control">
                    <option value="">-- Artikel Umum (tidak ada jurusan) --</option>
                    @foreach($jurusan as $j)
                        <option value="{{ $j->id }}" {{ old('jurusan_id')==$j->id?'selected':'' }}>{{ $j->nama_jurusan }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Gambar Cover</label>
                <div class="file-upload-area">
                    <input type="file" name="gambar" accept="image/*" onchange="previewImage(this,'preview-gambar')">
                    <i class="fas fa-image"></i>
                    <p>Upload gambar cover artikel (maks 4MB)</p>
                </div>
                <div class="file-preview" id="preview-gambar"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Isi Artikel <span style="color:var(--danger)">*</span></label>
                <textarea name="isi_artikel" class="form-control summernote @error('isi_artikel') is-invalid @enderror"
                    placeholder="Tulis isi artikel di sini...">{{ old('isi_artikel') }}</textarea>
                @error('isi_artikel')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Publikasikan</button>
                <a href="{{ route('artikel.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
