<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceExport;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use App\Models\Member;
use App\Services\QRCodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::withCount('attendances')
            ->latest()
            ->paginate(10);

        return view('events.index', compact('events'));
    }

    public function create(): View
    {
        return view('events.create');
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->has('is_batch') && $request->input('is_batch') == '1' && !empty($data['sessions'])) {
            $createdCount = 0;
            DB::transaction(function () use ($data, $request, &$createdCount) {
                foreach ($data['sessions'] as $session) {
                    Event::create([
                        'name' => trim($data['name']) . ' - ' . trim($session['suffix']),
                        'description' => $data['description'] ?? null,
                        'location' => $data['location'],
                        'start_time' => $session['start_time'],
                        'end_time' => $session['end_time'],
                        'latitude' => $data['latitude'] ?? null,
                        'longitude' => $data['longitude'] ?? null,
                        'radius_meters' => $data['radius_meters'] ?? 100,
                        'is_geofence_active' => $data['is_geofence_active'] ?? false,
                        'qr_token' => (string) Str::uuid(),
                        'created_by' => $request->user()->id,
                    ]);
                    $createdCount++;
                }
            });

            return redirect()->route('events.index')
                ->with('success', "Sebanyak {$createdCount} sesi kegiatan & rapat berhasil dijadwalkan secara otomatis.");
        }

        $data['qr_token'] = (string) Str::uuid();
        $data['created_by'] = $request->user()->id;

        Event::create($data);

        return redirect()->route('events.index')
            ->with('success', 'Kegiatan berhasil dibuat dan Token QR unik telah digenerate.');
    }

    public function calendar(): View
    {
        $events = Event::orderBy('start_time')->get();
        $calendarEvents = $events->map(function ($e) {
            return [
                'id' => $e->id,
                'title' => $e->name,
                'start' => $e->start_time->toIso8601String(),
                'end' => $e->end_time->toIso8601String(),
                'location' => $e->location,
                'url' => route('events.qr', $e->id),
                'color' => $e->isActive() ? '#10b981' : '#6366f1',
            ];
        });

        return view('events.calendar', compact('events', 'calendarEvents'));
    }

    public function edit(Event $event): View
    {
        return view('events.edit', compact('event'));
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->validated());

        return redirect()->route('events.index')
            ->with('success', 'Data kegiatan berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }

    public function showQr(Event $event, QRCodeService $qrCodeService): View
    {
        $dynamicQrToken = $qrCodeService->generateTimeBasedQrToken($event);
        $pin3Digit = $qrCodeService->generate3DigitPin($event);
        $qrSvg = $qrCodeService->generateSvg($dynamicQrToken, 400);
        $remainingSeconds = $qrCodeService->getRemainingSeconds();

        $attendanceCount = $event->attendances()->count();
        $totalMembers = Member::where('status', 'aktif')->count();

        return view('events.qr', compact('event', 'qrSvg', 'pin3Digit', 'remainingSeconds', 'attendanceCount', 'totalMembers'));
    }

    public function refreshQr(Event $event, QRCodeService $qrCodeService): RedirectResponse
    {
        $qrCodeService->regenerateToken($event);

        return redirect()->route('events.qr', $event->id)
            ->with('success', 'Token QR presensi berhasil diperbarui (regenerated). Token lama tidak berlaku lagi.');
    }

    public function printQr(Event $event, QRCodeService $qrCodeService): View
    {
        $dynamicQrToken = $qrCodeService->generateTimeBasedQrToken($event);
        $qrSvg = $qrCodeService->generateSvg($dynamicQrToken, 500);

        return view('events.print-qr', compact('event', 'qrSvg'));
    }

    public function attendanceCount(Event $event, QRCodeService $qrCodeService): JsonResponse
    {
        $dynamicQrToken = $qrCodeService->generateTimeBasedQrToken($event);
        $pin3Digit = $qrCodeService->generate3DigitPin($event);
        $qrSvg = $qrCodeService->generateSvg($dynamicQrToken, 400);
        $remainingSeconds = $qrCodeService->getRemainingSeconds();

        return response()->json([
            'count' => $event->attendances()->count(),
            'total' => Member::where('status', 'aktif')->count(),
            'qr_token' => $dynamicQrToken,
            'pin_3digit' => $pin3Digit,
            'remaining_seconds' => $remainingSeconds,
            'qr_svg' => $qrSvg,
            'updated_at' => now()->format('H:i:s'),
            'is_active' => $event->isActive(),
            'is_active_text' => $event->isActive() ? 'SESI PRESENSI AKTIF' : 'KEGIATAN NON-AKTIF',
        ]);
    }

    public function exportExcel(Event $event)
    {
        $filename = 'Laporan-Presensi-' . Str::slug($event->name) . '-' . date('Y-m-d') . '.xlsx';
        return Excel::download(new AttendanceExport($event), $filename);
    }

    public function showScanner(Event $event): View
    {
        $attendanceCount = $event->attendances()->count();
        $totalMembers = Member::where('status', 'aktif')->count();
        $recentAttendances = $event->attendances()
            ->with(['member.user', 'member.division'])
            ->latest()
            ->take(8)
            ->get();

        return view('events.scanner', compact('event', 'attendanceCount', 'totalMembers', 'recentAttendances'));
    }

    public function submitScan(\Illuminate\Http\Request $request, Event $event, \App\Services\AttendanceService $attendanceService): JsonResponse
    {
        $queryToken = trim($request->input('qr_code', ''));
        $rawCode = trim($request->input('kode_presensi', ''));

        if (!empty($queryToken) && str_contains($queryToken, '/')) {
            $queryToken = basename(parse_url($queryToken, PHP_URL_PATH));
        }

        $member = null;
        if (!empty($queryToken)) {
            $member = Member::where('personal_qr_token', $queryToken)
                ->orWhere('nim', $queryToken)
                ->first();
        }

        if (!$member && !empty($rawCode)) {
            $member = Member::where('nim', 'LIKE', '%' . $rawCode)
                ->orWhere('personal_qr_token', 'LIKE', '%' . $rawCode)
                ->first();
        }

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Data Anggota tidak ditemukan di database.',
            ], 404);
        }

        try {
            $lat = $request->filled('latitude') ? (float) $request->input('latitude') : null;
            $lng = $request->filled('longitude') ? (float) $request->input('longitude') : null;

            $attendance = $attendanceService->recordAttendance($event, $member, 'hadir', $lat, $lng);

            return response()->json([
                'success' => true,
                'message' => "Presensi berhasil dicatat untuk {$member->user?->name}!",
                'data' => [
                    'member_name' => $member->user?->name,
                    'nim' => $member->nim,
                    'kode_presensi' => $member->kode_presensi,
                    'division' => $member->division?->name ?? '-',
                    'status' => $attendance->status,
                    'checked_in_at' => $attendance->checked_in_at->format('H:i:s'),
                ],
                'attendance_count' => $event->attendances()->count(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
