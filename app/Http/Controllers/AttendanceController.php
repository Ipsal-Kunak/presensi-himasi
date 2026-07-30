<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Division;
use App\Models\Event;
use App\Models\Member;
use App\Models\User;
use App\Services\AttendanceService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function show(string $qr_token): View
    {
        $event = Event::where('qr_token', $qr_token)->first();
        if (!$event) {
            // Find event matching dynamic time-based token if any
            $allActiveEvents = Event::where('start_time', '<=', now())->where('end_time', '>=', now())->get();
            $qrService = new \App\Services\QRCodeService();
            foreach ($allActiveEvents as $ev) {
                if ($qrService->verifyTimeBasedQrToken($ev, $qr_token)) {
                    $event = $ev;
                    break;
                }
            }
        }

        if (!$event) {
            $event = Event::where('qr_token', $qr_token)->firstOrFail();
        }

        $user = Auth::user();
        $member = $user ? $user->member : null;
        $alreadyAttended = false;
        $attendanceRecord = null;

        if ($member) {
            $attendanceRecord = Attendance::where('event_id', $event->id)
                ->where('member_id', $member->id)
                ->first();
            $alreadyAttended = $attendanceRecord !== null;
        }

        // Available members for fallback selection
        $members = Member::with('user')->where('status', 'aktif')->get();

        return view('presensi.public', compact('event', 'member', 'alreadyAttended', 'attendanceRecord', 'members'));
    }

    public function submit(Request $request, string $qr_token, AttendanceService $attendanceService): RedirectResponse
    {
        $event = Event::where('qr_token', $qr_token)->first();
        if (!$event) {
            $allActiveEvents = Event::where('start_time', '<=', now())->where('end_time', '>=', now())->get();
            $qrService = new \App\Services\QRCodeService();
            foreach ($allActiveEvents as $ev) {
                if ($qrService->verifyTimeBasedQrToken($ev, $qr_token)) {
                    $event = $ev;
                    break;
                }
            }
        }

        if (!$event) {
            $event = Event::where('qr_token', $qr_token)->firstOrFail();
        }

        $user = Auth::user();
        $member = null;

        if ($user && $user->member) {
            $member = $user->member;
        } elseif ($request->filled('member_id')) {
            $request->validate([
                'member_id' => ['required', 'exists:members,id'],
            ]);
            $member = Member::findOrFail($request->member_id);
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Silakan login sebagai anggota atau pilih nama anggota Anda.');
        }

        $request->validate([
            'pin_3digit' => ['required', 'string', 'size:3'],
        ], [
            'pin_3digit.required' => 'Silakan masukkan 3 digit PIN yang tampil di layar proyektor.',
            'pin_3digit.size' => 'PIN presensi harus persis 3 digit.',
        ]);

        $latitude = $request->filled('latitude') ? (float) $request->input('latitude') : null;
        $longitude = $request->filled('longitude') ? (float) $request->input('longitude') : null;
        $pin3Digit = trim($request->input('pin_3digit'));

        try {
            $attendance = $attendanceService->recordAttendance(
                $event,
                $member,
                $request->input('status', 'hadir'),
                $latitude,
                $longitude,
                $pin3Digit
            );

            $statusText = ucfirst($attendance->status);
            return redirect()->route('presensi.show', $event->qr_token)
                ->with('success', "Presensi ({$statusText}) berhasil dicatat untuk " . ($member->user?->name ?? 'Anggota') . '! (Kode Presensi: ' . ($member->kode_presensi ?? 'N/A') . ')');
        } catch (Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display public registration form for un-registered members.
     */
    public function showRegister(Request $request): View
    {
        $divisions = Division::orderBy('name')->get();
        $qr_token = $request->query('qr_token');
        $prefilled_code = $request->query('code');
        $event = $qr_token ? Event::where('qr_token', $qr_token)->first() : null;

        return view('presensi.register', compact('divisions', 'qr_token', 'prefilled_code', 'event'));
    }

    /**
     * Submit public registration form and auto check-in if coming from event.
     */
    public function submitRegister(Request $request, AttendanceService $attendanceService): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'nim' => ['required', 'string', 'max:50', 'unique:members,nim'],
            'division_id' => ['required', 'exists:divisions,id'],
            'phone' => ['nullable', 'string', 'max:20'],
            'kode_presensi' => ['nullable', 'string', 'size:3', 'unique:members,kode_presensi'],
        ]);

        $kodePresensi = $request->filled('kode_presensi')
            ? str_pad($request->input('kode_presensi'), 3, '0', STR_PAD_LEFT)
            : Member::generateUniqueKodePresensi();

        $member = null;
        DB::transaction(function () use ($request, $kodePresensi, &$member) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make('password123'), // default password for self-registered members
                'role' => 'anggota',
            ]);

            $member = Member::create([
                'user_id' => $user->id,
                'division_id' => $request->division_id,
                'kode_presensi' => $kodePresensi,
                'nim' => $request->nim,
                'phone' => $request->phone,
                'status' => 'aktif',
            ]);
        });

        // Check if coming from an active event
        $qrToken = $request->input('qr_token');
        if ($qrToken && $member) {
            $event = Event::where('qr_token', $qrToken)->first();
            if ($event && $event->isActive()) {
                try {
                    $lat = $request->filled('latitude') ? (float) $request->input('latitude') : null;
                    $lng = $request->filled('longitude') ? (float) $request->input('longitude') : null;

                    $attendanceService->recordAttendance($event, $member, 'hadir', $lat, $lng);
                    $event->refresh();

                    return redirect()->route('presensi.show', $event->qr_token)
                        ->with('success', "Selamat, data Anda ({$request->name}) telah tersimpan di database dengan Kode Presensi {$kodePresensi} dan presensi Anda berhasil dicatat!");
                } catch (Exception $e) {
                    return redirect()->route('presensi.show', $event->qr_token)
                        ->with('success', "Data Anda ({$request->name}) berhasil disimpan ke database (Kode: {$kodePresensi}). Namun presensi gagal: " . $e->getMessage());
                }
            }
        }

        return redirect()->route('login')
            ->with('success', "Pendaftaran berhasil! Data Anda telah tersimpan di database. Kode Presensi Anda adalah: {$kodePresensi}. Silakan login ke akun Anda.");
    }
}
