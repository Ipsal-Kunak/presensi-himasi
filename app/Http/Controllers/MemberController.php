<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use App\Models\Division;
use App\Models\Member;
use App\Models\User;
use App\Services\QRCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function card(Member $member, QRCodeService $qrCodeService): View
    {
        $member->load(['user', 'division']);
        $qrToken = $member->getOrGeneratePersonalQrToken();
        $qrSvg = $qrCodeService->generateMemberQrSvg($qrToken);

        return view('members.card', compact('member', 'qrSvg'));
    }
    public function index(): View
    {
        $members = Member::with(['user', 'division'])
            ->latest()
            ->paginate(10);

        return view('members.index', compact('members'));
    }

    public function create(): View
    {
        $divisions = Division::orderBy('name')->get();
        return view('members.create', compact('divisions'));
    }

    public function store(StoreMemberRequest $request): RedirectResponse
    {
        $kodePresensi = Member::generateUniqueKodePresensi();
        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('photos', 'public')
            : null;

        DB::transaction(function () use ($request, $kodePresensi, $photoPath) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'anggota',
            ]);

            Member::create([
                'user_id' => $user->id,
                'division_id' => $request->division_id,
                'kode_presensi' => $kodePresensi,
                'personal_qr_token' => Member::generatePersonalQrToken(),
                'nim' => $request->nim,
                'phone' => $request->phone,
                'photo' => $photoPath,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('members.index')
            ->with('success', 'Anggota baru berhasil ditambahkan.');
    }

    public function edit(Member $member): View
    {
        $member->load(['user', 'division']);
        $divisions = Division::orderBy('name')->get();

        return view('members.edit', compact('member', 'divisions'));
    }

    public function update(UpdateMemberRequest $request, Member $member): RedirectResponse
    {
        DB::transaction(function () use ($request, $member) {
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $member->user->update($userData);

            $memberData = [
                'division_id' => $request->division_id,
                'nim' => $request->nim,
                'phone' => $request->phone,
                'status' => $request->status,
            ];

            if ($request->hasFile('photo')) {
                $memberData['photo'] = $request->file('photo')->store('photos', 'public');
            }

            $member->update($memberData);
        });

        return redirect()->route('members.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        DB::transaction(function () use ($member) {
            $user = $member->user;
            $member->delete();
            if ($user) {
                $user->delete();
            }
        });

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }
}
