@extends('layouts.app')
@section('title', $artikel->judul_artikel)
@section('content')

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Detail Artikel</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> <a href="{{ route('artikel.index') }}">Artikel</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Detail</div>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="{{ route('artikel.edit', $artikel) }}" class="btn btn-warning"><i class="fas fa-pen"></i> Edit</a>
        <a href="{{ route('artikel.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
</div>

<div class="card" style="max-width:800px;">
    @if($artikel->gambar)
        <img src="{{ Storage::url($artikel->gambar) }}" style="width:100%;height:280px;object-fit:cover;" alt="{{ $artikel->judul_artikel }}">
    @endif
    <div class="card-body">
        <div style="display:flex;gap:10px;align-items:center;margin-bottom:16px;flex-wrap:wrap;">
            @if($artikel->jurusan)
                <span class="badge badge-primary">{{ $artikel->jurusan->nama_jurusan }}</span>
            @else
                <span class="badge badge-warning">Umum</span>
            @endif
            <span style="color:var(--text-muted);font-size:13px;"><i class="fas fa-calendar"></i> {{ $artikel->created_at->format('d F Y') }}</span>
        </div>
        <h1 style="font-size:22px;font-weight:800;color:var(--text);margin-bottom:20px;line-height:1.4;">{{ $artikel->judul_artikel }}</h1>
        <div style="font-size:15px;color:var(--text);line-height:1.8;">{!! $artikel->isi_artikel !!}</div>

        <div style="margin-top:24px;padding-top:20px;border-top:1px solid var(--border);display:flex;gap:10px;">
            <a href="{{ route('artikel.edit', $artikel) }}" class="btn btn-warning btn-sm"><i class="fas fa-pen"></i> Edit</a>
            <button onclick="confirmDelete('{{ route('artikel.destroy', $artikel) }}')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</button>
        </div>
    </div>
</div>
@endsection
