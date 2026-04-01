@extends('layouts.app')
@section('title', 'Dashboard Pemilik – Bakost')

@push('styles')
<style>
    :root {
        --owner-bg: #f8fafc;
        --card-radius: 24px;
    }

    body { background-color: var(--owner-bg); }

    /* --- PREMIUM HEADER --- */
    .owner-header {
        background: var(--primary-dark);
        padding: 50px 0 100px;
        position: relative;
        overflow: hidden;
    }

    .owner-header::after {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 500px; height: 100%;
        background: radial-gradient(circle at 70% 20%, rgba(56, 189, 248, 0.1) 0%, transparent 70%);
    }

    .btn-add-kost {
        background: var(--accent-blue);
        color: var(--primary-dark);
        font-weight: 700;
        padding: 12px 28px;
        border-radius: 16px;
        text-decoration: none;
        transition: 0.3s;
        box-shadow: 0 10px 20px rgba(56, 189, 248, 0.2);
    }

    .btn-add-kost:hover {
        background: #fff;
        transform: translateY(-2px);
        color: var(--primary-dark);
    }

    /* --- STATS CARD MODERN --- */
    .stat-box-owner {
        background: #fff;
        border-radius: var(--card-radius);
        padding: 24px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        margin-top: -50px;
        transition: 0.3s;
    }

    .stat-box-owner:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.05); }

    .icon-circle {
        width: 48px; height: 48px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
        margin-bottom: 15px;
    }

    /* --- TABLE STYLING --- */
    .table-container {
        background: #fff;
        border-radius: var(--card-radius);
        border: 1px solid #f1f5f9;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    }

    .custom-table thead {
        background: #fcfcfd;
        border-bottom: 1px solid #f1f5f9;
    }

    .custom-table th {
        padding: 20px 24px;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-muted);
        font-weight: 700;
    }

    .custom-table td {
        padding: 20px 24px;
        vertical-align: middle;
        border-bottom: 1px solid #f8fafc;
    }

    /* Status Toggle Badge */
    .status-toggle {
        padding: 6px 14px;
        border-radius: 100px;
        font-size: 0.75rem;
        font-weight: 700;
        border: none;
        transition: 0.3s;
    }

    .status-available { background: #e6f4ea; color: #1e7e34; }
    .status-full { background: #fff0f0; color: #d90429; }

    /* Action Buttons */
    .action-circle {
        width: 38px; height: 38px;
        border-radius: 12px;
        display: inline-flex; align-items: center; justify-content: center;
        text-decoration: none;
        transition: 0.3s;
        border: 1px solid #f1f5f9;
        background: #fff;
        color: var(--text-muted);
    }

    .action-circle:hover { background: var(--primary-dark); color: #fff; transform: scale(1.1); }
</style>
@endpush

@section('content')

<div class="owner-header">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <div class="small fw-bold text-info text-uppercase mb-2" style="letter-spacing: 2px;">Partner Dashboard</div>
            <h1 class="text-white fw-bold mb-1" style="font-family: 'Playfair Display', serif;">Halo, {{ auth()->user()->name }}!</h1>
            <p class="text-white opacity-50 m-0">Kelola operasional properti Anda secara real-time.</p>
        </div>
        <a href="{{ route('kost.create') }}" class="btn-add-kost d-none d-md-flex align-items-center">
            <i class="bi bi-plus-lg me-2"></i> Tambah Properti
        </a>
    </div>
</div>

<div class="container pb-5">
    {{-- STATS GRID --}}
    <div class="row g-4 mb-5">
        @foreach([
            ['label'=>'Total Unit', 'value'=>$stats['total'], 'icon'=>'bi-building', 'color'=>'#0f172a'],
            ['label'=>'Tersedia', 'value'=>$stats['available'], 'icon'=>'bi-check-all', 'color'=>'#10b981'],
            ['label'=>'Kamar Penuh', 'value'=>$stats['penuh'], 'icon'=>'bi-door-closed', 'color'=>'#ef4444'],
            ['label'=>'Disimpan', 'value'=>$stats['favorit'], 'icon'=>'bi-heart', 'color'=>'#f43f5e'],
        ] as $stat)
        <div class="col-6 col-lg-3">
            <div class="stat-box-owner text-center text-lg-start">
                <div class="icon-circle mx-auto mx-lg-0" style="background: {{ $stat['color'] }}10; color: {{ $stat['color'] }};">
                    <i class="bi {{ $stat['icon'] }}"></i>
                </div>
                <div class="display-6 fw-bold" style="color: var(--primary-dark);">{{ $stat['value'] }}</div>
                <div class="stat-label small opacity-50">{{ $stat['label'] }}</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- PROPERTY LIST --}}
    <div class="table-container">
        <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-white">
            <h5 class="m-0 fw-bold"><i class="bi bi-list-task me-2 text-primary"></i> Daftar Properti</h5>
            <div class="d-flex gap-2">
                <span class="badge bg-light text-dark border p-2 px-3 rounded-pill small">{{ $kostList->total() }} Total</span>
            </div>
        </div>

        @if($kostList->isEmpty())
        <div class="text-center py-5">
            <img src="https://illustrations.popsy.co/white/surfer.svg" style="width: 200px;" alt="">
            <h4 class="mt-4 fw-bold">Belum Ada Properti</h4>
            <p class="text-muted">Ayo mulai dengan menambahkan iklan kost pertama Anda.</p>
            <a href="{{ route('kost.create') }}" class="btn btn-dark rounded-pill px-5">Tambah Sekarang</a>
        </div>
        @else
        <div class="table-responsive">
            <table class="table custom-table m-0">
                <thead>
                    <tr>
                        <th>Properti</th>
                        <th class="d-none d-lg-table-cell">Area</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kostList as $kost)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $kost->foto_utama_url }}" class="rounded-3 shadow-sm" style="width: 55px; height: 50px; object-fit: cover;">
                                <div>
                                    <div class="fw-bold text-dark">{{ Str::limit($kost->nama, 25) }}</div>
                                    <div class="small text-muted">{{ $kost->jenis }} · {{ $kost->tipe_kamar }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="d-none d-lg-table-cell">
                            <div class="fw-bold small">{{ $kost->kecamatan }}</div>
                            <div class="small opacity-50 text-uppercase" style="font-size: 0.65rem;">{{ $kost->kota }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-primary">{{ $kost->harga_format }}</div>
                            <div class="small opacity-50" style="font-size: 0.7rem;">per bulan</div>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('pemilik.toggle', $kost) }}">
                                @csrf
                                <button type="submit" class="status-toggle {{ $kost->is_available ? 'status-available' : 'status-full' }}">
                                    <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>
                                    {{ $kost->is_available ? 'Tersedia' : 'Penuh' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-end">
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('kost.show', $kost) }}" class="action-circle" title="Lihat"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('kost.edit', $kost) }}" class="action-circle text-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                <form method="POST" action="{{ route('kost.destroy', $kost) }}" onsubmit="return confirm('Hapus kost ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-circle text-danger"><i class="bi bi-trash3"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
        
        @if($kostList->hasPages())
        <div class="p-4 bg-light border-top">
            {{ $kostList->links() }}
        </div>
        @endif
    </div>
</div>
@endsection