@extends('layouts.admin')

@section('title', 'Data Anggota')
@section('header', 'Manajemen Anggota HIMASI')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-lg sm:text-xl font-bold text-white">Daftar Anggota HIMASI</h3>
                <p class="text-xs text-slate-400">Kelola data anggota & kode presensi 3 angka</p>
            </div>
            <a href="{{ route('members.create') }}"
                class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-lg shadow-indigo-600/30 flex items-center justify-center gap-2 transition">
                <i class="fa-solid fa-user-plus"></i> Tambah Anggota Baru
            </a>
        </div>

        <div class="bg-slate-950/60 border border-slate-800 rounded-2xl overflow-hidden backdrop-blur-md">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead
                        class="bg-slate-900/80 text-xs font-semibold text-slate-400 uppercase tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Nama & Email</th>
                            <th class="px-6 py-4">NIM</th>
                            <th class="px-6 py-4">Divisi</th>
                            <th class="px-6 py-4">No Telepon</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($members as $index => $member)
                            <tr class="hover:bg-slate-900/40 transition">
                                <td class="px-6 py-4 font-medium text-slate-400">{{ $members->firstItem() + $index }}</td>
                                <td class="px-6 py-4 flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-600/20 border border-indigo-500/30 overflow-hidden shrink-0 flex items-center justify-center text-indigo-400 font-extrabold text-sm">
                                        @if($member->photo)
                                            <img src="{{ asset('storage/' . $member->photo) }}" alt="Foto Anggota" class="w-full h-full object-cover">
                                        @else
                                            {{ strtoupper(substr($member->user?->name ?? 'A', 0, 1)) }}
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-bold text-white">{{ $member->user?->name ?? 'Pengguna' }}</p>
                                        <p class="text-xs text-slate-400">{{ $member->user?->email }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-mono text-slate-300 font-semibold">{{ $member->nim }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-medium bg-slate-900 text-slate-300 border border-slate-800">
                                        {{ $member->division?->name ?? 'Tanpa Divisi' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-400">{{ $member->phone ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    @if ($member->status === 'aktif')
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                            Aktif
                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-500/10 text-slate-400 border border-slate-500/20">
                                            {{ ucfirst($member->status) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('members.card', $member->id) }}"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 hover:bg-indigo-500/20 transition">
                                        <i class="fa-solid fa-id-card mr-1"></i> Kartu ID
                                    </a>
                                    <a href="{{ route('members.edit', $member->id) }}"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20 hover:bg-amber-500/20 transition">
                                        <i class="fa-solid fa-user-pen mr-1"></i> Edit
                                    </a>
                                    <form action="{{ route('members.destroy', $member->id) }}" method="POST"
                                        class="inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data anggota ini beserta akunnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-500/10 text-rose-400 border border-rose-500/20 hover:bg-rose-500/20 transition">
                                            <i class="fa-solid fa-trash mr-1"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-slate-500 text-sm">
                                    Belum ada anggota terdaftar.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-slate-800">
                    {{ $members->links() }}
                </div>
            </div>
        </div>
    @endsection
