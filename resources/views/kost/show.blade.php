@extends('layouts.app')
{{-- Kita gunakan $kost sesuai variabel dari Controller --}}
@section('title', $kost->name . ' – Bakost')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="detailPage()">

    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-6">
        <a href="{{ route('home') }}" class="hover:text-brand-500 transition">Beranda</a>
        <span>/</span>
        <a href="{{ route('kost.index') }}" class="hover:text-brand-500 transition">Cari kost</a>
        <span>/</span>
        {{-- Nama kolom di DB kita adalah 'city' --}}
        <a href="{{ route('kost.index', ['kota'=>$kost->city]) }}" class="hover:text-brand-500 transition">{{ $kost->city }}</a>
        <span>/</span>
        <span class="text-gray-700 font-medium truncate max-w-xs">{{ $kost->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- LEFT --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Gallery --}}
            <div x-data="{ activePhoto: 0 }">
                <div class="relative rounded-2xl overflow-hidden bg-gray-100 aspect-video">
                    {{-- Kita gunakan kolom 'thumbnail' dari migration kamu --}}
                    @php $allPhotos = $kost->thumbnail ? [$kost->thumbnail] : []; @endphp
                    
                    @if(count($allPhotos) > 0)
                    <img :src="photos[activePhoto]" alt="{{ $kost->name }}"
                         class="w-full h-full object-cover"
                         onerror="this.src='https://placehold.co/800x450/2563eb/white?text=Bakost'">
                    @else
                    <img src="https://placehold.co/800x450/2563eb/white?text=Bakost" alt="{{ $kost->name }}" class="w-full h-full object-cover">
                    @endif

                    <span class="absolute top-4 left-4 text-sm font-semibold px-3 py-1 rounded-full
                        {{ $kost->gender_type==='putra' ? 'bg-blue-600 text-white' : ($kost->gender_type==='putri' ? 'bg-pink-500 text-white' : 'bg-indigo-600 text-white') }}">
                        kost {{ ucfirst($kost->gender_type) }}
                    </span>
                </div>
            </div>

            {{-- Info --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div>
                        <h1 class="font-display text-2xl font-bold text-gray-900 mb-1">{{ $kost->name }}</h1>
                        <div class="flex items-center gap-2 text-gray-500 text-sm">
                            <svg class="w-4 h-4 text-brand-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $kost->address }}, {{ $kost->city }}
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-6 mt-5 pt-5 border-t border-gray-50">
                    <div class="text-center"><div class="text-xs text-gray-400 mb-0.5">Tipe</div><div class="font-semibold text-gray-800 capitalize">kost</div></div>
                    <div class="text-center"><div class="text-xs text-gray-400 mb-0.5">Status</div><div class="font-semibold text-green-600">Tersedia</div></div>
                </div>
            </div>

            @if($kost->description)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-semibold text-gray-900 mb-3">Tentang kost Ini</h2>
                <p class="text-gray-600 text-sm leading-relaxed">{{ $kost->description }}</p>
            </div>
            @endif

            {{-- Fasilitas (Mengambil dari Relasi Room) --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-semibold text-gray-900 mb-5">Fasilitas Kamar</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    @foreach($kost->rooms as $room)
                        {{-- Ini contoh sederhana menampilkan ukuran kamar --}}
                        <div class="flex items-center gap-2 text-sm text-gray-700 bg-blue-50 border border-blue-100 rounded-xl px-3 py-2">
                            <span>🛏️</span><span>{{ $room->name }} ({{ $room->room_size }})</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- RIGHT: Booking --}}
        <div class="lg:col-span-1">
            <div class="sticky top-24 space-y-4">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <div class="mb-5">
                        {{-- Ambil harga dari kamar pertama --}}
                        <span class="text-3xl font-display font-bold text-brand-600">Rp {{ number_format($kost->rooms->first()->price_per_month ?? 0, 0, ',', '.') }}</span>
                        <span class="text-gray-400 text-sm">/bulan</span>
                    </div>

                    <a href="https://wa.me/{{ preg_replace('/\D/','',$kost->kontak_pemilik) }}?text={{ urlencode('Halo, saya tertarik dengan '.$kost->name.' di Bakost.') }}"
                       target="_blank"
                       class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-3 rounded-xl flex items-center justify-center gap-2 transition text-sm">
                        Chat via WhatsApp
                    </a>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 bg-brand-500 rounded-full flex items-center justify-center text-white font-bold text-lg">
                            {{ strtoupper(substr($kost->nama_pemilik, 0, 1)) }}
                        </div>
                        <div><div class="font-semibold text-gray-900 text-sm">{{ $kost->nama_pemilik }}</div><div class="text-xs text-gray-400">Pemilik kost</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function detailPage() {
    return {
        // Thumbnail array
        photos: @json($kost->thumbnail ? [asset('storage/'.$kost->thumbnail)] : []),
    }
}
</script>
@endpush