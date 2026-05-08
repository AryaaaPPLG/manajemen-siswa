@extends('layouts.app')
@section('title','Manajemen Jabatan')
@section('content')
@push('styles')
<style>
.jabatan-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px,1fr)); gap: 16px; }
.jabatan-card {
    background: var(--card); border: 1px solid var(--border); border-radius: 16px;
    padding: 24px; display: flex; flex-direction: column; gap: 16px;
    transition: all .2s; position: relative; overflow: hidden;
}
.jabatan-card::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
    background: linear-gradient(90deg, var(--secondary), var(--primary), var(--accent));
}
.jabatan-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(0,0,0,.3); border-color: var(--primary); }
.jabatan-icon {
    width: 52px; height: 52px; border-radius: 14px;
    background: linear-gradient(135deg,rgba(232,98,42,.2),rgba(194,52,78,.2));
    border: 1px solid rgba(232,98,42,.3);
    display: flex; align-items: center; justify-content: center; font-size: 22px;
}
.jabatan-name { font-size: 17px; font-weight: 700; color: var(--text); }
.jabatan-count { font-size: 13px; color: var(--text-muted); }
.jabatan-actions { display: flex; gap: 8px; margin-top: auto; }

/* Inline Create Form */
.create-panel {
    background: var(--card); border: 1px solid var(--border); border-radius: 16px;
    padding: 24px; margin-bottom: 24px;
}
.create-panel-title { font-size: 16px; font-weight: 700; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
.input-row { display: flex; gap: 10px; align-items: flex-end; }
.input-row .form-group { flex: 1; margin: 0; }
</style>
@endpush

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Jabatan</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Jabatan</div>
    </div>
</div>

<!-- Inline Create -->
<div class="create-panel">
    <div class="create-panel-title"><i class="fas fa-plus-circle" style="color:var(--primary-light);"></i> Tambah Jabatan Baru</div>
    <form action="{{ route('jabatan.store') }}" method="POST">
        @csrf
        <div class="input-row">
            <div class="form-group">
                <input type="text" name="nama_jabatan" class="form-control @error('nama_jabatan') is-invalid @enderror"
                    placeholder="Contoh: Kepala Sekolah, Wali Kelas ..." value="{{ old('nama_jabatan') }}">
                @error('nama_jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button>
        </div>
    </form>
</div>

<!-- Grid Cards -->
@if($jabatan->isEmpty())
    <div class="empty-state card" style="padding:60px;">
        <i class="fas fa-briefcase"></i>
        <p>Belum ada jabatan. Tambahkan jabatan pertama di atas!</p>
    </div>
@else
    <div class="jabatan-grid">
        @foreach($jabatan as $j)
        <div class="jabatan-card">
            <div class="jabatan-icon">💼</div>
            <div>
                <div class="jabatan-name">{{ $j->nama_jabatan }}</div>
                <div class="jabatan-count"><i class="fas fa-user-tie" style="margin-right:4px;color:var(--primary-light);"></i>{{ $j->guru_count }} Guru</div>
            </div>
            <div class="jabatan-actions">
                <a href="{{ route('jabatan.edit', $j) }}" class="btn btn-warning btn-sm" style="flex:1;justify-content:center;">
                    <i class="fas fa-pen"></i> Edit
                </a>
                <button onclick="confirmDelete('{{ route('jabatan.destroy', $j) }}')" class="btn btn-danger btn-sm" style="flex:1;justify-content:center;">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="pagination" style="margin-top:24px;">
        {{ $jabatan->withQueryString()->links('vendor.pagination.custom') }}
    </div>
@endif

@endsection
