@extends('layouts.app')
@section('title', 'Pasang kost – Bakost')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="createkostForm()">

    <div class="mb-8 text-center">
        <div class="inline-flex items-center gap-2 bg-blue-100 text-brand-700 text-sm font-semibold px-4 py-1.5 rounded-full mb-4">🏠 Pasang kost Gratis</div>
        <h1 class="font-display text-3xl font-bold text-gray-900">Tambah kost Baru</h1>
        <p class="text-gray-500 mt-2">Isi detail kost Anda. Semakin lengkap, semakin banyak yang tertarik!</p>
    </div>

    {{-- Progress --}}
    <div class="flex items-center justify-between mb-10 relative">
        <div class="absolute left-0 right-0 top-5 h-0.5 bg-gray-200 z-0">
            <div class="h-full bg-brand-500 transition-all duration-500" :style="'width:'+((currentStep-1)/3*100)+'%'"></div>
        </div>
        @foreach([1=>'Info Dasar',2=>'Lokasi',3=>'Fasilitas',4=>'Foto & Kontak'] as $num=>$label)
        <div class="relative z-10 flex flex-col items-center">
            <div :class="{{ $num }}<=currentStep?'bakost-gradient text-white':'bg-gray-200 text-gray-400'"
                 class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-300">
                <template x-if="{{ $num }}<currentStep"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg></template>
                <template x-if="{{ $num }}>=currentStep"><span>{{ $num }}</span></template>
            </div>
            <span :class="{{ $num }}<=currentStep?'text-brand-600 font-medium':'text-gray-400'" class="hidden sm:block text-xs mt-1.5 text-center">{{ $label }}</span>
        </div>
        @endforeach
    </div>

    <form method="POST" action="{{ route('kost.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            {{-- STEP 1 --}}
            <div x-show="currentStep===1" x-transition class="p-7 space-y-6">
                <h2 class="font-semibold text-gray-900 text-lg pb-4 border-b border-gray-100">Informasi Dasar</h2>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama kost <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="contoh: kost Pandu Indah"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    @error('nama')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi <span class="text-red-500">*</span></label>
                    <textarea name="deskripsi" rows="4" required placeholder="Ceritakan keunggulan kost Anda. Dekat apa? Suasananya bagaimana?"
                              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 resize-none">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Jenis kost <span class="text-red-500">*</span></label>
                        <select name="jenis" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 bg-white">
                            <option value="">Pilih...</option>
                            <option value="putra" {{ old('jenis')==='putra'?'selected':'' }}>kost Putra</option>
                            <option value="putri" {{ old('jenis')==='putri'?'selected':'' }}>kost Putri</option>
                            <option value="campur" {{ old('jenis')==='campur'?'selected':'' }}>kost Campur</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tipe Hunian <span class="text-red-500">*</span></label>
                        <select name="tipe_kamar" required class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 bg-white">
                            <option value="">Pilih...</option>
                            <option value="kost" {{ old('tipe_kamar')==='kost'?'selected':'' }}>kost</option>
                            <option value="kontrakan" {{ old('tipe_kamar')==='kontrakan'?'selected':'' }}>Kontrakan</option>
                            <option value="apartemen" {{ old('tipe_kamar')==='apartemen'?'selected':'' }}>Apartemen</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Luas Kamar (m²)</label>
                        <input type="number" name="luas_kamar" value="{{ old('luas_kamar') }}" min="1" placeholder="12"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Harga / Bulan (Rp) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm">Rp</span>
                            <input type="number" name="harga_per_bulan" value="{{ old('harga_per_bulan') }}" required min="0" placeholder="800.000"
                                   class="w-full border border-gray-200 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Harga / Tahun (Rp) <span class="text-gray-400">(opsional)</span></label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm">Rp</span>
                            <input type="number" name="harga_per_tahun" value="{{ old('harga_per_tahun') }}" min="0" placeholder="8.500.000"
                                   class="w-full border border-gray-200 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Peraturan kost</label>
                    <textarea name="peraturan" rows="3" placeholder="Contoh: Jam malam pukul 22.00. Dilarang merokok di dalam kamar."
                              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 resize-none">{{ old('peraturan') }}</textarea>
                </div>
            </div>

            {{-- STEP 2 --}}
            <div x-show="currentStep===2" x-transition class="p-7 space-y-6">
                <h2 class="font-semibold text-gray-900 text-lg pb-4 border-b border-gray-100">Lokasi kost</h2>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Alamat Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="alamat" value="{{ old('alamat') }}" required placeholder="contoh: Jl. Pandu Raya No. 12, Kel. Pandu"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Kota <span class="text-red-500">*</span></label>
                        <input type="text" name="kota" value="{{ old('kota', 'Manado') }}" required placeholder="Manado"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Provinsi <span class="text-red-500">*</span></label>
                        <input type="text" name="provinsi" value="{{ old('provinsi', 'Sulawesi Utara') }}" required placeholder="Sulawesi Utara"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Kecamatan</label>
                        <input type="text" name="kecamatan" value="{{ old('kecamatan') }}" placeholder="contoh: Bunaken"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Kelurahan</label>
                        <input type="text" name="kelurahan" value="{{ old('kelurahan') }}" placeholder="contoh: Pandu"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Pin Lokasi di Peta <span class="text-gray-400">(klik peta untuk set lokasi)</span></label>
                    <div id="pickMap" class="h-72 rounded-xl overflow-hidden border border-gray-200" x-init="initPickMap()"></div>
                    <input type="hidden" name="latitude"  id="lat_input"  value="{{ old('latitude') }}">
                    <input type="hidden" name="longitude" id="lng_input"  value="{{ old('longitude') }}">
                    <p class="text-xs text-gray-400 mt-2" id="coordDisplay">Klik peta untuk set koordinat</p>
                </div>
            </div>

            {{-- STEP 3 --}}
            <div x-show="currentStep===3" x-transition class="p-7 space-y-6">
                <h2 class="font-semibold text-gray-900 text-lg pb-4 border-b border-gray-100">Fasilitas</h2>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Fasilitas Kamar</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        @foreach(['AC','Kasur','Kasur Spring Bed','Kasur King Size','Lemari','Lemari Built-in','Meja Belajar','WiFi','Kamar Mandi Dalam','TV','TV Smart','Kulkas','Microwave','Dapur Pribadi','Ruang Tamu'] as $fas)
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-gray-200 cursor-pointer hover:border-brand-300 hover:bg-blue-50 transition-all has-[:checked]:border-brand-400 has-[:checked]:bg-blue-50">
                            <input type="checkbox" name="fasilitas_kamar[]" value="{{ $fas }}"
                                   {{ in_array($fas, old('fasilitas_kamar',[])) ? 'checked' : '' }}
                                   class="text-brand-500 focus:ring-brand-500 w-4 h-4 rounded">
                            <span class="text-sm text-gray-700">{{ $fas }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Fasilitas Bersama</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        @foreach(['Dapur','Parkir Motor','Parkir Mobil','Laundry','Laundry Kiloan','CCTV','Security 24 jam','Rooftop','Gym','Kolam Renang','Lift','Cleaning Service','Taman','Ruang Santai','Mushola'] as $fas)
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-gray-200 cursor-pointer hover:border-brand-300 hover:bg-blue-50 transition-all has-[:checked]:border-brand-400 has-[:checked]:bg-blue-50">
                            <input type="checkbox" name="fasilitas_bersama[]" value="{{ $fas }}"
                                   {{ in_array($fas, old('fasilitas_bersama',[])) ? 'checked' : '' }}
                                   class="text-brand-500 focus:ring-brand-500 w-4 h-4 rounded">
                            <span class="text-sm text-gray-700">{{ $fas }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- STEP 4 --}}
            <div x-show="currentStep===4" x-transition class="p-7 space-y-6">
                <h2 class="font-semibold text-gray-900 text-lg pb-4 border-b border-gray-100">Foto & Kontak</h2>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Foto Utama</label>
                    <div class="relative border-2 border-dashed border-gray-200 hover:border-brand-400 rounded-2xl p-8 text-center transition-colors cursor-pointer"
                         @dragover.prevent @drop.prevent="handleDrop($event)"
                         onclick="document.getElementById('foto_utama_input').click()">
                        <template x-if="!previewMain">
                            <div>
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <p class="text-sm text-gray-500">Klik atau drag foto ke sini</p>
                                <p class="text-xs text-gray-400 mt-1">JPG, PNG, maks 5MB</p>
                            </div>
                        </template>
                        <template x-if="previewMain">
                            <div class="relative">
                                <img :src="previewMain" class="h-48 mx-auto rounded-xl object-cover">
                                <button type="button" @click.stop="previewMain=null;document.getElementById('foto_utama_input').value=''"
                                        class="absolute top-2 right-2 w-7 h-7 bg-red-500 text-white rounded-full text-xs flex items-center justify-center">✕</button>
                            </div>
                        </template>
                    </div>
                    <input type="file" id="foto_utama_input" name="foto_utama" accept="image/*" class="hidden" @change="handleMainPhoto($event)">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Foto Tambahan</label>
                    <div class="border-2 border-dashed border-gray-200 hover:border-brand-400 rounded-2xl p-5 transition-colors">
                        <div class="flex flex-wrap gap-3 mb-3" x-show="extraPreviews.length>0">
                            <template x-for="(src,i) in extraPreviews" :key="i">
                                <div class="relative w-24 h-20">
                                    <img :src="src" class="w-full h-full object-cover rounded-xl">
                                    <button type="button" @click="removeExtra(i)" class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full text-xs flex items-center justify-center">✕</button>
                                </div>
                            </template>
                        </div>
                        <button type="button" onclick="document.getElementById('foto_tambahan_input').click()"
                                class="text-sm text-brand-500 hover:text-brand-600 font-medium flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Foto
                        </button>
                        <input type="file" id="foto_tambahan_input" name="foto_tambahan[]" accept="image/*" multiple class="hidden" @change="handleExtraPhotos($event)">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Pemilik <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik') }}" required placeholder="Nama pemilik kost"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        @error('nama_pemilik')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">No. HP / WhatsApp <span class="text-red-500">*</span></label>
                        <input type="text" name="telepon_pemilik" value="{{ old('telepon_pemilik') }}" required placeholder="08xxxxxxxxxx"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                        @error('telepon_pemilik')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5">
                    <p class="text-sm font-medium text-brand-700 mb-1">✅ Siap dipublikasikan!</p>
                    <p class="text-xs text-gray-500">Setelah submit, kost Anda akan langsung tampil di halaman pencarian Bakost.</p>
                </div>
            </div>

            {{-- NAV --}}
            <div class="px-7 py-5 border-t border-gray-100 flex items-center justify-between">
                <button type="button" @click="prevStep" x-show="currentStep>1"
                        class="flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-gray-900">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Kembali
                </button>
                <div x-show="currentStep===1"></div>
                <div class="text-xs text-gray-400">Langkah <span x-text="currentStep" class="font-semibold text-gray-700"></span> dari 4</div>
                <template x-if="currentStep<4">
                    <button type="button" @click="nextStep"
                            class="flex items-center gap-2 bakost-gradient text-white font-semibold px-6 py-2.5 rounded-xl text-sm">
                        Lanjut <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </template>
                <template x-if="currentStep===4">
                    <button type="submit" class="flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold px-7 py-2.5 rounded-xl text-sm shadow">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan & Publikasikan
                    </button>
                </template>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function createkostForm() {
    return {
        currentStep: 1,
        previewMain: null,
        extraPreviews: [],
        pickMap: null,
        marker: null,

        nextStep() { if(this.currentStep<4) this.currentStep++; if(this.currentStep===2) this.$nextTick(()=>this.initPickMap()); },
        prevStep() { if(this.currentStep>1) this.currentStep--; },

        handleMainPhoto(e) {
            const f=e.target.files[0];
            if(f){const r=new FileReader();r.onload=(ev)=>this.previewMain=ev.target.result;r.readAsDataURL(f);}
        },
        handleDrop(e) {
            const f=e.dataTransfer.files[0];
            if(f&&f.type.startsWith('image/')){
                const dt=new DataTransfer();dt.items.add(f);document.getElementById('foto_utama_input').files=dt.files;
                const r=new FileReader();r.onload=(ev)=>this.previewMain=ev.target.result;r.readAsDataURL(f);
            }
        },
        handleExtraPhotos(e) {
            this.extraPreviews=[];
            Array.from(e.target.files).slice(0,5).forEach(f=>{const r=new FileReader();r.onload=(ev)=>this.extraPreviews.push(ev.target.result);r.readAsDataURL(f);});
        },
        removeExtra(i) { this.extraPreviews.splice(i,1); },

        initPickMap() {
            if(this.pickMap) return;
            // Default ke Manado - Bunaken
            this.pickMap = L.map('pickMap').setView([1.4956, 124.8443], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(this.pickMap);
            this.pickMap.on('click',(e)=>{
                const {lat,lng}=e.latlng;
                document.getElementById('lat_input').value=lat.toFixed(7);
                document.getElementById('lng_input').value=lng.toFixed(7);
                document.getElementById('coordDisplay').textContent=`📍 Koordinat: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                if(this.marker) this.marker.remove();
                this.marker=L.marker([lat,lng]).addTo(this.pickMap).bindPopup('📍 Lokasi kost').openPopup();
            });
        }
    }
}
</script>
@endpush
