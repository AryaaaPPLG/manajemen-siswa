@extends('layouts.app')
@section('title','Manajemen Guru')
@section('content')
@push('styles')
<style>
.guru-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px,1fr)); gap: 16px; }
.guru-card {
    background: var(--card); border: 1px solid var(--border); border-radius: 16px;
    overflow: hidden; transition: all .25s;
}
.guru-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(0,0,0,.4); border-color: var(--accent); }
.guru-card-top {
    padding: 20px; display: flex; flex-direction: column; align-items: center; text-align: center;
    background: linear-gradient(135deg,rgba(245,166,35,.06),rgba(232,98,42,.06));
    border-bottom: 1px solid var(--border);
}
.guru-avatar {
    width: 80px; height: 80px; border-radius: 50%; object-fit: cover;
    border: 3px solid var(--accent); box-shadow: 0 0 0 6px rgba(245,166,35,.14);
    margin-bottom: 12px;
}
.guru-avatar-ph {
    width: 80px; height: 80px; border-radius: 50%;
    background: linear-gradient(135deg, #c4501f, #e8622a);
    display: flex; align-items: center; justify-content: center;
    font-size: 30px; font-weight: 800; color: #fff; margin-bottom: 12px;
    border: 3px solid var(--accent); box-shadow: 0 0 0 6px rgba(245,166,35,.14);
}
.guru-name { font-size: 15px; font-weight: 700; color: var(--text); margin-bottom: 2px; }
.guru-nip { font-size: 12px; color: var(--text-muted); }
.guru-card-body { padding: 14px 16px; }
.guru-info-row { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--text-muted); margin-bottom: 6px; }
.guru-info-row i { width: 16px; color: var(--accent); }
.guru-card-actions { display: flex; gap: 6px; padding: 0 16px 16px; }
.filter-bar { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 20px; }
</style>
@endpush

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Manajemen Guru</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Guru</div>
    </div>
    <a href="{{ route('guru.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Guru</a>
</div>

<form method="GET" class="filter-bar">
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" name="search" class="form-control" placeholder="Cari nama / NIP..." value="{{ request('search') }}" style="min-width:260px;">
    </div>
    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
    @if(request('search'))
        <a href="{{ route('guru.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i> Reset</a>
    @endif
    <span style="margin-left:auto;color:var(--text-muted);font-size:13px;">{{ $guru->total() }} guru ditemukan</span>
</form>

@if($guru->isEmpty())
    <div class="empty-state card" style="padding:60px;">
        <i class="fas fa-chalkboard-teacher"></i>
        <p>Belum ada data guru.</p>
        <a href="{{ route('guru.create') }}" class="btn btn-primary" style="margin-top:16px;"><i class="fas fa-plus"></i> Tambah Guru</a>
    </div>
@else
    <div class="guru-grid">
        @foreach($guru as $g)
        <div class="guru-card">
            <div class="guru-card-top">
                @if($g->foto_guru)
                    <img src="{{ Storage::url($g->foto_guru) }}" class="guru-avatar" alt="{{ $g->nama_guru }}">
                @else
                    <div class="guru-avatar-ph">{{ strtoupper(substr($g->nama_guru,0,1)) }}</div>
                @endif
                <div class="guru-name">{{ $g->nama_guru }}</div>
                <div class="guru-nip">NIP: {{ $g->nip }}</div>
            </div>
            <div class="guru-card-body">
                <div class="guru-info-row"><i class="fas fa-briefcase"></i>{{ $g->jabatan->nama_jabatan ?? '-' }}</div>
                <div class="guru-info-row"><i class="fas fa-book"></i>{{ $g->mapel ?? 'Belum diset' }}</div>
                <div class="guru-info-row">
                    <i class="fas {{ $g->jenis_kelamin=='Laki-laki'?'fa-mars':'fa-venus' }}"></i>{{ $g->jenis_kelamin }}
                </div>
                @if($g->instagram)
                    <div class="guru-info-row"><i class="fab fa-instagram" style="color:#e1306c;"></i>{{ $g->instagram }}</div>
                @endif
            </div>
            <div class="guru-card-actions">
                <a href="{{ route('guru.show', $g) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;"><i class="fas fa-eye"></i></a>
                <a href="{{ route('guru.edit', $g) }}" class="btn btn-warning btn-sm" style="flex:1;justify-content:center;"><i class="fas fa-pen"></i></a>
                <button onclick="confirmDelete('{{ route('guru.destroy', $g) }}')" class="btn btn-danger btn-sm" style="flex:1;justify-content:center;"><i class="fas fa-trash"></i></button>
            </div>
        </div>
        @endforeach
    </div>

    <div class="pagination" style="margin-top:24px;">
        {{ $guru->withQueryString()->links('vendor.pagination.custom') }}
    </div>
@endif

@endsection
