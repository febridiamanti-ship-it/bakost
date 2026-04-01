@extends('layouts.app')
@section('title', 'Daftar – Bakost')

@push('styles')
<style>
    .register-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fcfcfd;
        position: relative;
        overflow: hidden;
        padding: 60px 20px;
    }

    /* Background Decoration */
    .bg-blob {
        position: absolute;
        width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.08) 0%, transparent 70%);
        filter: blur(80px);
        z-index: 0;
    }

    .register-card {
        background: #ffffff;
        border: 1px solid #f1f5f9;
        border-radius: 32px;
        padding: 40px;
        width: 100%;
        max-width: 500px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.04);
        position: relative;
        z-index: 10;
    }

    .register-header h1 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        color: var(--primary-dark);
        font-size: 2rem;
    }

    /* Role Selector Styling */
    .role-option {
        border: 2px solid #f1f5f9;
        border-radius: 20px;
        padding: 20px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #fff;
        text-align: center;
        flex: 1;
    }

    .role-option.active {
        border-color: var(--accent-blue);
        background: var(--soft-blue);
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(56, 189, 248, 0.1);
    }

    .role-icon { font-size: 1.8rem; margin-bottom: 8px; display: block; }
    .role-label { font-weight: 700; font-size: 0.9rem; color: var(--primary-dark); display: block; }
    .role-desc { font-size: 0.75rem; color: var(--text-muted); }

    /* Form Styling */
    .form-label-custom {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
        display: block;
    }

    .form-control-premium {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px 16px;
        font-size: 0.9rem;
        transition: all 0.3s;
        width: 100%;
        outline: none;
    }

    .form-control-premium:focus {
        background: #fff;
        border-color: var(--accent-blue);
        box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1);
    }

    .btn-register-premium {
        background: var(--primary-dark);
        color: #fff;
        border: none;
        width: 100%;
        padding: 14px;
        border-radius: 14px;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s;
        margin-top: 10px;
    }

    .btn-register-premium:hover {
        background: var(--accent-blue);
        color: var(--primary-dark);
        transform: translateY(-2px);
    }

    .back-home {
        text-decoration: none;
        color: var(--text-muted);
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 25px;
        transition: 0.3s;
    }
    .back-home:hover { color: var(--accent-blue); }
</style>
@endpush

@section('content')
<div class="register-container">
    <div class="bg-blob" style="top: -100px; right: -100px;"></div>
    
    <div class="register-card" x-data="{ role: '{{ old('role', 'pencari') }}' }">
        <a href="{{ route('home') }}" class="back-home">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <div class="register-header mb-4">
            <h1>Mulai <em>Sekarang</em>.</h1>
            <p class="text-muted small">Bergabunglah dengan komunitas Bakost Pandu.</p>
        </div>

        @if($errors->any())
        <div class="alert alert-danger border-0 rounded-4 small mb-4" style="background: #fff1f2; color: #be123c;">
            <i class="bi bi-exclamation-circle me-2"></i> {{ $errors->first() }}
        </div>
        @endif

        {{-- Role Selector --}}
        <div class="mb-4">
            <label class="form-label-custom">SAYA INGIN...</label>
            <div class="d-flex gap-3">
                <div class="role-option" :class="role === 'pencari' ? 'active' : ''" @click="role = 'pencari'">
                    <span class="role-icon">🔍</span>
                    <span class="role-label">Cari kost</span>
                    <span class="role-desc">Mahasiswa / Umum</span>
                </div>
                <div class="role-option" :class="role === 'pemilik' ? 'active' : ''" @click="role = 'pemilik'">
                    <span class="role-icon">🏠</span>
                    <span class="role-label">Pasang kost</span>
                    <span class="role-desc">Pemilik Properti</span>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('register') }}" class="row g-3">
            @csrf
            <input type="hidden" name="role" :value="role">

            <div class="col-12">
                <label class="form-label-custom">NAMA LENGKAP</label>
                <input type="text" name="name" value="{{ old('name') }}" required 
                       placeholder="Contoh: Febrisio Aldo" class="form-control-premium">
            </div>

            <div class="col-md-6">
                <label class="form-label-custom">EMAIL</label>
                <input type="email" name="email" value="{{ old('email') }}" required 
                       placeholder="email@anda.com" class="form-control-premium">
            </div>

            <div class="col-md-6">
                <label class="form-label-custom">NOMOR WHATSAPP</label>
                <input type="text" name="telepon" value="{{ old('telepon') }}" 
                       placeholder="0812..." class="form-control-premium">
            </div>

            <div class="col-md-6">
                <label class="form-label-custom">PASSWORD</label>
                <input type="password" name="password" required 
                       placeholder="••••••••" class="form-control-premium">
            </div>

            <div class="col-md-6">
                <label class="form-label-custom">KONFIRMASI</label>
                <input type="password" name="password_confirmation" required 
                       placeholder="••••••••" class="form-control-premium">
            </div>

            <div class="col-12 mt-4">
                <button type="submit" class="btn-register-premium shadow-sm">
                    Buat Akun Bakost
                </button>
            </div>
        </form>

        <p class="text-center small text-muted mt-4 mb-0">
            Sudah memiliki akun? 
            <a href="{{ route('login') }}" class="text-dark fw-bold text-decoration-none border-bottom border-dark border-2">Masuk Disini</a>
        </p>
    </div>
</div>
@endsection