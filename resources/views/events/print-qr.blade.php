<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR Presensi - {{ $event->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { background: white !important; color: black !important; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex items-center justify-center p-6">
    <div class="max-w-xl w-full bg-white border-2 border-slate-900 rounded-3xl p-8 text-center shadow-xl relative">
        <button onclick="window.print()" class="no-print absolute top-6 right-6 px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl shadow-lg hover:bg-indigo-700 transition">
            <i class="fa-solid fa-print"></i> Cetak / Print Poster
        </button>

        <div class="mb-6 border-b-2 border-slate-900 pb-4">
            <h2 class="text-2xl font-black tracking-widest text-indigo-900">PRESENSI DIGITAL HIMASI</h2>
            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">Himpunan Mahasiswa Sistem Informasi</p>
        </div>

        <h1 class="text-3xl font-extrabold text-slate-900 mb-3">{{ $event->name }}</h1>
        <p class="text-sm font-semibold text-slate-700 mb-6">
            Lokasi: {{ $event->location }}<br>
            Waktu: {{ $event->start_time->format('d M Y (H:i') }} - {{ $event->end_time->format('H:i') }} WIB)
        </p>

        <div class="inline-block p-4 bg-white border-4 border-slate-900 rounded-2xl mb-6">
            <div class="w-[380px] h-[380px] flex items-center justify-center">
                {!! $qrSvg !!}
            </div>
        </div>

        <div class="bg-slate-100 p-4 rounded-xl border border-slate-300">
            <p class="text-sm font-bold text-slate-900">Petunjuk Presensi:</p>
            <ol class="text-xs text-slate-700 text-left list-decimal list-inside space-y-1 mt-1">
                <li>Buka kamera atau aplikasi pemindai QR di HP Anda.</li>
                <li>Arahkan ke QR Code di atas.</li>
                <li>Buka tautan yang muncul dan konfirmasi kehadiran Anda.</li>
            </ol>
        </div>
    </div>
</body>
</html>
