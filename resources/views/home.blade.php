@extends('layouts.app')
@section('title', 'Bakost Pandu – Cari kost Murah & Nyaman di Kelurahan Pandu')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
<style>
    :root {
        --primary-dark: #0f172a;
        --accent-blue: #38bdf8;
        --glass-bg: rgba(255, 255, 255, 0.03);
    }

    body { font-family: 'Outfit', sans-serif; background-color: #fcfcfd; }

    /* --- HERO REINVENTED --- */
    .hero-section {
        background: var(--primary-dark);
        min-height: 95vh;
        display: flex;
        align-items: center;
        position: relative;
        padding: 100px 0;
        overflow: hidden;
    }

    /* Background Ornaments */
    .hero-blob {
        position: absolute;
        width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.15) 0%, transparent 70%);
        filter: blur(80px);
        z-index: 1;
    }

    .hero-content { position: relative; z-index: 10; }

    .hero-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(3rem, 8vw, 5.5rem);
        font-weight: 700;
        color: #fff;
        line-height: 0.95;
        letter-spacing: -2px;
    }

    .hero-title em {
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-weight: 400;
        color: var(--accent-blue);
    }

    /* Floating Search Bar */
    .search-wrapper {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(30px);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 30px;
        padding: 15px;
        margin-top: 40px;
        box-shadow: 0 30px 60px rgba(0,0,0,0.4);
    }

    .search-input-group {
        background: #fff;
        border-radius: 20px;
        padding: 10px 20px;
        display: flex;
        align-items: center;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .search-input-group:focus-within { transform: scale(1.02); box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.2); }

    .search-btn-modern {
        background: var(--primary-dark);
        color: #fff;
        border: none;
        padding: 15px 35px;
        border-radius: 15px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: 0.3s;
    }

    .search-btn-modern:hover { background: var(--accent-blue); color: var(--primary-dark); }

    /* --- BENTO STATS --- */
    .bento-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-top: -80px;
        position: relative;
        z-index: 20;
    }

    .bento-item {
        background: #fff;
        border-radius: 24px;
        padding: 30px;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        transition: 0.4s;
    }

    .bento-item:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }

    .bento-item.dark { background: var(--primary-dark); color: #fff; grid-column: span 2; }

    /* --- CARD RE-DESIGN --- */
    .kost-card-premium {
        border-radius: 28px;
        overflow: hidden;
        border: none;
        background: #fff;
        transition: 0.5s;
    }

    .kost-card-premium:hover { transform: scale(1.03); }

    /* Floating Badge */
    .badge-price {
        position: absolute;
        top: 20px; right: 20px;
        background: rgba(255,255,255,0.9);
        backdrop-filter: blur(10px);
        padding: 8px 15px;
        border-radius: 12px;
        font-weight: 800;
        color: var(--primary-dark);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    /* Custom Wave Separation */
    .section-divider {
        height: 150px;
        background: linear-gradient(to bottom, var(--primary-dark), #fcfcfd);
    }
</style>
@endpush

@section('content')

{{-- ─── HERO ─── --}}
<section class="hero-section">
    <div class="hero-blob" style="top: -10%; left: -10%;"></div>
    <div class="hero-blob" style="bottom: -10%; right: -10%; background: radial-gradient(circle, rgba(96, 165, 250, 0.1) 0%, transparent 70%);"></div>
    
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="d-inline-block px-3 py-1 mb-4" style="background: rgba(56, 189, 248, 0.1); border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 100px;">
                    <span class="text-info fw-bold" style="font-size: 0.8rem; letter-spacing: 2px; text-transform: uppercase;">📍 Eksklusif Kelurahan Pandu</span>
                </div>
                <h1 class="hero-title">
                    Hunian <em>Nyaman</em><br>Tanpa Ribet.
                </h1>
                <p class="mt-4 fs-5" style="color: rgba(255,255,255,0.6); max-width: 500px;">
                    kost terbaik di sekitar Pandu dengan sistem verifikasi langsung dari pemilik.
                </p>

                {{-- Modern Search --}}
                <div class="search-wrapper">
                    <form action="{{ route('kost.index') }}" method="GET">
                        <div class="row g-2">
                            <div class="col-md-8">
                                <div class="search-input-group h-100">
                                    <i class="bi bi-search text-muted me-3"></i>
                                    <input type="text" name="q" class="form-control border-0 shadow-none p-0" placeholder="Cari lokasi spesifik di Pandu...">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button class="search-btn-modern w-100 h-100">Temukan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-5 d-none d-lg-block position-relative">
                {{-- Decorative Image/Element --}}
                <div style="width: 100%; height: 500px; background: url('https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&q=80') center; background-size: cover; border-radius: 40px; transform: rotate(3deg); box-shadow: 30px 30px 60px rgba(0,0,0,0.5);"></div>
                <div style="position: absolute; bottom: -20px; left: -20px; background: #fff; padding: 20px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.2);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success rounded-circle" style="width: 12px; height: 12px;"></div>
                        <span class="fw-bold">12 kost Baru Hari Ini</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="section-divider"></div>

{{-- ─── BENTO STATS ─── --}}
<section class="container mb-5">
    <div class="bento-grid">
        <div class="bento-item dark d-flex flex-column justify-content-between">
            <h3 class="fw-light">Mengapa memilih <span class="fw-bold text-info">Bakost Pandu?</span></h3>
            <p class="opacity-50 m-0">Kami memverifikasi setiap sudut bangunan untuk kenyamanan Anda.</p>
        </div>
        <div class="bento-item text-center">
            <div class="display-5 fw-bold text-primary">50+</div>
            <div class="small fw-bold text-uppercase opacity-50">Unit kost</div>
        </div>
        <div class="bento-item text-center">
            <div class="display-5 fw-bold text-success">0%</div>
            <div class="small fw-bold text-uppercase opacity-50">Biaya Calo</div>
        </div>
    </div>
</section>

{{-- ─── CONTENT GRID ─── --}}
<section class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h2 class="display-6 fw-bold">Rekomendasi Utama</h2>
            <p class="text-muted">Pilihan paling banyak dilihat di Kelurahan Pandu</p>
        </div>
        <a href="{{ route('kost.index') }}" class="btn btn-outline-dark rounded-pill px-4">Lihat Semua</a>
    </div>

    <div class="row g-4">
        @forelse($kostUnggulan as $kost)
        <div class="col-md-6 col-lg-3">
            {{-- Tambahkan link ke halaman detail --}}
            <a href="{{ route('kost.show', $kost->slug) }}" class="text-decoration-none">
                <div class="kost-card-premium shadow-sm h-100 position-relative">
                    {{-- 1. Harga diambil dari relasi rooms --}}
                    <div class="badge-price">
                        Rp {{ number_format($kost->rooms->first()->price_per_month ?? 0, 0, ',', '.') }}
                    </div>
                    
                    {{-- 2. Kolom gambar di DB kita adalah 'thumbnail' --}}
                    <img src="{{ $kost->thumbnail ? asset('storage/'.$kost->thumbnail) : 'https://placehold.co/400x300/2563eb/white?text=BaKos' }}" 
                         class="w-100" style="height: 250px; object-fit: cover;" alt="{{ $kost->name }}">
                    
                    <div class="p-4">
                        {{-- 3. Kolom gender di DB kita adalah 'gender_type' --}}
                        <span class="text-primary fw-bold small text-uppercase">Kost {{ $kost->gender_type }}</span>
                        
                        {{-- 4. Kolom nama di DB kita adalah 'name' --}}
                        <h5 class="mt-2 fw-bold text-dark">{{ $kost->name }}</h5>
                        
                        {{-- 5. Kolom alamat di DB kita adalah 'address' --}}
                        <p class="text-muted small mb-0"><i class="bi bi-geo-alt"></i> {{ $kost->address }}</p>
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <img src="https://illustrations.popsy.co/white/abstract-art-4.svg" style="width: 200px;" alt="">
            <p class="text-muted mt-4">Belum ada kost yang tersedia di area ini.</p>
        </div>
        @endforelse
    </div>
</section>

{{-- ─── MODERN CTA ─── --}}
<section class="container py-5 mb-5">
    <div style="background: var(--primary-dark); border-radius: 40px; padding: 80px 40px; position: relative; overflow: hidden;">
        <div class="hero-blob" style="top: 0; right: 0; background: radial-gradient(circle, rgba(56, 189, 248, 0.2) 0%, transparent 70%);"></div>
        <div class="row justify-content-center text-center position-relative z-10">
            <div class="col-lg-7">
                <h2 class="display-5 text-white fw-bold mb-4">Punya Properti di Pandu?</h2>
                <p class="text-white opacity-50 mb-5">Dapatkan penyewa lebih cepat dengan sistem manajemen iklan kami yang simpel dan efisien.</p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="{{ route('kost.create') }}" class="btn btn-info btn-lg rounded-pill px-5 fw-bold">Mulai Iklankan</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg rounded-pill px-5">Daftar Akun</a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection