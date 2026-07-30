@extends('layouts.admin')

@section('title', 'Edit Anggota')
@section('header', 'Edit Data Anggota')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-6 backdrop-blur-md">
        <h3 class="text-lg font-bold text-white mb-6">Formulir Perbarui Anggota</h3>

        <form action="{{ route('members.update', $member->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="photo" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Foto Profil / Kartu ID</label>
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-slate-900 border border-slate-800 overflow-hidden shrink-0 flex items-center justify-center text-indigo-400 font-extrabold text-lg">
                        @if($member->photo)
                            <img src="{{ asset('storage/' . $member->photo) }}" alt="Foto Anggota" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($member->user?->name ?? 'A', 0, 1)) }}
                        @endif
                    </div>
                    <div class="flex-1">
                        <input type="file" name="photo" id="photo" accept="image/*" class="w-full px-4 py-2 rounded-xl bg-slate-900 border border-slate-800 text-xs text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 cursor-pointer">
                        <p class="text-[10px] text-slate-500 mt-1">Kosongkan jika tidak ingin mengubah foto profil.</p>
                    </div>
                </div>
                @error('photo')
                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $member->user?->name) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 text-sm">
                    @error('name')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Alamat Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $member->user?->email) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 text-sm">
                    @error('email')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="nim" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">NIM (Nomor Induk Mahasiswa)</label>
                    <input type="text" name="nim" id="nim" value="{{ old('nim', $member->nim) }}" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 text-sm">
                    @error('nim')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Password (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" id="password" placeholder="Minimal 8 karakter" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 text-sm">
                    @error('password')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="division_id" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Pilih Divisi</label>
                    <select name="division_id" id="division_id" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white focus:outline-none focus:border-indigo-500 text-sm">
                        <option value="">-- Pilih Divisi --</option>
                        @foreach($divisions as $division)
                            <option value="{{ $division->id }}" {{ old('division_id', $member->division_id) == $division->id ? 'selected' : '' }}>{{ $division->name }}</option>
                        @endforeach
                    </select>
                    @error('division_id')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">No. WhatsApp/HP</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $member->phone) }}" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 text-sm">
                    @error('phone')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Status Keanggotaan</label>
                    <select name="status" id="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white focus:outline-none focus:border-indigo-500 text-sm">
                        <option value="aktif" {{ old('status', $member->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="alumni" {{ old('status', $member->status) == 'alumni' ? 'selected' : '' }}>Alumni</option>
                        <option value="non-aktif" {{ old('status', $member->status) == 'non-aktif' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                    @error('status')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('members.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 font-semibold text-xs transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-lg shadow-indigo-600/30 transition">Perbarui Data</button>
            </div>
        </form>
    </div>
</div>
@endsection
