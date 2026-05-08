@extends('layouts.app')
@section('title','Edit Guru')
@section('content')

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Edit Guru</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> <a href="{{ route('guru.index') }}">Guru</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Edit</div>
    </div>
    <a href="{{ route('guru.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width:700px;">
    <div class="card-header"><div class="card-title"><i class="fas fa-chalkboard-teacher" style="color:var(--accent);margin-right:8px;"></i>Edit Data Guru</div></div>
    <div class="card-body">
        <form action="{{ route('guru.update', $guru) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label">Foto Guru</label>
                @if($guru->foto_guru)
                    <div style="margin-bottom:10px;"><img src="{{ Storage::url($guru->foto_guru) }}" style="height:100px;border-radius:10px;border:1px solid var(--border);"></div>
                @endif
                <div class="file-upload-area">
                    <input type="file" name="foto_guru" accept="image/*" onchange="previewImage(this,'preview-foto')">
                    <i class="fas fa-camera"></i>
                    <p>Upload foto baru (kosongkan untuk tidak mengubah)</p>
                </div>
                <div class="file-preview" id="preview-foto"></div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="nama_guru" class="form-control @error('nama_guru') is-invalid @enderror"
                        value="{{ old('nama_guru', $guru->nama_guru) }}" required>
                    @error('nama_guru')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">NIP <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror"
                        value="{{ old('nip', $guru->nip) }}" required>
                    @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin <span style="color:var(--danger)">*</span></label>
                    <select name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror">
                        <option value="Laki-laki" {{ old('jenis_kelamin',$guru->jenis_kelamin)=='Laki-laki'?'selected':'' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin',$guru->jenis_kelamin)=='Perempuan'?'selected':'' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Jabatan <span style="color:var(--danger)">*</span></label>
                    <select name="jabatan_id" class="form-control @error('jabatan_id') is-invalid @enderror">
                        @foreach($jabatan as $j)
                            <option value="{{ $j->id }}" {{ old('jabatan_id',$guru->jabatan_id)==$j->id?'selected':'' }}>{{ $j->nama_jabatan }}</option>
                        @endforeach
                    </select>
                    @error('jabatan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Mata Pelajaran</label>
                    <input type="text" name="mapel" class="form-control" value="{{ old('mapel', $guru->mapel) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Instagram</label>
                    <div style="position:relative;">
                        <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#e1306c;"><i class="fab fa-instagram"></i></span>
                        <input type="text" name="instagram" class="form-control" style="padding-left:36px;" value="{{ old('instagram', $guru->instagram) }}">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat <span style="color:var(--danger)">*</span></label>
                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3">{{ old('alamat', $guru->alamat) }}</textarea>
                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
                <a href="{{ route('guru.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
