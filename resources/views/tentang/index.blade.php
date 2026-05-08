@extends('layouts.app')
@section('title','Profil Sekolah')
@section('content')

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Profil Sekolah</div>
        <div class="page-breadcrumb"><a href="{{ route('dashboard') }}">Beranda</a> <i class="fas fa-chevron-right" style="font-size:10px;"></i> Profil Sekolah</div>
    </div>
    <a href="{{ route('tentang.edit') }}" class="btn btn-primary"><i class="fas fa-pen"></i> Edit Profil</a>
</div>

@if(!$tentang)
    <div class="card" style="padding:40px;text-align:center;">
        <div style="font-size:48px;margin-bottom:16px;">🏫</div>
        <div style="font-size:16px;color:var(--text-muted);margin-bottom:20px;">Profil sekolah belum diisi.</div>
        <a href="{{ route('tentang.edit') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Isi Profil Sekolah</a>
    </div>
@else
    <div style="display:grid;grid-template-columns:280px 1fr;gap:20px;align-items:start;">
        <!-- Logo Card -->
        <div class="card" style="text-align:center;padding:28px;">
            @if($tentang->logo_sekolah)
                <img src="{{ Storage::url($tentang->logo_sekolah) }}" style="width:120px;height:120px;object-fit:contain;border-radius:16px;border:2px solid var(--border);margin-bottom:16px;">
            @else
                <div style="width:120px;height:120px;background:linear-gradient(135deg,var(--primary),var(--secondary));border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:48px;margin:0 auto 16px;">🏫</div>
            @endif
            <div style="font-size:16px;font-weight:700;color:var(--text);">{{ $tentang->nama_sekolah }}</div>
            <div style="margin-top:16px;display:flex;flex-direction:column;gap:8px;">
                @if($tentang->email)
                    <div style="font-size:13px;color:var(--text-muted);"><i class="fas fa-envelope" style="color:var(--primary-light);margin-right:6px;"></i>{{ $tentang->email }}</div>
                @endif
                @if($tentang->telepon)
                    <div style="font-size:13px;color:var(--text-muted);"><i class="fas fa-phone" style="color:var(--success);margin-right:6px;"></i>{{ $tentang->telepon }}</div>
                @endif
            </div>
            <a href="{{ route('tentang.edit') }}" class="btn btn-warning btn-sm" style="margin-top:16px;width:100%;justify-content:center;"><i class="fas fa-pen"></i> Edit</a>
        </div>

        <!-- Info -->
        <div class="card">
            <div class="card-header"><div class="card-title"><i class="fas fa-school" style="color:var(--primary-light);margin-right:8px;"></i>Tentang Sekolah</div></div>
            <div class="card-body">
                @if($tentang->alamat)
                <div style="padding:14px;background:var(--bg3);border-radius:10px;border:1px solid var(--border);margin-bottom:16px;">
                    <div style="font-size:11px;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;"><i class="fas fa-map-marker-alt"></i> Alamat</div>
                    <div style="font-size:14px;color:var(--text);">{{ $tentang->alamat }}</div>
                </div>
                @endif
                <div style="padding:16px;background:rgba(232,98,42,.06);border-radius:10px;border:1px solid rgba(232,98,42,.15);">
                    <div style="font-size:11px;color:var(--primary-light);margin-bottom:8px;text-transform:uppercase;">Deskripsi</div>
                    <div style="font-size:14px;color:var(--text);line-height:1.7;">{!! $tentang->tentang_sekolah !!}</div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
