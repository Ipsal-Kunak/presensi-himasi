@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Ringkasan Presensi')

@section('content')
<div class="space-y-6">
    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Total Events -->
        <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-6 relative overflow-hidden backdrop-blur-md">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Kegiatan</p>
                    <h3 class="text-3xl font-extrabold text-white mt-2">{{ $totalEvents }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-indigo-400 font-medium">
                <span>Sesikan kegiatan terdaftar</span>
            </div>
        </div>

        <!-- Total Active Members -->
        <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-6 relative overflow-hidden backdrop-blur-md">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Anggota Aktif</p>
                    <h3 class="text-3xl font-extrabold text-white mt-2">{{ $totalMembers }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-purple-500/10 border border-purple-500/20 text-purple-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-user-group"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-purple-400 font-medium">
                <span>Pengurus & Member HIMASI</span>
            </div>
        </div>

        <!-- Total Attendances Recorded -->
        <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-6 relative overflow-hidden backdrop-blur-md">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Presensi Masuk</p>
                    <h3 class="text-3xl font-extrabold text-white mt-2">{{ $totalAttendances }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-emerald-400 font-medium">
                <span>Log presensi berhasil</span>
            </div>
        </div>

        <!-- Overall Attendance Rate -->
        <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-6 relative overflow-hidden backdrop-blur-md">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Tingkat Kehadiran</p>
                    <h3 class="text-3xl font-extrabold text-white mt-2">{{ $overallRate }}%</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-xs text-amber-400 font-medium">
                <span>Rata-rata partisipasi</span>
            </div>
        </div>
    </div>

    <!-- Charts & Recent Activity Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Division Attendance Chart -->
        <div class="lg:col-span-2 bg-slate-950/60 border border-slate-800 rounded-2xl p-6 backdrop-blur-md">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-bold text-white">Grafik Kehadiran Per Divisi</h3>
                    <p class="text-xs text-slate-400">Total akumulasi presensi per divisi pengurus</p>
                </div>
            </div>
            <div class="relative h-64">
                <canvas id="divisionChart"></canvas>
            </div>
        </div>

        <!-- Recent Events List -->
        <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-6 backdrop-blur-md">
            <h3 class="text-lg font-bold text-white mb-4">Kegiatan Terbaru</h3>
            <div class="space-y-4">
                @forelse($recentEvents as $event)
                    <div class="p-3 bg-slate-900/60 rounded-xl border border-slate-800 flex justify-between items-center">
                        <div>
                            <h4 class="text-sm font-bold text-white">{{ $event->name }}</h4>
                            <p class="text-xs text-slate-400"><i class="fa-solid fa-location-dot mr-1"></i>{{ $event->location }}</p>
                        </div>
                        <a href="{{ route('events.qr', $event->id) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 hover:bg-indigo-600/40 transition">
                            <i class="fa-solid fa-qrcode mr-1"></i> QR
                        </a>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 text-center py-4">Belum ada kegiatan terdaftar.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('divisionChart').getContext('2d');
        const labels = {!! json_encode($chartLabels) !!};
        const data = {!! json_encode($chartData) !!};

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Presensi',
                    data: data,
                    backgroundColor: 'rgba(99, 102, 241, 0.6)',
                    borderColor: 'rgba(99, 102, 241, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#94a3b8' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#94a3b8' }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
@endpush
