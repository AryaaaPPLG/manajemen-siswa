@extends('layouts.app')
@section('title','Edit Jurusan')
@section('content')
@push('styles')
<style>
.checkbox-grid { display: grid; grid-template-columns: repeat(auto-fill,minmax(200px,1fr)); gap: 8px; max-height: 240px; overflow-y: auto; padding: 4px; }
.checkbox-item { display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: var(--bg3); border: 1px solid var(--border); border-radius: 10px; cursor: pointer; transition: all .2s; font-size: 13px; color: var(--text-muted); }
.checkbox-item:hover { border-color: var(--primary); color: var(--text); }
.checkbox-item input[type=checkbox] { accent-color: var(--primary); width: 16px; height: 16px; }
.checkbox-item.checked { background: rgba(232,98,42,.1); border-color: var(--primary); color: var(--text); }
</style>
@endpush

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Edit Jurusan</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> <a href="{{ route('jurusan.index') }}">Jurusan</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Edit</div>
    </div>
    <a href="{{ route('jurusan.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width:800px;">
    <div class="card-header"><div class="card-title"><i class="fas fa-layer-group" style="color:var(--success);margin-right:8px;"></i>Edit Data Jurusan</div></div>
    <div class="card-body">
        <form action="{{ route('jurusan.update', $jurusan) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nama Jurusan <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="nama_jurusan" class="form-control @error('nama_jurusan') is-invalid @enderror" value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}" required>
                    @error('nama_jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Kelas <span style="color:var(--danger)">*</span></label>
                    <select name="kelas" class="form-control @error('kelas') is-invalid @enderror">
                        @foreach(['10','11','12'] as $k)
                        <option value="{{ $k }}" {{ old('kelas',$jurusan->kelas)==$k?'selected':'' }}>Kelas {{ $k }}</option>
                        @endforeach
                    </select>
                    @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Logo Jurusan</label>
                @if($jurusan->logo_jurusan)
                    <div style="margin-bottom:10px;"><img src="{{ Storage::url($jurusan->logo_jurusan) }}" style="height:80px;border-radius:10px;border:1px solid var(--border);"></div>
                @endif
                <div class="file-upload-area">
                    <input type="file" name="logo_jurusan" accept="image/*" onchange="previewImage(this,'preview-logo')">
                    <i class="fas fa-image"></i>
                    <p>Upload logo baru (kosongkan untuk tidak mengubah)</p>
                </div>
                <div class="file-preview" id="preview-logo"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Tentang Jurusan <span style="color:var(--danger)">*</span></label>
                <textarea name="tentang_jurusan" class="form-control summernote @error('tentang_jurusan') is-invalid @enderror">{{ old('tentang_jurusan', $jurusan->tentang_jurusan) }}</textarea>
                @error('tentang_jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            @php
                $selectedSiswa = $jurusan->siswa->pluck('id')->toArray();
                $selectedGuru  = $jurusan->guru->pluck('id')->toArray();
            @endphp

            <div class="form-group">
                <label class="form-label">Siswa dalam Jurusan ini</label>
                <div class="checkbox-grid">
                    @foreach($siswa as $s)
                    @php $isChecked = in_array($s->id, old('siswa_ids', $selectedSiswa)); @endphp
                    <label class="checkbox-item {{ $isChecked ? 'checked' : '' }}">
                        <input type="checkbox" name="siswa_ids[]" value="{{ $s->id }}" {{ $isChecked ? 'checked' : '' }}
                            onchange="this.closest('.checkbox-item').classList.toggle('checked',this.checked)">
                        <span>{{ $s->nama_siswa }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Guru dalam Jurusan ini</label>
                <div class="checkbox-grid">
                    @foreach($guru as $g)
                    @php $isChecked = in_array($g->id, old('guru_ids', $selectedGuru)); @endphp
                    <label class="checkbox-item {{ $isChecked ? 'checked' : '' }}">
                        <input type="checkbox" name="guru_ids[]" value="{{ $g->id }}" {{ $isChecked ? 'checked' : '' }}
                            onchange="this.closest('.checkbox-item').classList.toggle('checked',this.checked)">
                        <span>{{ $g->nama_guru }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
                <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
