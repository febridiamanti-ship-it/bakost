@extends('layouts.dashboard')
@section('title', 'Kelola User – Bakost')
@section('page_title', 'Pengguna')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;">
    <div>
        <h1 style="font-family:'Space Grotesk',sans-serif;font-size:1.5rem;font-weight:700;color:var(--text-primary);">Kelola Pengguna</h1>
        <p style="color:var(--text-muted);font-size:.875rem;margin-top:.2rem;">Total {{ $users->total() }} pengguna terdaftar</p>
    </div>
</div>

<!-- Filter -->
<div class="card-dark" style="margin-bottom:1.5rem;">
    <div style="padding:1rem 1.25rem;">
        <form method="GET" action="{{ route('admin.users') }}" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:center;">
            <div style="position:relative;flex:1;min-width:200px;">
                <i class="bi bi-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem;"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..."
                       class="input-dark" style="padding-left:2.25rem;">
            </div>
            <select name="role" onchange="this.form.submit()" class="select-dark" style="width:160px;">
                <option value="">Semua Role</option>
                <option value="pencari"  {{ request('role')==='pencari'  ? 'selected':'' }}>Pencari</option>
                <option value="pemilik"  {{ request('role')==='pemilik'  ? 'selected':'' }}>Pemilik</option>
                <option value="admin"    {{ request('role')==='admin'    ? 'selected':'' }}>Admin</option>
            </select>
            <button type="submit" class="btn-cyan" style="padding:.65rem 1.25rem;">Cari</button>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card-dark">
    <div style="overflow-x:auto;">
        <table class="table-dash">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Kontak</th>
                    <th>Role</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="position:relative;">
                                <img src="{{ $u->foto_profil_url }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:1.5px solid var(--border);">
                                <div style="position:absolute;bottom:0;right:0;width:9px;height:9px;border-radius:50%;border:1.5px solid var(--bg-card);background:{{ $u->isAdmin() ? 'var(--red)' : ($u->isPemilik() ? 'var(--cyan)' : 'var(--text-muted)') }};"></div>
                            </div>
                            <div>
                                <div style="font-weight:600;color:var(--text-primary);font-size:.875rem;">{{ $u->name }}</div>
                                <div style="font-size:.75rem;color:var(--text-muted);">{{ $u->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="color:var(--text-muted);">{{ $u->telepon ?? '–' }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.role', $u) }}">
                            @csrf @method('PUT')
                            <select name="role" onchange="this.form.submit()" class="select-dark" style="width:auto;padding:.35rem .75rem;font-size:.78rem;">
                                <option value="pencari" {{ $u->isPencari() ? 'selected':'' }}>Pencari</option>
                                <option value="pemilik" {{ $u->isPemilik() ? 'selected':'' }}>Pemilik</option>
                                <option value="admin"   {{ $u->isAdmin()   ? 'selected':'' }}>Admin</option>
                            </select>
                        </form>
                    </td>
                    <td style="color:var(--text-muted);font-size:.8rem;">{{ $u->created_at->format('d M Y') }}</td>
                    <td>
                        @if($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.delete', $u) }}" onsubmit="return confirm('Hapus pengguna {{ $u->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-icon btn-icon-red" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                        @else
                        <span style="font-size:.72rem;color:var(--text-muted);">Akun Anda</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div style="padding:1rem 1.25rem;border-top:1px solid var(--border);">
        {{ $users->links('vendor.pagination.tailwind') }}
    </div>
    @endif
</div>
@endsection
