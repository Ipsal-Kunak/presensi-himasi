@extends('layouts.admin')

@section('title', 'Dashboard Anggota')
@section('header', 'Portal Presensi Anggota')

@section('content')
<div class="space-y-6">
    <!-- Digital ID Card Snippet & Welcome -->
    <div class="bg-gradient-to-r from-indigo-900/60 via-slate-900 to-purple-900/60 border border-indigo-500/30 rounded-2xl p-6 relative overflow-hidden backdrop-blur-md shadow-xl">
        <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-indigo-500/10 rounded-full blur-2xl"></div>
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-indigo-600 text-white flex items-center justify-center font-extrabold text-2xl shadow-lg shadow-indigo-500/30 border border-indigo-400/30 overflow-hidden shrink-0">
                    @if($member?->photo)
                        <img src="{{ asset('storage/' . $member->photo) }}" alt="Foto Profile" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    @endif
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white tracking-wide">{{ $user->name }}</h2>
                    <p class="text-xs text-slate-400 mt-0.5"><i class="fa-solid fa-envelope mr-1 text-indigo-400"></i>{{ $user->email }}</p>
                    <div class="flex flex-wrap items-center gap-2 mt-2">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                            <i class="fa-solid fa-id-badge mr-1"></i>NIM: {{ $member?->nim ?? 'Belum Diatur' }}
                        </span>
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-500/20 text-purple-300 border border-purple-500/30">
                            <i class="fa-solid fa-sitemap mr-1"></i>{{ $member?->division?->name ?? 'Divisi General' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-slate-950/80 p-4 rounded-xl border border-indigo-500/30 text-center w-full md:w-auto">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Status Anggota</p>
                <span class="inline-block mt-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                    <i class="fa-solid fa-circle-check mr-1"></i>{{ ucfirst($member?->status ?? 'Aktif') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Digital ID Card & Personal QR Code Component -->
    @if($memberQrSvg)
    <div x-data="{ qrModalOpen: false }">
        <div class="bg-slate-950/80 border border-slate-800 rounded-2xl p-6 backdrop-blur-md relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <div class="p-3 bg-white rounded-2xl shadow-xl flex items-center justify-center border border-indigo-500/30 shrink-0">
                    {!! $memberQrSvg !!}
                </div>
                <div class="text-center md:text-left">
                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 uppercase tracking-wider">KARTU ANGGOTA DIGITAL</span>
                    <h3 class="text-lg font-extrabold text-white mt-1">QR Code Personal Presensi</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-md">
                        Tunjukkan QR Code ini ke kamera panitia di lokasi acara untuk presensi tap-in instan tanpa perlu ketik kode.
                    </p>
                    <div class="mt-3 flex flex-wrap gap-2 justify-center md:justify-start">
                        <button @click="qrModalOpen = true" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-lg shadow-indigo-600/30 transition">
                            <i class="fa-solid fa-expand"></i> Perbesar QR Code
                        </button>
                        <a href="{{ route('member.card') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs shadow-lg shadow-purple-600/30 transition">
                            <i class="fa-solid fa-id-card"></i> Lihat Kartu Digital
                        </a>
                    </div>
                </div>
            </div>

            <div class="p-4 bg-slate-900/80 rounded-xl border border-slate-800 text-center w-full md:w-auto space-y-1">
                <p class="text-[10px] font-semibold text-slate-400 uppercase">Token ID Personal</p>
                <p class="text-xs font-mono font-bold text-indigo-400 tracking-wider">{{ $member?->personal_qr_token }}</p>
                <p class="text-[10px] text-slate-500">Unik & Terverifikasi Sistem</p>
            </div>
        </div>

        <!-- Fullscreen QR Modal -->
        <div x-show="qrModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md">
            <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 max-w-sm w-full text-center space-y-4 shadow-2xl relative">
                <button @click="qrModalOpen = false" class="absolute top-4 right-4 text-slate-400 hover:text-white p-2 rounded-lg bg-slate-800">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
                <div class="w-12 h-12 mx-auto rounded-2xl bg-indigo-600 text-white flex items-center justify-center font-bold text-lg shadow-lg">
                    <i class="fa-solid fa-id-card"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-white">{{ $user->name }}</h3>
                    <p class="text-xs text-indigo-400 font-mono mt-0.5">Kode: {{ $member?->kode_presensi }} &bull; NIM: {{ $member?->nim }}</p>
                </div>
                <div class="p-4 bg-white rounded-2xl inline-block shadow-xl">
                    {!! $memberQrSvg !!}
                </div>
                <p class="text-xs text-slate-400">Tunjukkan QR Code ini kepada panitia kegiatan untuk di-scan secara langsung.</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Personal Stats Grid -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <!-- Total Diikuti -->
        <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-5 backdrop-blur-md">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase">Total Presensi</p>
                    <h3 class="text-2xl font-extrabold text-white mt-1">{{ $stats['total_attendances'] }}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </div>
            </div>
            <p class="text-[10px] text-slate-500 mt-2 font-medium">Dari {{ $stats['total_events'] }} kegiatan total</p>
        </div>

        <!-- Hadir -->
        <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-5 backdrop-blur-md">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase">Tepat Waktu</p>
                    <h3 class="text-2xl font-extrabold text-emerald-400 mt-1">{{ $stats['total_hadir'] }}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center">
                    <i class="fa-solid fa-check text-lg"></i>
                </div>
            </div>
            <p class="text-[10px] text-emerald-400/80 mt-2 font-medium">Status Hadir</p>
        </div>

        <!-- Terlambat -->
        <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-5 backdrop-blur-md">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase">Terlambat</p>
                    <h3 class="text-2xl font-extrabold text-amber-400 mt-1">{{ $stats['total_terlambat'] }}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center">
                    <i class="fa-solid fa-user-clock text-lg"></i>
                </div>
            </div>
            <p class="text-[10px] text-amber-400/80 mt-2 font-medium">Masuk lewat jam</p>
        </div>

        <!-- Izin -->
        <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-5 backdrop-blur-md">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase">Izin / Sakit</p>
                    <h3 class="text-2xl font-extrabold text-blue-400 mt-1">{{ $stats['total_izin'] }}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center">
                    <i class="fa-solid fa-envelope-open-text text-lg"></i>
                </div>
            </div>
            <p class="text-[10px] text-blue-400/80 mt-2 font-medium">Status Izin</p>
        </div>

        <!-- Kehadiran % -->
        <div class="col-span-2 md:col-span-1 bg-slate-950/60 border border-slate-800 rounded-2xl p-5 backdrop-blur-md">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase">Persentase</p>
                    <h3 class="text-2xl font-extrabold text-purple-400 mt-1">{{ $stats['attendance_rate'] }}%</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center">
                    <i class="fa-solid fa-percent text-lg"></i>
                </div>
            </div>
            <p class="text-[10px] text-purple-400/80 mt-2 font-medium">Tingkat Keaktifan</p>
        </div>
    </div>

    <!-- Active Events & Personal History Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Active Events List -->
        <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-6 backdrop-blur-md">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
                    Kegiatan Berlangsung
                </h3>
            </div>
            <div class="space-y-3">
                @forelse($activeEvents as $event)
                    <div class="p-4 bg-slate-900/80 rounded-xl border border-emerald-500/30 space-y-2">
                        <div class="flex justify-between items-start">
                            <h4 class="text-sm font-bold text-white">{{ $event->name }}</h4>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-400">AKTIF</span>
                        </div>
                        <p class="text-xs text-slate-400"><i class="fa-solid fa-location-dot mr-1"></i>{{ $event->location }}</p>
                        @if($event->is_geofence_active)
                            <p class="text-[11px] text-amber-400"><i class="fa-solid fa-location-crosshairs mr-1"></i>Geofencing GPS Aktif (Radius: {{ $event->radius_meters }}m)</p>
                        @endif
                        <a href="{{ route('presensi.show', $event->qr_token) }}" target="_blank" class="block w-full text-center py-2 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition">
                            <i class="fa-solid fa-qrcode mr-1"></i> Presensi Sekarang
                        </a>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <i class="fa-solid fa-calendar-xmark text-3xl text-slate-600 mb-2"></i>
                        <p class="text-xs text-slate-500">Tidak ada kegiatan yang sedang berlangsung saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Personal Attendance History Table -->
        <div class="lg:col-span-2 bg-slate-950/60 border border-slate-800 rounded-2xl p-6 backdrop-blur-md">
            <h3 class="text-base font-bold text-white mb-4"><i class="fa-solid fa-clock-rotate-left mr-2 text-indigo-400"></i>Riwayat Presensi Saya</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-800 text-slate-400 uppercase text-[10px]">
                            <th class="py-3 px-4">Nama Kegiatan</th>
                            <th class="py-3 px-4">Waktu Check-In</th>
                            <th class="py-3 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($recentAttendances as $attendance)
                            <tr class="hover:bg-slate-900/40">
                                <td class="py-3 px-4 font-semibold text-white">
                                    {{ $attendance->event?->name ?? 'Kegiatan Dihapus' }}
                                </td>
                                <td class="py-3 px-4 text-slate-300">
                                    {{ $attendance->checked_in_at?->format('d M Y, H:i') ?? '-' }} WIB
                                </td>
                                <td class="py-3 px-4">
                                    @if($attendance->status === 'hadir')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">Hadir (Tepat Waktu)</span>
                                    @elseif($attendance->status === 'terlambat')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30">Terlambat</span>
                                    @elseif($attendance->status === 'izin')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-500/20 text-blue-400 border border-blue-500/30">Izin / Sakit</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500/20 text-rose-400 border border-rose-500/30">Alpa</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-8 text-center text-slate-500">
                                    Belum ada riwayat presensi yang dicatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
