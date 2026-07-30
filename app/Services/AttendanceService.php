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
    public function recordAttendance(
        Event $event,
        Member $member,
        string $status = 'hadir',
        ?float $latitude = null,
        ?float $longitude = null,
        ?string $pin3Digit = null
    ): Attendance {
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

        // 3. 3-Digit Time-Based PIN Validation (if PIN is provided)
        if (!empty($pin3Digit)) {
            if (!$this->qrCodeService->verify3DigitPin($event, $pin3Digit)) {
                throw new Exception('PIN Presensi (3 Digit) tidak valid atau telah berganti. Harap masukkan 3-digit PIN terbaru yang tampil di layar proyektor.');
            }
        }

        // 4. Geofencing GPS Validation
        if ($event->is_geofence_active && $event->latitude !== null && $event->longitude !== null) {
            if ($latitude === null || $longitude === null) {
                throw new Exception('Izin lokasi (GPS) diperlukan untuk mencatat presensi kegiatan ini. Pastikan GPS HP/perangkat Anda aktif.');
            }

            $distance = $this->calculateDistance(
                (float) $event->latitude,
                (float) $event->longitude,
                $latitude,
                $longitude
            );

            if ($distance > $event->radius_meters) {
                throw new Exception(sprintf(
                    'Posisi Anda di luar radius presensi (Jarak Anda: %.0f meter, Radius maksimal: %d meter).',
                    $distance,
                    $event->radius_meters
                ));
            }
        }

        // 5. Automatic Late Status Determination
        $now = Carbon::now();
        $finalStatus = $status;

        if ($status === 'hadir' && $now->greaterThan($event->start_time)) {
            $finalStatus = 'terlambat';
        }

        // 6. Create attendance record
        $attendance = Attendance::create([
            'event_id' => $event->id,
            'member_id' => $member->id,
            'status' => $finalStatus,
            'checked_in_at' => $now,
        ]);

        return $attendance;
    }

    /**
     * Calculate Haversine distance between two sets of GPS coordinates in meters.
     */
    public function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // Earth radius in meters

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(
            pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)
        ));

        return $angle * $earthRadius;
    }
}
