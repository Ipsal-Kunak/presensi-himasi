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
        $data['qr_token'] = (string) Str::uuid();
        $data['created_by'] = $request->user()->id;

        Event::create($data);

        return redirect()->route('events.index')
            ->with('success', 'Kegiatan berhasil dibuat dan Token QR unik telah digenerate.');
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
        $qrSvg = $qrCodeService->generateSvg($event->qr_token, 400);
        $attendanceCount = $event->attendances()->count();
        $totalMembers = Member::where('status', 'aktif')->count();

        return view('events.qr', compact('event', 'qrSvg', 'attendanceCount', 'totalMembers'));
    }

    public function refreshQr(Event $event, QRCodeService $qrCodeService): RedirectResponse
    {
        $qrCodeService->regenerateToken($event);

        return redirect()->route('events.qr', $event->id)
            ->with('success', 'Token QR presensi berhasil diperbarui (regenerated). Token lama tidak berlaku lagi.');
    }

    public function printQr(Event $event, QRCodeService $qrCodeService): View
    {
        $qrSvg = $qrCodeService->generateSvg($event->qr_token, 500);

        return view('events.print-qr', compact('event', 'qrSvg'));
    }

    public function attendanceCount(Event $event, QRCodeService $qrCodeService): JsonResponse
    {
        return response()->json([
            'count' => $event->attendances()->count(),
            'total' => Member::where('status', 'aktif')->count(),
            'qr_token' => $event->qr_token,
            'qr_svg' => $qrCodeService->generateSvg($event->qr_token, 400),
            'updated_at' => now()->format('H:i:s'),
        ]);
    }

    public function exportExcel(Event $event)
    {
        $filename = 'Laporan-Presensi-' . Str::slug($event->name) . '-' . date('Y-m-d') . '.xlsx';
        return Excel::download(new AttendanceExport($event), $filename);
    }
}
