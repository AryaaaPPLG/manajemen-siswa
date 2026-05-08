@extends('layouts.app')
@section('title', $jurusan->nama_jurusan)
@section('content')

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">{{ $jurusan->nama_jurusan }}</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> <a href="{{ route('jurusan.index') }}">Jurusan</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Detail</div>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="{{ route('jurusan.edit', $jurusan) }}" class="btn btn-warning"><i class="fas fa-pen"></i> Edit</a>
        <a href="{{ route('jurusan.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
</div>

<!-- Info Banner -->
<div style="background:linear-gradient(135deg,#3d1f0f,#e8622a,#c2344e);border-radius:16px;padding:24px;margin-bottom:24px;display:flex;align-items:center;gap:20px;border:1px solid rgba(232,98,42,.3);">
    @if($jurusan->logo_jurusan)
        <img src="{{ Storage::url($jurusan->logo_jurusan) }}" style="width:80px;height:80px;border-radius:16px;object-fit:cover;border:3px solid rgba(255,255,255,.3);">
    @else
        <div style="width:80px;height:80px;border-radius:16px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:36px;border:3px solid rgba(255,255,255,.2);">🎓</div>
    @endif
    <div style="flex:1;">
        <div style="font-size:22px;font-weight:800;color:#fff;">{{ $jurusan->nama_jurusan }}</div>
        <div style="color:rgba(255,255,255,.7);margin-top:6px;">{!! $jurusan->tentang_jurusan !!}</div>
        <div style="margin-top:10px;display:flex;gap:10px;">
            <span class="badge badge-success" style="font-size:13px;">Kelas {{ $jurusan->kelas }}</span>
            <span class="badge" style="background:rgba(255,255,255,.15);color:#fff;font-size:13px;"><i class="fas fa-user-graduate"></i> {{ $jurusan->siswa->count() }} Siswa</span>
            <span class="badge" style="background:rgba(255,255,255,.15);color:#fff;font-size:13px;"><i class="fas fa-chalkboard-teacher"></i> {{ $jurusan->guru->count() }} Guru</span>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <!-- Siswa -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-user-graduate" style="color:var(--primary-light);margin-right:8px;"></i>Daftar Siswa</div>
        </div>
        <div class="card-body">
            @forelse($jurusan->siswa as $s)
            <div style="display:flex;align-items:center;gap:12px;padding:8px 0;border-bottom:1px solid var(--border);">
                @if($s->foto_siswa)
                    <img src="{{ Storage::url($s->foto_siswa) }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
                @else
                    <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--secondary));display:flex;align-items:center;justify-content:center;font-size:13px;color:#fff;font-weight:700;">{{ strtoupper(substr($s->nama_siswa,0,1)) }}</div>
                @endif
                <div>
                    <div style="font-size:13px;font-weight:600;color:var(--text);">{{ $s->nama_siswa }}</div>
                    <div style="font-size:11px;color:var(--text-muted);">{{ $s->nisn }}</div>
                </div>
                <a href="{{ route('siswa.show', $s) }}" class="btn btn-secondary btn-sm" style="margin-left:auto;"><i class="fas fa-eye"></i></a>
            </div>
            @empty
            <div class="empty-state" style="padding:30px 0;"><i class="fas fa-user-graduate"></i><p>Tidak ada siswa</p></div>
            @endforelse
        </div>
    </div>

    <!-- Guru -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-chalkboard-teacher" style="color:var(--accent);margin-right:8px;"></i>Daftar Guru</div>
        </div>
        <div class="card-body">
            @forelse($jurusan->guru as $g)
            <div style="display:flex;align-items:center;gap:12px;padding:8px 0;border-bottom:1px solid var(--border);">
                @if($g->foto_guru)
                    <img src="{{ Storage::url($g->foto_guru) }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
                @else
                    <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--secondary));display:flex;align-items:center;justify-content:center;font-size:13px;color:#fff;font-weight:700;">{{ strtoupper(substr($g->nama_guru,0,1)) }}</div>
                @endif
                <div>
                    <div style="font-size:13px;font-weight:600;color:var(--text);">{{ $g->nama_guru }}</div>
                    <div style="font-size:11px;color:var(--text-muted);">{{ $g->jabatan->nama_jabatan ?? '-' }}</div>
                </div>
                <a href="{{ route('guru.show', $g) }}" class="btn btn-secondary btn-sm" style="margin-left:auto;"><i class="fas fa-eye"></i></a>
            </div>
            @empty
            <div class="empty-state" style="padding:30px 0;"><i class="fas fa-chalkboard-teacher"></i><p>Tidak ada guru</p></div>
            @endforelse
        </div>
    </div>
</div>

@if($jurusan->artikel->count())
<div class="card" style="margin-top:20px;">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-newspaper" style="color:var(--warning);margin-right:8px;"></i>Artikel Jurusan</div>
        <a href="{{ route('artikel.create') }}" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Tambah</a>
    </div>
    <div class="card-body">
        @foreach($jurusan->artikel as $a)
        <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);">
            <div style="flex:1;">
                <div style="font-size:14px;font-weight:600;color:var(--text);">{{ $a->judul_artikel }}</div>
                <div style="font-size:12px;color:var(--text-muted);">{{ $a->created_at->format('d M Y') }}</div>
            </div>
            <a href="{{ route('artikel.show', $a) }}" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i></a>
        </div>
        @endforeach
    </div>
</div>
@endif

@endsection
