<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIPKAL - {{ $title ?? 'VTS Dumai' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css">
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; background: #f0f4f8; display: flex; min-height: 100vh; overflow-x: hidden; }

        /* === SIDEBAR === */
        .sidebar { width: 260px; background: linear-gradient(180deg, #0a1628 0%, #0d3b66 100%); color: white; display: flex; flex-direction: column; position: fixed; top: 0; left: 0; height: 100vh; z-index: 100; transition: transform 0.3s; }
        .sidebar-header { padding: 1.25rem; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.06); }
        .sidebar-logo { display: flex; justify-content: center; align-items: center; gap: 8px; margin-bottom: 4px; }
        .sidebar-logo img { height: 32px; width: auto; object-fit: contain; transition: transform 0.3s; }
        .sidebar-logo img:hover { transform: scale(1.1); }
        .sidebar-brand { font-size: 1rem; font-weight: 700; letter-spacing: 2px; margin-top: 4px; background: linear-gradient(135deg, #60a5fa, #a78bfa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .sidebar-sub { font-size: 0.65rem; opacity: 0.5; letter-spacing: 3px; text-transform: uppercase; }
        .sidebar-nav { flex: 1; padding: 0.5rem 0; overflow-y: auto; }
        .sidebar-nav a { display: flex; align-items: center; gap: 10px; padding: 0.7rem 1.25rem; color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.85rem; transition: all 0.25s; border-left: 3px solid transparent; position: relative; }
        .sidebar-nav a:hover { background: rgba(255,255,255,0.06); color: white; border-left-color: #3b82f6; padding-left: 1.5rem; }
        .sidebar-nav a.active { background: rgba(59,130,246,0.1); color: white; border-left-color: #3b82f6; }
        .sidebar-nav a .nav-icon { width: 22px; text-align: center; font-size: 1.1rem; }
        .sidebar-nav a .nav-badge { margin-left: auto; background: rgba(59,130,246,0.2); color: #60a5fa; padding: 0.1rem 0.5rem; border-radius: 999px; font-size: 0.7rem; }
        .sidebar-footer { padding: 1rem 1.25rem; border-top: 1px solid rgba(255,255,255,0.06); }
        .sidebar-user { display: flex; align-items: center; gap: 10px; }
        .sidebar-avatar { width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, #3b82f6, #8b5cf6); display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 700; color: white; flex-shrink: 0; }
        .sidebar-user-info { flex: 1; min-width: 0; }
        .sidebar-user-name { font-size: 0.8rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .sidebar-user-role { font-size: 0.65rem; opacity: 0.5; text-transform: uppercase; letter-spacing: 1px; }

        /* === MAIN === */
        .main-content { margin-left: 260px; flex: 1; display: flex; flex-direction: column; min-height: 100vh; background: #f0f4f8; }
        .navbar { background: white; padding: 0.75rem 1.5rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.04); position: sticky; top: 0; z-index: 50; }
        .navbar h2 { font-size: 1.05rem; color: #1e293b; font-weight: 600; }
        .navbar-user { display: flex; align-items: center; gap: 16px; }
        .navbar-user span { font-size: 0.85rem; color: #475569; }
        .btn-logout { background: none; border: 1px solid #e2e8f0; padding: 0.35rem 0.85rem; border-radius: 8px; cursor: pointer; color: #64748b; font-size: 0.8rem; transition: all 0.2s; }
        .btn-logout:hover { background: #fef2f2; border-color: #fca5a5; color: #dc2626; }

        .content { flex: 1; padding: 1.5rem; animation: fadeIn 0.4s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* === CARDS === */
        .card { background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); padding: 1.25rem; margin-bottom: 1.25rem; border: 1px solid rgba(0,0,0,0.03); transition: box-shadow 0.3s; }
        .card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.06); }

        /* === ALERTS === */
        .alert { padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.85rem; display: flex; align-items: center; gap: 8px; animation: slideDown 0.3s ease-out; }
        @keyframes slideDown { from{opacity:0;transform:translateY(-10px)} to{opacity:1;transform:translateY(0)} }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        /* === BUTTONS === */
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 0.5rem 1.15rem; border-radius: 8px; border: none; cursor: pointer; font-size: 0.85rem; text-decoration: none; transition: all 0.2s; font-weight: 500; }
        .btn:hover { transform: translateY(-1px); }
        .btn:active { transform: translateY(0); }
        .btn-primary { background: #0d3b66; color: white; }
        .btn-primary:hover { background: #0a2a4a; box-shadow: 0 4px 12px rgba(13,59,102,0.3); }
        .btn-success { background: #16a34a; color: white; }
        .btn-success:hover { background: #15803d; box-shadow: 0 4px 12px rgba(22,163,74,0.3); }
        .btn-danger { background: #dc2626; color: white; }
        .btn-danger:hover { background: #b91c1c; box-shadow: 0 4px 12px rgba(220,38,38,0.3); }
        .btn-warning { background: #f59e0b; color: white; }
        .btn-warning:hover { background: #d97706; box-shadow: 0 4px 12px rgba(245,158,11,0.3); }
        .btn-outline { background: white; border: 1px solid #e2e8f0; color: #475569; }
        .btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }
       .btn-sm {
    width: 36px;
    height: 36px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
}

        /* === TABLES === */
        .table-container { overflow-x: auto; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        table th { background: #f8fafc; text-align: left; padding: 0.65rem 0.75rem; border-bottom: 2px solid #e2e8f0; color: #475569; font-weight: 600; white-space: nowrap; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.5px; }
        table td { padding: 0.55rem 0.75rem; border-bottom: 1px solid #f1f5f9; transition: background 0.15s; }
        table tr { transition: background 0.15s; }
        table tr:hover td { background: #f8fafc; }
        table tr:last-child td { border-bottom: none; }

        /* === FORMS === */
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; font-size: 0.8rem; font-weight: 600; color: #374151; margin-bottom: 0.3rem; }
        .form-control { width: 100%; padding: 0.55rem 0.75rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.85rem; outline: none; transition: all 0.2s; background: white; }
        .form-control:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        .form-control:disabled, .form-control[readonly] { background: #f9fafb; }
        select.form-control { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 0.75rem center; padding-right: 2rem; }
        textarea.form-control { resize: vertical; min-height: 80px; }

        /* === GRID === */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; }

        /* === STAT CARDS === */
        .stat-card { background: white; border-radius: 12px; padding: 1.25rem; box-shadow: 0 1px 3px rgba(0,0,0,0.04); text-align: center; border: 1px solid rgba(0,0,0,0.03); transition: all 0.3s; position: relative; overflow: hidden; }
        .stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, #3b82f6, #8b5cf6); opacity: 0; transition: opacity 0.3s; }
        .stat-card:hover::before { opacity: 1; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
        .stat-card .stat-icon { font-size: 1.75rem; margin-bottom: 8px; display: block; }
        .stat-card .stat-value { font-size: 2rem; font-weight: 800; color: #0d3b66; line-height: 1.2; }
        .stat-card .stat-label { font-size: 0.78rem; color: #64748b; margin-top: 4px; letter-spacing: 0.5px; }

        /* === BADGES === */
        .badge { display: inline-block; padding: 0.2rem 0.55rem; border-radius: 999px; font-size: 0.7rem; font-weight: 600; letter-spacing: 0.3px; }
        .badge-in { background: #dcfce7; color: #166534; }
        .badge-out { background: #fef2f2; color: #991b1b; }
        .badge-pass { background: #fef9c3; color: #854d0e; }
        .badge-admin { background: #ede9fe; color: #5b21b6; }
        .badge-operator { background: #e0e7ff; color: #3730a3; }

        /* === MISC === */
        .search-box { display: flex; gap: 8px; margin-bottom: 1rem; }
        .search-box input { flex: 1; }
        .inline-flex { display: inline-flex; gap: 4px; align-items: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .mt-2 { margin-top: 0.5rem; }
        .mb-2 { margin-bottom: 0.5rem; }
        .gap-2 { gap: 0.5rem; }

        .pagination { display: flex; justify-content: center; gap: 4px; margin-top: 1rem; flex-wrap: wrap; }
        .pagination a, .pagination span { padding: 0.35rem 0.7rem; border: 1px solid #e2e8f0; border-radius: 6px; text-decoration: none; color: #475569; font-size: 0.8rem; transition: all 0.15s; }
        .pagination a:hover { background: #f1f5f9; }
        .pagination .active { background: #0d3b66; color: white; border-color: #0d3b66; }

        .empty-state { padding: 3rem 1rem; text-align: center; color: #94a3b8; }
        .empty-state .empty-icon { font-size: 3rem; margin-bottom: 0.75rem; }

        /* === RESPONSIVE === */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-260px); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }
            .mobile-menu-btn { display: block !important; }
        }
        .mobile-menu-btn { display: none; background: none; border: none; font-size: 1.5rem; cursor: pointer; padding: 0.25rem; }

        /* === ANIMATIONS === */
        .fade-in { animation: fadeIn 0.5s ease-out; }
        .slide-up { animation: slideUp 0.4s ease-out; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.2s; }
        .stagger-3 { animation-delay: 0.3s; }
        .stagger-4 { animation-delay: 0.4s; }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <img src="{{ asset('images/Kala NAVIGASI.png') }}" alt="Kala">
                <img src="{{ asset('images/Logo Perhubungan.png') }}" alt="Logo Perhubungan">
            </div>
            <div class="sidebar-brand">SIPKAL</div>
            <div class="sidebar-sub">VTS Dumai</div>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-gauge-high"></i></span> Dashboard
            </a>
            <a href="{{ route('kapal.index') }}" class="{{ request()->routeIs('kapal.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-ship"></i></span> Data Kapal
            </a>
            <a href="{{ route('pergerakan.create') }}" class="{{ request()->routeIs('pergerakan.create') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-circle-plus"></i></span> Input Log Kapal
            </a>
            <a href="{{ route('pergerakan.index') }}" class="{{ request()->routeIs('pergerakan.index') || request()->routeIs('pergerakan.show') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-clock-rotate-left"></i></span> Riwayat Log Kapal
            </a>
            <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-file-pdf"></i></span> Laporan
            </a>
            @if(Auth::user()->isAdmin())
                <a href="{{ route('user.index') }}" class="{{ request()->routeIs('user.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fas fa-users-gear"></i></span> Manajemen User
                </a>
            @endif
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-avatar">{{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 1)) }}</div>
                <div class="sidebar-user-info">
                    <div class="sidebar-user-name">{{ Auth::user()->nama_lengkap }}</div>
                    <div class="sidebar-user-role">{{ Auth::user()->role }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="navbar">
            <div style="display:flex;align-items:center;gap:12px;">
                <button class="mobile-menu-btn" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
                <h2>{{ $title ?? 'Dashboard' }}</h2>
            </div>
            <div class="navbar-user">
                <span>{{ Auth::user()->nama_lengkap }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </div>
        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">✓ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">✗ {{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    <ul style="margin:0;padding-left:1.25rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </div>

    <script>
        // Close sidebar on outside click (mobile)
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const btn = document.querySelector('.mobile-menu-btn');
            if (window.innerWidth <= 768 && !sidebar.contains(e.target) && !btn.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        });
    </script>
    
   <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
@stack('scripts')
</body>
</html>

