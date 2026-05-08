@extends('layouts.app')
@section('title', $guru->nama_guru)
@section('content')

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">{{ $guru->nama_guru }}</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> <a href="{{ route('guru.index') }}">Guru</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Detail</div>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="{{ route('guru.edit', $guru) }}" class="btn btn-warning"><i class="fas fa-pen"></i> Edit</a>
        <a href="{{ route('guru.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:280px 1fr;gap:20px;align-items:start;">
    <div class="card">
        <div style="padding:24px;text-align:center;">
            @if($guru->foto_guru)
                <img src="{{ Storage::url($guru->foto_guru) }}" style="width:160px;height:160px;border-radius:50%;object-fit:cover;border:4px solid var(--accent);box-shadow:0 0 0 8px rgba(6,182,212,.12);margin-bottom:16px;">
            @else
                <div style="width:160px;height:160px;border-radius:50%;background:linear-gradient(135deg,#c4501f,#e8622a);display:flex;align-items:center;justify-content:center;font-size:60px;color:#fff;font-weight:800;margin:0 auto 16px;box-shadow:0 0 0 8px rgba(245,166,35,.12);">
                    {{ strtoupper(substr($guru->nama_guru,0,1)) }}
                </div>
            @endif
            <div style="font-size:18px;font-weight:800;color:var(--text);margin-bottom:4px;">{{ $guru->nama_guru }}</div>
            <div style="font-size:13px;color:var(--text-muted);margin-bottom:8px;">NIP: {{ $guru->nip }}</div>
            <span class="badge badge-info" style="font-size:13px;padding:6px 14px;">{{ $guru->jabatan->nama_jabatan ?? '-' }}</span>
            @if($guru->instagram)
                <div style="margin-top:14px;">
                    <a href="https://instagram.com/{{ ltrim($guru->instagram,'@') }}" target="_blank" class="btn btn-sm" style="background:linear-gradient(135deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);color:#fff;width:100%;justify-content:center;">
                        <i class="fab fa-instagram"></i> {{ $guru->instagram }}
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header"><div class="card-title">Informasi Detail</div></div>
        <div class="card-body">
            <div style="display:grid;gap:16px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div style="padding:14px;background:var(--bg3);border-radius:10px;border:1px solid var(--border);">
                        <div style="font-size:11px;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Jenis Kelamin</div>
                        <div style="font-size:14px;color:var(--text);">{{ $guru->jenis_kelamin }}</div>
                    </div>
                    <div style="padding:14px;background:var(--bg3);border-radius:10px;border:1px solid var(--border);">
                        <div style="font-size:11px;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Mata Pelajaran</div>
                        <div style="font-size:14px;color:var(--text);">{{ $guru->mapel ?? '-' }}</div>
                    </div>
                </div>
                <div style="padding:14px;background:var(--bg3);border-radius:10px;border:1px solid var(--border);">
                    <div style="font-size:11px;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Alamat</div>
                    <div style="font-size:14px;color:var(--text);">{{ $guru->alamat }}</div>
                </div>
                <div style="padding:14px;background:var(--bg3);border-radius:10px;border:1px solid var(--border);">
                    <div style="font-size:11px;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;">Bergabung</div>
                    <div style="font-size:14px;color:var(--text);">{{ $guru->created_at->format('d F Y') }}</div>
                </div>
            </div>
            <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border);display:flex;gap:10px;">
                <a href="{{ route('guru.edit', $guru) }}" class="btn btn-warning btn-sm"><i class="fas fa-pen"></i> Edit</a>
                <button onclick="confirmDelete('{{ route('guru.destroy', $guru) }}')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</button>
            </div>
        </div>
    </div>
</div>
@endsection
