@extends('layouts.admin')

@section('title', 'Display Dynamic QR & PIN Presensi - ' . $event->name)
@section('header', 'Tampilan Dynamic QR Code & PIN Presensi (30 Detik)')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Back & Control Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
        <a href="{{ route('events.index') }}" class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 font-semibold text-xs transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Kegiatan
        </a>

        <div class="flex flex-wrap items-center justify-center gap-3 w-full sm:w-auto">
            <!-- Mode Scanner Panitia Button -->
            <a href="{{ route('events.scanner', $event->id) }}" class="px-4 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-semibold text-xs shadow-lg shadow-purple-600/30 transition flex items-center gap-2">
                <i class="fa-solid fa-camera mr-1"></i> Mode Scanner Panitia
            </a>

            <!-- Print QR Button -->
            <a href="{{ route('events.qr.print', $event->id) }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-lg shadow-indigo-600/30 transition flex items-center gap-2">
                <i class="fa-solid fa-print mr-1"></i> Cetak QR Physical
            </a>
        </div>
    </div>

    <!-- Main Projector Display Card -->
    <div class="bg-slate-950/80 border border-slate-800 rounded-3xl p-6 sm:p-10 text-center backdrop-blur-xl shadow-2xl relative overflow-hidden">
        <!-- Glowing gradient backdrop effect -->
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Badges -->
        <div class="flex flex-wrap justify-center items-center gap-2 mb-6">
            <div id="statusBadge" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider border {{ $event->isActive() ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30' : 'bg-rose-500/10 text-rose-400 border-rose-500/30' }}">
                <span id="statusPing" class="w-2.5 h-2.5 rounded-full {{ $event->isActive() ? 'bg-emerald-400 animate-ping' : 'bg-rose-400' }}"></span>
                <span id="statusText">{{ $event->isActive() ? 'SESI PRESENSI AKTIF' : 'KEGIATAN NON-AKTIF' }}</span>
            </div>

            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold text-amber-400 bg-amber-500/10 border border-amber-500/30">
                <i class="fa-solid fa-stopwatch text-amber-400"></i> Dynamic OTP 30-Detik (QR + PIN 3-Digit)
            </div>
        </div>

        <!-- Event Details Heading -->
        <h1 class="text-xl sm:text-3xl md:text-4xl font-extrabold text-white tracking-tight mb-2">{{ $event->name }}</h1>
        <p class="text-xs sm:text-sm text-slate-400 font-medium mb-6">
            <i class="fa-solid fa-location-dot text-indigo-400 mr-1.5"></i>{{ $event->location }} &bull; 
            <i class="fa-regular fa-clock text-indigo-400 ml-1.5 mr-1.5"></i>{{ $event->start_time->format('H:i') }} - {{ $event->end_time->format('H:i') }} WIB ({{ $event->start_time->format('d M Y') }})
        </p>

        <!-- Display Grid: Dynamic QR Code + 3-Digit PIN Box -->
        <div class="flex flex-col md:flex-row items-center justify-center gap-6 md:gap-8 mb-8">
            <!-- Dynamic QR Container -->
            <div class="p-4 sm:p-5 bg-white rounded-3xl shadow-2xl border-4 border-indigo-500/30 transform hover:scale-105 transition duration-300">
                <div id="qrSvgContainer" class="w-[240px] h-[240px] sm:w-[280px] sm:h-[280px] flex items-center justify-center">
                    {!! $qrSvg !!}
                </div>
                <p class="text-slate-800 text-[10px] sm:text-[11px] font-mono mt-3 font-semibold tracking-wider flex items-center justify-center gap-1">
                    <i class="fa-solid fa-shield-halved text-indigo-600"></i> SCAN DENGAN KAMERA HP
                </p>
            </div>

            <!-- 3-Digit PIN Display Box -->
            <div class="bg-gradient-to-b from-indigo-950/80 to-slate-950 border-2 border-indigo-500/40 rounded-3xl p-6 text-center shadow-2xl min-w-[280px] space-y-3">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase bg-amber-500/20 text-amber-300 border border-amber-500/30 tracking-wider">
                    <i class="fa-solid fa-key"></i> PIN PRESENSI 3 DIGIT
                </div>
                
                <p class="text-xs text-slate-300">Masukkan 3-digit PIN ini saat presensi:</p>
                
                <div class="flex justify-center items-center gap-2.5 py-2" id="pin-container">
                    @php $pinDigits = str_split($pin3Digit); @endphp
                    @foreach($pinDigits as $index => $digit)
                        <span id="pin-digit-{{ $index }}" class="w-14 h-16 sm:w-16 sm:h-20 bg-slate-900 border-2 border-indigo-500/60 rounded-2xl flex items-center justify-center text-3xl sm:text-4xl font-extrabold font-mono text-indigo-400 shadow-lg shadow-indigo-500/20">
                            {{ $digit }}
                        </span>
                    @endforeach
                </div>

                <!-- 30-Second Progress Bar & Countdown -->
                <div class="space-y-1.5 pt-2">
                    <div class="flex justify-between text-[11px] font-semibold text-slate-400">
                        <span>Ganti PIN berikutnya:</span>
                        <span id="countdown-text" class="text-amber-400 font-mono font-bold">{{ $remainingSeconds }} detik</span>
                    </div>
                    <div class="w-full bg-slate-900 rounded-full h-2.5 overflow-hidden border border-slate-800">
                        <div id="countdown-bar" class="bg-gradient-to-r from-amber-500 via-indigo-500 to-emerald-500 h-full transition-all duration-1000" style="width: {{ ($remainingSeconds / 30) * 100 }}%"></div>
                    </div>
                </div>
            </div>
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
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> 30s Auto OTP
                </span>
            </div>
        </div>

        <p class="text-xs text-slate-400 mt-6">Arahkan kamera HP ke QR Code di atas, lalu masukkan 3-digit PIN yang sedang tampil di layar untuk menyimpan presensi.</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const countElement = document.getElementById('liveCount');
        const qrContainer = document.getElementById('qrSvgContainer');
        const countdownText = document.getElementById('countdown-text');
        const countdownBar = document.getElementById('countdown-bar');
        const pollUrl = "{{ route('events.attendance-count', $event->id) }}";
        
        let currentToken = "";
        let currentPin = "{{ $pin3Digit }}";

        function updatePinDigits(pinStr) {
            const digits = pinStr.split('');
            for (let i = 0; i < 3; i++) {
                const el = document.getElementById(`pin-digit-${i}`);
                if (el && digits[i] !== undefined) {
                    if (el.innerText !== digits[i]) {
                        el.innerText = digits[i];
                        el.classList.add('animate-bounce-short');
                        setTimeout(() => el.classList.remove('animate-bounce-short'), 500);
                    }
                }
            }
        }

        function pollData() {
            fetch(pollUrl)
                .then(response => response.json())
                .then(data => {
                    if (data && data.count !== undefined) {
                        countElement.textContent = data.count;
                    }
                    if (data && data.remaining_seconds !== undefined) {
                        countdownText.innerText = data.remaining_seconds + ' detik';
                        const pct = (data.remaining_seconds / 30) * 100;
                        countdownBar.style.width = pct + '%';
                    }
                    if (data && data.pin_3digit && data.pin_3digit !== currentPin) {
                        currentPin = data.pin_3digit;
                        updatePinDigits(currentPin);
                    }
                    if (data && data.qr_token && data.qr_token !== currentToken && data.qr_svg) {
                        currentToken = data.qr_token;
                        qrContainer.innerHTML = data.qr_svg;
                    }
                    if (data && data.is_active !== undefined) {
                        const statusBadge = document.getElementById('statusBadge');
                        const statusPing = document.getElementById('statusPing');
                        const statusText = document.getElementById('statusText');
                        if (statusBadge && statusPing && statusText) {
                            if (data.is_active) {
                                statusBadge.className = 'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider border bg-emerald-500/10 text-emerald-400 border-emerald-500/30';
                                statusPing.className = 'w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping';
                            } else {
                                statusBadge.className = 'inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider border bg-rose-500/10 text-rose-400 border-rose-500/30';
                                statusPing.className = 'w-2.5 h-2.5 rounded-full bg-rose-400';
                            }
                            statusText.innerText = data.is_active_text || (data.is_active ? 'SESI PRESENSI AKTIF' : 'KEGIATAN NON-AKTIF');
                        }
                    }
                })
                .catch(err => console.log('Polling fetch error:', err));
        }

        // Poll every 1 second for instant countdown bar & smooth OTP rotation
        setInterval(pollData, 1000);
    });
</script>
@endpush
