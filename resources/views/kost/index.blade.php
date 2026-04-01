@extends('layouts.app')

@section('title', 'Cari kost – Bakost')

@push('styles')
<style>
    #map { height: 100%; min-height: 600px; }
    .map-panel { height: calc(100vh - 130px); position: sticky; top: 80px; }
</style>
@endpush

@section('content')

<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
        <form method="GET" action="{{ route('kost.index') }}" id="filterForm">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Cari kost di Pandu, Bunaken, Manado, UNSRAT..."
                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent">
                </div>
                <button type="submit" class="bakost-gradient text-white font-medium px-6 py-2.5 rounded-xl text-sm transition hover:shadow-md">
                    Cari
                </button>
            </div>
        </form>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6" x-data="listingPage()">
    <div class="flex gap-6">

        {{-- SIDEBAR --}}
        <aside class="hidden lg:block w-64 shrink-0">
            <form method="GET" action="{{ route('kost.index') }}" id="sideFilter" class="space-y-5">

                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                    <h3 class="font-semibold text-gray-900 text-sm mb-4">Jenis kost</h3>
                    @foreach(['putra'=>'kost Putra','putri'=>'kost Putri','campur'=>'kost Campur'] as $val=>$label)
                    <label class="flex items-center gap-2.5 py-1.5 cursor-pointer group">
                        <input type="radio" name="jenis" value="{{ $val }}"
                               {{ request('jenis')===$val ? 'checked' : '' }}
                               class="text-brand-500 focus:ring-brand-500 w-4 h-4"
                               onchange="document.getElementById('sideFilter').submit()">
                        <span class="text-sm text-gray-700 group-hover:text-brand-600 transition">{{ $label }}</span>
                    </label>
                    @endforeach
                    @if(request('jenis'))
                    <a href="{{ route('kost.index', array_except(request()->all(),['jenis'])) }}"
                       class="text-xs text-brand-500 mt-1 inline-block hover:underline">Hapus filter</a>
                    @endif
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                    <h3 class="font-semibold text-gray-900 text-sm mb-4">Tipe Hunian</h3>
                    @foreach(['kost'=>'kost','kontrakan'=>'Kontrakan','apartemen'=>'Apartemen'] as $val=>$label)
                    <label class="flex items-center gap-2.5 py-1.5 cursor-pointer group">
                        <input type="radio" name="tipe" value="{{ $val }}"
                               {{ request('tipe')===$val ? 'checked' : '' }}
                               class="text-brand-500 focus:ring-brand-500 w-4 h-4"
                               onchange="document.getElementById('sideFilter').submit()">
                        <span class="text-sm text-gray-700 group-hover:text-brand-600 transition">{{ $label }}</span>
                    </label>
                    @endforeach
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                    <h3 class="font-semibold text-gray-900 text-sm mb-3">Harga Maks / Bulan</h3>
                    <input type="range" name="harga_max" min="500000" max="10000000" step="250000"
                           value="{{ request('harga_max', 10000000) }}"
                           x-model="hargaMax"
                           @change="document.getElementById('sideFilter').submit()"
                           class="w-full accent-brand-500">
                    <div class="text-sm font-semibold text-brand-600 mt-2">
                        Rp <span x-text="formatRupiah(hargaMax)"></span>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm">
                    <h3 class="font-semibold text-gray-900 text-sm mb-3">Fasilitas</h3>
                    @foreach(['AC','Kasur','Lemari','WiFi','Kamar Mandi Dalam','TV','Kulkas'] as $fas)
                    <label class="flex items-center gap-2.5 py-1.5 cursor-pointer group">
                        <input type="checkbox" name="fasilitas[]" value="{{ $fas }}"
                               {{ in_array($fas, request('fasilitas',[])) ? 'checked' : '' }}
                               class="text-brand-500 focus:ring-brand-500 w-4 h-4 rounded"
                               onchange="document.getElementById('sideFilter').submit()">
                        <span class="text-sm text-gray-700 group-hover:text-brand-600 transition">{{ $fas }}</span>
                    </label>
                    @endforeach
                </div>

                <input type="hidden" name="q"    value="{{ request('q') }}">
                <input type="hidden" name="sort" value="{{ request('sort','rating') }}">
            </form>
        </aside>

        {{-- CONTENT --}}
        <div class="flex-1 min-w-0">

            <div class="flex items-center justify-between mb-5 flex-wrap gap-3">
                <div>
                    <h1 class="font-display text-xl font-bold text-gray-900">
                        {{ $kostList->total() }} kost Ditemukan
                        @if(request('q')) untuk "<span class="text-brand-600">{{ request('q') }}</span>" @endif
                    </h1>
                    <p class="text-gray-400 text-sm">Halaman {{ $kostList->currentPage() }} dari {{ $kostList->lastPage() }}</p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="flex bg-gray-100 rounded-xl p-1 gap-1">
                        @foreach(['grid'=>'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z', 'list'=>'M4 6h16M4 12h16M4 18h16', 'map'=>'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7'] as $mode=>$path)
                        <button @click="viewMode = '{{ $mode }}'"
                                :class="viewMode === '{{ $mode }}' ? 'bg-white shadow text-brand-500' : 'text-gray-400 hover:text-gray-600'"
                                class="p-2 rounded-lg transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $path }}"/></svg>
                        </button>
                        @endforeach
                    </div>

                    <select onchange="window.location.href=this.value"
                            class="text-sm border border-gray-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-500 bg-white text-gray-700">
                        @foreach(['rating'=>'Rating Tertinggi','harga_asc'=>'Harga Terendah','harga_desc'=>'Harga Tertinggi','terbaru'=>'Terbaru'] as $val=>$label)
                        <option value="{{ route('kost.index', array_merge(request()->all(),['sort'=>$val])) }}"
                                {{ request('sort','rating')===$val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- MAP --}}
            <div x-show="viewMode === 'map'" x-cloak class="map-panel rounded-2xl overflow-hidden shadow-sm border border-gray-100">
                <div id="map" x-init="initMap()"></div>
            </div>

            {{-- GRID --}}
            <div x-show="viewMode === 'grid'" x-cloak>
                @if($kostList->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center">
                    <div class="text-5xl mb-4">😔</div>
                    <h3 class="font-semibold text-gray-900 mb-2">kost tidak ditemukan</h3>
                    <p class="text-gray-400 text-sm">Coba ubah filter atau kata kunci pencarian</p>
                    <a href="{{ route('kost.index') }}" class="mt-4 inline-block text-brand-500 font-medium text-sm hover:underline">Reset pencarian</a>
                </div>
                @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach($kostList as $kost)<x-kost-card :kost="$kost"/>@endforeach
                </div>
                @endif
            </div>

            {{-- LIST --}}
            <div x-show="viewMode === 'list'" x-cloak class="space-y-4">
                @foreach($kostList as $kost)
                <a href="{{ route('kost.show', $kost) }}"
                   class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:border-blue-100 transition flex overflow-hidden">
                    <div class="w-48 shrink-0 relative overflow-hidden bg-gray-100">
                        <img src="{{ $kost->foto_utama_url }}" alt="{{ $kost->nama }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                             onerror="this.src='https://placehold.co/200x150/2563eb/white?text=Bakost'">
                        <span class="absolute top-2 left-2 text-xs font-semibold px-2 py-0.5 rounded-full
                            {{ $kost->jenis==='putra' ? 'bg-blue-600 text-white' : ($kost->jenis==='putri' ? 'bg-pink-500 text-white' : 'bg-indigo-600 text-white') }}">
                            {{ ucfirst($kost->jenis) }}
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-semibold text-gray-900 group-hover:text-brand-600 transition">{{ $kost->nama }}</h3>
                            <p class="text-gray-400 text-sm mt-1">{{ $kost->alamat }}, {{ $kost->kota }}</p>
                            <div class="flex flex-wrap gap-1 mt-3">
                                @foreach(array_slice($kost->fasilitas_kamar??[],0,5) as $fas)
                                <span class="text-xs bg-blue-50 text-brand-600 px-2 py-0.5 rounded-full border border-blue-100">{{ $fas }}</span>
                                @endforeach
                            </div>
                        </div>
                        <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-50">
                            <div>
                                <span class="text-brand-600 font-bold text-lg">{{ $kost->harga_format }}</span>
                                <span class="text-gray-400 text-xs">/bulan</span>
                            </div>
                            @if($kost->rating>0)
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span class="text-sm font-semibold text-gray-800">{{ number_format($kost->rating,1) }}</span>
                                <span class="text-xs text-gray-400">({{ $kost->total_review }})</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            @if($kostList->hasPages())
            <div class="mt-8">{{ $kostList->links('vendor.pagination.tailwind') }}</div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const kostData = @json($kostForMap);

function listingPage() {
    return {
        viewMode: 'grid',
        hargaMax: {{ request('harga_max', 10000000) }},
        mapInstance: null,

        formatRupiah(val) { return parseInt(val).toLocaleString('id-ID'); },

        initMap() {
            if (this.mapInstance) return;

            // Default center: Manado
            let center = [1.4748, 124.8423];
            let zoom   = 13;

            const withCoords = kostData.filter(k => k.lat && k.lng);
            if (withCoords.length > 0) { center = [withCoords[0].lat, withCoords[0].lng]; }

            this.mapInstance = L.map('map').setView(center, zoom);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(this.mapInstance);

            const icon = L.divIcon({
                html: `<div style="background:#2563eb;color:white;border-radius:50% 50% 50% 0;transform:rotate(-45deg);width:32px;height:32px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(37,99,235,0.5);border:2px solid white;">
                           <svg style="transform:rotate(45deg);width:14px;height:14px" fill="currentColor" viewBox="0 0 20 20">
                               <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                           </svg>
                       </div>`,
                className: '', iconSize: [32,32], iconAnchor: [16,32],
            });

            withCoords.forEach(kost => {
                L.marker([kost.lat, kost.lng], { icon }).addTo(this.mapInstance)
                    .bindPopup(`<div style="min-width:200px;font-family:sans-serif">
                        <img src="${kost.foto}" style="width:100%;height:100px;object-fit:cover;border-radius:8px;margin-bottom:8px"
                             onerror="this.src='https://placehold.co/200x100/2563eb/white?text=Bakost'">
                        <strong style="font-size:13px">${kost.nama}</strong><br>
                        <span style="color:#2563eb;font-weight:700;font-size:14px">${kost.harga}</span>
                        <span style="color:#999;font-size:11px">/bln</span><br>
                        <a href="${kost.url}" style="display:inline-block;margin-top:8px;background:#2563eb;color:white;padding:4px 12px;border-radius:6px;text-decoration:none;font-size:12px;font-weight:600">
                            Lihat Detail →
                        </a></div>`);
            });

            if (withCoords.length > 1) {
                const bounds = L.latLngBounds(withCoords.map(k => [k.lat, k.lng]));
                this.mapInstance.fitBounds(bounds, { padding: [40, 40] });
            }
        }
    }
}
</script>
@endpush
