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
