<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Presensi Digital HIMASI') - HIMASI 2026</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FontAwesome & Chart.js -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Alpine JS for mobile menu interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-slate-900 text-slate-100 font-sans min-h-screen flex flex-col antialiased" x-data="{ mobileMenuOpen: false }">

    <div class="flex flex-1 min-h-screen">
        <!-- Desktop Sidebar Navigation (hidden on mobile) -->
        <aside
            class="w-64 bg-slate-950/80 backdrop-blur-md border-r border-slate-800 flex-col justify-between hidden md:flex sticky top-0 h-screen z-30">
            <div>
                <!-- Brand Header -->
                <div class="p-6 border-b border-slate-800 flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo HIMASI"
                        class="w-10 h-10 object-contain rounded-xl shadow-md">
                    <div>
                        <h1 class="font-extrabold text-white text-base tracking-wide">PRESENSI HIMASI</h1>
                        <p class="text-xs text-indigo-400 font-medium">Sistem Presensi Digital</p>
                    </div>
                </div>

                <!-- Navigation Links -->
                <nav class="p-4 space-y-1">
                    @if (Auth::user()?->isAdmin())
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('dashboard') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900' }}">
                            <i class="fa-solid fa-chart-pie text-base w-5"></i>
                            Dashboard Admin
                        </a>

                        <a href="{{ route('divisions.index') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('divisions.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900' }}">
                            <i class="fa-solid fa-sitemap text-base w-5"></i>
                            Data Divisi
                        </a>

                        <a href="{{ route('members.index') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('members.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900' }}">
                            <i class="fa-solid fa-users text-base w-5"></i>
                            Data Anggota
                        </a>

                        <a href="{{ route('events.index') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('events.index') || request()->routeIs('events.create') || request()->routeIs('events.edit') || request()->routeIs('events.qr') || request()->routeIs('events.scanner') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900' }}">
                            <i class="fa-solid fa-calendar-check text-base w-5"></i>
                            Kegiatan & QR
                        </a>

                        <a href="{{ route('events.calendar') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('events.calendar') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900' }}">
                            <i class="fa-solid fa-calendar-days text-base w-5"></i>
                            Kalender Kegiatan
                        </a>

                        <a href="{{ route('history.index') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('history.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900' }}">
                            <i class="fa-solid fa-clock-rotate-left text-base w-5"></i>
                            Riwayat Presensi
                        </a>
                    @else
                        <a href="{{ route('member.dashboard') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('member.dashboard') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900' }}">
                            <i class="fa-solid fa-user-gear text-base w-5"></i>
                            Dashboard Saya
                        </a>
                    @endif
                </nav>
            </div>

            <!-- User Profile & Logout -->
            <div class="p-4 border-t border-slate-800">
                <div class="flex items-center gap-3 px-3 py-2 bg-slate-900/60 rounded-xl mb-3 border border-slate-800">
                    <div
                        class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-bold text-xs">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
                    </div>
                    <div class="truncate">
                        <p class="text-xs font-semibold text-white truncate">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-[10px] text-slate-400 truncate">{{ Auth::user()->email ?? 'admin@himasi.org' }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold text-rose-400 bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/20 transition">
                        <i class="fa-solid fa-right-from-bracket"></i> Keluar System
                    </button>
                </form>
            </div>
        </aside>

        <!-- Mobile Drawer Navigation (Slide-over overlay) -->
        <div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 z-50 flex md:hidden" role="dialog" aria-modal="true">
            <!-- Overlay backdrop -->
            <div x-show="mobileMenuOpen" x-transition:enter="transition-opacity ease-linear duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" @click="mobileMenuOpen = false"
                class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm"></div>

            <!-- Slide-in Panel -->
            <div x-show="mobileMenuOpen" x-transition:enter="transition ease-in-out duration-300 transform"
                x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in-out duration-300 transform"
                x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
                class="relative flex-1 flex flex-col max-w-xs w-full bg-slate-950 border-r border-slate-800">

                <!-- Close Button -->
                <div class="p-4 border-b border-slate-800 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo HIMASI"
                            class="w-8 h-8 object-contain rounded-lg">
                        <span class="font-extrabold text-white text-sm">HIMASI PRESENSI</span>
                    </div>
                    <button @click="mobileMenuOpen = false"
                        class="p-2 rounded-lg bg-slate-900 text-slate-400 hover:text-white">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <!-- Navigation Links Mobile -->
                <nav class="p-4 space-y-1 flex-1 overflow-y-auto">
                    @if (Auth::user()?->isAdmin())
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('dashboard') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900' }}">
                            <i class="fa-solid fa-chart-pie text-base w-5"></i>
                            Dashboard Admin
                        </a>

                        <a href="{{ route('divisions.index') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('divisions.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900' }}">
                            <i class="fa-solid fa-sitemap text-base w-5"></i>
                            Data Divisi
                        </a>

                        <a href="{{ route('members.index') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('members.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900' }}">
                            <i class="fa-solid fa-users text-base w-5"></i>
                            Data Anggota
                        </a>

                        <a href="{{ route('events.index') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('events.index') || request()->routeIs('events.create') || request()->routeIs('events.edit') || request()->routeIs('events.qr') || request()->routeIs('events.scanner') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900' }}">
                            <i class="fa-solid fa-calendar-check text-base w-5"></i>
                            Kegiatan & QR
                        </a>

                        <a href="{{ route('events.calendar') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('events.calendar') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900' }}">
                            <i class="fa-solid fa-calendar-days text-base w-5"></i>
                            Kalender Kegiatan
                        </a>

                        <a href="{{ route('history.index') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('history.*') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900' }}">
                            <i class="fa-solid fa-clock-rotate-left text-base w-5"></i>
                            Riwayat Presensi
                        </a>
                    @else
                        <a href="{{ route('member.dashboard') }}"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium text-sm transition {{ request()->routeIs('member.dashboard') ? 'bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-900' }}">
                            <i class="fa-solid fa-user-gear text-base w-5"></i>
                            Dashboard Saya
                        </a>
                    @endif
                </nav>

                <!-- User Info Mobile -->
                <div class="p-4 border-t border-slate-800">
                    <div
                        class="flex items-center gap-3 px-3 py-2 bg-slate-900/60 rounded-xl mb-3 border border-slate-800">
                        <div
                            class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-bold text-xs">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
                        </div>
                        <div class="truncate">
                            <p class="text-xs font-semibold text-white truncate">{{ Auth::user()->name ?? 'Admin' }}
                            </p>
                            <p class="text-[10px] text-slate-400 truncate">
                                {{ Auth::user()->email ?? 'admin@himasi.org' }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold text-rose-400 bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/20 transition">
                            <i class="fa-solid fa-right-from-bracket"></i> Keluar System
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Navbar -->
            <header
                class="h-16 bg-slate-950/60 backdrop-blur-md border-b border-slate-800 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-40">
                <div class="flex items-center gap-3">
                    <!-- Mobile Hamburger Button -->
                    <button @click="mobileMenuOpen = true"
                        class="p-2 rounded-xl bg-slate-900 border border-slate-800 text-slate-300 hover:text-white md:hidden focus:outline-none">
                        <i class="fa-solid fa-bars text-base"></i>
                    </button>

                    <h2 class="text-base sm:text-lg font-bold text-white tracking-tight truncate">
                        @yield('header', 'Dashboard')
                    </h2>
                </div>

                <div class="flex items-center gap-3">
                    <span
                        class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full text-[11px] sm:text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="hidden sm:inline">Admin System</span> Active
                    </span>
                </div>
            </header>

            <!-- Page Body -->
            <main class="p-4 sm:p-6 md:p-8 flex-1">
                <!-- Notifications / Flash Alerts -->
                @if (session('success'))
                    <div
                        class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 flex items-center gap-3 shadow-lg">
                        <i class="fa-solid fa-circle-check text-xl"></i>
                        <span class="text-xs sm:text-sm font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div
                        class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-400 flex items-center gap-3 shadow-lg">
                        <i class="fa-solid fa-circle-exclamation text-xl"></i>
                        <span class="text-xs sm:text-sm font-medium">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="p-4 border-t border-slate-800/80 text-center text-xs text-slate-500 bg-slate-950/40">
                &copy; {{ date('Y') }} HIMASI
                Developed by Ipsal S Kunak.
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
