@extends('layouts.app')
@section('title', 'Edit Profil – Bakost')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="mb-4">
                <a href="{{ route('profile.show') }}" class="text-decoration-none text-muted small">
                    <i class="bi bi-arrow-left"></i> Kembali ke profil
                </a>
                <h2 class="font-serif mt-2">Edit Profil</h2>
            </div>

            {{-- Edit Info --}}
            <div class="card-bakost p-4 mb-4">
                <h5 class="fw-bold mb-4 border-bottom pb-2">Informasi Akun</h5>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    {{-- Foto Profil --}}
                    <div class="d-flex align-items-center gap-4 mb-4" x-data="{ preview: null }">
                        <img :src="preview ?? '{{ $user->foto_profil_url }}'"
                             class="rounded-3 object-fit-cover border" 
                             style="width: 80px; height: 80px;">
                        <div>
                            <button type="button" onclick="document.getElementById('foto_input').click()"
                                    class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                Ganti Foto
                            </button>
                            <p class="text-muted small mb-0 mt-1">JPG, PNG. Maks 2MB</p>
                            <input type="file" id="foto_input" name="foto_profil" accept="image/*" class="d-none"
                                   @change="const f=$event.target.files[0]; if(f){const r=new FileReader();r.onload=e=>preview=e.target.result;r.readAsDataURL(f)}">
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-bakost">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control-bakost" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-bakost">Email</label>
                            <input type="email" value="{{ $user->email }}" class="form-control-bakost bg-light" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-bakost">No. HP / WhatsApp</label>
                            <input type="text" name="telepon" value="{{ old('telepon', $user->telepon) }}" class="form-control-bakost" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-bakost">Kota</label>
                            <input type="text" name="kota" value="{{ old('kota', $user->kota) }}" class="form-control-bakost" placeholder="Manado">
                        </div>
                        <div class="col-12">
                            <label class="form-label-bakost">Bio</label>
                            <textarea name="bio" rows="3" class="form-control-bakost" style="resize:none;">{{ old('bio', $user->bio) }}</textarea>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn-primary-bakost">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Ganti Password --}}
            <div class="card-bakost p-4">
                <h5 class="fw-bold mb-4 border-bottom pb-2">Ganti Password</h5>
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label-bakost">Password Lama</label>
                        <input type="password" name="current_password" class="form-control-bakost @error('current_password') is-invalid @enderror" required>
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label-bakost">Password Baru</label>
                            <input type="password" name="password" class="form-control-bakost @error('password') is-invalid @enderror" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-bakost">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control-bakost" required>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-outline-secondary rounded-pill px-4">
                            Ganti Password
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection