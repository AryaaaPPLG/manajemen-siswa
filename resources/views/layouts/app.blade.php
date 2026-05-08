<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - EduManage</title>
    <meta name="description" content="Sistem Manajemen Sekolah Modern">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    
    <!-- Turbo Drive for SPA Mode -->
    <script type="module" src="https://cdn.jsdelivr.net/npm/@hotwired/turbo@8.0.4/dist/turbo.es2017-umd.js"></script>

    <style>
        /* Turbo SPA Page Loader */
        #spa-loader {
            position: fixed; inset: 0; background: var(--bg); z-index: 99999;
            display: none; align-items: center; justify-content: center; flex-direction: column;
            opacity: 0; transition: opacity 0.3s ease;
        }
        #spa-loader.show {
            display: flex; opacity: 1;
        }
        .spa-spinner {
            width: 48px; height: 48px; border: 4px solid rgba(232,98,42,.2);
            border-left-color: var(--primary); border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        
        /* Summernote Dark Theme Adjustments */
        .note-editor.note-frame {
            border: 1px solid var(--border) !important;
            border-radius: 10px !important;
            overflow: hidden;
            background: var(--bg3);
        }
        .note-editor .note-toolbar {
            background: var(--bg2) !important;
            border-bottom: 1px solid var(--border) !important;
            padding: 10px !important;
        }
        .note-editor .note-btn {
            background: var(--bg) !important;
            border: 1px solid var(--border) !important;
            color: var(--text) !important;
        }
        .note-editor .note-btn:hover {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
            color: #fff !important;
        }
        .note-editor .note-editing-area .note-editable {
            color: var(--text) !important;
            background: var(--bg) !important;
            padding: 15px !important;
        }
        .note-editor .note-statusbar {
            background: var(--bg2) !important;
            border-top: 1px solid var(--border) !important;
        }
        .note-editor .note-dropdown-menu {
            background: var(--bg2) !important;
            border: 1px solid var(--border) !important;
        }
        .note-editor .note-dropdown-item {
            color: var(--text) !important;
        }
        .note-editor .note-dropdown-item:hover {
            background: var(--bg3) !important;
        }
        .note-editor .note-modal-content {
            background: var(--bg2) !important;
            border: 1px solid var(--border) !important;
            color: var(--text) !important;
        }
        .note-editor .note-modal-header {
            border-bottom: 1px solid var(--border) !important;
        }
        .note-editor .note-modal-title {
            color: var(--text) !important;
        }
        .note-editor .note-form-label {
            color: var(--text-muted) !important;
        }
        .note-editor .note-input {
            background: var(--bg) !important;
            border: 1px solid var(--border) !important;
            color: var(--text) !important;
        }

        /* ═══════════════════════════════════════════
           PAGINATION CUSTOM SENJA THEME
           ═══════════════════════════════════════════ */
        .pagination {
            display: flex; justify-content: center; align-items: center; gap: 8px; list-style: none; padding: 20px 0; margin: 0;
        }
        .pagination li a, .pagination li span {
            display: inline-flex; align-items: center; justify-content: center;
            width: 36px; height: 36px; border-radius: 8px;
            background: var(--bg3); color: var(--text-muted);
            font-size: 14px; font-weight: 600; text-decoration: none;
            border: 1px solid var(--border); transition: all 0.2s;
        }
        .pagination li a:hover {
            border-color: var(--primary); color: var(--text); background: rgba(232,98,42,.1);
        }
        .pagination li.active span {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff; border: none; box-shadow: 0 4px 12px rgba(232,98,42,.3);
        }
        .pagination li.disabled span {
            opacity: 0.5; cursor: not-allowed;
        }

        /* ═══════════════════════════════════════════
           LAYOUT & SIDEBAR SENJA — Sunset / Dusk Color Palette
           ═══════════════════════════════════════════ */
        :root {
            /* Primary: Burnt Orange / Sunset */
            --primary:        #e8622a;
            --primary-dark:   #c4501f;
            --primary-light:  #f0844d;

            /* Secondary: Deep Rose / Magenta Dusk */
            --secondary:      #c2344e;

            /* Accent: Golden Hour */
            --accent:         #f5a623;

            /* Status Colors */
            --success:        #4ade80;
            --warning:        #fbbf24;
            --danger:         #f87171;

            /* Backgrounds — deep indigo-night sky */
            --bg:    #12101a;
            --bg2:   #1a1524;
            --bg3:   #221d2e;
            --card:  #1e1829;
            --card2: #271f35;

            /* Borders — warm sunset glow */
            --border: rgba(232,98,42,0.18);

            /* Typography */
            --text:       #f0e6d3;
            --text-muted: #a89080;

            /* Layout */
            --sidebar-w: 260px;
            --header-h:  64px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--bg2);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            transition: transform .3s ease;
        }

        /* Sidebar warm gradient line at top */
        .sidebar::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--secondary), var(--primary), var(--accent));
        }

        .sidebar-logo {
            padding: 20px 20px 16px;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-logo .brand {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none;
        }
        .logo-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff; flex-shrink: 0;
            box-shadow: 0 4px 14px rgba(232,98,42,.4);
        }
        .logo-text {
            font-size: 18px; font-weight: 800; color: var(--text);
            background: linear-gradient(135deg, var(--primary-light), var(--accent));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .logo-sub { font-size: 11px; color: var(--text-muted); margin-top: -2px; }

        .nav-section { padding: 16px 12px 8px; }
        .nav-label {
            font-size: 10px; font-weight: 700; color: var(--text-muted);
            letter-spacing: .1em; text-transform: uppercase;
            padding: 0 8px; margin-bottom: 8px;
        }
        .nav-item {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 12px; border-radius: 10px;
            color: var(--text-muted); text-decoration: none;
            font-size: 14px; font-weight: 500;
            transition: all .2s ease; margin-bottom: 2px;
            cursor: pointer; border: none; background: none;
            width: 100%; text-align: left;
        }
        .nav-item:hover {
            background: rgba(232,98,42,.12);
            color: var(--text);
        }
        .nav-item.active {
            background: linear-gradient(135deg, rgba(232,98,42,.25), rgba(194,52,78,.15));
            color: var(--primary-light);
            border-left: 3px solid var(--primary);
        }
        .nav-item .icon { width: 20px; text-align: center; font-size: 15px; flex-shrink: 0; }
        .nav-item .badge {
            margin-left: auto; background: var(--primary); color: #fff;
            font-size: 11px; padding: 2px 7px; border-radius: 10px; font-weight: 600;
        }

        .sidebar-footer {
            margin-top: auto; padding: 16px;
            border-top: 1px solid var(--border);
        }
        .school-info { display: flex; align-items: center; gap: 10px; }
        .school-avatar {
            width: 36px; height: 36px; border-radius: 8px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; color: #fff; flex-shrink: 0;
            overflow: hidden;
        }
        .school-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .school-name { font-size: 12px; font-weight: 600; color: var(--text); }
        .school-type { font-size: 11px; color: var(--text-muted); }

        /* ── MAIN ── */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1; display: flex; flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            height: var(--header-h);
            background: var(--bg2);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center;
            padding: 0 24px; gap: 16px;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-title { font-size: 18px; font-weight: 700; color: var(--text); flex: 1; }
        .topbar-actions { display: flex; align-items: center; gap: 10px; }
        .btn-icon {
            width: 36px; height: 36px; border-radius: 9px;
            background: var(--bg3); border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            color: var(--text-muted); cursor: pointer; transition: all .2s;
            text-decoration: none; font-size: 14px;
        }
        .btn-icon:hover {
            background: rgba(232,98,42,.2);
            color: var(--primary-light);
            border-color: var(--primary);
        }
        .hamburger { display: none; }

        /* ── PAGE CONTENT ── */
        .page-content { flex: 1; padding: 28px; }
        .page-header {
            margin-bottom: 24px;
            display: flex; align-items: flex-start;
            justify-content: space-between; gap: 16px; flex-wrap: wrap;
        }
        .page-header-left .page-title { font-size: 24px; font-weight: 800; color: var(--text); }
        .page-header-left .page-breadcrumb {
            font-size: 13px; color: var(--text-muted); margin-top: 4px;
            display: flex; align-items: center; gap: 6px;
        }
        .page-header-left .page-breadcrumb a { color: var(--primary-light); text-decoration: none; }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 18px; border-radius: 10px;
            font-size: 14px; font-weight: 600;
            cursor: pointer; border: none; text-decoration: none;
            transition: all .2s ease; font-family: inherit;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            box-shadow: 0 4px 15px rgba(232,98,42,.35);
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(232,98,42,.55);
        }
        .btn-danger {
            background: rgba(248,113,113,.12);
            color: #f87171;
            border: 1px solid rgba(248,113,113,.3);
        }
        .btn-danger:hover { background: rgba(248,113,113,.22); }
        .btn-secondary {
            background: var(--bg3);
            color: var(--text-muted);
            border: 1px solid var(--border);
        }
        .btn-secondary:hover { background: var(--card2); color: var(--text); }
        .btn-success {
            background: rgba(74,222,128,.12);
            color: #4ade80;
            border: 1px solid rgba(74,222,128,.3);
        }
        .btn-success:hover { background: rgba(74,222,128,.22); }
        .btn-warning {
            background: rgba(245,166,35,.12);
            color: var(--accent);
            border: 1px solid rgba(245,166,35,.3);
        }
        .btn-warning:hover { background: rgba(245,166,35,.22); }
        .btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 8px; }

        /* ── CARDS ── */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }
        .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center;
            justify-content: space-between; gap: 12px;
        }
        .card-title { font-size: 15px; font-weight: 700; color: var(--text); }
        .card-body { padding: 20px; }

        /* ── FORM STYLES ── */
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block; font-size: 13px;
            font-weight: 600; color: var(--text-muted); margin-bottom: 8px;
        }
        .form-control {
            width: 100%; padding: 10px 14px; border-radius: 10px;
            background: var(--bg3); border: 1px solid var(--border);
            color: var(--text); font-size: 14px; font-family: inherit;
            transition: all .2s;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(232,98,42,.15);
        }
        .form-control::placeholder { color: var(--text-muted); }
        textarea.form-control { resize: vertical; min-height: 100px; }
        select.form-control { cursor: pointer; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap: 16px; }
        .invalid-feedback { color: #f87171; font-size: 12px; margin-top: 4px; }
        .is-invalid { border-color: #ef4444 !important; }

        /* ── ALERTS ── */
        .alert {
            padding: 14px 18px; border-radius: 12px; font-size: 14px;
            margin-bottom: 20px; display: flex; align-items: center; gap: 10px;
        }
        .alert-success { background: rgba(74,222,128,.10); border: 1px solid rgba(74,222,128,.3); color: #4ade80; }
        .alert-danger  { background: rgba(248,113,113,.10); border: 1px solid rgba(248,113,113,.3); color: #f87171; }

        /* ── BADGE ── */
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-primary { background: rgba(232,98,42,.2);  color: var(--primary-light); }
        .badge-success { background: rgba(74,222,128,.2);  color: #4ade80; }
        .badge-warning { background: rgba(245,166,35,.2);  color: var(--accent); }
        .badge-danger  { background: rgba(248,113,113,.2); color: #f87171; }
        .badge-info    { background: rgba(194,52,78,.2);   color: #f472b6; }

        /* ── SEARCH ── */
        .search-box {
            position: relative; display: inline-flex; align-items: center;
        }
        .search-box i { position: absolute; left: 12px; color: var(--text-muted); font-size: 14px; }
        .search-box input { padding-left: 36px; min-width: 220px; }

        /* ── PAGINATION ── */
        .pagination { display: flex; gap: 6px; justify-content: center; margin-top: 24px; flex-wrap: wrap; }
        .pagination a, .pagination span {
            display: inline-flex; align-items: center; justify-content: center;
            width: 36px; height: 36px; border-radius: 9px;
            font-size: 13px; font-weight: 600; text-decoration: none; transition: all .2s;
        }
        .pagination a { background: var(--bg3); color: var(--text-muted); border: 1px solid var(--border); }
        .pagination a:hover { background: rgba(232,98,42,.2); color: var(--primary-light); }
        .pagination span.current { background: var(--primary); color: #fff; }
        .pagination span.disabled { background: transparent; color: var(--text-muted); opacity: .4; }

        /* ── AVATAR ── */
        .avatar {
            border-radius: 50%; object-fit: cover;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: #fff; flex-shrink: 0;
        }

        /* ── EMPTY STATE ── */
        .empty-state { text-align: center; padding: 60px 20px; color: var(--text-muted); }
        .empty-state i { font-size: 48px; margin-bottom: 16px; opacity: .4; display: block; }
        .empty-state p { font-size: 15px; }

        /* ── MODAL ── */
        .modal-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,.75);
            backdrop-filter: blur(4px); z-index: 200;
            display: flex; align-items: center; justify-content: center;
            opacity: 0; pointer-events: none; transition: opacity .2s;
        }
        .modal-overlay.open { opacity: 1; pointer-events: all; }
        .modal-box {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 20px; padding: 28px; max-width: 420px; width: 90%;
            transform: scale(.95); transition: transform .2s;
        }
        .modal-overlay.open .modal-box { transform: scale(1); }
        .modal-title { font-size: 18px; font-weight: 700; margin-bottom: 8px; }
        .modal-text { color: var(--text-muted); font-size: 14px; margin-bottom: 24px; }
        .modal-actions { display: flex; gap: 10px; justify-content: flex-end; }

        /* ── FILE UPLOAD ── */
        .file-upload-area {
            border: 2px dashed var(--border); border-radius: 12px;
            padding: 24px; text-align: center; cursor: pointer;
            transition: all .2s; position: relative;
        }
        .file-upload-area:hover {
            border-color: var(--primary);
            background: rgba(232,98,42,.05);
        }
        .file-upload-area input[type=file] {
            position: absolute; inset: 0; opacity: 0;
            cursor: pointer; width: 100%;
        }
        .file-upload-area i { font-size: 28px; color: var(--text-muted); margin-bottom: 8px; display: block; }
        .file-upload-area p { font-size: 13px; color: var(--text-muted); }
        .file-preview { margin-top: 12px; }
        .file-preview img { max-height: 120px; border-radius: 8px; border: 1px solid var(--border); }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
            .hamburger { display: flex !important; }
            .page-content { padding: 16px; }
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--bg3); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--primary-dark); }

        /* ── ANIMATIONS ── */
        .fade-in { animation: fadeIn .4s ease; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── TOAST ── */
        #toast-container {
            position: fixed; bottom: 24px; right: 24px;
            z-index: 999; display: flex; flex-direction: column; gap: 10px;
        }
        .toast {
            padding: 14px 18px; border-radius: 12px; font-size: 14px; font-weight: 500;
            display: flex; align-items: center; gap: 10px; min-width: 260px;
            animation: slideIn .3s ease; box-shadow: 0 8px 32px rgba(0,0,0,.5);
        }
        .toast-success { background: var(--bg2); border: 1px solid rgba(74,222,128,.4); color: #4ade80; }
        .toast-error   { background: var(--bg2); border: 1px solid rgba(248,113,113,.4); color: #f87171; }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to   { transform: translateX(0); opacity: 1; }
        }

        /* ── SUNSET GLOW utility ── */
        .sunset-gradient {
            background: linear-gradient(135deg, var(--secondary), var(--primary), var(--accent));
        }
        .sunset-text {
            background: linear-gradient(135deg, var(--primary-light), var(--accent));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
    </style>
    @stack('styles')
    <script>
        // Global SPA Event Listeners
        document.addEventListener('turbo:visit', function() {
            // Show loader
            const loader = document.getElementById('spa-loader');
            if(loader) loader.classList.add('show');
            
            // Close sidebar automatically on navigation
            const sb = document.getElementById('sidebar');
            const ov = document.getElementById('sidebarOverlay');
            if(sb && sb.classList.contains('open')) {
                sb.classList.remove('open');
                ov.style.display = 'none';
            }
        });

        document.addEventListener('turbo:load', function() {
            // Hide loader
            const loader = document.getElementById('spa-loader');
            if(loader) loader.classList.remove('show');
        });
    </script>
</head>
<body>
    <!-- SPA Loader Overlay -->
    <div id="spa-loader">
        <div class="spa-spinner"></div>
        <div style="margin-top:20px;color:var(--text);font-size:16px;font-weight:600;letter-spacing:1px;">Memuat Data...</div>
    </div>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <a href="{{ route('dashboard') }}" class="brand">
                <div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>
                <div>
                    <div class="logo-text">EduManage</div>
                    <div class="logo-sub">Manajemen Sekolah</div>
                </div>
            </a>
        </div>

        <div style="flex:1; overflow-y:auto; padding-bottom:8px;">
            <div class="nav-section">
                <div class="nav-label">Utama</div>
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="icon"><i class="fas fa-th-large"></i></span> Dashboard
                </a>
            </div>

            <div class="nav-section">
                <div class="nav-label">Akademik</div>
                <a href="{{ route('siswa.index') }}" class="nav-item {{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                    <span class="icon"><i class="fas fa-user-graduate"></i></span> Siswa
                </a>
                <a href="{{ route('guru.index') }}" class="nav-item {{ request()->routeIs('guru.*') ? 'active' : '' }}">
                    <span class="icon"><i class="fas fa-chalkboard-teacher"></i></span> Guru
                </a>
                <a href="{{ route('jurusan.index') }}" class="nav-item {{ request()->routeIs('jurusan.*') ? 'active' : '' }}">
                    <span class="icon"><i class="fas fa-layer-group"></i></span> Jurusan
                </a>
            </div>

            <div class="nav-section">
                <div class="nav-label">Konten</div>
                <a href="{{ route('artikel.index') }}" class="nav-item {{ request()->routeIs('artikel.*') ? 'active' : '' }}">
                    <span class="icon"><i class="fas fa-newspaper"></i></span> Artikel
                </a>
            </div>

            <div class="nav-section">
                <div class="nav-label">Pengaturan</div>
                <a href="{{ route('jabatan.index') }}" class="nav-item {{ request()->routeIs('jabatan.*') ? 'active' : '' }}">
                    <span class="icon"><i class="fas fa-briefcase"></i></span> Jabatan
                </a>
                <a href="{{ route('tentang.index') }}" class="nav-item {{ request()->routeIs('tentang.*') ? 'active' : '' }}">
                    <span class="icon"><i class="fas fa-school"></i></span> Profil Sekolah
                </a>
            </div>
        </div>

        <div class="sidebar-footer">
            @php $tentang = \App\Models\TentangSekolah::first(); @endphp
            <div class="school-info">
                <div class="school-avatar">
                    @if($tentang && $tentang->logo_sekolah)
                        <img src="{{ Storage::url($tentang->logo_sekolah) }}" alt="Logo">
                    @else
                        <i class="fas fa-school" style="font-size:14px"></i>
                    @endif
                </div>
                <div>
                    <div class="school-name">{{ $tentang->nama_sekolah ?? 'Nama Sekolah' }}</div>
                    <div class="school-type">Sistem Manajemen</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <div class="main">
        <header class="topbar">
            <button class="btn-icon hamburger" id="hamburger" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-title">@yield('title', 'Dashboard')</div>
            <div class="topbar-actions">
                <a href="{{ route('tentang.index') }}" class="btn-icon" title="Profil Sekolah">
                    <i class="fas fa-school"></i>
                </a>
                <a href="{{ route('dashboard') }}" class="btn-icon" title="Dashboard">
                    <i class="fas fa-home"></i>
                </a>
            </div>
        </header>

        <div class="page-content fade-in">
            @yield('content')
        </div>
    </div>
    <!-- Sidebar overlay mobile -->
    <div style="position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:99;display:none;" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <div id="toast-container"></div>

    <script>
        function toggleSidebar() {
            const sb = document.getElementById('sidebar');
            const ov = document.getElementById('sidebarOverlay');
            sb.classList.toggle('open');
            ov.style.display = sb.classList.contains('open') ? 'block' : 'none';
        }

        function confirmDelete(url) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: "Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f87171',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#1f2430',
                color: '#f8f8f2'
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = document.createElement('form');
                    form.action = url;
                    form.method = 'POST';
                    form.innerHTML = `
                        @csrf
                        @method('DELETE')
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            })
        }

        function showToast(msg, type = 'success') {
            const c = document.getElementById('toast-container');
            const t = document.createElement('div');
            t.className = 'toast toast-' + type;
            t.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${msg}`;
            c.appendChild(t);
            setTimeout(() => t.remove(), 4000);
        }

        // Image preview helper
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.innerHTML = `<img src="${e.target.result}" style="max-height:120px;border-radius:8px;border:1px solid var(--border);">`;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                background: '#1f2430',
                color: '#f8f8f2',
                confirmButtonColor: '#e8622a'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ session('error') }}",
                background: '#1f2430',
                color: '#f8f8f2',
                confirmButtonColor: '#e8622a'
            });
        @endif
    </script>

    <!-- jQuery and Summernote JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        // Initialize Summernote
        if ($('.summernote').length) {
            $('.summernote').summernote({
                height: 250,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ],
                callbacks: {
                    onInit: function() {
                        $('.note-toolbar').css('border-radius', '10px 10px 0 0');
                    }
                }
            });
        }
    </script>
    
    @stack('scripts')
</body>
</html>
