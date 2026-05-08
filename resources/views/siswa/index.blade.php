@extends('layouts.app')
@section('title','Manajemen Siswa')
@section('content')
@push('styles')
<style>
.siswa-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px,1fr)); gap: 16px; }
.siswa-card {
    background: var(--card); border: 1px solid var(--border); border-radius: 16px;
    overflow: hidden; transition: all .25s; cursor: pointer;
}
.siswa-card:hover { transform: translateY(-5px); box-shadow: 0 16px 40px rgba(0,0,0,.4); border-color: var(--primary); }
.siswa-card-photo {
    width: 100%; height: 180px; object-fit: cover; display: block;
    background: linear-gradient(135deg, var(--bg3), var(--card2));
}
.siswa-card-photo-placeholder {
    width: 100%; height: 180px;
    background: linear-gradient(135deg, #3d1f0f, #c2344e);
    display: flex; align-items: center; justify-content: center;
    font-size: 60px; font-weight: 800; color: rgba(255,255,255,.3);
}
.siswa-card-body { padding: 16px; }
.siswa-card-name { font-size: 15px; font-weight: 700; color: var(--text); margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.siswa-card-nisn { font-size: 12px; color: var(--text-muted); margin-bottom: 10px; }
.siswa-card-meta { display: flex; align-items: center; justify-content: space-between; }
.siswa-card-actions { display: flex; gap: 6px; padding: 0 16px 16px; }
.quotes-text { font-size: 12px; color: var(--text-muted); font-style: italic; margin-top: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.filter-bar { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 20px; }
</style>
@endpush

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Manajemen Siswa</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Siswa</div>
    </div>
    <a href="{{ route('siswa.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Siswa</a>
</div>

<!-- Filter -->
<form method="GET" class="filter-bar">
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" name="search" class="form-control" placeholder="Cari nama / NISN..." value="{{ request('search') }}" style="min-width:260px;">
    </div>
    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
    @if(request('search'))
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i> Reset</a>
    @endif
    <span style="margin-left:auto;color:var(--text-muted);font-size:13px;">{{ $siswa->total() }} siswa ditemukan</span>
</form>

@if($siswa->isEmpty())
    <div class="empty-state card" style="padding:60px;">
        <i class="fas fa-user-graduate"></i>
        <p>Belum ada data siswa.</p>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary" style="margin-top:16px;"><i class="fas fa-plus"></i> Tambah Siswa</a>
    </div>
@else
    <div class="siswa-grid">
        @foreach($siswa as $s)
        <div class="siswa-card">
            @if($s->foto_siswa)
                <img src="{{ Storage::url($s->foto_siswa) }}" class="siswa-card-photo" alt="{{ $s->nama_siswa }}">
            @else
                <div class="siswa-card-photo-placeholder">{{ strtoupper(substr($s->nama_siswa,0,1)) }}</div>
            @endif
            <div class="siswa-card-body">
                <div class="siswa-card-name">{{ $s->nama_siswa }}</div>
                <div class="siswa-card-nisn"><i class="fas fa-id-card" style="margin-right:4px;color:var(--primary-light);"></i>{{ $s->nisn }}</div>
                <div class="siswa-card-meta">
                    <span class="badge {{ $s->jenis_kelamin=='Laki-laki' ? 'badge-info' : 'badge-primary' }}">
                        <i class="fas {{ $s->jenis_kelamin=='Laki-laki' ? 'fa-mars' : 'fa-venus' }}"></i> {{ $s->jenis_kelamin }}
                    </span>
                    @if($s->instagram)
                        <a href="https://instagram.com/{{ ltrim($s->instagram,'@') }}" target="_blank" style="color:#e1306c;font-size:16px;"><i class="fab fa-instagram"></i></a>
                    @endif
                </div>
                @if($s->quotes)
                    <div class="quotes-text">"{{ $s->quotes }}"</div>
                @endif
            </div>
            <div class="siswa-card-actions">
                <a href="{{ route('siswa.show', $s) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;"><i class="fas fa-eye"></i></a>
                <a href="{{ route('siswa.edit', $s) }}" class="btn btn-warning btn-sm" style="flex:1;justify-content:center;"><i class="fas fa-pen"></i></a>
                <button onclick="confirmDelete('{{ route('siswa.destroy', $s) }}')" class="btn btn-danger btn-sm" style="flex:1;justify-content:center;"><i class="fas fa-trash"></i></button>
            </div>
        </div>
        @endforeach
    </div>

    <div class="pagination" style="margin-top:24px;">
        {{ $siswa->withQueryString()->links('vendor.pagination.custom') }}
    </div>
@endif

@endsection
