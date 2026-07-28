<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Division;
use App\Models\Event;
use App\Models\Member;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin Account
        $adminUser = User::create([
            'name' => 'Admin HIMASI',
            'email' => 'admin@himasi.org',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Create Sample Divisions
        $divIptek = Division::create([
            'name' => 'Iptek & Kestari',
            'description' => 'Divisi Pengembangan Ilmu Pengetahuan, Teknologi, dan Kesekretariatan',
        ]);

        $divHumas = Division::create([
            'name' => 'Humas & Publikasi',
            'description' => 'Divisi Hubungan Masyarakat dan Publikasi Informasi',
        ]);

        $divSdm = Division::create([
            'name' => 'Pengembangan SDM',
            'description' => 'Divisi Pembinaan dan Kaderisasi Anggota',
        ]);

        // 3. Create Sample Member Accounts
        $memberUser1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@himasi.org',
            'password' => Hash::make('password'),
            'role' => 'anggota',
        ]);

        $member1 = Member::create([
            'user_id' => $memberUser1->id,
            'division_id' => $divIptek->id,
            'kode_presensi' => '001',
            'nim' => '2026101001',
            'phone' => '081234567890',
            'status' => 'aktif',
        ]);

        $memberUser2 = User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti@himasi.org',
            'password' => Hash::make('password'),
            'role' => 'anggota',
        ]);

        $member2 = Member::create([
            'user_id' => $memberUser2->id,
            'division_id' => $divHumas->id,
            'kode_presensi' => '002',
            'nim' => '2026101002',
            'phone' => '081298765432',
            'status' => 'aktif',
        ]);

        // 4. Create Sample Active Event
        $event = Event::create([
            'name' => 'Rapat Pleno Anggota HIMASI 2026',
            'description' => 'Pembahasan Program Kerja semester ganjil dan sosialisasi presensi QR Digital.',
            'location' => 'Aula Utama Gedung B & Zoom',
            'start_time' => Carbon::now()->subMinutes(30),
            'end_time' => Carbon::now()->addHours(3),
            'qr_token' => (string) Str::uuid(),
            'created_by' => $adminUser->id,
        ]);

        // 5. Create Sample Attendance Record
        Attendance::create([
            'event_id' => $event->id,
            'member_id' => $member1->id,
            'status' => 'hadir',
            'checked_in_at' => Carbon::now()->subMinutes(15),
        ]);
    }
}
