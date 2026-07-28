<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Presensi Digital - {{ $event->name }}</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN & FontAwesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-900 text-slate-100 font-sans min-h-screen flex items-center justify-center p-4 antialiased">

    <div class="max-w-md w-full bg-slate-950/80 border border-slate-800 rounded-3xl p-6 sm:p-8 backdrop-blur-xl shadow-2xl relative overflow-hidden my-auto">
        <!-- Glowing Ambient Lighting -->
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-violet-500/20 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Header Brand -->
        <div class="text-center mb-6">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-tr from-indigo-500 to-violet-500 flex items-center justify-center text-white font-bold text-2xl shadow-lg shadow-indigo-500/30 mb-3">
                <i class="fa-solid fa-qrcode"></i>
            </div>
            <h1 class="text-xs font-bold text-indigo-400 tracking-widest uppercase">Presensi Digital HIMASI</h1>
            <h2 class="text-xl sm:text-2xl font-extrabold text-white mt-1">{{ $event->name }}</h2>
            <p class="text-xs text-slate-400 mt-1">
                <i class="fa-solid fa-location-dot text-indigo-400 mr-1"></i>{{ $event->location }} &bull;
                <i class="fa-regular fa-clock text-indigo-400 ml-1 mr-1"></i>{{ $event->start_time->format('H:i') }} - {{ $event->end_time->format('H:i') }} WIB
            </p>
        </div>

        <!-- Active Validation Check -->
        @if (! $event->isActive())
            <div class="p-5 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-center space-y-2">
                <i class="fa-solid fa-clock-rotate-left text-4xl mb-1"></i>
                <h3 class="font-bold text-base">Kegiatan Telah Berakhir</h3>
                <p class="text-xs text-slate-400">Sesi presensi untuk kegiatan ini telah ditutup atau belum dimulai.</p>
            </div>
        @else
            <!-- Flash Success Alert -->
            @if (session('success'))
                <div class="p-5 mb-6 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-center space-y-2">
                    <i class="fa-solid fa-circle-check text-4xl text-emerald-400"></i>
                    <h3 class="font-extrabold text-base">Presensi Berhasil!</h3>
                    <p class="text-xs text-slate-300">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Flash Error Alert & Registration Offer -->
            @if (session('error'))
                <div class="p-5 mb-6 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-center space-y-3">
                    <i class="fa-solid fa-circle-xmark text-4xl text-rose-400"></i>
                    <h3 class="font-extrabold text-base">Gagal Presensi</h3>
                    <p class="text-xs text-slate-300">{{ session('error') }}</p>

                    @if (session('show_register_link'))
                        <div class="pt-2 border-t border-rose-500/20">
                            <p class="text-xs text-slate-300 font-semibold mb-3">Data Anda belum ada di database?</p>
                            <a href="{{ route('presensi.register', ['qr_token' => $event->qr_token, 'code' => session('unregistered_code')]) }}"
                               class="inline-flex items-center justify-center gap-2 w-full py-3 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-lg shadow-indigo-600/30 transition">
                                <i class="fa-solid fa-user-plus text-sm"></i> ISI DATA DIRI & DAFTAR ANGGOTA BARU
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            @if ($alreadyAttended)
                <div class="p-5 rounded-2xl bg-indigo-500/10 border border-indigo-500/30 text-center space-y-3">
                    <div class="w-12 h-12 mx-auto rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                    <h3 class="font-bold text-white text-base">Anda Sudah Melakukan Presensi</h3>
                    <p class="text-xs text-slate-300">
                        Waktu Presensi: <span class="font-bold text-indigo-400">{{ $attendanceRecord->checked_in_at?->format('d M Y H:i:s') }} WIB</span>
                    </p>
                </div>
            @else
                <form action="{{ route('presensi.submit', $event->qr_token) }}" method="POST" class="space-y-5">
                    @csrf

                    @if ($member)
                        <!-- Logged-in member confirmation -->
                        <div class="p-4 rounded-2xl bg-slate-900 border border-slate-800 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold text-sm">
                                {{ strtoupper(substr($member->user?->name ?? 'A', 0, 2)) }}
                            </div>
                            <div class="truncate flex-1">
                                <p class="text-[10px] text-slate-400 font-semibold uppercase">Konfirmasi Anggota Login:</p>
                                <p class="text-sm font-bold text-white truncate">{{ $member->user?->name }}</p>
                                <p class="text-xs font-mono text-indigo-400">Kode: {{ $member->kode_presensi ?? 'N/A' }} &bull; NIM: {{ $member->nim }}</p>
                            </div>
                        </div>
                    @else
                        <!-- 3-Digit Attendance Code Input -->
                        <div class="bg-slate-900/90 border border-slate-800 p-5 rounded-2xl space-y-3 text-center">
                            <label for="kode_presensi" class="block text-xs font-bold text-indigo-400 uppercase tracking-wider">
                                Masukkan Kode Presensi (3 Angka)
                            </label>
                            
                            <div class="flex justify-center">
                                <input type="text" 
                                       name="kode_presensi" 
                                       id="kode_presensi" 
                                       maxlength="3" 
                                       pattern="[0-9]{3}"
                                       inputmode="numeric"
                                       required
                                       autofocus
                                       placeholder="000" 
                                       class="w-40 text-center py-3 text-3xl font-extrabold font-mono tracking-[0.3em] bg-slate-950 border-2 border-indigo-500/50 text-indigo-400 rounded-2xl focus:outline-none focus:border-indigo-400 focus:ring-4 focus:ring-indigo-500/20 shadow-inner">
                            </div>
                            
                            <p class="text-[11px] text-slate-400">
                                Masukkan 3 digit angka unik anggota Anda.
                            </p>
                        </div>

                        <!-- Dropdown Fallback Optional Toggle -->
                        <div x-data="{ openDropdown: false }">
                            <button type="button" @click="openDropdown = !openDropdown" class="text-[11px] text-slate-400 hover:text-indigo-400 underline flex items-center justify-center gap-1 mx-auto">
                                <span>Pilih nama anggota dari daftar</span>
                                <i class="fa-solid fa-chevron-down text-[10px]"></i>
                            </button>

                            <div x-show="openDropdown" class="mt-3">
                                <label for="member_id" class="block text-[11px] font-semibold text-slate-400 uppercase mb-1">Daftar Anggota Aktif</label>
                                <select name="member_id" id="member_id" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-800 text-white text-xs focus:outline-none focus:border-indigo-500">
                                    <option value="">-- Atau Pilih Nama Anggota --</option>
                                    @foreach($members as $m)
                                        <option value="{{ $m->id }}">
                                            {{ $m->user?->name }} (Kode: {{ $m->kode_presensi ?? 'N/A' }} - NIM: {{ $m->nim }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif

                    <input type="hidden" name="status" value="hadir">

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-extrabold text-sm shadow-lg shadow-indigo-600/40 transition transform active:scale-95 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-circle-check text-lg"></i> SIMPAN PRESENSI SEKARANG
                    </button>
                </form>

                <!-- Link to Self-Registration for New Members -->
                <div class="mt-5 text-center bg-slate-900/50 p-3 rounded-xl border border-slate-800/80">
                    <p class="text-xs text-slate-400">
                        Belum punya Kode Presensi / Data belum terdaftar?
                    </p>
                    <a href="{{ route('presensi.register', ['qr_token' => $event->qr_token]) }}" class="inline-block mt-1 text-xs font-bold text-indigo-400 hover:text-indigo-300 underline">
                        <i class="fa-solid fa-user-plus mr-1"></i> Isi Data Diri Anggota Baru Disini
                    </a>
                </div>
            @endif
        @endif

        <div class="mt-6 text-center border-t border-slate-800/80 pt-4 flex items-center justify-between">
            <a href="{{ route('login') }}" class="text-[11px] text-slate-400 hover:text-indigo-400">
                <i class="fa-solid fa-lock mr-1"></i> Login Admin
            </a>
            <p class="text-[11px] text-slate-500">&copy; {{ date('Y') }} HIMASI System</p>
        </div>
    </div>

    <!-- Alpine JS for simple collapsible -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
