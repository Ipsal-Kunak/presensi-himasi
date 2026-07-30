@extends('layouts.admin')

@section('title', 'Riwayat Presensi')
@section('header', 'Laporan & Riwayat Presensi')

@section('content')
<div class="space-y-6">
    <!-- Filter Card -->
    <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-6 backdrop-blur-md">
        <h3 class="text-sm font-bold text-white mb-4 uppercase tracking-wider">Filter Data Presensi</h3>

        <form action="{{ route('history.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label for="event_id" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Pilih Kegiatan</label>
                <select name="event_id" id="event_id" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white focus:outline-none focus:border-indigo-500 text-xs">
                    <option value="">-- Semua Kegiatan --</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>{{ $event->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="division_id" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Pilih Divisi</label>
                <select name="division_id" id="division_id" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white focus:outline-none focus:border-indigo-500 text-xs">
                    <option value="">-- Semua Divisi --</option>
                    @foreach($divisions as $division)
                        <option value="{{ $division->id }}" {{ request('division_id') == $division->id ? 'selected' : '' }}>{{ $division->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Status Presensi</label>
                <select name="status" id="status" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white focus:outline-none focus:border-indigo-500 text-xs">
                    <option value="">-- Semua Status --</option>
                    <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir (Tepat Waktu)</option>
                    <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin / Sakit</option>
                    <option value="alpha" {{ request('status') == 'alpha' ? 'selected' : '' }}>Alpa</option>
                </select>
            </div>

            <div>
                <label for="start_date" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Dari Tanggal</label>
                <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white focus:outline-none focus:border-indigo-500 text-xs">
            </div>

            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label for="end_date" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Sampai Tanggal</label>
                    <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-white focus:outline-none focus:border-indigo-500 text-xs">
                </div>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-lg shadow-indigo-600/30 transition">
                    <i class="fa-solid fa-filter"></i> Filter
                </button>
            </div>
        </form>
    </div>

    <!-- History Table -->
    <div class="bg-slate-950/60 border border-slate-800 rounded-2xl overflow-hidden backdrop-blur-md">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/80 text-xs font-semibold text-slate-400 uppercase tracking-wider border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama Anggota & NIM</th>
                        <th class="px-6 py-4">Divisi</th>
                        <th class="px-6 py-4">Kegiatan</th>
                        <th class="px-6 py-4">Waktu Presensi</th>
                        <th class="px-6 py-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($attendances as $index => $attendance)
                        <tr class="hover:bg-slate-900/40 transition">
                            <td class="px-6 py-4 font-medium text-slate-400">{{ $attendances->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-white">{{ $attendance->member?->user?->name ?? 'Pengguna' }}</p>
                                <p class="text-xs font-mono text-indigo-400">NIM: {{ $attendance->member?->nim }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-300">{{ $attendance->member?->division?->name ?? '-' }}</td>
                            <td class="px-6 py-4 font-medium text-white">{{ $attendance->event?->name }}</td>
                            <td class="px-6 py-4 text-xs text-slate-300">
                                {{ $attendance->checked_in_at ? $attendance->checked_in_at->format('d M Y H:i:s') : '-' }} WIB
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($attendance->status === 'hadir')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        HADIR
                                    </span>
                                @elseif($attendance->status === 'terlambat')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                        TERLAMBAT
                                    </span>
                                @elseif($attendance->status === 'izin')
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                        IZIN
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                        ALPA
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500 text-sm">
                                Tidak ada data presensi yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-800">
            {{ $attendances->links() }}
        </div>
    </div>
</div>
@endsection
