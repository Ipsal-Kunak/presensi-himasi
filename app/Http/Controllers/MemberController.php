<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use App\Models\Division;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class MemberController extends Controller
{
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
        $kodePresensi = $request->filled('kode_presensi')
            ? str_pad($request->kode_presensi, 3, '0', STR_PAD_LEFT)
            : Member::generateUniqueKodePresensi();

        DB::transaction(function () use ($request, $kodePresensi) {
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
                'nim' => $request->nim,
                'phone' => $request->phone,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan dengan Kode Presensi: ' . $kodePresensi);
    }

    public function edit(Member $member): View
    {
        $member->load(['user', 'division']);
        $divisions = Division::orderBy('name')->get();

        return view('members.edit', compact('member', 'divisions'));
    }

    public function update(UpdateMemberRequest $request, Member $member): RedirectResponse
    {
        $kodePresensi = $request->filled('kode_presensi')
            ? str_pad($request->kode_presensi, 3, '0', STR_PAD_LEFT)
            : ($member->kode_presensi ?? Member::generateUniqueKodePresensi());

        DB::transaction(function () use ($request, $member, $kodePresensi) {
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $member->user->update($userData);

            $member->update([
                'division_id' => $request->division_id,
                'kode_presensi' => $kodePresensi,
                'nim' => $request->nim,
                'phone' => $request->phone,
                'status' => $request->status,
            ]);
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
