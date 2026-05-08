@extends('layouts.app')
@section('title','Dashboard')
@section('content')

@push('styles')
<style>
.stat-grid { display: grid; grid-template-columns: repeat(auto-fit,minmax(180px,1fr)); gap: 16px; margin-bottom: 28px; }
.stat-card {
    background: var(--card); border: 1px solid var(--border); border-radius: 16px;
    padding: 20px; display: flex; align-items: center; gap: 16px; transition: all .2s;
    position: relative; overflow: hidden; text-decoration: none;
}
.stat-card::before {
    content: ''; position: absolute; top: -30%; right: -10%;
    width: 80px; height: 80px; border-radius: 50%;
    background: var(--color); opacity: .12;
}
.stat-card:hover { transform: translateY(-3px); border-color: var(--color); box-shadow: 0 8px 30px rgba(0,0,0,.35); }
.stat-icon {
    width: 48px; height: 48px; border-radius: 12px;
    background: linear-gradient(135deg, var(--color), var(--color2));
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; color: #fff; flex-shrink: 0;
    box-shadow: 0 4px 14px rgba(0,0,0,.3);
}
.stat-value { font-size: 28px; font-weight: 800; color: var(--text); line-height: 1; }
.stat-label { font-size: 12px; color: var(--text-muted); margin-top: 2px; font-weight: 500; }

.grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
@media(max-width:900px){ .grid-2 { grid-template-columns: 1fr; } }

.student-row { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--border); }
.student-row:last-child { border-bottom: none; }
.student-avatar { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; }
.student-info .name { font-size: 14px; font-weight: 600; color: var(--text); }
.student-info .nisn { font-size: 12px; color: var(--text-muted); }

.artikel-card { padding: 14px 0; border-bottom: 1px solid var(--border); }
.artikel-card:last-child { border-bottom: none; }
.artikel-card .a-title { font-size: 14px; font-weight: 600; color: var(--text); margin-bottom: 4px; }
.artikel-card .a-meta { font-size: 12px; color: var(--text-muted); display: flex; align-items: center; gap: 8px; }

/* Sunset welcome banner */
.welcome-banner {
    background: linear-gradient(135deg, #2a1520, #3d1f0f, #2a1520);
    border: 1px solid rgba(232,98,42,.3);
    border-radius: 20px; padding: 28px; margin-bottom: 28px;
    display: flex; align-items: center; justify-content: space-between; gap: 20px;
    position: relative; overflow: hidden;
}
.welcome-banner::before {
    content:''; position:absolute; top:-40%; right:5%;
    width:280px; height:280px;
    background: radial-gradient(circle, rgba(232,98,42,.25), transparent);
    border-radius: 50%;
}
.welcome-banner::after {
    content:''; position:absolute; bottom:-40%; left:20%;
    width:200px; height:200px;
    background: radial-gradient(circle, rgba(194,52,78,.2), transparent);
    border-radius: 50%;
}
.welcome-title { font-size: 22px; font-weight: 800; color: #fff; margin-bottom: 6px; }
.welcome-sub { font-size: 14px; color: rgba(255,255,255,.55); }
.welcome-illus { font-size: 64px; opacity: .8; z-index: 1; }
.welcome-left { z-index: 1; }
</style>
@endpush

<div class="page-header">
    <div class="page-header-left">
        <div class="page-title">Dashboard</div>
        <div class="page-breadcrumb"><i class="fas fa-home"></i> Beranda</div>
    </div>
</div>

<!-- Welcome Banner -->
<div class="welcome-banner">
    <div class="welcome-left">
        <div class="welcome-title">Selamat Datang di EduManage! 🌅</div>
        <div class="welcome-sub">{{ now()->translatedFormat('l, d F Y') }} — Kelola sekolah Anda dengan mudah.</div>
    </div>
    <div class="welcome-illus">🎓</div>
</div>

<!-- Stats -->
<div class="stat-grid">
    <a href="{{ route('siswa.index') }}" class="stat-card" style="--color:#e8622a;--color2:#c2344e;">
        <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
        <div>
            <div class="stat-value">{{ $stats['siswa'] }}</div>
            <div class="stat-label">Total Siswa</div>
        </div>
    </a>
    <a href="{{ route('guru.index') }}" class="stat-card" style="--color:#f5a623;--color2:#e8622a;">
        <div class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
        <div>
            <div class="stat-value">{{ $stats['guru'] }}</div>
            <div class="stat-label">Total Guru</div>
        </div>
    </a>
    <a href="{{ route('jurusan.index') }}" class="stat-card" style="--color:#c2344e;--color2:#8b1a3a;">
        <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
        <div>
            <div class="stat-value">{{ $stats['jurusan'] }}</div>
            <div class="stat-label">Jurusan</div>
        </div>
    </a>
    <a href="{{ route('artikel.index') }}" class="stat-card" style="--color:#f0844d;--color2:#c4501f;">
        <div class="stat-icon"><i class="fas fa-newspaper"></i></div>
        <div>
            <div class="stat-value">{{ $stats['artikel'] }}</div>
            <div class="stat-label">Artikel</div>
        </div>
    </a>
    <a href="{{ route('jabatan.index') }}" class="stat-card" style="--color:#f5a623;--color2:#d4850a;">
        <div class="stat-icon"><i class="fas fa-briefcase"></i></div>
        <div>
            <div class="stat-value">{{ $stats['jabatan'] }}</div>
            <div class="stat-label">Jabatan</div>
        </div>
    </a>
</div>

<!-- Grid -->
<div class="grid-2">
    <!-- Siswa Terbaru -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-user-graduate" style="color:var(--primary-light);margin-right:8px;"></i>Siswa Terbaru</div>
            <a href="{{ route('siswa.index') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        <div class="card-body">
            @forelse($recentSiswa as $s)
            <div class="student-row">
                @if($s->foto_siswa)
                    <img src="{{ Storage::url($s->foto_siswa) }}" class="student-avatar avatar" alt="{{ $s->nama_siswa }}">
                @else
                    <div class="avatar" style="width:38px;height:38px;font-size:14px;">{{ strtoupper(substr($s->nama_siswa,0,1)) }}</div>
                @endif
                <div class="student-info">
                    <div class="name">{{ $s->nama_siswa }}</div>
                    <div class="nisn">NISN: {{ $s->nisn }}</div>
                </div>
                <span class="badge {{ $s->jenis_kelamin=='Laki-laki' ? 'badge-info' : 'badge-primary' }}" style="margin-left:auto;">
                    {{ $s->jenis_kelamin=='Laki-laki' ? '♂' : '♀' }}
                </span>
            </div>
            @empty
            <div class="empty-state" style="padding:30px 0;">
                <i class="fas fa-user-graduate"></i><p>Belum ada data siswa</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Artikel Terbaru -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-newspaper" style="color:var(--accent);margin-right:8px;"></i>Artikel Terbaru</div>
            <a href="{{ route('artikel.index') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        <div class="card-body">
            @forelse($recentArtikel as $a)
            <div class="artikel-card">
                <div class="a-title">{{ $a->judul_artikel }}</div>
                <div class="a-meta">
                    <span>{{ $a->created_at->diffForHumans() }}</span>
                    @if($a->jurusan)
                        <span>·</span><span class="badge badge-primary">{{ $a->jurusan->nama_jurusan }}</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="empty-state" style="padding:30px 0;">
                <i class="fas fa-newspaper"></i><p>Belum ada artikel</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection
