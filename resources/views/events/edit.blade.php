@extends('layouts.admin')

@section('title', 'Edit Kegiatan')
@section('header', 'Edit Data Kegiatan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-6 backdrop-blur-md">
        <h3 class="text-lg font-bold text-white mb-6">Formulir Perbarui Kegiatan</h3>

        <form action="{{ route('events.update', $event->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nama Kegiatan</label>
                <input type="text" name="name" id="name" value="{{ old('name', $event->name) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white focus:outline-none focus:border-indigo-500 text-sm">
                @error('name')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="location" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Lokasi / Ruangan</label>
                <input type="text" name="location" id="location" value="{{ old('location', $event->location) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white focus:outline-none focus:border-indigo-500 text-sm">
                @error('location')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="start_time" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Waktu Mulai Presensi</label>
                    <input type="datetime-local" name="start_time" id="start_time" value="{{ old('start_time', $event->start_time->format('Y-m-d\TH:i')) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white focus:outline-none focus:border-indigo-500 text-sm">
                    @error('start_time')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="end_time" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Waktu Selesai Presensi</label>
                    <input type="datetime-local" name="end_time" id="end_time" value="{{ old('end_time', $event->end_time->format('Y-m-d\TH:i')) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white focus:outline-none focus:border-indigo-500 text-sm">
                    @error('end_time')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Geofencing GPS Card -->
            <div class="p-4 bg-slate-900/80 rounded-xl border border-slate-800 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-bold text-white"><i class="fa-solid fa-location-crosshairs text-indigo-400 mr-2"></i>Validasi Geofencing GPS</h4>
                        <p class="text-[11px] text-slate-400">Batasi presensi hanya untuk anggota yang berada di radius lokasi ini.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_geofence_active" value="1" id="is_geofence_active" {{ old('is_geofence_active', $event->is_geofence_active) ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label for="latitude" class="block text-[10px] font-semibold text-slate-400 uppercase mb-1">Latitude</label>
                        <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $event->latitude) }}" placeholder="-6.175392" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-800 text-white text-xs focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="longitude" class="block text-[10px] font-semibold text-slate-400 uppercase mb-1">Longitude</label>
                        <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $event->longitude) }}" placeholder="106.827153" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-800 text-white text-xs focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label for="radius_meters" class="block text-[10px] font-semibold text-slate-400 uppercase mb-1">Radius (Meter)</label>
                        <input type="number" name="radius_meters" id="radius_meters" value="{{ old('radius_meters', $event->radius_meters ?? 100) }}" min="10" max="50000" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-800 text-white text-xs focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <button type="button" onclick="detectAdminLocation()" class="w-full py-2 bg-indigo-600/20 hover:bg-indigo-600/30 text-indigo-400 border border-indigo-500/30 rounded-lg text-xs font-semibold flex items-center justify-center gap-2 transition">
                    <i class="fa-solid fa-location-arrow"></i> Ambil Lokasi Saya Saat Ini (GPS)
                </button>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Deskripsi / Agenda Kegiatan</label>
                <textarea name="description" id="description" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white focus:outline-none focus:border-indigo-500 text-sm">{{ old('description', $event->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('events.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 font-semibold text-xs transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-lg shadow-indigo-600/30 transition">Perbarui Kegiatan</button>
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
