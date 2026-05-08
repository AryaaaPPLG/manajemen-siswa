@extends('layouts.app')
@section('title','Edit Siswa')
@section('content')

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Edit Siswa</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> <a href="{{ route('siswa.index') }}">Siswa</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Edit</div>
    </div>
    <a href="{{ route('siswa.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card" style="max-width:700px;">
    <div class="card-header"><div class="card-title"><i class="fas fa-user-graduate" style="color:var(--primary-light);margin-right:8px;"></i>Edit Data Siswa</div></div>
    <div class="card-body">
        <form action="{{ route('siswa.update', $siswa) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label">Foto Siswa</label>
                @if($siswa->foto_siswa)
                    <div style="margin-bottom:10px;">
                        <img src="{{ Storage::url($siswa->foto_siswa) }}" style="height:100px;border-radius:10px;border:1px solid var(--border);">
                    </div>
                @endif
                <div class="file-upload-area">
                    <input type="file" name="foto_siswa" accept="image/*" onchange="previewImage(this,'preview-foto')">
                    <i class="fas fa-camera"></i>
                    <p>Upload foto baru (kosongkan untuk tidak mengubah)</p>
                </div>
                <div class="file-preview" id="preview-foto"></div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="nama_siswa" class="form-control @error('nama_siswa') is-invalid @enderror"
                        value="{{ old('nama_siswa', $siswa->nama_siswa) }}" required>
                    @error('nama_siswa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">NISN <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="nisn" class="form-control @error('nisn') is-invalid @enderror"
                        value="{{ old('nisn', $siswa->nisn) }}" required>
                    @error('nisn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin <span style="color:var(--danger)">*</span></label>
                    <select name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror">
                        <option value="Laki-laki" {{ old('jenis_kelamin',$siswa->jenis_kelamin)=='Laki-laki'?'selected':'' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin',$siswa->jenis_kelamin)=='Perempuan'?'selected':'' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Instagram</label>
                    <div style="position:relative;">
                        <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#e1306c;"><i class="fab fa-instagram"></i></span>
                        <input type="text" name="instagram" class="form-control" style="padding-left:36px;"
                            value="{{ old('instagram', $siswa->instagram) }}" placeholder="@username">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Alamat <span style="color:var(--danger)">*</span></label>
                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3">{{ old('alamat', $siswa->alamat) }}</textarea>
                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Quotes</label>
                <input type="text" name="quotes" class="form-control" value="{{ old('quotes', $siswa->quotes) }}" placeholder="Kata-kata inspirasi...">
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
