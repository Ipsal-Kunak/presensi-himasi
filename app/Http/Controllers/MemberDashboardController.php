<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Member;
use App\Services\QRCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MemberDashboardController extends Controller
{
    public function index(QRCodeService $qrCodeService): View
    {
        $user = Auth::user();
        $member = $user->member;

        $stats = [
            'total_attendances' => 0,
            'total_hadir' => 0,
            'total_terlambat' => 0,
            'total_izin' => 0,
            'total_alpha' => 0,
            'total_events' => Event::count(),
            'attendance_rate' => 0,
        ];

        $recentAttendances = collect();
        $memberQrSvg = null;

        if ($member) {
            if (empty($member->personal_qr_token)) {
                $member->update([
                    'personal_qr_token' => Member::generatePersonalQrToken(),
                ]);
            }

            $memberQrSvg = $qrCodeService->generateMemberQrSvg($member->personal_qr_token, 250);

            $stats['total_attendances'] = Attendance::where('member_id', $member->id)->count();
            $stats['total_hadir'] = Attendance::where('member_id', $member->id)->where('status', 'hadir')->count();
            $stats['total_terlambat'] = Attendance::where('member_id', $member->id)->where('status', 'terlambat')->count();
            $stats['total_izin'] = Attendance::where('member_id', $member->id)->where('status', 'izin')->count();
            $stats['total_alpha'] = Attendance::where('member_id', $member->id)->where('status', 'alpha')->count();

            if ($stats['total_events'] > 0) {
                $stats['attendance_rate'] = round(($stats['total_attendances'] / $stats['total_events']) * 100, 1);
            }

            $recentAttendances = Attendance::with('event')
                ->where('member_id', $member->id)
                ->latest()
                ->take(10)
                ->get();
        }

        $activeEvents = Event::where('start_time', '<=', now())
            ->where('end_time', '>=', now())
            ->latest()
            ->get();

        return view('member.dashboard', compact('user', 'member', 'stats', 'recentAttendances', 'activeEvents', 'memberQrSvg'));
    }

    public function card(QRCodeService $qrCodeService): View
    {
        $user = Auth::user();
        $member = $user->member;

        if (!$member) {
            abort(404, 'Data keanggotaan Anda tidak ditemukan.');
        }

        $member->load(['user', 'division']);
        $qrToken = $member->getOrGeneratePersonalQrToken();
        $qrSvg = $qrCodeService->generateMemberQrSvg($qrToken, 300);

        return view('members.card', compact('member', 'qrSvg'));
    }
}
