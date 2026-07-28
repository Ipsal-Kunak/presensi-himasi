<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Member;
use Carbon\Carbon;
use Exception;

class AttendanceService
{
    public function __construct(
        protected QRCodeService $qrCodeService = new QRCodeService()
    ) {}

    /**
     * Submit attendance for a member in an event.
     * 
     * @throws Exception
     */
    public function recordAttendance(Event $event, Member $member, string $status = 'hadir'): Attendance
    {
        // 1. Validate event is currently active (start_time <= now <= end_time)
        if (! $event->isActive()) {
            throw new Exception('Kegiatan telah berakhir atau belum dimulai.');
        }

        // 2. Validate member has not already checked in
        $existing = Attendance::where('event_id', $event->id)
            ->where('member_id', $member->id)
            ->first();

        if ($existing) {
            throw new Exception('Anda sudah melakukan presensi pada kegiatan ini (' . $existing->checked_in_at?->format('d M Y H:i') . ').');
        }

        // 3. Create attendance record
        $attendance = Attendance::create([
            'event_id' => $event->id,
            'member_id' => $member->id,
            'status' => $status,
            'checked_in_at' => Carbon::now(),
        ]);

        // 4. Dynamic Rotating QR Code: Regenerate token so next scanner gets new token
        $this->qrCodeService->regenerateToken($event);

        return $attendance;
    }
}
