@extends('layouts.admin')

@section('title', 'Tambah Divisi')
@section('header', 'Tambah Divisi Baru')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-6 backdrop-blur-md">
        <h3 class="text-lg font-bold text-white mb-6">Formulir Tambah Divisi</h3>

        <form action="{{ route('divisions.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nama Divisi</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Contoh: Divisi Iptek & Kestari" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 text-sm">
                @error('name')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Deskripsi Divisi</label>
                <textarea name="description" id="description" rows="4" placeholder="Tuliskan deskripsi tugas dan fungsi divisi..." class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 text-sm">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('divisions.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 font-semibold text-xs transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-lg shadow-indigo-600/30 transition">Simpan Divisi</button>
            </div>
        </form>
    </div>
</div>
@endsection
