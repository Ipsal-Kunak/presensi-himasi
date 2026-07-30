@extends('layouts.admin')

@section('title', 'Data Kegiatan & QR')
@section('header', 'Manajemen Kegiatan & QR Presensi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg sm:text-xl font-bold text-white">Daftar Kegiatan Organisasi</h3>
            <p class="text-xs text-slate-400">Buat kegiatan & kelola sesi QR Code presensi</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('events.calendar') }}" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 font-semibold text-xs border border-slate-800 transition flex items-center gap-2">
                <i class="fa-solid fa-calendar-days text-indigo-400"></i> Mode Kalender
            </a>
            <a href="{{ route('events.create') }}" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-lg shadow-indigo-600/30 flex items-center justify-center gap-2 transition">
                <i class="fa-solid fa-calendar-plus"></i> Buat Kegiatan Baru
            </a>
        </div>
    </div>

    <div class="bg-slate-950/60 border border-slate-800 rounded-2xl overflow-hidden backdrop-blur-md">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/80 text-xs font-semibold text-slate-400 uppercase tracking-wider border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama Kegiatan</th>
                        <th class="px-6 py-4">Lokasi</th>
                        <th class="px-6 py-4">Waktu Pelaksanaan</th>
                        <th class="px-6 py-4">Status & Peserta</th>
                        <th class="px-6 py-4 text-right">Aksi & Fitur QR</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($events as $index => $event)
                        <tr class="hover:bg-slate-900/40 transition">
                            <td class="px-6 py-4 font-medium text-slate-400">{{ $events->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-white">{{ $event->name }}</p>
                                <p class="text-xs text-slate-400 max-w-xs truncate">{{ $event->description ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-300">
                                <i class="fa-solid fa-location-dot text-indigo-400 mr-1"></i> {{ $event->location }}
                            </td>
                            <td class="px-6 py-4 text-xs space-y-1">
                                <p class="text-slate-200 font-semibold"><i class="fa-regular fa-clock text-slate-400 mr-1"></i>{{ $event->start_time->format('d M Y H:i') }}</p>
                                <p class="text-slate-400">s/d {{ $event->end_time->format('d M Y H:i') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if($event->isActive())
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 mb-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span> Sesi Berlangsung
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-500/10 text-slate-400 border border-slate-500/20 mb-1">
                                        Selesai / Non-Aktif
                                    </span>
                                @endif
                                <p class="text-xs text-slate-400 font-medium">{{ $event->attendances_count }} Hadir</p>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('events.qr', $event->id) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 hover:bg-indigo-600/40 transition">
                                    <i class="fa-solid fa-qrcode mr-1"></i> Display QR
                                </a>
                                <a href="{{ route('events.scanner', $event->id) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-purple-600/20 text-purple-300 border border-purple-500/30 hover:bg-purple-600/40 transition">
                                    <i class="fa-solid fa-camera mr-1"></i> Scanner Panitia
                                </a>
                                <a href="{{ route('events.export', $event->id) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 hover:bg-emerald-500/20 transition">
                                    <i class="fa-solid fa-file-excel mr-1"></i> Excel
                                </a>
                                <a href="{{ route('events.edit', $event->id) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20 hover:bg-amber-500/20 transition">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kegiatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-500/10 text-rose-400 border border-rose-500/20 hover:bg-rose-500/20 transition">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500 text-sm">
                                Belum ada kegiatan terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-800">
            {{ $events->links() }}
        </div>
    </div>
</div>
@endsection
