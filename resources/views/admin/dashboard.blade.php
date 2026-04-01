@extends('layouts.app')
@section('title', 'Admin Dashboard – Bakost')

@push('styles')
<style>
    :root {
        --admin-bg: #f8fafc;
        --card-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
    }

    body { background-color: var(--admin-bg); }

    /* --- MODERN ADMIN HEADER --- */
    .admin-header {
        background: var(--primary-dark);
        padding: 60px 0 120px;
        position: relative;
        overflow: hidden;
    }

    .admin-header::before {
        content: '';
        position: absolute;
        top: -10%; right: -10%;
        width: 400px; height: 400px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.1) 0%, transparent 70%);
        filter: blur(50px);
    }

    .admin-badge {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 6px 16px;
        border-radius: 100px;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--accent-blue);
        letter-spacing: 1px;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    /* --- STATS CARD REINVENTED --- */
    .stat-card-modern {
        background: #fff;
        border: none;
        border-radius: 24px;
        padding: 28px;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        margin-top: -60px;
    }

    .stat-card-modern:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.06); }

    .stat-icon-box {
        width: 50px; height: 50px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
        margin-bottom: 20px;
    }

    .stat-value {
        font-family: 'Outfit', sans-serif;
        font-weight: 800;
        font-size: 2.5rem;
        color: var(--primary-dark);
        line-height: 1;
    }

    .stat-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* --- LIST VIEW --- */
    .admin-list-card {
        background: #fff;
        border-radius: 24px;
        border: 1px solid #f1f5f9;
        overflow: hidden;
        box-shadow: var(--card-shadow);
    }

    .list-header {
        padding: 20px 25px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .admin-item {
        padding: 16px 25px;
        border-bottom: 1px solid #f8fafc;
        transition: 0.2s;
    }

    .admin-item:hover { background-color: #fcfcfd; }

    .btn-quick-action {
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        padding: 15px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-quick-action:hover {
        background: var(--primary-dark);
        color: #fff !important;
        transform: scale(1.02);
    }
</style>
@endpush

@section('content')

<div class="admin-header">
    <div class="container">
        <div class="admin-badge mb-3">
            <span class="rounded-circle bg-info" style="width: 8px; height: 8px;"></span>
            Security Level: Administrator
        </div>
        <h1 class="display-5 text-white fw-bold" style="font-family: 'Playfair Display', serif;">System <em>Command</em> Center</h1>
        <p class="text-white opacity-50">Monitoring data real-time Kelurahan Pandu</p>
    </div>
</div>

<div class="container">
    {{-- STATS SECTION --}}
    <div class="row g-4 mb-5">
        @foreach([
            ['label'=>'Total Properti', 'value'=>$stats['total_kost'], 'sub'=>$stats['kost_available'].' Aktif', 'icon'=>'bi-house-door', 'color'=>'#38bdf8'],
            ['label'=>'Pengguna Terdaftar', 'value'=>$stats['total_users'], 'sub'=>$stats['total_pemilik'].' Pemilik', 'icon'=>'bi-people', 'color'=>'#818cf8'],
            ['label'=>'Pencari Aktif', 'value'=>$stats['total_pencari'], 'sub'=>'User Terverifikasi', 'icon'=>'bi-search', 'color'=>'#2dd4bf'],
        ] as $stat)
        <div class="col-md-4">
            <div class="stat-card-modern">
                <div class="stat-icon-box" style="background: {{ $stat['color'] }}15; color: {{ $stat['color'] }};">
                    <i class="bi {{ $stat['icon'] }}"></i>
                </div>
                <div class="stat-value mb-1">{{ $stat['value'] }}</div>
                <div class="stat-label">{{ $stat['label'] }}</div>
                <div class="mt-3 pt-3 border-top d-flex align-items-center justify-content-between">
                    <span class="small text-muted fw-medium">{{ $stat['sub'] }}</span>
                    <i class="bi bi-arrow-up-short text-success"></i>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-4">
        {{-- TERBARU kost --}}
        <div class="col-lg-7">
            <div class="admin-list-card">
                <div class="list-header">
                    <h5 class="m-0 fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i> Properti Terbaru</h5>
                    <a href="{{ route('admin.kost') }}" class="btn btn-sm btn-light rounded-pill px-3">Lihat Semua</a>
                </div>
                <div class="p-0">
                    @foreach($latestkost as $kost)
                    <div class="admin-item d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ $kost->foto_utama_url }}" class="rounded-3" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.src='https://placehold.co/100x100?text=kost'">
                            <div>
                                <div class="fw-bold text-dark">{{ $kost->nama }}</div>
                                <div class="small text-muted">{{ $kost->user?->name ?? 'Anonim' }} · {{ $kost->kota }}</div>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold text-primary">{{ $kost->harga_format }}</div>
                            <span class="badge {{ $kost->is_available ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} rounded-pill" style="font-size: 0.65rem;">
                                {{ $kost->is_available ? 'Tersedia' : 'Penuh' }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- QUICK NAV --}}
        <div class="col-lg-5">
            <h5 class="mb-4 fw-bold">Navigasi Cepat</h5>
            <div class="row g-3">
                @foreach([
                    ['route'=>'admin.users', 'icon'=>'bi-person-gear', 'label'=>'Kelola User', 'desc'=>'Edit & Hapus Pengguna', 'color'=>'#0f172a'],
                    ['route'=>'admin.kost', 'icon'=>'bi-building-gear', 'label'=>'Kelola kost', 'desc'=>'Verifikasi Data Properti', 'color'=>'#0f172a'],
                    ['route'=>'kost.create', 'icon'=>'bi-plus-circle', 'label'=>'Tambah kost', 'desc'=>'Input Properti Baru', 'color'=>'#38bdf8'],
                    ['route'=>'home', 'icon'=>'bi-eye', 'label'=>'Lihat Situs', 'desc'=>'Halaman Publik Bakost', 'color'=>'#0f172a'],
                ] as $nav)
                <div class="col-12">
                    <a href="{{ route($nav['route']) }}" class="btn-quick-action">
                        <div class="stat-icon-box m-0" style="background: {{ $nav['color'] }}10; color: {{ $nav['color'] }}; width: 42px; height: 42px;">
                            <i class="bi {{ $nav['icon'] }}"></i>
                        </div>
                        <div class="text-start">
                            <div class="fw-bold d-block">{{ $nav['label'] }}</div>
                            <div class="small opacity-50" style="font-size: 0.75rem;">{{ $nav['desc'] }}</div>
                        </div>
                        <i class="bi bi-chevron-right ms-auto opacity-25"></i>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection