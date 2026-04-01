@props(['kost', 'compact' => false])

<div class="card-bakost h-100" style="cursor:pointer;" onclick="window.location='{{ route('kost.show', $kost) }}'">

    {{-- Image --}}
    <div style="position:relative;height:{{ $compact ? '176px' : '200px' }};overflow:hidden;background:#f0f4ff;">
        <img src="{{ $kost->foto_utama_url }}"
             alt="{{ $kost->nama }}"
             style="width:100%;height:100%;object-fit:cover;transition:transform .6s ease;"
             onmouseover="this.style.transform='scale(1.07)'"
             onmouseout="this.style.transform='scale(1)'"
             onerror="this.src='https://placehold.co/400x250/003580/white?text=Bakost'">

        {{-- Overlay on hover --}}
        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,0.35),transparent);opacity:0;transition:opacity .3s;"
             onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0"></div>

        {{-- Badges --}}
        <div style="position:absolute;top:12px;left:12px;display:flex;gap:6px;">
            <span class="badge rounded-pill badge-{{ $kost->jenis }}" style="font-size:.7rem;padding:5px 10px;">
                kost {{ ucfirst($kost->jenis) }}
            </span>
        </div>
        @if($kost->tipe_kamar !== 'kost')
        <span class="badge rounded-pill"
              style="position:absolute;top:12px;right:12px;background:rgba(0,0,0,.55);color:#fff;font-size:.7rem;padding:5px 10px;backdrop-filter:blur(4px);">
            {{ ucfirst($kost->tipe_kamar) }}
        </span>
        @endif

        {{-- Favorite --}}
        @auth
        <form method="POST" action="{{ route('favorites.toggle', $kost) }}"
              style="position:absolute;bottom:10px;right:10px;opacity:0;transition:opacity .25s;"
              id="favForm-{{ $kost->id }}"
              onmouseover="document.getElementById('favForm-{{ $kost->id }}').style.opacity=1">
            @csrf
            <button type="submit" onclick="event.stopPropagation()"
                    style="width:32px;height:32px;border-radius:50%;border:none;background:rgba(255,255,255,.9);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,.2);transition:transform .2s;"
                    onmouseover="this.style.transform='scale(1.15)'" onmouseout="this.style.transform='scale(1)'">
                <i class="bi bi-heart{{ auth()->user()->hasFavorited($kost->id) ? '-fill text-danger' : '' }}" style="font-size:.875rem;"></i>
            </button>
        </form>
        @endauth
    </div>

    {{-- Content --}}
    <div style="padding:1.1rem;flex:1;display:flex;flex-direction:column;gap:8px;"
         onmouseover="document.getElementById('favForm-{{ $kost->id }}').style.opacity='1'"
         onmouseout="document.getElementById('favForm-{{ $kost->id }}').style.opacity='0'">

        <h6 style="font-weight:700;font-size:.9rem;line-height:1.4;margin:0;color:var(--text-main);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
            {{ $kost->nama }}
        </h6>

        <div style="display:flex;align-items:center;gap:5px;color:var(--text-muted);font-size:.78rem;">
            <i class="bi bi-geo-alt-fill" style="color:var(--primary-light);font-size:.8rem;"></i>
            <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $kost->kecamatan }}, {{ $kost->kota }}</span>
        </div>

        @if(!$compact && $kost->fasilitas_kamar)
        <div style="display:flex;flex-wrap:wrap;gap:5px;margin-top:2px;">
            @foreach(array_slice($kost->fasilitas_kamar ?? [], 0, 3) as $fas)
            <span style="background:#f0f4ff;color:var(--primary);border-radius:6px;padding:3px 9px;font-size:.72rem;font-weight:600;border:1px solid #dbe8ff;">
                {{ $fas }}
            </span>
            @endforeach
            @if(count($kost->fasilitas_kamar ?? []) > 3)
            <span style="background:#f5f5f5;color:var(--text-muted);border-radius:6px;padding:3px 9px;font-size:.72rem;font-weight:600;">
                +{{ count($kost->fasilitas_kamar) - 3 }}
            </span>
            @endif
        </div>
        @endif

        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:auto;padding-top:10px;border-top:1px solid #f0f4f8;">
            <div>
                <span class="price-main">{{ $kost->harga_format }}</span>
                <span class="price-period">/bulan</span>
            </div>
            @if($kost->rating > 0)
            <div style="display:flex;align-items:center;gap:4px;">
                <i class="bi bi-star-fill stars" style="font-size:.75rem;"></i>
                <span style="font-size:.8rem;font-weight:700;color:var(--text-main);">{{ number_format($kost->rating, 1) }}</span>
                <span style="font-size:.75rem;color:var(--text-muted);">({{ $kost->total_review }})</span>
            </div>
            @endif
        </div>
    </div>
</div>
