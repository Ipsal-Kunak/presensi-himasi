<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pendaftaran Data Diri Anggota - HIMASI Presensi</title>
    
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

    <div class="max-w-lg w-full bg-slate-950/90 border border-slate-800 rounded-3xl p-6 sm:p-8 backdrop-blur-xl shadow-2xl relative overflow-hidden my-6">
        <!-- Glowing Background Effects -->
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-violet-500/20 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Header -->
        <div class="text-center mb-6">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-tr from-indigo-500 to-violet-500 flex items-center justify-center text-white font-bold text-2xl shadow-lg shadow-indigo-500/30 mb-3">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h1 class="text-xs font-bold text-indigo-400 tracking-widest uppercase">Registrasi Anggota HIMASI</h1>
            <h2 class="text-xl sm:text-2xl font-extrabold text-white mt-1">Formulir Data Diri Anggota</h2>
            <p class="text-xs text-slate-400 mt-1">
                Lengkapi data Anda di bawah ini agar terdaftar langsung di database presensi.
            </p>

            @if ($event)
                <div class="mt-3 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/30 text-indigo-300 text-xs font-medium">
                    <i class="fa-solid fa-calendar-check text-indigo-400"></i>
                    <span>Untuk Kegiatan: <strong>{{ $event->name }}</strong></span>
                </div>
            @endif
        </div>

        <!-- Form Validation Errors -->
        @if ($errors->any())
            <div class="p-4 mb-6 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs space-y-1">
                <p class="font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i> Terjadi kesalahan input:
                </p>
                <ul class="list-disc list-inside space-y-0.5 pl-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('presensi.register.submit') }}" method="POST" class="space-y-4">
            @csrf

            @if ($qr_token)
                <input type="hidden" name="qr_token" value="{{ $qr_token }}">
            @endif

            <!-- Nama Lengkap -->
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                    Nama Lengkap <span class="text-rose-400">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                        <i class="fa-solid fa-user text-sm"></i>
                    </div>
                    <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="Masukkan Nama Lengkap"
                           class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 text-xs sm:text-sm focus:outline-none focus:border-indigo-500 transition">
                </div>
            </div>

            <!-- NIM & Kode Presensi Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- NIM -->
                <div>
                    <label for="nim" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                        NIM <span class="text-rose-400">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-solid fa-id-card text-sm"></i>
                        </div>
                        <input type="text" name="nim" id="nim" required value="{{ old('nim') }}" placeholder="Contoh: 2026101003"
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 text-xs sm:text-sm focus:outline-none focus:border-indigo-500 transition">
                    </div>
                </div>

                <!-- Kode Presensi 3 Angka -->
                <div>
                    <label for="kode_presensi" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                        Kode Presensi (3 Angka)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-solid fa-key text-sm"></i>
                        </div>
                        <input type="text" name="kode_presensi" id="kode_presensi" maxlength="3" pattern="[0-9]{3}" inputmode="numeric" value="{{ old('kode_presensi', $prefilled_code) }}" placeholder="cth: 003"
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 text-xs sm:text-sm font-mono tracking-widest focus:outline-none focus:border-indigo-500 transition">
                    </div>
                    <p class="text-[10px] text-slate-500 mt-1">Kosongkan jika ingin dibuatkan otomatis oleh sistem.</p>
                </div>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                    Email <span class="text-rose-400">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                        <i class="fa-solid fa-envelope text-sm"></i>
                    </div>
                    <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="email.anda@himasi.org"
                           class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 text-xs sm:text-sm focus:outline-none focus:border-indigo-500 transition">
                </div>
            </div>

            <!-- Divisi & No HP Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Divisi -->
                <div>
                    <label for="division_id" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                        Divisi <span class="text-rose-400">*</span>
                    </label>
                    <select name="division_id" id="division_id" required class="w-full px-4 py-3 rounded-xl bg-slate-900 border border-slate-800 text-white text-xs sm:text-sm focus:outline-none focus:border-indigo-500 transition">
                        <option value="">-- Pilih Divisi --</option>
                        @foreach ($divisions as $div)
                            <option value="{{ $div->id }}" {{ old('division_id') == $div->id ? 'selected' : '' }}>
                                {{ $div->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- No WhatsApp / HP -->
                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                        No. WhatsApp / HP
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-solid fa-phone text-sm"></i>
                        </div>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="08123456789"
                               class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-900 border border-slate-800 text-white placeholder-slate-500 text-xs sm:text-sm focus:outline-none focus:border-indigo-500 transition">
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full mt-2 py-3.5 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-extrabold text-sm shadow-lg shadow-indigo-600/40 transition transform active:scale-95 flex items-center justify-center gap-2">
                <i class="fa-solid fa-cloud-arrow-up text-lg"></i> SIMPAN DATA DIRI & PRESENSI
            </button>
        </form>

        <div class="mt-6 text-center border-t border-slate-800/80 pt-4 flex items-center justify-between">
            @if ($qr_token)
                <a href="{{ route('presensi.show', $qr_token) }}" class="text-xs text-indigo-400 hover:underline flex items-center gap-1">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Presensi
                </a>
            @else
                <a href="{{ route('login') }}" class="text-xs text-indigo-400 hover:underline flex items-center gap-1">
                    <i class="fa-solid fa-right-to-bracket"></i> Login Akun
                </a>
            @endif
            <p class="text-[11px] text-slate-500">&copy; {{ date('Y') }} HIMASI System</p>
        </div>
    </div>

</body>
</html>
