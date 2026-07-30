@extends('layouts.admin')

@section('title', 'Mode Scanner Panitia')
@section('header', 'Live Gate Scanner - ' . $event->name)

@section('content')
<div class="space-y-6">
    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-indigo-900/80 via-slate-900 to-purple-900/80 border border-indigo-500/30 rounded-2xl p-6 relative overflow-hidden backdrop-blur-md flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 uppercase">GATE SCANNER OPERATOR</span>
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            </div>
            <h2 class="text-xl font-extrabold text-white mt-1">{{ $event->name }}</h2>
            <p class="text-xs text-slate-400 mt-0.5">
                <i class="fa-solid fa-location-dot text-indigo-400 mr-1"></i>{{ $event->location }} &bull;
                <i class="fa-regular fa-clock text-indigo-400 ml-1 mr-1"></i>{{ $event->start_time->format('H:i') }} - {{ $event->end_time->format('H:i') }} WIB
            </p>
        </div>

        <div class="flex items-center gap-3">
            <div class="bg-slate-950/80 px-4 py-2 rounded-xl border border-indigo-500/30 text-center">
                <p class="text-[10px] text-slate-400 uppercase font-semibold">Total Hadir</p>
                <p class="text-2xl font-extrabold text-emerald-400" id="live-count">{{ $attendanceCount }}</p>
            </div>
            <a href="{{ route('events.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 font-semibold text-xs border border-slate-800 transition">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Scanner & Log Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Camera Scanner Area (7 cols) -->
        <div class="lg:col-span-7 space-y-4">
            <div class="bg-slate-950/70 border border-slate-800 rounded-2xl p-6 backdrop-blur-md relative overflow-hidden">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-camera text-indigo-400"></i> Kamera Scanner Live
                    </h3>
                    <select id="camera-select" class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800 text-white text-xs focus:outline-none focus:border-indigo-500">
                        <option value="">Memuat Daftar Kamera...</option>
                    </select>
                </div>

                <!-- Live Camera Frame Container -->
                <div class="relative bg-slate-900 rounded-xl overflow-hidden border-2 border-dashed border-indigo-500/30 min-h-[300px] flex items-center justify-center">
                    <div id="reader" class="w-full"></div>
                    
                    <!-- Alert Toast Overlay -->
                    <div id="scan-feedback-toast" class="hidden absolute inset-0 z-20 flex flex-col items-center justify-center p-6 text-center backdrop-blur-md transition duration-300">
                        <div id="feedback-icon" class="w-16 h-16 rounded-2xl flex items-center justify-center text-3xl mb-3 shadow-xl"></div>
                        <h4 id="feedback-title" class="text-xl font-extrabold text-white"></h4>
                        <p id="feedback-desc" class="text-sm mt-1 font-medium"></p>
                    </div>
                </div>

                <div class="mt-4 flex gap-3">
                    <button type="button" id="btn-toggle-camera" class="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-lg shadow-indigo-600/30 transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-power-off"></i> Mulai Scanner Kamera
                    </button>
                </div>
            </div>
        </div>

        <!-- Recent Scan Log (5 cols) -->
        <div class="lg:col-span-5 bg-slate-950/70 border border-slate-800 rounded-2xl p-6 backdrop-blur-md flex flex-col">
            <h3 class="text-base font-bold text-white mb-4 flex items-center justify-between">
                <span><i class="fa-solid fa-list-check text-indigo-400 mr-2"></i>Log Presensi Masuk</span>
                <span class="text-xs text-slate-400 font-normal">Realtime</span>
            </h3>

            <div id="scan-log-container" class="space-y-3 flex-1 overflow-y-auto max-h-[460px] pr-1">
                @forelse($recentAttendances as $attendance)
                    <div class="p-3 bg-slate-900/60 rounded-xl border border-slate-800 flex justify-between items-center">
                        <div>
                            <p class="text-xs font-bold text-white">{{ $attendance->member?->user?->name ?? 'Anggota' }}</p>
                            <p class="text-[10px] text-slate-400 font-mono">NIM: {{ $attendance->member?->nim }}</p>
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $attendance->status === 'hadir' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-amber-500/20 text-amber-400' }}">
                                {{ $attendance->status }}
                            </span>
                            <p class="text-[10px] text-slate-500 mt-0.5">{{ $attendance->checked_in_at?->format('H:i:s') }} WIB</p>
                        </div>
                    </div>
                @empty
                    <div id="empty-log-msg" class="text-center py-12 text-slate-500 text-xs">
                        Belum ada presensi yang di-scan pada sesi ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- HTML5 QR Code Scanner Library -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let html5QrCode = null;
    let isScanning = false;
    let isProcessing = false;

    const btnToggle = document.getElementById('btn-toggle-camera');
    const cameraSelect = document.getElementById('camera-select');
    const feedbackToast = document.getElementById('scan-feedback-toast');
    const feedbackIcon = document.getElementById('feedback-icon');
    const feedbackTitle = document.getElementById('feedback-title');
    const feedbackDesc = document.getElementById('feedback-desc');
    const liveCount = document.getElementById('live-count');
    const scanLogContainer = document.getElementById('scan-log-container');

    // Audio Feedback Beeps
    const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    
    function playBeep(isSuccess) {
        if (audioCtx.state === 'suspended') {
            audioCtx.resume();
        }
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.connect(gain);
        gain.connect(audioCtx.destination);

        if (isSuccess) {
            osc.frequency.setValueAtTime(520, audioCtx.currentTime);
            osc.frequency.exponentialRampToValueAtTime(880, audioCtx.currentTime + 0.15);
            gain.gain.setValueAtTime(0.3, audioCtx.currentTime);
            osc.start();
            osc.stop(audioCtx.currentTime + 0.2);
        } else {
            osc.type = 'sawtooth';
            osc.frequency.setValueAtTime(220, audioCtx.currentTime);
            gain.gain.setValueAtTime(0.3, audioCtx.currentTime);
            osc.start();
            osc.stop(audioCtx.currentTime + 0.3);
        }
    }

    // Populate Available Cameras
    Html5Qrcode.getCameras().then(devices => {
        if (devices && devices.length) {
            cameraSelect.innerHTML = '';
            devices.forEach((device, index) => {
                const opt = document.createElement('option');
                opt.value = device.id;
                opt.text = device.label || `Kamera ${index + 1}`;
                cameraSelect.appendChild(opt);
            });
        } else {
            cameraSelect.innerHTML = '<option value="">Tidak ada kamera terdeteksi</option>';
        }
    }).catch(err => {
        cameraSelect.innerHTML = '<option value="">Gagal memuat kamera</option>';
    });

    // Toggle Start/Stop Scanner
    btnToggle.addEventListener('click', function() {
        if (isScanning) {
            stopScanner();
        } else {
            startScanner();
        }
    });

    function startScanner() {
        const cameraId = cameraSelect.value;
        if (!cameraId) {
            alert('Silakan pilih kamera terlebih dahulu.');
            return;
        }

        html5QrCode = new Html5Qrcode("reader");
        html5QrCode.start(
            cameraId,
            { fps: 10, qrbox: { width: 250, height: 250 } },
            onScanSuccess,
            onScanError
        ).then(() => {
            isScanning = true;
            btnToggle.innerHTML = '<i class="fa-solid fa-stop text-rose-400"></i> Hentikan Scanner Kamera';
            btnToggle.className = 'flex-1 py-2.5 rounded-xl bg-rose-600/30 hover:bg-rose-600/40 text-rose-300 font-bold text-xs border border-rose-500/40 transition flex items-center justify-center gap-2';
        }).catch(err => {
            alert('Gagal membuka kamera: ' + err);
        });
    }

    function stopScanner() {
        if (html5QrCode && isScanning) {
            html5QrCode.stop().then(() => {
                isScanning = false;
                btnToggle.innerHTML = '<i class="fa-solid fa-power-off"></i> Mulai Scanner Kamera';
                btnToggle.className = 'flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-lg shadow-indigo-600/30 transition flex items-center justify-center gap-2';
            });
        }
    }

    function onScanSuccess(decodedText) {
        if (isProcessing) return;
        isProcessing = true;
        sendAttendanceRequest({ qr_code: decodedText });
    }

    function onScanError(errorMessage) {
        // Continuous scan error ignored
    }


    // Send Scan AJAX Request to Server
    function sendAttendanceRequest(payload) {
        fetch("{{ route('events.scanner.submit', $event->id) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(res => {
            if (res.success) {
                showFeedback(true, 'PRESENSI SUCCESS!', res.message, res.data);
                liveCount.innerText = res.attendance_count;
                appendLogFeed(res.data);
                playBeep(true);
            } else {
                showFeedback(false, 'PRESENSI GAGAL!', res.message);
                playBeep(false);
            }
        })
        .catch(err => {
            showFeedback(false, 'SYSTEM ERROR!', 'Gagal menghubungi server.');
            playBeep(false);
        })
        .finally(() => {
            setTimeout(() => {
                hideFeedback();
                isProcessing = false;
            }, 2000);
        });
    }

    function showFeedback(isSuccess, title, message, data = null) {
        feedbackToast.classList.remove('hidden');
        if (isSuccess) {
            feedbackToast.className = 'absolute inset-0 z-20 flex flex-col items-center justify-center p-6 text-center bg-slate-950/90 backdrop-blur-md transition duration-300';
            feedbackIcon.className = 'w-16 h-16 rounded-2xl bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center text-3xl mb-3 shadow-xl shadow-emerald-500/20';
            feedbackIcon.innerHTML = '<i class="fa-solid fa-circle-check"></i>';
            feedbackTitle.className = 'text-xl font-extrabold text-emerald-400';
            feedbackTitle.innerText = title;
            feedbackDesc.innerHTML = `<span class="font-bold text-white text-base">${data?.member_name || ''}</span><br><span class="text-xs text-indigo-300">NIM: ${data?.nim || ''} &bull; Status: ${data?.status.toUpperCase() || ''}</span>`;
        } else {
            feedbackToast.className = 'absolute inset-0 z-20 flex flex-col items-center justify-center p-6 text-center bg-slate-950/90 backdrop-blur-md transition duration-300';
            feedbackIcon.className = 'w-16 h-16 rounded-2xl bg-rose-500/20 text-rose-400 border border-rose-500/30 flex items-center justify-center text-3xl mb-3 shadow-xl shadow-rose-500/20';
            feedbackIcon.innerHTML = '<i class="fa-solid fa-circle-xmark"></i>';
            feedbackTitle.className = 'text-xl font-extrabold text-rose-400';
            feedbackTitle.innerText = title;
            feedbackDesc.innerText = message;
        }
    }

    function hideFeedback() {
        feedbackToast.classList.add('hidden');
    }

    function appendLogFeed(data) {
        const emptyMsg = document.getElementById('empty-log-msg');
        if (emptyMsg) emptyMsg.remove();

        const badgeColor = data.status === 'hadir' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-amber-500/20 text-amber-400';

        const item = document.createElement('div');
        item.className = 'p-3 bg-slate-900/90 rounded-xl border border-indigo-500/30 flex justify-between items-center animate-bounce-short';
        item.innerHTML = `
            <div>
                <p class="text-xs font-bold text-white">${data.member_name}</p>
                <p class="text-[10px] text-slate-400 font-mono">NIM: ${data.nim}</p>
            </div>
            <div class="text-right">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase ${badgeColor}">${data.status}</span>
                <p class="text-[10px] text-slate-500 mt-0.5">${data.checked_in_at} WIB</p>
            </div>
        `;
        scanLogContainer.insertBefore(item, scanLogContainer.firstChild);
    }
});
</script>
@endpush
