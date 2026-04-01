<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bakost Dashboard')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    @stack('styles')

    <style>
        :root {
            --bg-primary:    #0d1117;
            --bg-secondary:  #161b22;
            --bg-tertiary:   #1c2230;
            --bg-card:       #1a2332;
            --border:        rgba(255,255,255,0.08);
            --border-light:  rgba(255,255,255,0.12);
            --cyan:          #00d4ff;
            --cyan-dim:      rgba(0,212,255,0.12);
            --cyan-glow:     rgba(0,212,255,0.25);
            --purple:        #a855f7;
            --purple-dim:    rgba(168,85,247,0.12);
            --green:         #10b981;
            --green-dim:     rgba(16,185,129,0.12);
            --yellow:        #f59e0b;
            --yellow-dim:    rgba(245,158,11,0.12);
            --red:           #ef4444;
            --red-dim:       rgba(239,68,68,0.12);
            --text-primary:  #e6edf3;
            --text-secondary:#8b949e;
            --text-muted:    #6e7681;
            --sidebar-w:     240px;
            --radius:        12px;
            --radius-lg:     16px;
            --radius-xl:     20px;
            --transition:    all 0.2s cubic-bezier(0.4,0,0.2,1);
        }
        * { box-sizing:border-box; margin:0; padding:0; }
        html { scroll-behavior:smooth; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
            display: flex; min-height: 100vh;
            animation: fadeIn .3s ease;
        }
        @keyframes fadeIn { from{opacity:0} to{opacity:1} }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w); min-height: 100vh;
            background: var(--bg-secondary);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            position: fixed; left: 0; top: 0; bottom: 0; z-index: 100;
            transition: var(--transition);
        }

        .sidebar-logo {
            padding: 1.25rem 1.25rem 1rem;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-logo a { display:flex; align-items:center; gap:10px; text-decoration:none; }
        .logo-icon {
            width: 34px; height: 34px; border-radius: 9px;
            background: linear-gradient(135deg, var(--cyan), #0094b3);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 16px var(--cyan-glow); flex-shrink: 0;
        }
        .logo-text { font-family:'Space Grotesk',sans-serif; font-size:1.15rem; font-weight:700; color:var(--text-primary); }
        .logo-text span { color:var(--cyan); }
        .logo-sub { font-size:9px; letter-spacing:2px; text-transform:uppercase; color:var(--text-muted); margin-top:-2px; }

        /* Nav */
        .sidebar-nav { flex: 1; padding: 1rem .75rem; overflow-y: auto; }
        .nav-section-label { font-size:.65rem; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--text-muted); padding:.25rem .5rem; margin-bottom:.5rem; margin-top:1.25rem; }
        .nav-section-label:first-child { margin-top:0; }

        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: .6rem .875rem; border-radius: var(--radius);
            color: var(--text-secondary); font-size: .875rem; font-weight: 500;
            text-decoration: none; transition: var(--transition);
            margin-bottom: 2px; position: relative;
        }
        .sidebar-link:hover { color: var(--text-primary); background: var(--bg-tertiary); }
        .sidebar-link.active {
            color: var(--cyan); background: var(--cyan-dim);
        }
        .sidebar-link.active::before {
            content: ''; position: absolute; left: 0; top: 20%; bottom: 20%;
            width: 3px; background: var(--cyan); border-radius: 0 3px 3px 0;
            box-shadow: 0 0 8px var(--cyan-glow);
        }
        .sidebar-link i { font-size: 1rem; width: 18px; text-align: center; flex-shrink: 0; }

        .badge-nav {
            margin-left: auto; font-size: .65rem; font-weight: 700;
            background: var(--cyan-dim); color: var(--cyan);
            border-radius: 50px; padding: 2px 8px; border: 1px solid rgba(0,212,255,.2);
        }

        /* User at bottom */
        .sidebar-user {
            padding: 1rem .75rem;
            border-top: 1px solid var(--border);
        }
        .sidebar-user-inner {
            display: flex; align-items: center; gap: 10px;
            padding: .625rem .875rem; border-radius: var(--radius);
            background: var(--bg-tertiary); border: 1px solid var(--border);
        }
        .sidebar-user-inner img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 1.5px solid var(--cyan-dim); flex-shrink: 0; }
        .sidebar-user-name { font-size: .8rem; font-weight: 600; color: var(--text-primary); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .sidebar-user-role { font-size: .68rem; color: var(--text-muted); }
        .sidebar-logout { margin-left: auto; background: none; border: none; color: var(--text-muted); cursor: pointer; padding: 4px; border-radius: 6px; transition: var(--transition); }
        .sidebar-logout:hover { color: var(--red); background: var(--red-dim); }

        /* ── MAIN AREA ── */
        .main-area {
            margin-left: var(--sidebar-w);
            flex: 1; display: flex; flex-direction: column;
            min-height: 100vh;
        }

        /* Topbar */
        .topbar {
            height: 60px; display: flex; align-items: center; justify-content: space-between;
            padding: 0 2rem; background: var(--bg-secondary);
            border-bottom: 1px solid var(--border);
            position: sticky; top: 0; z-index: 99;
        }
        .topbar-breadcrumb { display: flex; align-items: center; gap: 8px; font-size: .875rem; color: var(--text-muted); }
        .topbar-breadcrumb a { color: var(--text-muted); text-decoration: none; transition: color .2s; }
        .topbar-breadcrumb a:hover { color: var(--cyan); }
        .topbar-breadcrumb .sep { opacity: .4; }
        .topbar-current { color: var(--text-primary); font-weight: 600; }

        .topbar-right { display: flex; align-items: center; gap: 1rem; }
        .topbar-btn {
            width: 36px; height: 36px; border-radius: var(--radius);
            background: var(--bg-tertiary); border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            color: var(--text-secondary); cursor: pointer; text-decoration: none;
            transition: var(--transition);
        }
        .topbar-btn:hover { color: var(--cyan); border-color: var(--cyan-dim); background: var(--cyan-dim); }

        /* Content */
        .content-area { flex: 1; padding: 2rem; }

        /* Cards */
        .card-dark {
            background: var(--bg-card); border: 1px solid var(--border);
            border-radius: var(--radius-lg); overflow: hidden; transition: var(--transition);
        }
        .card-dark:hover { border-color: var(--border-light); }
        .card-header-dark {
            padding: 1.125rem 1.5rem; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-title-dark { font-weight: 700; font-size: .95rem; color: var(--text-primary); display: flex; align-items: center; gap: 8px; }
        .card-dot { width: 8px; height: 8px; border-radius: 50%; }
        .dot-cyan   { background: var(--cyan);   box-shadow: 0 0 8px var(--cyan-glow); }
        .dot-purple { background: var(--purple); box-shadow: 0 0 8px rgba(168,85,247,.4); }
        .dot-green  { background: var(--green);  box-shadow: 0 0 8px rgba(16,185,129,.4); }
        .dot-red    { background: var(--red);    box-shadow: 0 0 8px rgba(239,68,68,.4); }

        /* Stat cards */
        .stat-card {
            background: var(--bg-card); border: 1px solid var(--border);
            border-radius: var(--radius-lg); padding: 1.5rem; transition: var(--transition);
            position: relative; overflow: hidden;
        }
        .stat-card::before {
            content:''; position:absolute; top:0; left:0; right:0; height:2px;
        }
        .stat-cyan::before   { background:linear-gradient(90deg,var(--cyan),transparent); }
        .stat-purple::before { background:linear-gradient(90deg,var(--purple),transparent); }
        .stat-green::before  { background:linear-gradient(90deg,var(--green),transparent); }
        .stat-yellow::before { background:linear-gradient(90deg,var(--yellow),transparent); }
        .stat-red::before    { background:linear-gradient(90deg,var(--red),transparent); }

        .stat-card:hover { border-color: var(--border-light); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,.2); }
        .stat-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;
        }
        .stat-number { font-family:'Space Grotesk',sans-serif; font-size: 2rem; font-weight: 700; line-height: 1; color: var(--text-primary); }
        .stat-label  { font-size: .75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: .5px; margin-top: 4px; }
        .stat-sub    { font-size: .72rem; color: var(--text-muted); margin-top: 2px; }

        /* Badges */
        .badge-cyan   { background:var(--cyan-dim);   color:var(--cyan);   font-size:.68rem; font-weight:700; padding:3px 10px; border-radius:50px; border:1px solid rgba(0,212,255,.15); white-space:nowrap; }
        .badge-purple { background:var(--purple-dim); color:var(--purple); font-size:.68rem; font-weight:700; padding:3px 10px; border-radius:50px; border:1px solid rgba(168,85,247,.15); white-space:nowrap; }
        .badge-green  { background:var(--green-dim);  color:var(--green);  font-size:.68rem; font-weight:700; padding:3px 10px; border-radius:50px; border:1px solid rgba(16,185,129,.15); white-space:nowrap; }
        .badge-red    { background:var(--red-dim);    color:var(--red);    font-size:.68rem; font-weight:700; padding:3px 10px; border-radius:50px; border:1px solid rgba(239,68,68,.15); white-space:nowrap; }
        .badge-yellow { background:var(--yellow-dim); color:var(--yellow); font-size:.68rem; font-weight:700; padding:3px 10px; border-radius:50px; border:1px solid rgba(245,158,11,.15); white-space:nowrap; }

        /* Table */
        .table-dash { width:100%; border-collapse:collapse; }
        .table-dash th { font-size:.67rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:var(--text-muted); padding:.875rem 1.25rem; border-bottom:1px solid var(--border); background:rgba(255,255,255,.02); white-space:nowrap; }
        .table-dash td { padding:.875rem 1.25rem; border-bottom:1px solid var(--border); font-size:.875rem; color:var(--text-secondary); vertical-align:middle; }
        .table-dash tbody tr:hover td { background:rgba(255,255,255,.02); color:var(--text-primary); }
        .table-dash tbody tr:last-child td { border-bottom:none; }

        /* Input */
        .input-dark { background:var(--bg-tertiary); border:1px solid var(--border); border-radius:var(--radius); color:var(--text-primary); padding:.65rem 1rem; font-size:.875rem; font-family:'Inter',sans-serif; width:100%; transition:var(--transition); outline:none; }
        .input-dark::placeholder { color:var(--text-muted); }
        .input-dark:focus { border-color:var(--cyan); box-shadow:0 0 0 3px var(--cyan-dim); }
        .select-dark { background:var(--bg-tertiary); border:1px solid var(--border); border-radius:var(--radius); color:var(--text-primary); padding:.65rem 1rem; font-size:.875rem; font-family:'Inter',sans-serif; width:100%; transition:var(--transition); outline:none; cursor:pointer; }
        .select-dark:focus { border-color:var(--cyan); box-shadow:0 0 0 3px var(--cyan-dim); }

        /* Buttons */
        .btn-cyan { background:linear-gradient(135deg,var(--cyan),#0094b3); color:#0d1117; font-weight:700; font-size:.875rem; border:none; border-radius:var(--radius); padding:.6rem 1.25rem; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; gap:7px; box-shadow:0 4px 15px var(--cyan-glow); transition:var(--transition); }
        .btn-cyan:hover { transform:translateY(-1px); box-shadow:0 6px 20px var(--cyan-glow); color:#0d1117; }
        .btn-ghost-dark { background:var(--bg-tertiary); border:1px solid var(--border); color:var(--text-secondary); font-size:.875rem; font-weight:500; border-radius:var(--radius); padding:.6rem 1.25rem; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; gap:7px; transition:var(--transition); }
        .btn-ghost-dark:hover { color:var(--text-primary); border-color:var(--border-light); }

        /* Action icons */
        .btn-icon { width:30px; height:30px; border-radius:8px; border:none; display:inline-flex; align-items:center; justify-content:center; cursor:pointer; transition:var(--transition); text-decoration:none; font-size:.8rem; }
        .btn-icon-cyan   { background:var(--cyan-dim);   color:var(--cyan); }
        .btn-icon-yellow { background:var(--yellow-dim); color:var(--yellow); }
        .btn-icon-red    { background:var(--red-dim);    color:var(--red); }
        .btn-icon:hover  { transform:scale(1.1); }

        /* Scrollbar */
        ::-webkit-scrollbar { width:4px; }
        ::-webkit-scrollbar-track { background:var(--bg-primary); }
        ::-webkit-scrollbar-thumb { background:var(--bg-tertiary); border-radius:2px; }

        /* Toast */
        .toast-custom { position:fixed; top:70px; right:20px; z-index:9999; background:var(--bg-secondary); border:1px solid var(--border-light); border-radius:var(--radius-lg); padding:1rem 1.25rem; display:flex; align-items:flex-start; gap:12px; max-width:340px; box-shadow:0 20px 50px rgba(0,0,0,.5); animation:slideIn .3s cubic-bezier(.34,1.56,.64,1); }
        @keyframes slideIn { from{opacity:0;transform:translateX(40px)} to{opacity:1;transform:translateX(0)} }
        .toast-custom.hide { animation:slideOut .25s ease forwards; }
        @keyframes slideOut { to{opacity:0;transform:translateX(40px)} }

        /* Leaflet */
        .leaflet-container { border-radius:var(--radius-lg); }

        /* Mobile sidebar */
        .sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.6); z-index:99; backdrop-filter:blur(4px); }
        @media (max-width:1024px) {
            .sidebar { transform:translateX(-100%); }
            .sidebar.open { transform:translateX(0); box-shadow:20px 0 60px rgba(0,0,0,.5); }
            .main-area { margin-left:0; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <!-- Logo -->
        <div class="sidebar-logo">
            <a href="{{ route('home') }}">
                <div class="logo-icon"><i class="bi bi-house-fill" style="color:#0d1117;font-size:.95rem;"></i></div>
                <div><div class="logo-text"><span>Ba</span>kost</div><div class="logo-sub">Dashboard</div></div>
            </a>
        </div>

        <!-- Nav -->
        <nav class="sidebar-nav">
            @if(auth()->user()->isAdmin())
            <div class="nav-section-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            <div class="nav-section-label">Kelola</div>
            <a href="{{ route('admin.users') }}" class="sidebar-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Pengguna
            </a>
            <a href="{{ route('admin.kost') }}" class="sidebar-link {{ request()->routeIs('admin.kost') ? 'active' : '' }}">
                <i class="bi bi-house-door-fill"></i> Data kost
            </a>

            <div class="nav-section-label">Konten</div>
            <a href="{{ route('kost.create') }}" class="sidebar-link {{ request()->routeIs('kost.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle-fill"></i> Tambah kost
            </a>
            <a href="{{ route('kost.index') }}" class="sidebar-link">
                <i class="bi bi-search"></i> Lihat Listing
            </a>

            @elseif(auth()->user()->isPemilik())
            <div class="nav-section-label">Overview</div>
            <a href="{{ route('pemilik.dashboard') }}" class="sidebar-link {{ request()->routeIs('pemilik.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="nav-section-label">kost Saya</div>
            <a href="{{ route('kost.create') }}" class="sidebar-link {{ request()->routeIs('kost.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle-fill"></i> Tambah kost
            </a>
            <a href="{{ route('kost.index') }}" class="sidebar-link">
                <i class="bi bi-search"></i> Lihat Semua kost
            </a>
            @endif

            <div class="nav-section-label">Akun</div>
            <a href="{{ route('profile.show') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> Profil Saya
            </a>
            <a href="{{ route('favorites.index') }}" class="sidebar-link {{ request()->routeIs('favorites.*') ? 'active' : '' }}">
                <i class="bi bi-heart"></i> kost Favorit
            </a>
            <a href="{{ route('home') }}" class="sidebar-link">
                <i class="bi bi-globe2"></i> Website
            </a>
        </nav>

        <!-- User -->
        <div class="sidebar-user">
            <div class="sidebar-user-inner">
                <img src="{{ auth()->user()->foto_profil_url }}" alt="">
                <div style="flex:1;min-width:0;">
                    <div class="sidebar-user-name">{{ Str::limit(auth()->user()->name, 16) }}</div>
                    <div class="sidebar-user-role">{{ auth()->user()->role_label }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-logout" title="Keluar">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- MAIN -->
    <div class="main-area">

        <!-- Topbar -->
        <div class="topbar">
            <div style="display:flex;align-items:center;gap:1rem;">
                <button onclick="toggleSidebar()" class="topbar-btn d-lg-none">
                    <i class="bi bi-list" style="font-size:1.1rem;"></i>
                </button>
                <div class="topbar-breadcrumb">
                    <i class="bi bi-house" style="font-size:.8rem;"></i>
                    <span class="sep">›</span>
                    <a href="{{ route('home') }}">Bakost</a>
                    <span class="sep">›</span>
                    <span class="topbar-current">@yield('page_title', 'Dashboard')</span>
                </div>
            </div>

            <div class="topbar-right">
                <a href="{{ route('kost.create') }}" class="topbar-btn" title="Tambah kost">
                    <i class="bi bi-plus-lg"></i>
                </a>
                <a href="{{ route('favorites.index') }}" class="topbar-btn" title="Favorit">
                    <i class="bi bi-heart"></i>
                </a>
                <a href="{{ route('profile.show') }}" style="text-decoration:none;">
                    <img src="{{ auth()->user()->foto_profil_url }}" style="width:32px;height:32px;border-radius:50%;object-fit:cover;border:1.5px solid var(--cyan-dim);">
                </a>
            </div>
        </div>

        <!-- Toast -->
        @if(session('success'))
        <div class="toast-custom" id="toast">
            <div style="width:32px;height:32px;border-radius:50%;background:var(--green-dim);border:1px solid rgba(16,185,129,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-check-lg" style="color:var(--green);"></i>
            </div>
            <div style="flex:1;"><div style="font-weight:700;font-size:.875rem;">Berhasil!</div><div style="font-size:.8rem;color:var(--text-muted);margin-top:2px;">{{ session('success') }}</div></div>
            <button onclick="closeToast()" style="background:none;border:none;color:var(--text-muted);cursor:pointer;"><i class="bi bi-x-lg"></i></button>
        </div>
        @endif
        @if(session('error'))
        <div class="toast-custom" id="toast">
            <div style="width:32px;height:32px;border-radius:50%;background:var(--red-dim);border:1px solid rgba(239,68,68,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-exclamation-lg" style="color:var(--red);"></i>
            </div>
            <div style="flex:1;"><div style="font-weight:700;font-size:.875rem;">Error!</div><div style="font-size:.8rem;color:var(--text-muted);margin-top:2px;">{{ session('error') }}</div></div>
            <button onclick="closeToast()" style="background:none;border:none;color:var(--text-muted);cursor:pointer;"><i class="bi bi-x-lg"></i></button>
        </div>
        @endif

        <!-- Page Content -->
        <div class="content-area">
            @yield('content')
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').style.display =
                document.getElementById('sidebar').classList.contains('open') ? 'block' : 'none';
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').style.display = 'none';
        }
        function closeToast() {
            const t = document.getElementById('toast');
            if (t) { t.classList.add('hide'); setTimeout(() => t.remove(), 250); }
        }
        const toast = document.getElementById('toast');
        if (toast) setTimeout(closeToast, 4500);
    </script>
    @stack('scripts')
</body>
</html>
