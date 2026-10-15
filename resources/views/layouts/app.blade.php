<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiPakar Pisang - @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Inter',sans-serif;background:#F7F6F2;color:#1C1C1A;display:flex;min-height:100vh;}
        .sidebar{width:220px;min-width:220px;background:#1C1C1A;display:flex;flex-direction:column;position:fixed;height:100vh;z-index:100;transition:transform .25s ease;}
        .sidebar-logo{padding:20px 16px 16px;}
        .brand{display:flex;align-items:center;gap:10px;margin-bottom:28px;}
        .brand-mark{width:30px;height:30px;background:#3B6D11;border-radius:7px;display:flex;align-items:center;justify-content:center;}
        .brand-name{color:#F0EDE6;font-size:13px;font-weight:500;line-height:1.2;}
        .brand-sub{color:#555;font-size:10px;}
        .nav{flex:1;padding:0 8px;overflow-y:auto;}
        .nav-section{font-size:9px;color:#444;letter-spacing:.1em;text-transform:uppercase;padding:10px 8px 4px;}
        .nav-item{display:flex;align-items:center;gap:9px;padding:7px 8px;border-radius:6px;text-decoration:none;font-size:12.5px;color:#777;margin-bottom:1px;transition:all .15s;}
        .nav-item:hover{background:#2A2A27;color:#ccc;}
        .nav-item.active{background:#2A2A27;color:#F0EDE6;}
        .nav-dot{width:5px;height:5px;border-radius:50%;background:currentColor;opacity:.4;flex-shrink:0;}
        .nav-item.active .nav-dot{background:#3B6D11;opacity:1;}
        .sidebar-footer{padding:14px 16px;border-top:1px solid #2A2A27;}
        .user-name{color:#F0EDE6;font-size:12px;font-weight:500;}
        .user-email{color:#555;font-size:10px;margin-top:2px;}
        .role-badge{display:inline-block;font-size:9px;padding:2px 8px;border-radius:20px;font-weight:500;margin-top:5px;}
        .role-admin{background:#EAF3DE;color:#27500A;}
        .role-user{background:#2A2A27;color:#777;}
        .logout-btn{display:flex;align-items:center;gap:8px;margin-top:10px;font-size:11px;color:#A32D2D;cursor:pointer;background:none;border:none;font-family:'Inter',sans-serif;padding:0;transition:opacity .15s;}
        .logout-btn:hover{opacity:.7;}
        .main{margin-left:220px;flex:1;display:flex;flex-direction:column;min-height:100vh;}
        .topbar{background:#FDFCF8;border-bottom:0.5px solid #E8E5DC;padding:14px 28px;display:flex;align-items:center;justify-content:space-between;}
        .page-title{font-size:15px;font-weight:500;color:#1C1C1A;}
        .page-sub{font-size:11px;color:#999;margin-top:1px;}
        .content{padding:22px 28px;}
        .alert{padding:11px 14px;border-radius:8px;font-size:12.5px;margin-bottom:14px;}
        .alert-success{background:#EAF3DE;color:#27500A;border:0.5px solid #C0DD97;}
        .alert-danger{background:#FCEBEB;color:#A32D2D;border:0.5px solid #F7C1C1;}
        .card{background:#FDFCF8;border:0.5px solid #E8E5DC;border-radius:10px;overflow:hidden;margin-bottom:14px;}
        .card-header{padding:12px 16px;border-bottom:0.5px solid #E8E5DC;display:flex;align-items:center;justify-content:space-between;}
        .card-body{padding:16px;}
        .card-title{font-size:13px;font-weight:500;color:#1C1C1A;}
        table{width:100%;border-collapse:collapse;font-size:12.5px;}
        th{background:#F7F6F2;padding:9px 14px;text-align:left;color:#888;font-weight:400;border-bottom:0.5px solid #E8E5DC;font-size:11px;letter-spacing:.03em;text-transform:uppercase;}
        td{padding:10px 14px;border-bottom:0.5px solid #F0EDE6;color:#1C1C1A;}
        tr:last-child td{border-bottom:none;}
        tr:hover td{background:#FAF9F5;}
        .btn{padding:7px 14px;border-radius:7px;font-size:12px;font-weight:500;cursor:pointer;border:none;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:all .15s;font-family:'Inter',sans-serif;}
        .btn-primary{background:#1C1C1A;color:#F0EDE6;}
        .btn-primary:hover{background:#2A2A27;}
        .btn-green{background:#3B6D11;color:#F0EDE6;}
        .btn-green:hover{background:#27500A;}
        .btn-secondary{background:#F0EDE6;color:#555;border:0.5px solid #E8E5DC;}
        .btn-secondary:hover{background:#E8E5DC;}
        .btn-danger{background:#FCEBEB;color:#A32D2D;border:0.5px solid #F7C1C1;}
        .btn-danger:hover{background:#F7C1C1;}
        .btn-sm{padding:4px 10px;font-size:11px;}
        .form-group{margin-bottom:14px;}
        label{font-size:12px;font-weight:500;color:#555;display:block;margin-bottom:5px;}
        input[type="text"],input[type="number"],input[type="file"],input[type="email"],input[type="password"],textarea,select{width:100%;padding:8px 11px;border:0.5px solid #D5D0C4;border-radius:7px;font-size:12.5px;color:#1C1C1A;background:#fff;outline:none;transition:border .15s;font-family:'Inter',sans-serif;}
        input:focus,textarea:focus,select:focus{border-color:#3B6D11;}
        .form-error{font-size:11px;color:#A32D2D;margin-top:3px;}
        .badge{font-size:10px;padding:2px 9px;border-radius:20px;font-weight:500;}
        .badge-success{background:#EAF3DE;color:#27500A;}
        .badge-warning{background:#FAEEDA;color:#854F0B;}
        .badge-danger{background:#FCEBEB;color:#A32D2D;}
        .badge-gray{background:#F0EDE6;color:#888780;}
        .badge-info{background:#E6F1FB;color:#185FA5;}
        .grid-2{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:16px;}
        .stat-card{background:#FDFCF8;border:0.5px solid #E8E5DC;border-radius:9px;padding:12px 14px;}
        .stat-label{font-size:10px;color:#999;margin-bottom:4px;}
        .stat-value{font-size:22px;font-weight:500;color:#1C1C1A;}
        .cf-bar-track{background:#EEEADE;border-radius:3px;height:5px;overflow:hidden;}
        .cf-bar-fill{height:100%;border-radius:3px;background:#3B6D11;}
        .cf-bar-fill.dim{background:#C8C4B8;}

        /* Hamburger menu button — hidden on desktop */
        .hamburger{display:none;background:none;border:none;cursor:pointer;padding:6px;margin-right:12px;}
        .hamburger span{display:block;width:20px;height:2px;background:#1C1C1A;margin:4px 0;border-radius:2px;transition:all .2s;}

        /* Overlay — hidden on desktop */
        .sidebar-overlay{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.4);z-index:90;}

        /* Sidebar close button — hidden on desktop */
        .sidebar-close{display:none;position:absolute;top:16px;right:16px;background:none;border:none;color:#777;font-size:20px;cursor:pointer;padding:4px 8px;line-height:1;}
        .sidebar-close:hover{color:#F0EDE6;}

        /* ── MOBILE RESPONSIVE ────────────────────── */
        @media (max-width: 768px) {
            .sidebar{transform:translateX(-100%);}
            .sidebar.open{transform:translateX(0);}
            .sidebar-close{display:block;}
            .sidebar-overlay.open{display:block;}
            .main{margin-left:0;}
            .topbar{padding:12px 16px;}
            .content{padding:14px 16px;}
            .hamburger{display:flex;flex-direction:column;justify-content:center;}
            .grid-2{grid-template-columns:1fr;}
            .page-title{font-size:14px;}
            .page-sub{font-size:10px;}
            table{font-size:11px;}
            th,td{padding:7px 10px;}
            .stat-value{font-size:18px;}
            .card-header{flex-wrap:wrap;gap:8px;}
        }

        @media (max-width: 480px) {
            .topbar{padding:10px 12px;}
            .content{padding:10px 12px;}
            .btn{padding:6px 10px;font-size:11px;}
            .btn-sm{padding:3px 8px;font-size:10px;}
        }
    </style>
</head>
<body>

<!-- Overlay for mobile sidebar -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<div class="sidebar" id="sidebar">
    <button class="sidebar-close" onclick="closeSidebar()">&times;</button>
    <div class="sidebar-logo">
        <div class="brand">
            <div class="brand-mark">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M8 1.5C5.5 1.5 3.5 4 3.5 8C3.5 12 6 14.5 8 14.5C10 14.5 12.5 12 12.5 8C12.5 4 10.5 1.5 8 1.5Z" fill="white" opacity=".85"/>
                    <line x1="8" y1="1.5" x2="8" y2="14.5" stroke="#3B6D11" stroke-width="1.2"/>
                    <line x1="8" y1="6" x2="10.5" y2="4.5" stroke="#3B6D11" stroke-width=".8"/>
                    <line x1="8" y1="9" x2="5.5" y2="8" stroke="#3B6D11" stroke-width=".8"/>
                </svg>
            </div>
            <div>
                <div class="brand-name">SiPakar Pisang</div>
                <div class="brand-sub">Sistem Pakar Penyakit</div>
            </div>
        </div>
        <nav class="nav">
            <div class="nav-section">Utama</div>
            <a href="{{ route('diagnosis.index') }}" class="nav-item {{ request()->routeIs('diagnosis.index') ? 'active' : '' }}" onclick="closeSidebar()">
                <span class="nav-dot"></span> Diagnosa
            </a>
            <a href="{{ route('diagnosis.riwayat') }}" class="nav-item {{ request()->routeIs('diagnosis.riwayat') ? 'active' : '' }}" onclick="closeSidebar()">
                <span class="nav-dot"></span> Riwayat
            </a>
            @if(auth()->check() && auth()->user()->isAdmin())
            <div class="nav-section">Sistem</div>
            <a href="{{ route('kb.index') }}" class="nav-item {{ request()->routeIs('kb.*') ? 'active' : '' }}" onclick="closeSidebar()">
                <span class="nav-dot"></span> Knowledge Base
            </a>
            <a href="{{ route('disease.index') }}" class="nav-item {{ request()->routeIs('disease.*') ? 'active' : '' }}" onclick="closeSidebar()">
                <span class="nav-dot"></span> Data Penyakit
            </a>
            <a href="{{ route('symptom.index') }}" class="nav-item {{ request()->routeIs('symptom.*') ? 'active' : '' }}" onclick="closeSidebar()">
                <span class="nav-dot"></span> Data Gejala
            </a>
            <a href="{{ route('user.index') }}" class="nav-item {{ request()->routeIs('user.*') ? 'active' : '' }}" onclick="closeSidebar()">
                <span class="nav-dot"></span> Data Pengguna
            </a>
            @endif
        </nav>
    </div>
    <div class="sidebar-footer">
        @auth
        <div class="user-name">{{ auth()->user()->name }}</div>
        <div class="user-email">{{ auth()->user()->email }}</div>
        <span class="role-badge {{ auth()->user()->isAdmin() ? 'role-admin' : 'role-user' }}">
            {{ auth()->user()->role }}
        </span>
        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="logout-btn">
                <span style="width:5px;height:5px;border-radius:50%;background:#A32D2D;flex-shrink:0;"></span>
                Logout
            </button>
        </form>
        @endauth
    </div>
</div>

<div class="main">
    <div class="topbar">
        <div style="display:flex;align-items:center;">
            <button class="hamburger" onclick="toggleSidebar()">
                <span></span><span></span><span></span>
            </button>
            <div>
                <div class="page-title">@yield('title')</div>
                <div class="page-sub">@yield('subtitle')</div>
            </div>
        </div>
        <div>@yield('topbar-action')</div>
    </div>
    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('open');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('open');
}
</script>
</body>
</html>