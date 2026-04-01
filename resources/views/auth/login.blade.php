@extends('layouts.app')
@section('title', 'Masuk – Bakost')

@push('styles')
<style>
    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fcfcfd;
        position: relative;
        overflow: hidden;
        padding: 40px 20px;
    }

    /* Background Decoration */
    .bg-blob {
        position: absolute;
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.08) 0%, transparent 70%);
        filter: blur(60px);
        z-index: 0;
    }

    .login-card {
        background: #ffffff;
        border: 1px solid #f1f5f9;
        border-radius: 32px;
        padding: 48px;
        width: 100%;
        max-width: 450px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.04);
        position: relative;
        z-index: 10;
    }

    .login-header h1 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        color: var(--primary-dark);
        font-size: 2rem;
        margin-bottom: 8px;
    }

    .form-label-custom {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 8px;
        display: block;
    }

    .form-control-premium {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.3s;
        width: 100%;
        outline: none;
    }

    .form-control-premium:focus {
        background: #fff;
        border-color: var(--accent-blue);
        box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1);
    }

    .btn-login-premium {
        background: var(--primary-dark);
        color: #fff;
        border: none;
        width: 100%;
        padding: 14px;
        border-radius: 16px;
        font-weight: 700;
        font-size: 1rem;
        margin-top: 20px;
        transition: all 0.3s;
    }

    .btn-login-premium:hover {
        background: var(--accent-blue);
        color: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(56, 189, 248, 0.2);
    }

    .divider {
        height: 1px;
        background: #f1f5f9;
        margin: 30px 0;
        position: relative;
    }

    .back-home {
        text-decoration: none;
        color: var(--text-muted);
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 30px;
        transition: 0.3s;
    }

    .back-home:hover { color: var(--accent-blue); }

    /* Password Toggle Styling */
    .password-wrapper { position: relative; }
    .toggle-pass {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: none;
        color: #94a3b8;
        cursor: pointer;
    }
</style>
@endpush

@section('content')
<div class="login-container">
    <div class="bg-blob" style="top: -100px; left: -100px;"></div>
    <div class="bg-blob" style="bottom: -100px; right: -100px; background: radial-gradient(circle, rgba(99, 102, 241, 0.05) 0%, transparent 70%);"></div>

    <div class="login-card">
        <a href="{{ route('home') }}" class="back-home">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>

        <div class="login-header mb-5 text-center text-md-start">
            <h1>Selamat Datang <em>Kembali</em>.</h1>
            <p class="text-muted">Masuk untuk mengelola kost atau melihat daftar favoritmu.</p>
        </div>

        @if($errors->any())
        <div class="alert alert-danger border-0 rounded-4 small mb-4" style="background: #fff1f2; color: #be123c;">
            <i class="bi bi-exclamation-circle me-2"></i> {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">
                <label class="form-label-custom">ALAMAT EMAIL</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama@email.com" class="form-control-premium">
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between">
                    <label class="form-label-custom">PASSWORD</label>
                    <a href="#" class="text-decoration-none small text-info">Lupa?</a>
                </div>
                <div class="password-wrapper" x-data="{ show: false }">
                    <input :type="show ? 'text' : 'password'" name="password" required
                           placeholder="••••••••" class="form-control-premium">
                    <button type="button" @click="show = !show" class="toggle-pass">
                        <i class="bi" :class="show ? 'bi-eye-slash' : 'bi-eye'"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4 d-flex align-items-center">
                <input type="checkbox" name="remember" id="remember" class="form-check-input me-2 shadow-none" style="cursor: pointer;">
                <label for="remember" class="small text-muted" style="cursor: pointer;">Ingat saya di perangkat ini</label>
            </div>

            <button type="submit" class="btn-login-premium">
                Masuk Sekarang
            </button>
        </form>

        <div class="divider"></div>

        <p class="text-center small text-muted m-0">
            Belum memiliki akun? 
            <a href="{{ route('register') }}" class="text-dark fw-bold text-decoration-none">Daftar Gratis</a>
        </p>
    </div>
</div>
@endsection