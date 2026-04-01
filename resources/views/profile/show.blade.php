@extends('layouts.app')
@section('title', 'Profil Saya – Bakost')

@push('styles')
<style>
    .profile-header-card {
        background: #fff;
        border-radius: 32px;
        border: 1px solid #f1f5f9;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(15, 23, 42, 0.03);
    }

    .profile-cover {
        height: 120px;
        background: var(--primary-dark);
        position: relative;
        overflow: hidden;
    }

    .profile-cover::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 20% 50%, rgba(56, 189, 248, 0.15) 0%, transparent 50%);
    }

    .profile-avatar-wrapper {
        margin-top: -60px;
        position: relative;
        z-index: 10;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        padding: 0 30px;
    }

    .profile-avatar-img {
        width: 120px;
        height: 120px;
        border-radius: 28px;
        border: 6px solid #fff;
        object-fit: cover;
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .role-badge-premium {
        font-size: 0.7rem;
        font-weight: 800;
        padding: 6px 16px;
        border-radius: 100px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .nav-pill-custom {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        border-radius: 16px;
        color: var(--text-muted);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s;
    }

    .nav-pill-custom:hover {
        background: var(--soft-blue);
        color: var(--primary-dark);
    }

    .nav-pill-custom.active {
        background: var(--primary-dark);
        color: #fff;
    }

    .info-card {
        background: #fff;
        border-radius: 24px;
        padding: 24px;
        border: 1px solid #f1f5f9;
        height: 100%;
    }

    .kost-mini-card {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px;
        border-radius: 18px;
        border: 1px solid #f8fafc;
        transition: 0.3s;
        text-decoration: none;
        color: inherit;
    }

    .kost-mini-card:hover {
        background: var(--soft-blue);
        border-color: var(--accent-blue);
        transform: translateX(5px);
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    
    {{-- TOP SECTION: Profile Header --}}
    <div class="profile-header-card mb-5">
        <div class="profile-cover"></div>
        <div class="profile-avatar-wrapper">
            <img src="{{ $user->foto_profil_url }}" alt="{{ $user->name }}" class="profile-avatar-img">
            <div class="pb-3 d-flex gap-2">
                <span class="role-badge-premium {{ $user->isAdmin() ? 'bg-danger text-white' : ($user->isPemilik() ? 'bg-info text-dark' : 'bg-secondary text-white') }}">
                    {{ $user->role_label }}
                </span>
                <a href="{{ route('profile.edit') }}" class="btn btn-dark rounded-pill px-4 btn-sm fw-bold">
                    <i class="bi bi-pencil-square me-2"></i> Edit Profil
                </a>
            </div>
        </div>
        
        <div class="p-4 px-md-5 pt-4">
            <h1 class="fw-bold text-dark mb-1" style="font-family: 'Playfair Display', serif; font-size: 2.5rem;">{{ $user->name }}</h1>
            <p class="text-muted mb-4">{{ $user->email }}</p>
            
            @if($user->bio)
            <p class="text-secondary opacity-75 max-w-2xl mb-4">{{ $user->bio }}</p>
            @endif

            <div class="d-flex flex-wrap gap-4 pt-3 border-top">
                <div class="small fw-bold text-muted text-uppercase">
                    <i class="bi bi-calendar-check me-2 text-primary"></i> Sejak {{ $user->created_at->translatedFormat('F Y') }}
                </div>
                @if($user->telepon)
                <div class="small fw-bold text-muted text-uppercase">
                    <i class="bi bi-whatsapp me-2 text-success"></i> {{ $user->telepon }}
                </div>
                @endif
                @if($user->kota)
                <div class="small fw-bold text-muted text-uppercase">
                    <i class="bi bi-geo-alt me-2 text-danger"></i> {{ $user->kota }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- LEFT COLUMN: Navigation --}}
        <div class="col-lg-4">
            <div class="info-card">
                <h6 class="fw-bold mb-4 text-uppercase small opacity-50" style="letter-spacing: 1px;">Menu Akun</h6>
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('profile.show') }}" class="nav-pill-custom {{ request()->routeIs('profile.show') ? 'active' : '' }}">
                        <i class="bi bi-person-vcard fs-5"></i> Ringkasan Profil
                    </a>
                    <a href="{{ route('favorites.index') }}" class="nav-pill-custom">
                        <i class="bi bi-heart fs-5"></i> kost Favorit Saya
                    </a>
                    
                    @if(auth()->user()->isPemilik())
                    <a href="{{ route('pemilik.dashboard') }}" class="nav-pill-custom">
                        <i class="bi bi-speedometer2 fs-5"></i> Dashboard Pemilik
                    </a>
                    @endif

                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-pill-custom text-danger">
                        <i class="bi bi-shield-lock fs-5"></i> Panel Admin
                    </a>
                    @endif

                    <div class="my-2 border-top"></div>
                    
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-pill-custom w-100 border-0 bg-transparent text-danger">
                            <i class="bi bi-box-arrow-right fs-5"></i> Keluar Aplikasi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: Content --}}
        <div class="col-lg-8">
            <div class="row g-4">
                {{-- Favorites Section --}}
                <div class="col-12">
                    <div class="info-card">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold m-0" style="font-family: 'Playfair Display', serif;">❤️ Favorit Terbaru</h5>
                            <a href="{{ route('favorites.index') }}" class="small text-decoration-none fw-bold">Lihat Semua</a>
                        </div>

                        @if($favorites->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-house-heart display-1 text-light"></i>
                            <p class="text-muted mt-3">Belum ada kost yang kamu simpan.</p>
                            <a href="{{ route('kost.index') }}" class="btn btn-outline-primary btn-sm rounded-pill">Eksplor Pandu</a>
                        </div>
                        @else
                        <div class="row g-3">
                            @foreach($favorites->take(4) as $kost)
                            <div class="col-md-6">
                                <a href="{{ route('kost.show', $kost) }}" class="kost-mini-card">
                                    <img src="{{ $kost->foto_utama_url }}" class="rounded-3" style="width: 60px; height: 60px; object-fit: cover;">
                                    <div class="overflow-hidden">
                                        <div class="fw-bold text-truncate">{{ $kost->nama }}</div>
                                        <div class="small text-primary fw-bold">{{ $kost->harga_format }}</div>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Property Section (Only for Owners) --}}
                @if($user->isPemilik() && $mykost->isNotEmpty())
                <div class="col-12">
                    <div class="info-card" style="background: var(--primary-dark); color: #fff;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold m-0 text-white" style="font-family: 'Playfair Display', serif;">🏠 Kelola Properti</h5>
                            <a href="{{ route('pemilik.dashboard') }}" class="small text-decoration-none fw-bold text-info">Dashboard →</a>
                        </div>
                        <div class="row g-3">
                            @foreach($mykost->take(2) as $kost)
                            <div class="col-12">
                                <div class="p-3 rounded-4 d-flex align-items-center justify-content-between" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $kost->foto_utama_url }}" class="rounded-3" style="width: 50px; height: 50px; object-fit: cover;">
                                        <div>
                                            <div class="fw-bold text-white small">{{ $kost->nama }}</div>
                                            <div class="small opacity-50">{{ $kost->is_available ? '● Tersedia' : '● Penuh' }}</div>
                                        </div>
                                    </div>
                                    <i class="bi bi-chevron-right opacity-50"></i>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection