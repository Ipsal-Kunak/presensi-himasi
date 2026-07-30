@extends('layouts.admin')

@section('title', 'Buat Kegiatan')
@section('header', 'Buat Kegiatan Baru & Token QR')

@section('content')
<div class="max-w-3xl mx-auto space-y-6" x-data="{ mode: 'single', sessionCount: 3 }">
    <!-- Mode Switcher Header -->
    <div class="bg-slate-950/80 border border-slate-800 rounded-2xl p-4 backdrop-blur-md flex justify-between items-center">
        <div>
            <h3 class="text-sm font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-calendar-plus text-indigo-400"></i> Mode Pembuatan Kegiatan
            </h3>
            <p class="text-xs text-slate-400">Pilih antara 1 kegiatan atau Seri Rapat & Hari H otomatis</p>
        </div>

        <div class="flex bg-slate-900 p-1 rounded-xl border border-slate-800">
            <button type="button" @click="mode = 'single'" :class="mode === 'single' ? 'bg-indigo-600 text-white font-bold' : 'text-slate-400 hover:text-white'" class="px-3.5 py-1.5 rounded-lg text-xs transition">
                Kegiatan Tunggal
            </button>
            <button type="button" @click="mode = 'batch'" :class="mode === 'batch' ? 'bg-purple-600 text-white font-bold' : 'text-slate-400 hover:text-white'" class="px-3.5 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5">
                <i class="fa-solid fa-layer-group"></i> Seri Rapat & Hari H
            </button>
        </div>
    </div>

    <!-- Main Form Container -->
    <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-6 backdrop-blur-md">
        <form action="{{ route('events.store') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="is_batch" :value="mode === 'batch' ? '1' : '0'">

            <!-- Shared General Inputs -->
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                    <span x-text="mode === 'single' ? 'Nama Kegiatan' : 'Nama Utama Kegiatan / Panitia (Base Name)'"></span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required :placeholder="mode === 'single' ? 'Contoh: Rapat Pengurus Pleno HIMASI' : 'Contoh: Musyawarah Besar HIMASI 2026'" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 text-sm">
                @error('name')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="location" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Lokasi / Ruangan</label>
                <input type="text" name="location" id="location" value="{{ old('location') }}" required placeholder="Contoh: Aula Gedung B / Zoom Meeting" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 text-sm">
                @error('location')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- MODE 1: SINGLE EVENT DATES -->
            <div x-show="mode === 'single'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="start_time" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Waktu Mulai Presensi</label>
                    <input type="datetime-local" name="start_time" id="start_time" value="{{ old('start_time') }}" :required="mode === 'single'" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white focus:outline-none focus:border-indigo-500 text-sm">
                    @error('start_time')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="end_time" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Waktu Selesai Presensi</label>
                    <input type="datetime-local" name="end_time" id="end_time" value="{{ old('end_time') }}" :required="mode === 'single'" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white focus:outline-none focus:border-indigo-500 text-sm">
                    @error('end_time')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- MODE 2: BATCH SESSIONS SCHEDULER -->
            <div x-show="mode === 'batch'" class="space-y-4 pt-2">
                <div class="flex justify-between items-center">
                    <h4 class="text-xs font-bold text-purple-400 uppercase tracking-wider">
                        <i class="fa-solid fa-list-check mr-1"></i> Penjadwalan Sesi Rapat & Hari H
                    </h4>
                    <button type="button" @click="sessionCount++" class="px-3 py-1 rounded-lg bg-purple-600/20 text-purple-300 border border-purple-500/30 hover:bg-purple-600/40 text-xs font-bold transition flex items-center gap-1">
                        <i class="fa-solid fa-plus"></i> Tambah Sesi Rapat
                    </button>
                </div>

                <div id="batchSessionsContainer" class="space-y-3">
                    <template x-for="i in Array.from({length: sessionCount}, (_, idx) => idx)" :key="i">
                        <div class="p-4 bg-slate-900/80 rounded-xl border border-slate-800 space-y-3 relative">
                            <div class="flex justify-between items-center">
                                <span class="text-xs font-bold text-indigo-400" x-text="`Sesi #${i + 1}`"></span>
                                <button type="button" x-show="sessionCount > 1" @click="sessionCount--" class="text-rose-400 hover:text-rose-300 text-xs font-bold">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1">Label Sesi</label>
                                    <input type="text" :name="`sessions[${i}][suffix]`" required :value="i === 0 ? 'Rapat Panitia 1' : (i === 1 ? 'Rapat Panitia 2' : (i === 2 ? 'Hari H Utama' : `Rapat Panitia ${i+1}`))" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-800 text-white text-xs focus:outline-none focus:border-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1">Waktu Mulai</label>
                                    <input type="datetime-local" :name="`sessions[${i}][start_time]`" :required="mode === 'batch'" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-800 text-white text-xs focus:outline-none focus:border-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-400 uppercase mb-1">Waktu Selesai</label>
                                    <input type="datetime-local" :name="`sessions[${i}][end_time]`" :required="mode === 'batch'" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-800 text-white text-xs focus:outline-none focus:border-indigo-500">
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Shared Geofencing GPS Card -->
            <div class="p-4 bg-slate-900/80 rounded-xl border border-slate-800 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-bold text-white"><i class="fa-solid fa-location-crosshairs text-indigo-400 mr-2"></i>Validasi Geofencing GPS</h4>
                        <p class="text-[11px] text-slate-400">Batasi presensi hanya untuk anggota yang berada di radius lokasi ini.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_geofence_active" value="1" id="is_geofence_active" {{ old('is_geofence_active') ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label for="latitude" class="block text-[10px] font-semibold text-slate-400 uppercase mb-1">Latitude</label>
                        <input type="text" name="latitude" id="latitude" value="{{ old('latitude') }}" placeholder="-6.175392" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-800 text-white text-xs focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="longitude" class="block text-[10px] font-semibold text-slate-400 uppercase mb-1">Longitude</label>
                        <input type="text" name="longitude" id="longitude" value="{{ old('longitude') }}" placeholder="106.827153" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-800 text-white text-xs focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="radius_meters" class="block text-[10px] font-semibold text-slate-400 uppercase mb-1">Radius (Meter)</label>
                        <input type="number" name="radius_meters" id="radius_meters" value="{{ old('radius_meters', 100) }}" min="10" max="50000" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-800 text-white text-xs focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <button type="button" onclick="detectAdminLocation()" class="w-full py-2 bg-indigo-600/20 hover:bg-indigo-600/30 text-indigo-400 border border-indigo-500/30 rounded-lg text-xs font-semibold flex items-center justify-center gap-2 transition">
                    <i class="fa-solid fa-location-arrow"></i> Ambil Lokasi Saya Saat Ini (GPS)
                </button>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Deskripsi / Agenda Kegiatan</label>
                <textarea name="description" id="description" rows="3" placeholder="Catatan atau deskripsi kegiatan..." class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 text-sm">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('events.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 font-semibold text-xs transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-lg shadow-indigo-600/30 transition">
                    <span x-text="mode === 'single' ? 'Simpan & Generate QR' : 'Simpan Batch Seri Rapat & Hari H'"></span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function detectAdminLocation() {
    if (!navigator.geolocation) {
        alert('Browser Anda tidak mendukung Geolocation GPS.');
        return;
    }
    navigator.geolocation.getCurrentPosition(function(pos) {
        document.getElementById('latitude').value = pos.coords.latitude.toFixed(6);
        document.getElementById('longitude').value = pos.coords.longitude.toFixed(6);
        document.getElementById('is_geofence_active').checked = true;
        alert('Lokasi GPS berhasil diambil: ' + pos.coords.latitude + ', ' + pos.coords.longitude);
    }, function(err) {
        alert('Gagal mengambil lokasi GPS: ' + err.message);
    });
}
</script>
@endpush
