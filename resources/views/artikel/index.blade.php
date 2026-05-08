@extends('layouts.app')
@section('title','Artikel Sekolah')
@section('content')
@push('styles')
<style>
.artikel-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px,1fr)); gap: 20px; }
.artikel-card {
    background: var(--card); border: 1px solid var(--border); border-radius: 16px;
    overflow: hidden; transition: all .25s; display: flex; flex-direction: column;
}
.artikel-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(0,0,0,.4); border-color: var(--warning); }
.artikel-card-img { width: 100%; height: 160px; object-fit: cover; background: var(--bg3); }
.artikel-card-img-ph {
    width: 100%; height: 160px;
    background: linear-gradient(135deg, #3d1f0f, #e8622a);
    display: flex; align-items: center; justify-content: center; font-size: 48px;
}
.artikel-card-body { padding: 16px; flex: 1; display: flex; flex-direction: column; }
.artikel-card-tag { margin-bottom: 8px; }
.artikel-card-title { font-size: 15px; font-weight: 700; color: var(--text); margin-bottom: 8px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.artikel-card-preview { font-size: 13px; color: var(--text-muted); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: 12px; flex: 1; }
.artikel-card-meta { font-size: 12px; color: var(--text-muted); display: flex; align-items: center; gap: 8px; margin-bottom: 12px; }
.artikel-card-actions { display: flex; gap: 6px; }
.filter-bar { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 20px; }
</style>
@endpush

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Artikel Sekolah</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Artikel</div>
    </div>
    <a href="{{ route('artikel.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tulis Artikel</a>
</div>

<form method="GET" class="filter-bar">
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" name="search" class="form-control" placeholder="Cari artikel..." value="{{ request('search') }}" style="min-width:240px;">
    </div>
    <select name="jurusan_id" class="form-control" style="width:auto;">
        <option value="">Semua Jurusan</option>
        @foreach($jurusan as $j)
            <option value="{{ $j->id }}" {{ request('jurusan_id')==$j->id?'selected':'' }}>{{ $j->nama_jurusan }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Filter</button>
    @if(request()->hasAny(['search','jurusan_id']))
        <a href="{{ route('artikel.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i> Reset</a>
    @endif
    <span style="margin-left:auto;color:var(--text-muted);font-size:13px;">{{ $artikel->total() }} artikel</span>
</form>

@if($artikel->isEmpty())
    <div class="empty-state card" style="padding:60px;">
        <i class="fas fa-newspaper"></i>
        <p>Belum ada artikel.</p>
        <a href="{{ route('artikel.create') }}" class="btn btn-primary" style="margin-top:16px;"><i class="fas fa-plus"></i> Tulis Artikel</a>
    </div>
@else
    <div class="artikel-grid">
        @foreach($artikel as $a)
        <div class="artikel-card">
            @if($a->gambar)
                <img src="{{ Storage::url($a->gambar) }}" class="artikel-card-img" alt="{{ $a->judul_artikel }}">
            @else
                <div class="artikel-card-img-ph">📰</div>
            @endif
            <div class="artikel-card-body">
                <div class="artikel-card-tag">
                    @if($a->jurusan)
                        <span class="badge badge-primary">{{ $a->jurusan->nama_jurusan }}</span>
                    @else
                        <span class="badge badge-warning">Umum</span>
                    @endif
                </div>
                <div class="artikel-card-title">{{ $a->judul_artikel }}</div>
                <div class="artikel-card-preview">{{ Str::limit(strip_tags($a->isi_artikel), 100) }}</div>
                <div class="artikel-card-meta">
                    <i class="fas fa-calendar"></i> {{ $a->created_at->format('d M Y') }}
                </div>
                <div class="artikel-card-actions">
                    <a href="{{ route('artikel.show', $a) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;"><i class="fas fa-eye"></i> Baca</a>
                    <a href="{{ route('artikel.edit', $a) }}" class="btn btn-warning btn-sm" style="justify-content:center;"><i class="fas fa-pen"></i></a>
                    <button onclick="confirmDelete('{{ route('artikel.destroy', $a) }}')" class="btn btn-danger btn-sm" style="justify-content:center;"><i class="fas fa-trash"></i></button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="pagination" style="margin-top:24px;">
        {{ $artikel->withQueryString()->links('vendor.pagination.custom') }}
    </div>
@endif
@endsection
