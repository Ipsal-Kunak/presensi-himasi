@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.app')

@section('title', 'Kartu Anggota Digital - ' . ($member->user?->name ?? 'HIMASI'))

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Action Header Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 bg-slate-950/60 border border-slate-800 p-4 rounded-2xl backdrop-blur-md">
        <div>
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-id-card text-indigo-400"></i> Kartu Anggota Digital HIMASI
            </h2>
            <p class="text-xs text-slate-400">Kartu Identitas Digital Resmi Pengurus & Anggota HIMASI</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('members.index') }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 font-semibold text-xs border border-slate-800 transition flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            @else
                <a href="{{ route('member.dashboard') }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 font-semibold text-xs border border-slate-800 transition flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Dashboard
                </a>
            @endif

            <button type="button" onclick="printCard()" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold text-xs border border-slate-700 transition flex items-center gap-2">
                <i class="fa-solid fa-print"></i> Cetak
            </button>

            <button type="button" onclick="downloadCardPNG()" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-lg shadow-indigo-600/30 transition flex items-center gap-2">
                <i class="fa-solid fa-download"></i> Download Kartu (PNG)
            </button>
        </div>
    </div>

    <!-- Virtual Member Card Outer Display -->
    <div class="flex justify-center py-6">
        <!-- Rendered Futuristic Card Container -->
        <div id="virtualCard" class="w-[360px] sm:w-[420px] rounded-3xl bg-gradient-to-br from-slate-950 via-indigo-950/90 to-purple-950/90 border-2 border-indigo-500/50 p-6 shadow-2xl relative overflow-hidden text-white font-sans transition-all duration-300 hover:shadow-indigo-500/30">
            <!-- Background Hologram Grid & Radial Glow Effects -->
            <div class="absolute -top-24 -left-24 w-56 h-56 bg-indigo-500/25 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-56 h-56 bg-purple-500/25 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#6366f1_1px,transparent_1px)] [background-size:16px_16px] opacity-10 pointer-events-none"></div>

            <!-- Card Header: Organization & Official Stamp -->
            <div class="flex justify-between items-center pb-4 border-b border-indigo-500/30 relative z-10">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo HIMASI" class="w-11 h-11 object-contain drop-shadow-md">
                    <div class="text-left">
                        <h3 class="font-extrabold text-sm tracking-wider text-white uppercase">HIMASI SYSTEM</h3>
                        <p class="text-[9px] text-indigo-300 font-medium tracking-wide uppercase">Himpunan Mahasiswa Sistem Informasi</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="px-2.5 py-1 rounded-lg text-[9px] font-extrabold tracking-widest uppercase bg-gradient-to-r from-amber-500/20 to-purple-500/20 text-amber-300 border border-amber-500/40 shadow-sm">
                        OFFICIAL ID
                    </span>
                </div>
            </div>

            <!-- Card Body: Member Photo Avatar & Information -->
            <div class="mt-6 flex flex-col items-center text-center relative z-10">
                <!-- Glowing Photo Frame -->
                <div class="relative group">
                    <div class="w-24 h-24 rounded-2xl bg-gradient-to-tr from-indigo-500 via-purple-500 to-amber-400 p-1 shadow-xl shadow-indigo-500/40 mb-3 flex items-center justify-center overflow-hidden">
                        <div class="w-full h-full rounded-xl bg-slate-900 overflow-hidden flex items-center justify-center text-white text-3xl font-extrabold uppercase">
                            @if($member->photo)
                                <img src="{{ asset('storage/' . $member->photo) }}" alt="Foto Profile {{ $member->user?->name }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr($member->user?->name ?? 'A', 0, 1)) }}
                            @endif
                        </div>
                    </div>
                    <span class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full bg-emerald-500 border-2 border-slate-950 flex items-center justify-center text-[10px] text-white font-bold" title="Anggota Aktif">✓</span>
                </div>

                <h2 class="text-xl font-black text-white tracking-tight mt-1">{{ $member->user?->name }}</h2>
                <p class="text-xs text-indigo-300 font-semibold font-mono mt-0.5"><i class="fa-solid fa-id-badge text-indigo-400 mr-1.5"></i>NIM: {{ $member->nim }}</p>

                <div class="mt-2 flex flex-wrap items-center justify-center gap-2">
                    <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase bg-purple-500/20 text-purple-300 border border-purple-500/30 tracking-wider">
                        <i class="fa-solid fa-sitemap mr-1"></i> {{ $member->division?->name ?? 'Anggota HIMASI' }}
                    </span>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 tracking-wider">
                        ● {{ strtoupper($member->status) }}
                    </span>
                </div>
            </div>

            <!-- Card Bottom: QR Code & Verification Tag -->
            <div class="mt-6 p-4 rounded-2xl bg-slate-900/90 border border-indigo-500/40 backdrop-blur-md flex items-center justify-between gap-4 relative z-10 shadow-lg">
                <div class="flex-1 text-left space-y-1">
                    <p class="text-[10px] font-bold text-amber-400 uppercase tracking-widest flex items-center gap-1">
                        <i class="fa-solid fa-shield-halved"></i> PRESENSI TAP-IN
                    </p>
                    <p class="text-[10px] text-slate-300 leading-snug">
                        Scan QR Code ini pada scanner panitia di lokasi acara untuk presensi instan.
                    </p>
                    <p class="text-[9px] text-indigo-400 font-mono pt-1">
                        ID: {{ substr($member->personal_qr_token ?? 'MBR-0000', 0, 16) }}
                    </p>
                </div>

                <!-- Personal QR SVG Badge -->
                <div class="bg-white p-2 rounded-xl shadow-xl border-2 border-indigo-400/40 flex items-center justify-center w-[95px] h-[95px] shrink-0">
                    {!! $qrSvg !!}
                </div>
            </div>

            <!-- Card Footer Bar -->
            <div class="mt-5 pt-3 border-t border-indigo-500/20 flex justify-between items-center text-[9px] text-slate-400 relative z-10">
                <span class="font-mono tracking-wider text-slate-400">HIMASI &bull; {{ date('Y') }}</span>
                <span class="font-mono text-indigo-300 font-extrabold flex items-center gap-1">
                    <i class="fa-solid fa-lock text-[10px]"></i> SECURE VIRTUAL CARD
                </span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
function downloadCardPNG() {
    const cardEl = document.getElementById('virtualCard');
    html2canvas(cardEl, {
        scale: 3,
        useCORS: true,
        backgroundColor: null
    }).then(canvas => {
        const link = document.createElement('a');
        link.download = `Kartu_Anggota_HIMASI_{{ $member->nim }}.png`;
        link.href = canvas.toDataURL('image/png');
        link.click();
    });
}

function printCard() {
    window.print();
}
</script>
@endpush
