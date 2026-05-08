@extends('layouts.app')
@section('title','Tambah Jurusan')
@section('content')
@push('styles')
<style>
.checkbox-grid { display: grid; grid-template-columns: repeat(auto-fill,minmax(200px,1fr)); gap: 8px; }
.checkbox-item {
    display: flex; align-items: center; gap: 10px; padding: 10px 14px;
    background: var(--bg3); border: 1px solid var(--border); border-radius: 10px;
    cursor: pointer; transition: all .2s; font-size: 13px; color: var(--text-muted);
}
.checkbox-item:hover { border-color: var(--primary); color: var(--text); }
.checkbox-item input[type=checkbox] { accent-color: var(--primary); width: 16px; height: 16px; }
.checkbox-item.checked { background: rgba(232,98,42,.1); border-color: var(--primary); color: var(--text); }
</style>
@endpush

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Tambah Jurusan</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> <a href="{{ route('jurusan.index') }}">Jurusan</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Tambah</div>
    </div>
    <a href="{{ route('jurusan.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width:800px;">
    <div class="card-header"><div class="card-title"><i class="fas fa-layer-group" style="color:var(--success);margin-right:8px;"></i>Form Data Jurusan</div></div>
    <div class="card-body">
        <form action="{{ route('jurusan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nama Jurusan <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="nama_jurusan" class="form-control @error('nama_jurusan') is-invalid @enderror"
                        value="{{ old('nama_jurusan') }}" placeholder="Contoh: Teknik Komputer Jaringan">
                    @error('nama_jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Kelas <span style="color:var(--danger)">*</span></label>
                    <select name="kelas" class="form-control @error('kelas') is-invalid @enderror">
                        <option value="">-- Pilih Kelas --</option>
                        <option value="10" {{ old('kelas')=='10'?'selected':'' }}>Kelas 10</option>
                        <option value="11" {{ old('kelas')=='11'?'selected':'' }}>Kelas 11</option>
                        <option value="12" {{ old('kelas')=='12'?'selected':'' }}>Kelas 12</option>
                    </select>
                    @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Logo Jurusan</label>
                <div class="file-upload-area">
                    <input type="file" name="logo_jurusan" accept="image/*" onchange="previewImage(this,'preview-logo')">
                    <i class="fas fa-image"></i>
                    <p>Upload logo jurusan (maks 2MB)</p>
                </div>
                <div class="file-preview" id="preview-logo"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Tentang Jurusan <span style="color:var(--danger)">*</span></label>
                <textarea name="tentang_jurusan" class="form-control summernote @error('tentang_jurusan') is-invalid @enderror"  placeholder="Deskripsi jurusan...">{{ old('tentang_jurusan') }}</textarea>
                @error('tentang_jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <!-- Siswa -->
            <div class="form-group">
                <label class="form-label">Siswa dalam Jurusan ini</label>
                <div class="checkbox-grid">
                    @foreach($siswa as $s)
                    <label class="checkbox-item {{ in_array($s->id, old('siswa_ids',[])) ? 'checked' : '' }}">
                        <input type="checkbox" name="siswa_ids[]" value="{{ $s->id }}"
                            {{ in_array($s->id, old('siswa_ids',[])) ? 'checked' : '' }}
                            onchange="this.closest('.checkbox-item').classList.toggle('checked',this.checked)">
                        <span>{{ $s->nama_siswa }}</span>
                    </label>
                    @endforeach
                </div>
                @if($siswa->isEmpty())<p style="color:var(--text-muted);font-size:13px;">Belum ada siswa. <a href="{{ route('siswa.create') }}">Tambah siswa</a></p>@endif
            </div>

            <!-- Guru -->
            <div class="form-group">
                <label class="form-label">Guru dalam Jurusan ini</label>
                <div class="checkbox-grid">
                    @foreach($guru as $g)
                    <label class="checkbox-item {{ in_array($g->id, old('guru_ids',[])) ? 'checked' : '' }}">
                        <input type="checkbox" name="guru_ids[]" value="{{ $g->id }}"
                            {{ in_array($g->id, old('guru_ids',[])) ? 'checked' : '' }}
                            onchange="this.closest('.checkbox-item').classList.toggle('checked',this.checked)">
                        <span>{{ $g->nama_guru }} <span style="opacity:.5;">({{ $g->jabatan->nama_jabatan ?? '' }})</span></span>
                    </label>
                    @endforeach
                </div>
                @if($guru->isEmpty())<p style="color:var(--text-muted);font-size:13px;">Belum ada guru. <a href="{{ route('guru.create') }}">Tambah guru</a></p>@endif
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
