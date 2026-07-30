<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Division;
use App\Models\Event;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalEvents = Event::count();
        $totalMembers = Member::where('status', 'aktif')->count();
        $totalAttendances = Attendance::count();

        // Status breakdown
        $totalHadir = Attendance::where('status', 'hadir')->count();
        $totalTerlambat = Attendance::where('status', 'terlambat')->count();
        $totalIzin = Attendance::where('status', 'izin')->count();
        $totalAlpha = Attendance::where('status', 'alpha')->count();

        // Calculate overall attendance rate percentage
        $possibleTotal = $totalEvents * max($totalMembers, 1);
        $overallRate = $possibleTotal > 0 ? round(($totalAttendances / $possibleTotal) * 100, 1) : 0;

        // Recent events with attendance statistics
        $recentEvents = Event::withCount('attendances')
            ->latest()
            ->take(5)
            ->get();

        // Division attendance stats for Chart.js
        $divisions = Division::withCount([
            'members',
            'members as attendances_count' => function ($query) {
                $query->join('attendances', 'members.id', '=', 'attendances.member_id');
            }
        ])->get();

        $chartLabels = $divisions->pluck('name');
        $chartData = $divisions->pluck('attendances_count');

        // Top 5 Most Active Members
        $topMembers = Member::with(['user', 'division'])
            ->withCount(['attendances' => function ($q) {
                $q->where('status', 'hadir');
            }])
            ->orderByDesc('attendances_count')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalEvents',
            'totalMembers',
            'totalAttendances',
            'totalHadir',
            'totalTerlambat',
            'totalIzin',
            'totalAlpha',
            'overallRate',
            'recentEvents',
            'chartLabels',
            'chartData',
            'topMembers'
        ));
    }

    public function history(Request $request): View
    {
        $query = Attendance::with(['event', 'member.user', 'member.division'])
            ->latest();

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('division_id')) {
            $query->whereHas('member', function ($q) use ($request) {
                $q->where('division_id', $request->division_id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('checked_in_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('checked_in_at', '<=', $request->end_date);
        }

        $attendances = $query->paginate(15)->withQueryString();
        $events = Event::orderBy('name')->get();
        $divisions = Division::orderBy('name')->get();

        return view('history.index', compact('attendances', 'events', 'divisions'));
    }
}
