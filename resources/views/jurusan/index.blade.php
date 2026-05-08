@extends('layouts.app')
@section('title','Manajemen Jurusan')
@section('content')
@push('styles')
<style>
.jurusan-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px,1fr)); gap: 20px; }
.jurusan-card {
    background: var(--card); border: 1px solid var(--border); border-radius: 20px;
    overflow: hidden; transition: all .25s; position: relative;
}
.jurusan-card:hover { transform: translateY(-5px); box-shadow: 0 20px 50px rgba(0,0,0,.4); border-color: var(--primary); }
.jurusan-card-banner {
    height: 80px;
    background: linear-gradient(135deg, #3d1f0f, #e8622a, #c2344e);
    display: flex; align-items: center; justify-content: center;
    position: relative; overflow: hidden;
}
.jurusan-card-banner::before { content:''; position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='white' fill-opacity='0.03'%3E%3Ccircle cx='20' cy='20' r='20'/%3E%3C/g%3E%3C/svg%3E"); }
.jurusan-logo-wrap { width: 70px; height: 70px; border-radius: 14px; background: rgba(255,255,255,.1); border: 2px solid rgba(255,255,255,.2); display: flex; align-items: center; justify-content: center; overflow:hidden; }
.jurusan-logo-wrap img { width:100%;height:100%;object-fit:cover; }
.jurusan-card-body { padding: 16px; }
.jurusan-name { font-size: 16px; font-weight: 700; color: var(--text); margin-bottom: 6px; }
.jurusan-about { font-size: 13px; color: var(--text-muted); margin-bottom: 12px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.jurusan-meta { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; }
.jurusan-stats { display: flex; gap: 12px; padding: 12px; background: var(--bg3); border-radius: 10px; border: 1px solid var(--border); margin-bottom: 14px; }
.jurusan-stat { flex: 1; text-align: center; }
.jurusan-stat-value { font-size: 18px; font-weight: 800; color: var(--primary-light); }
.jurusan-stat-label { font-size: 11px; color: var(--text-muted); }
.jurusan-card-actions { display: flex; gap: 6px; }
</style>
@endpush

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Manajemen Jurusan</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Jurusan</div>
    </div>
    <a href="{{ route('jurusan.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Jurusan</a>
</div>

@if($jurusan->isEmpty())
    <div class="empty-state card" style="padding:60px;">
        <i class="fas fa-layer-group"></i>
        <p>Belum ada jurusan.</p>
        <a href="{{ route('jurusan.create') }}" class="btn btn-primary" style="margin-top:16px;"><i class="fas fa-plus"></i> Tambah Jurusan</a>
    </div>
@else
    <div class="jurusan-grid">
        @foreach($jurusan as $j)
        <div class="jurusan-card">
            <div class="jurusan-card-banner">
                <div class="jurusan-logo-wrap">
                    @if($j->logo_jurusan)
                        <img src="{{ Storage::url($j->logo_jurusan) }}" alt="Logo">
                    @else
                        <i class="fas fa-layer-group" style="font-size:28px;color:rgba(255,255,255,.6);"></i>
                    @endif
                </div>
            </div>
            <div class="jurusan-card-body">
                <div class="jurusan-name">{{ $j->nama_jurusan }}</div>
                <div class="jurusan-about">{{ Str::limit(strip_tags($j->tentang_jurusan), 80) }}</div>
                <div class="jurusan-meta">
                    <span class="badge badge-success"><i class="fas fa-school"></i> Kelas {{ $j->kelas }}</span>
                </div>
                <div class="jurusan-stats">
                    <div class="jurusan-stat">
                        <div class="jurusan-stat-value">{{ $j->siswa_count }}</div>
                        <div class="jurusan-stat-label">Siswa</div>
                    </div>
                    <div style="width:1px;background:var(--border);"></div>
                    <div class="jurusan-stat">
                        <div class="jurusan-stat-value" style="color:var(--accent);">{{ $j->guru_count }}</div>
                        <div class="jurusan-stat-label">Guru</div>
                    </div>
                </div>
                <div class="jurusan-card-actions">
                    <a href="{{ route('jurusan.show', $j) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;"><i class="fas fa-eye"></i> Detail</a>
                    <a href="{{ route('jurusan.edit', $j) }}" class="btn btn-warning btn-sm" style="justify-content:center;"><i class="fas fa-pen"></i></a>
                    <button onclick="confirmDelete('{{ route('jurusan.destroy', $j) }}')" class="btn btn-danger btn-sm" style="justify-content:center;"><i class="fas fa-trash"></i></button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="pagination" style="margin-top:24px;">
        {{ $jurusan->withQueryString()->links('vendor.pagination.custom') }}
    </div>
@endif
@endsection
