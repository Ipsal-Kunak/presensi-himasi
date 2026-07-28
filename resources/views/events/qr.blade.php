@extends('layouts.admin')

@section('title', 'Display Dynamic QR Presensi - ' . $event->name)
@section('header', 'Tampilan Dynamic QR Code Presensi Proyektor')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Back & Control Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
        <a href="{{ route('events.index') }}" class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 font-semibold text-xs transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Kegiatan
        </a>

        <div class="flex flex-wrap items-center justify-center gap-3 w-full sm:w-auto">
            <!-- Refresh QR Button -->
            <form action="{{ route('events.qr.refresh', $event->id) }}" method="POST" onsubmit="return confirm('Regenerate QR Token baru secara manual?')">
                @csrf
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-amber-500/10 text-amber-400 border border-amber-500/30 hover:bg-amber-500/20 font-semibold text-xs transition flex items-center gap-2">
                    <i class="fa-solid fa-rotate mr-1"></i> Refresh Token Manual
                </button>
            </form>

            <!-- Print QR Button -->
            <a href="{{ route('events.qr.print', $event->id) }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-lg shadow-indigo-600/30 transition flex items-center gap-2">
                <i class="fa-solid fa-print mr-1"></i> Cetak QR Physical
            </a>
        </div>
    </div>

    <!-- Main Projector Display Card -->
    <div class="bg-slate-950/80 border border-slate-800 rounded-3xl p-6 sm:p-10 md:p-12 text-center backdrop-blur-xl shadow-2xl relative overflow-hidden">
        <!-- Glowing gradient backdrop effect -->
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Badges -->
        <div class="flex flex-wrap justify-center items-center gap-2 mb-6">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider border {{ $event->isActive() ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30' : 'bg-rose-500/10 text-rose-400 border-rose-500/30' }}">
                <span class="w-2.5 h-2.5 rounded-full {{ $event->isActive() ? 'bg-emerald-400 animate-ping' : 'bg-rose-400' }}"></span>
                {{ $event->isActive() ? 'SESI PRESENSI AKTIF' : 'KEGIATAN NON-AKTIF' }}
            </div>

            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold text-indigo-400 bg-indigo-500/10 border border-indigo-500/30">
                <i class="fa-solid fa-arrows-rotate animate-spin text-indigo-400"></i> Dynamic Rotating QR (1 Presensi 1 QR)
            </div>
        </div>

        <!-- Event Details Heading -->
        <h1 class="text-xl sm:text-3xl md:text-4xl font-extrabold text-white tracking-tight mb-2">{{ $event->name }}</h1>
        <p class="text-xs sm:text-sm text-slate-400 font-medium mb-6">
            <i class="fa-solid fa-location-dot text-indigo-400 mr-1.5"></i>{{ $event->location }} &bull; 
            <i class="fa-regular fa-clock text-indigo-400 ml-1.5 mr-1.5"></i>{{ $event->start_time->format('H:i') }} - {{ $event->end_time->format('H:i') }} WIB ({{ $event->start_time->format('d M Y') }})
        </p>

        <!-- Dynamic QR Code Container -->
        <div class="inline-block p-4 sm:p-6 bg-white rounded-3xl shadow-2xl border-4 border-indigo-500/30 mb-8 transform hover:scale-105 transition duration-300">
            <div id="qrSvgContainer" class="w-[260px] h-[260px] sm:w-[320px] sm:h-[320px] md:w-[380px] md:h-[380px] flex items-center justify-center">
                {!! $qrSvg !!}
            </div>
            <p class="text-slate-800 text-[10px] sm:text-[11px] font-mono mt-3 font-semibold tracking-wider flex items-center justify-center gap-1">
                <i class="fa-solid fa-shield-halved text-indigo-600"></i> QR TOKEN OTOMATIS BERUBAH SETIAP SCAN
            </p>
        </div>

        <!-- Realtime Live Attendance Counter -->
        <div class="max-w-md mx-auto bg-slate-900/90 border border-slate-800 rounded-2xl p-4 flex justify-around items-center gap-2">
            <div>
                <p class="text-[10px] sm:text-xs text-slate-400 font-semibold uppercase tracking-wider">Sudah Presensi</p>
                <p id="liveCount" class="text-2xl sm:text-3xl font-extrabold text-indigo-400">{{ $attendanceCount }}</p>
            </div>
            <div class="h-10 w-px bg-slate-800"></div>
            <div>
                <p class="text-[10px] sm:text-xs text-slate-400 font-semibold uppercase tracking-wider">Total Anggota</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-200">{{ $totalMembers }}</p>
            </div>
            <div class="h-10 w-px bg-slate-800"></div>
            <div>
                <p class="text-[10px] sm:text-xs text-slate-400 font-semibold uppercase tracking-wider">Live System</p>
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-400 mt-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Auto Rotation
                </span>
            </div>
        </div>

        <p class="text-xs text-slate-500 mt-6">Arahkan kamera smartphone Anda ke kode QR di atas untuk mencatat kehadiran dengan Kode Presensi 3 Angka.</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const countElement = document.getElementById('liveCount');
        const qrContainer = document.getElementById('qrSvgContainer');
        const pollUrl = "{{ route('events.attendance-count', $event->id) }}";
        let currentToken = "{{ $event->qr_token }}";

        // Poll every 2 seconds for real-time attendance update & dynamic QR rotation
        setInterval(function() {
            fetch(pollUrl)
                .then(response => response.json())
                .then(data => {
                    if (data && data.count !== undefined) {
                        countElement.textContent = data.count;
                    }
                    if (data && data.qr_token && data.qr_token !== currentToken && data.qr_svg) {
                        currentToken = data.qr_token;
                        qrContainer.innerHTML = data.qr_svg;
                        console.log('Dynamic QR Code updated automatically!');
                    }
                })
                .catch(err => console.log('Polling fetch error:', err));
        }, 2000);
    });
</script>
@endpush
