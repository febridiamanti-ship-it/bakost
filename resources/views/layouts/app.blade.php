<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bakost') – Cari kost Tanpa Ribet</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Leaflet --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

    @stack('styles')

    <style>
        :root {
            --primary:       #003580;
            --primary-dark:  #00224f;
            --primary-light: #0071c2;
            --accent:        #ff6b00;
            --accent-light:  #ffa366;
            --gold:          #f5a623;
            --surface:       #f8f9fc;
            --card-border:   #e4e8f0;
            --text-main:     #1a1a2e;
            --text-muted:    #6c7589;
            --text-light:    #a0a8be;
            --success:       #008234;
            --danger:        #cc0000;
            --radius:        12px;
            --radius-lg:     20px;
            --radius-xl:     28px;
            --shadow-sm:     0 2px 8px rgba(0,53,128,0.08);
            --shadow-md:     0 8px 24px rgba(0,53,128,0.12);
            --shadow-lg:     0 20px 48px rgba(0,53,128,0.16);
            --shadow-xl:     0 32px 64px rgba(0,53,128,0.20);
            --transition:    all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text-main);
            background: var(--surface);
            -webkit-font-smoothing: antialiased;
        }

        .font-serif { font-family: 'DM Serif Display', serif; }

        /* ─── NAVBAR ─── */
        .navbar-bakost {
            background: #fff;
            border-bottom: 1px solid var(--card-border);
            box-shadow: var(--shadow-sm);
            padding: 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: var(--transition);
        }
        .navbar-bakost.scrolled {
            box-shadow: var(--shadow-md);
        }
        .navbar-brand-logo {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 12px rgba(0,53,128,0.3);
            transition: var(--transition);
        }
        .navbar-brand-logo:hover { transform: scale(1.08); box-shadow: 0 6px 16px rgba(0,53,128,0.4); }
        .brand-text { font-family: 'DM Serif Display', serif; font-size: 1.3rem; }
        .brand-text .ba { color: var(--primary-light); }
        .brand-text .kost { color: var(--text-main); }
        .brand-sub { font-size: 9px; letter-spacing: 2px; text-transform: uppercase; color: var(--text-light); margin-top: -3px; }
        .nav-link-item {
            font-size: 0.875rem; font-weight: 500; color: var(--text-muted) !important;
            padding: 0.5rem 0.75rem; border-radius: 8px; transition: var(--transition);
            position: relative;
        }
        .nav-link-item:hover { color: var(--primary) !important; background: #f0f4ff; }
        .nav-link-item.active { color: var(--primary) !important; font-weight: 600; }
        .btn-navbar-cta {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff !important; font-weight: 600; font-size: 0.875rem;
            border-radius: 10px; padding: 0.5rem 1.25rem;
            border: none; box-shadow: 0 4px 12px rgba(0,53,128,0.3);
            transition: var(--transition);
        }
        .btn-navbar-cta:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(0,53,128,0.4); }

        /* User Dropdown */
        .user-btn {
            display: flex; align-items: center; gap: 10px;
            background: var(--surface); border: 1.5px solid var(--card-border);
            border-radius: 50px; padding: 5px 14px 5px 5px;
            cursor: pointer; transition: var(--transition);
        }
        .user-btn:hover { border-color: var(--primary-light); box-shadow: var(--shadow-sm); }
        .user-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            object-fit: cover; border: 2px solid #dbe8ff;
        }
        .user-name { font-size: 0.8rem; font-weight: 600; color: var(--text-main); }
        .user-role { font-size: 0.7rem; color: var(--text-muted); margin-top: -1px; }
        .dropdown-menu-custom {
            background: #fff; border: 1px solid var(--card-border);
            border-radius: var(--radius-lg); padding: 0.5rem;
            box-shadow: var(--shadow-lg); min-width: 220px;
            animation: dropIn 0.2s ease;
        }
        @keyframes dropIn {
            from { opacity: 0; transform: translateY(-8px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .dropdown-item-custom {
            display: flex; align-items: center; gap: 10px;
            padding: 0.6rem 0.75rem; border-radius: 8px;
            font-size: 0.875rem; color: var(--text-main);
            text-decoration: none; transition: var(--transition);
            cursor: pointer; width: 100%; border: none; background: none;
        }
        .dropdown-item-custom:hover { background: #f0f4ff; color: var(--primary); }
        .dropdown-item-custom.danger:hover { background: #fff0f0; color: var(--danger); }
        .dropdown-divider-custom { height: 1px; background: var(--card-border); margin: 0.5rem 0; }
        .dropdown-header-custom {
            padding: 0.5rem 0.75rem 0.75rem;
            border-bottom: 1px solid var(--card-border); margin-bottom: 0.5rem;
        }

        /* ─── BUTTONS ─── */
        .btn-primary-bakost {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #fff; font-weight: 600; border: none;
            border-radius: var(--radius); padding: 0.7rem 1.75rem;
            box-shadow: 0 4px 16px rgba(0,53,128,0.3);
            transition: var(--transition); cursor: pointer; text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-primary-bakost:hover {
            transform: translateY(-2px); color: #fff;
            box-shadow: 0 8px 24px rgba(0,53,128,0.4);
        }
        .btn-primary-bakost:active { transform: translateY(0); }

        .btn-outline-bakost {
            background: transparent; color: var(--primary);
            border: 2px solid var(--primary); font-weight: 600;
            border-radius: var(--radius); padding: 0.65rem 1.5rem;
            transition: var(--transition); text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-outline-bakost:hover { background: var(--primary); color: #fff; transform: translateY(-1px); }

        .btn-accent-bakost {
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            color: #fff; font-weight: 700; border: none;
            border-radius: var(--radius); padding: 0.7rem 1.75rem;
            box-shadow: 0 4px 16px rgba(255,107,0,0.3);
            transition: var(--transition); text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-accent-bakost:hover { transform: translateY(-2px); color: #fff; box-shadow: 0 8px 24px rgba(255,107,0,0.4); }

        /* ─── CARDS ─── */
        .card-bakost {
            background: #fff; border: 1px solid var(--card-border);
            border-radius: var(--radius-lg); overflow: hidden;
            transition: var(--transition); box-shadow: var(--shadow-sm);
        }
        .card-bakost:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: #c5d5f0;
        }

        /* ─── BADGES ─── */
        .badge-putra  { background: #e8f0fe; color: #1a56db; font-weight: 700; }
        .badge-putri  { background: #fde8f4; color: #c026a0; font-weight: 700; }
        .badge-campur { background: #ede8fe; color: #7c3aed; font-weight: 700; }
        .badge-available { background: #e6f4ea; color: var(--success); font-weight: 700; }
        .badge-full   { background: #fee; color: var(--danger); font-weight: 700; }

        /* ─── FORMS ─── */
        .form-control-bakost {
            border: 1.5px solid var(--card-border); border-radius: var(--radius);
            padding: 0.7rem 1rem; font-size: 0.9rem; color: var(--text-main);
            transition: var(--transition); background: #fff;
            width: 100%;
        }
        .form-control-bakost:focus {
            outline: none; border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(0,113,194,0.12);
        }
        .form-label-bakost {
            font-size: 0.8rem; font-weight: 600; color: var(--text-muted);
            text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;
        }

        /* ─── SECTION TITLES ─── */
        .section-eyebrow {
            font-size: 0.75rem; font-weight: 700; letter-spacing: 2px;
            text-transform: uppercase; color: var(--primary-light);
        }
        .section-title {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            color: var(--text-main); line-height: 1.2;
        }

        /* ─── SCROLL REVEAL ─── */
        .reveal {
            opacity: 0; transform: translateY(28px);
            transition: opacity 0.65s ease, transform 0.65s ease;
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }
        .reveal-delay-4 { transition-delay: 0.4s; }

        /* ─── MISC ─── */
        .leaflet-container { border-radius: var(--radius-lg); }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: var(--surface); }
        ::-webkit-scrollbar-thumb { background: var(--primary-light); border-radius: 3px; }

        /* Rating stars */
        .stars { color: var(--gold); }

        /* Price tag */
        .price-main { font-size: 1.3rem; font-weight: 700; color: var(--primary); }
        .price-period { font-size: 0.8rem; color: var(--text-muted); font-weight: 400; }

        /* Toast notification */
        .toast-bakost {
            position: fixed; top: 80px; right: 20px; z-index: 9999;
            background: #fff; border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl); border: 1px solid var(--card-border);
            padding: 1rem 1.25rem; display: flex; align-items: flex-start; gap: 12px;
            max-width: 360px; width: 100%;
            animation: slideInRight 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(60px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        .toast-bakost.hiding {
            animation: slideOutRight 0.25s ease forwards;
        }
        @keyframes slideOutRight {
            to { opacity: 0; transform: translateX(60px); }
        }
        .toast-icon {
            width: 36px; height: 36px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; shrink: 0;
        }
        .toast-success .toast-icon { background: #e6f4ea; color: var(--success); }
        .toast-error   .toast-icon { background: #fee;    color: var(--danger); }

        /* Gradient backgrounds */
        .bg-primary-gradient {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 50%, var(--primary-light) 100%);
        }
        .bg-surface-gradient {
            background: linear-gradient(180deg, #fff 0%, var(--surface) 100%);
        }

        /* Page fade in */
        body { animation: pageFade 0.4s ease; }
        @keyframes pageFade { from { opacity: 0; } to { opacity: 1; } }

        /* Table */
        .table-bakost th {
            font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 1px; color: var(--text-muted); background: var(--surface);
            border-bottom: 1px solid var(--card-border); padding: 0.9rem 1.25rem;
        }
        .table-bakost td {
            padding: 1rem 1.25rem; vertical-align: middle;
            border-bottom: 1px solid #f0f4f8; font-size: 0.9rem;
        }
        .table-bakost tr:hover td { background: #f8faff; }
        .table-bakost tr:last-child td { border-bottom: none; }

        /* Action buttons */
        .btn-action {
            width: 34px; height: 34px; border-radius: 8px; border: none;
            display: inline-flex; align-items: center; justify-content: center;
            cursor: pointer; transition: var(--transition);
            text-decoration: none;
        }
        .btn-action-view  { background: #e8f0fe; color: var(--primary); }
        .btn-action-edit  { background: #fff8e1; color: #b45309; }
        .btn-action-del   { background: #fee;    color: var(--danger); }
        .btn-action:hover { transform: scale(1.1); opacity: 0.85; }

        /* Nav pills for dashboard */
        .nav-pills-bakost .nav-link {
            color: var(--text-muted); border-radius: var(--radius);
            font-size: 0.875rem; font-weight: 500;
            padding: 0.6rem 1rem; transition: var(--transition);
            display: flex; align-items: center; gap: 8px;
        }
        .nav-pills-bakost .nav-link:hover { color: var(--primary); background: #f0f4ff; }
        .nav-pills-bakost .nav-link.active { background: linear-gradient(135deg, var(--primary), var(--primary-light)); color: #fff; box-shadow: var(--shadow-sm); }
    </style>
</head>
<body>

    {{-- ─── NAVBAR ─── --}}
    <nav class="navbar-bakost" id="mainNav">
        <div class="container" style="height: 64px; display: flex; align-items: center; justify-content: space-between;">

            {{-- Logo --}}
            <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:10px;text-decoration:none;">
                <div class="navbar-brand-logo">
                    <i class="bi bi-house-fill text-white" style="font-size:1rem;"></i>
                </div>
                <div>
                    <div class="brand-text"><span class="ba">Ba</span><span class="kost">kost</span></div>
                    <div class="brand-sub">Cari kost Tanpa Ribet</div>
                </div>
            </a>

            {{-- Desktop Nav --}}
            <div class="d-none d-lg-flex align-items-center gap-1">
                <a href="{{ route('kost.index') }}"
                   class="nav-link-item {{ request()->routeIs('kost.index') ? 'active' : '' }}">
                    <i class="bi bi-search me-1"></i> Cari kost
                </a>
                <a href="{{ route('kost.index', ['kota'=>'Manado']) }}" class="nav-link-item">
                    <i class="bi bi-geo-alt me-1"></i> kost Manado
                </a>
                <a href="{{ route('kost.index', ['q'=>'Bunaken']) }}" class="nav-link-item">
                    <i class="bi bi-water me-1"></i> Bunaken
                </a>
            </div>

            {{-- Auth --}}
            <div class="d-none d-lg-flex align-items-center gap-3">
                @auth
                <div style="position:relative;" id="userDropdownWrapper">
                    <button class="user-btn" onclick="toggleUserDropdown()" id="userBtn">
                        <img src="{{ auth()->user()->foto_profil_url }}" class="user-avatar" alt="">
                        <div>
                            <div class="user-name">{{ Str::limit(auth()->user()->name, 14) }}</div>
                            <div class="user-role">{{ auth()->user()->role_label }}</div>
                        </div>
                        <i class="bi bi-chevron-down" style="font-size:.75rem;color:var(--text-muted);transition:transform .2s;" id="chevronIcon"></i>
                    </button>

                    <div class="dropdown-menu-custom" id="userDropdown" style="display:none;position:absolute;right:0;top:calc(100% + 10px);min-width:230px;">
                        <div class="dropdown-header-custom">
                            <div style="font-size:.7rem;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Masuk sebagai</div>
                            <div style="font-weight:700;font-size:.9rem;margin-top:2px;">{{ auth()->user()->name }}</div>
                            <span class="badge rounded-pill mt-1 {{ auth()->user()->isAdmin() ? 'bg-danger' : (auth()->user()->isPemilik() ? 'bg-primary' : 'bg-secondary') }}" style="font-size:.65rem;">
                                {{ auth()->user()->role_label }}
                            </span>
                        </div>

                        <a href="{{ route('profile.show') }}"   class="dropdown-item-custom"><i class="bi bi-person-circle" style="width:16px;"></i> Profil Saya</a>
                        <a href="{{ route('favorites.index') }}" class="dropdown-item-custom"><i class="bi bi-heart" style="width:16px;"></i> kost Favorit</a>

                        @if(auth()->user()->isPemilik())
                        <a href="{{ route('pemilik.dashboard') }}" class="dropdown-item-custom"><i class="bi bi-speedometer2" style="width:16px;"></i> Dashboard Pemilik</a>
                        @endif
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"  class="dropdown-item-custom" style="color:#cc0000;"><i class="bi bi-shield-lock" style="width:16px;"></i> Panel Admin</a>
                        @endif

                        <div class="dropdown-divider-custom"></div>
                        <a href="{{ route('kost.create') }}" class="dropdown-item-custom" style="color:var(--primary);font-weight:600;"><i class="bi bi-plus-circle" style="width:16px;"></i> Pasang kost</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item-custom danger"><i class="bi bi-box-arrow-right" style="width:16px;"></i> Keluar</button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}" class="nav-link-item">Masuk</a>
                <a href="{{ route('register') }}" class="btn-navbar-cta">Daftar Gratis</a>
                @endauth
            </div>

            {{-- Mobile Toggle --}}
            <button class="d-lg-none btn btn-light border-0 rounded-3" onclick="toggleMobileMenu()" id="mobileToggle" style="padding:8px 10px;">
                <i class="bi bi-list" style="font-size:1.4rem;" id="mobileIcon"></i>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobileMenu" style="display:none;border-top:1px solid var(--card-border);background:#fff;padding:1rem;">
            <div class="d-flex flex-column gap-1">
                <a href="{{ route('kost.index') }}"                         class="nav-link-item"><i class="bi bi-search me-2"></i>Cari kost</a>
                <a href="{{ route('kost.index', ['kota'=>'Manado']) }}"     class="nav-link-item"><i class="bi bi-geo-alt me-2"></i>kost Manado</a>
                @auth
                <hr class="my-2">
                <a href="{{ route('profile.show') }}"    class="nav-link-item"><i class="bi bi-person me-2"></i>Profil Saya</a>
                <a href="{{ route('favorites.index') }}" class="nav-link-item"><i class="bi bi-heart me-2"></i>kost Favorit</a>
                @if(auth()->user()->isPemilik())
                <a href="{{ route('pemilik.dashboard') }}" class="nav-link-item"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link-item w-100 text-start text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                </form>
                @else
                <hr class="my-2">
                <a href="{{ route('login') }}"    class="nav-link-item">Masuk</a>
                <a href="{{ route('register') }}" class="btn-primary-bakost w-100 justify-content-center">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Toast Notifications --}}
    @if(session('success'))
    <div class="toast-bakost toast-success" id="toastMsg">
        <div class="toast-icon"><i class="bi bi-check-lg fs-5"></i></div>
        <div class="flex-grow-1">
            <div style="font-weight:700;font-size:.875rem;">Berhasil!</div>
            <div style="font-size:.8rem;color:var(--text-muted);margin-top:2px;">{{ session('success') }}</div>
        </div>
        <button onclick="closeToast()" style="background:none;border:none;color:var(--text-light);cursor:pointer;padding:0;"><i class="bi bi-x-lg"></i></button>
    </div>
    @endif

    @if(session('error'))
    <div class="toast-bakost toast-error" id="toastMsg">
        <div class="toast-icon"><i class="bi bi-exclamation-lg fs-5"></i></div>
        <div class="flex-grow-1">
            <div style="font-weight:700;font-size:.875rem;">Terjadi Kesalahan</div>
            <div style="font-size:.8rem;color:var(--text-muted);margin-top:2px;">{{ session('error') }}</div>
        </div>
        <button onclick="closeToast()" style="background:none;border:none;color:var(--text-light);cursor:pointer;padding:0;"><i class="bi bi-x-lg"></i></button>
    </div>
    @endif

    {{-- Main --}}
    <main>@yield('content')</main>

    {{-- ─── FOOTER ─── --}}
    <footer style="background: linear-gradient(135deg, #001229 0%, #00224f 50%, #003580 100%); color: #94a8cc; margin-top: 80px;">
        <div class="container py-5">
            <div class="row g-5">
                {{-- Kolom 1: Branding --}}
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="navbar-brand-logo">
                            <i class="bi bi-house-fill text-white"></i>
                        </div>
                        <div>
                            <div class="brand-text"><span style="color: #60a5fa;">Ba</span><span class="text-white">kost</span></div>
                            <div class="brand-sub" style="color: #6b7fa8;">Spesialis Area Pandu</div>
                        </div>
                    </div>
                    <p style="font-size: .875rem; line-height: 1.7; color: #6b7fa8;">
                        Solusi terbaik mencari hunian nyaman di Kelurahan Pandu, Kecamatan Bunaken. Platform buatan lokal untuk warga Manado.
                    </p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" style="color: #6b7fa8; font-size: 1.2rem;"><i class="bi bi-instagram"></i></a>
                        <a href="#" style="color: #6b7fa8; font-size: 1.2rem;"><i class="bi bi-facebook"></i></a>
                        <a href="#" style="color: #6b7fa8; font-size: 1.2rem;"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>

                {{-- Kolom 2: Area Lokal --}}
                <div class="col-6 col-lg-2">
                    <h6 class="text-white fw-bold mb-3" style="font-size: .8rem; letter-spacing: 1px; text-transform: uppercase;">Area Pandu</h6>
                    <div class="d-flex flex-column gap-2" style="font-size: .875rem;">
                        <span style="color: #6b7fa8;"><i class="bi bi-geo-alt me-1"></i> Lingkungan I</span>
                        <span style="color: #6b7fa8;"><i class="bi bi-geo-alt me-1"></i> Lingkungan II</span>
                        <span style="color: #6b7fa8;"><i class="bi bi-geo-alt me-1"></i> Area Pesisir</span>
                        <span style="color: #6b7fa8;"><i class="bi bi-geo-alt me-1"></i> Dekat Gereja</span>
                    </div>
                </div>

                {{-- Kolom 3: Navigasi --}}
                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3" style="font-size: .8rem; letter-spacing: 1px; text-transform: uppercase;">Tautan Cepat</h6>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('home') }}" style="color: #6b7fa8; text-decoration: none; font-size: .875rem;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#6b7fa8'">Beranda</a>
                        <a href="{{ route('kost.index') }}" style="color: #6b7fa8; text-decoration: none; font-size: .875rem;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#6b7fa8'">Semua kost</a>
                        <a href="{{ route('kost.create') }}" style="color: #6b7fa8; text-decoration: none; font-size: .875rem;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#6b7fa8'">Pasang Iklan</a>
                        <a href="#" style="color: #6b7fa8; text-decoration: none; font-size: .875rem;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#6b7fa8'">Kebijakan Privasi</a>
                    </div>
                </div>

                {{-- Kolom 4: Kontak/Kampus --}}
                <div class="col-lg-3">
                    <h6 class="text-white fw-bold mb-3" style="font-size: .8rem; letter-spacing: 1px; text-transform: uppercase;">Lokasi & Kontak</h6>
                    <div style="font-size: .875rem; color: #6b7fa8; line-height: 1.6;">
                        <p class="mb-2"><i class="bi bi-envelope me-2"></i> info@bakost-pandu.com</p>
                        <p class="mb-3"><i class="bi bi-pin-map me-2"></i> Kel. Pandu, Kec. Bunaken, Manado, Sulawesi Utara</p>
                        <div style="background: rgba(255,255,255,0.05); padding: 12px; border-radius: 10px; border-left: 3px solid #60a5fa;">
                            <p class="small text-white mb-0 fw-bold">Pengembangan Sistem:</p>
                            <p class="small mb-0">Mahasiswa Amik Manado</p>
                            <p class="small mb-0">Kelas A3 Kelompok 1</p>
                        </div>
                    </div>
                </div>
            </div>

            <hr style="border-color: #1e3a5c; margin: 2.5rem 0 1.5rem;">
            
            <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 text-center text-sm-start">
                <p style="font-size: .8rem; color: #4a6080; margin: 0;">
                    © {{ date('Y') }} <strong>Bakost Pandu</strong>. Dibuat dengan ❤️ di Manado 🌊
                </p>
                <p style="font-size: .8rem; color: #4a6080; margin: 0;">
                    Final Assessment · Febri
                </p>
            </div>
        </div>
    </footer>
    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        // ─── Navbar scroll effect ───
        window.addEventListener('scroll', () => {
            document.getElementById('mainNav').classList.toggle('scrolled', window.scrollY > 30);
        });

        // ─── User Dropdown ───
        function toggleUserDropdown() {
            const dd = document.getElementById('userDropdown');
            const icon = document.getElementById('chevronIcon');
            const isOpen = dd.style.display !== 'none';
            dd.style.display = isOpen ? 'none' : 'block';
            icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
        }
        document.addEventListener('click', (e) => {
            const wrapper = document.getElementById('userDropdownWrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                const dd = document.getElementById('userDropdown');
                const icon = document.getElementById('chevronIcon');
                if (dd) { dd.style.display = 'none'; icon.style.transform = 'rotate(0deg)'; }
            }
        });

        // ─── Mobile Menu ───
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const icon = document.getElementById('mobileIcon');
            const isOpen = menu.style.display !== 'none';
            menu.style.display = isOpen ? 'none' : 'block';
            icon.className = isOpen ? 'bi bi-list' : 'bi bi-x-lg';
        }

        // ─── Toast ───
        function closeToast() {
            const t = document.getElementById('toastMsg');
            if (t) { t.classList.add('hiding'); setTimeout(() => t.remove(), 300); }
        }
        const toast = document.getElementById('toastMsg');
        if (toast) setTimeout(() => closeToast(), 4500);

        // ─── Scroll Reveal ───
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
        }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
        document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

        // ─── Counter Animation ───
        function animateCount(el, target, suffix='') {
            let current = 0;
            const duration = 1800;
            const step = target / (duration / 16);
            const update = () => {
                current = Math.min(current + step, target);
                el.textContent = Math.floor(current).toLocaleString('id-ID') + suffix;
                if (current < target) requestAnimationFrame(update);
            };
            requestAnimationFrame(update);
        }
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting && !e.target.dataset.done) {
                    e.target.dataset.done = '1';
                    animateCount(e.target, parseInt(e.target.dataset.count), e.target.dataset.suffix || '');
                }
            });
        }, { threshold: 0.5 });
        document.querySelectorAll('[data-count]').forEach(el => counterObserver.observe(el));
    </script>

    @stack('scripts')
</body>
</html>
