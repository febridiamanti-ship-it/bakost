@extends('layouts.dashboard')
@section('title', 'Kelola kost – Bakost')
@section('page_title', 'Data kost')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;">
    <div>
        <h1 style="font-family:'Space Grotesk',sans-serif;font-size:1.5rem;font-weight:700;color:var(--text-primary);">Kelola kost</h1>
        <p style="color:var(--text-muted);font-size:.875rem;margin-top:.2rem;">Total {{ $kostList->total() }} kost terdaftar</p>
    </div>
    <a href="{{ route('kost.create') }}" class="btn-cyan"><i class="bi bi-plus-circle-fill"></i> Tambah kost</a>
</div>

<!-- Filter -->
<div class="card-dark" style="margin-bottom:1.5rem;">
    <div style="padding:1rem 1.25rem;">
        <form method="GET" action="{{ route('admin.kost') }}" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:center;">
            <div style="position:relative;flex:1;min-width:200px;">
                <i class="bi bi-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.85rem;"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama kost..."
                       class="input-dark" style="padding-left:2.25rem;">
            </div>
            <button type="submit" class="btn-cyan" style="padding:.65rem 1.25rem;">Cari</button>
        </form>
    </div>
</div>

<div class="card-dark">
    <div style="overflow-x:auto;">
        <table class="table-dash">
            <thead>
                <tr>
                    <th>kost</th>
                    <th>Pemilik</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kostList as $kost)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <img src="{{ $kost->foto_utama_url }}" style="width:48px;height:40px;border-radius:10px;object-fit:cover;border:1px solid var(--border);flex-shrink:0;" onerror="this.src='https://placehold.co/48x40/1a2332/00d4ff?text=BK'">
                            <div>
                                <div style="font-weight:600;font-size:.875rem;color:var(--text-primary);">{{ Str::limit($kost->nama, 28) }}</div>
                                <div style="font-size:.75rem;color:var(--text-muted);">{{ $kost->kecamatan }}, {{ $kost->kota }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="color:var(--text-muted);font-size:.875rem;">{{ $kost->user?->name ?? '–' }}</td>
                    <td>
                        <span style="font-weight:700;color:var(--cyan);">{{ $kost->harga_format }}</span>
                        <span style="color:var(--text-muted);font-size:.75rem;">/bln</span>
                    </td>
                    <td>
                        <span class="badge-{{ $kost->is_available ? 'green' : 'red' }}">
                            {{ $kost->is_available ? '● Tersedia' : '● Penuh' }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('kost.show', $kost) }}"  class="btn-icon btn-icon-cyan"   title="Lihat"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('kost.edit', $kost) }}"  class="btn-icon btn-icon-yellow" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.kost.delete', $kost) }}" onsubmit="return confirm('Hapus kost ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon btn-icon-red" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($kostList->hasPages())
    <div style="padding:1rem 1.25rem;border-top:1px solid var(--border);">
        {{ $kostList->links('vendor.pagination.tailwind') }}
    </div>
    @endif
</div>
@endsection
