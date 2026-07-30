@extends('layouts.admin')

@section('title', 'Kalender Kegiatan HIMASI')
@section('header', 'Kalender Penjadwalan Rapat & Event')

@section('content')
<div class="space-y-6">
    <!-- Header Bar -->
    <div class="bg-slate-950/60 border border-slate-800 rounded-2xl p-6 backdrop-blur-md flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-white flex items-center gap-2">
                <i class="fa-solid fa-calendar-days text-indigo-400"></i> Kalender Kegiatan & Seri Rapat HIMASI
            </h2>
            <p class="text-xs text-slate-400 mt-1">Pantau seluruh penjadwalan rapat panitia dan Hari H kegiatan secara interaktif</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('events.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 font-semibold text-xs border border-slate-800 transition">
                <i class="fa-solid fa-list mr-1"></i> Mode Daftar
            </a>
            <a href="{{ route('events.create') }}" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs shadow-lg shadow-indigo-600/30 transition flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Buat Kegiatan Baru
            </a>
        </div>
    </div>

    <!-- Calendar Container Card -->
    <div class="bg-slate-950/70 border border-slate-800 rounded-2xl p-6 backdrop-blur-md shadow-2xl">
        <div id="calendar" class="min-h-[600px] text-white"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const eventsData = {!! json_encode($calendarEvents) !!};

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listMonth'
        },
        buttonText: {
            today: 'Hari Ini',
            month: 'Bulan',
            week: 'Minggu',
            list: 'Daftar'
        },
        themeSystem: 'standard',
        events: eventsData,
        eventClick: function(info) {
            info.jsEvent.preventDefault();
            if (info.event.url) {
                window.location.href = info.event.url;
            }
        },
        eventDidMount: function(info) {
            info.el.title = `${info.event.title} (${info.event.extendedProps.location})`;
        }
    });

    calendar.render();
});
</script>

<style>
/* Custom FullCalendar Dark Theme Overrides */
.fc {
    --fc-page-bg-color: transparent;
    --fc-neutral-bg-color: rgba(15, 23, 42, 0.6);
    --fc-list-event-hover-bg-color: rgba(99, 102, 241, 0.2);
    --fc-theme-standard-border-color: rgba(51, 65, 85, 0.6);
    font-family: inherit;
}
.fc-header-toolbar {
    margin-bottom: 1.5rem !important;
}
.fc-toolbar-title {
    font-size: 1.25rem !important;
    font-weight: 800 !important;
    color: #ffffff;
}
.fc-button-primary {
    background-color: #0f172a !important;
    border-color: #334155 !important;
    color: #cbd5e1 !important;
    font-size: 0.75rem !important;
    font-weight: 700 !important;
    border-radius: 0.75rem !important;
    padding: 0.5rem 0.85rem !important;
}
.fc-button-primary:hover, .fc-button-primary-active {
    background-color: #4f46e5 !important;
    border-color: #6366f1 !important;
    color: #ffffff !important;
}
.fc-col-header-cell-cushion {
    color: #818cf8;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 0.5rem 0 !important;
}
.fc-daygrid-day-number {
    color: #94a3b8;
    font-size: 0.8rem;
    font-weight: 600;
}
.fc-event {
    border-radius: 0.5rem !important;
    padding: 2px 4px !important;
    font-size: 0.75rem !important;
    font-weight: 700 !important;
    cursor: pointer;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
}
</style>
@endpush
