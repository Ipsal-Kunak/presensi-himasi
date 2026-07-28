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
        $event = Event::where('qr_token', $qr_token)->firstOrFail();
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
        $event = Event::where('qr_token', $qr_token)->firstOrFail();

        $user = Auth::user();
        $member = null;

        if ($user && $user->member) {
            $member = $user->member;
        } elseif ($request->filled('kode_presensi')) {
            $rawCode = trim($request->input('kode_presensi'));
            $formattedCode = str_pad($rawCode, 3, '0', STR_PAD_LEFT);

            // Search by 3-digit presensi code, or last 3 digits of NIM as fallback
            $member = Member::where('kode_presensi', $formattedCode)
                ->orWhere('kode_presensi', $rawCode)
                ->orWhere('nim', 'LIKE', '%' . $rawCode)
                ->first();

            if (! $member) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "Data anggota dengan kode presensi '{$rawCode}' tidak ditemukan di database.")
                    ->with('show_register_link', true)
                    ->with('unregistered_code', $rawCode);
            }
        } elseif ($request->filled('member_id')) {
            $request->validate([
                'member_id' => ['required', 'exists:members,id'],
            ]);
            $member = Member::findOrFail($request->member_id);
        } else {
            return redirect()->back()
                ->with('error', 'Silakan masukkan 3 digit Kode Presensi Anda.');
        }

        try {
            $attendanceService->recordAttendance($event, $member, $request->input('status', 'hadir'));

            // Refresh event token from DB as recordAttendance regenerates it
            $event->refresh();

            return redirect()->route('presensi.show', $event->qr_token)
                ->with('success', 'Presensi berhasil dicatat untuk ' . ($member->user?->name ?? 'Anggota') . '! (Kode Presensi: ' . ($member->kode_presensi ?? 'N/A') . ')');
        } catch (Exception $e) {
            return redirect()->back()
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
                    $attendanceService->recordAttendance($event, $member);
                    $event->refresh();

                    return redirect()->route('presensi.show', $event->qr_token)
                        ->with('success', "Selamat, data Anda ({$request->name}) telah tersimpan di database dengan Kode Presensi {$kodePresensi} dan presensi Anda berhasil dicatat!");
                } catch (Exception $e) {
                    return redirect()->route('presensi.show', $event->qr_token)
                        ->with('success', "Data Anda ({$request->name}) berhasil disimpan ke database (Kode: {$kodePresensi}). " . $e->getMessage());
                }
            }
        }

        return redirect()->route('login')
            ->with('success', "Pendaftaran berhasil! Data Anda telah tersimpan di database. Kode Presensi Anda adalah: {$kodePresensi}. Silakan login ke akun Anda.");
    }
}
