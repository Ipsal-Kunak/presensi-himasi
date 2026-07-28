<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\Event;
use App\Models\Member;
use App\Models\User;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_division_member_and_event()
    {
        $division = Division::create([
            'name' => 'Divisi Iptek',
            'description' => 'Pengembangan Teknologi',
        ]);

        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john@himasi.org',
            'password' => bcrypt('password'),
            'role' => 'anggota',
        ]);

        $member = Member::create([
            'user_id' => $user->id,
            'division_id' => $division->id,
            'kode_presensi' => '001',
            'nim' => '12345678',
            'phone' => '08123456789',
        ]);

        $event = Event::create([
            'name' => 'Rapat Perdana',
            'description' => 'Pembahasan Proker',
            'location' => 'Gedung A',
            'start_time' => Carbon::now()->subHour(),
            'end_time' => Carbon::now()->addHours(2),
            'qr_token' => (string) Str::uuid(),
            'created_by' => $user->id,
        ]);

        $this->assertDatabaseHas('events', ['name' => 'Rapat Perdana']);

        // Record Attendance
        $service = new AttendanceService();
        $attendance = $service->recordAttendance($event, $member);

        $this->assertDatabaseHas('attendances', [
            'event_id' => $event->id,
            'member_id' => $member->id,
            'status' => 'hadir',
        ]);

        // Duplicate Attendance attempt must throw Exception
        $this->expectException(Exception::class);
        $service->recordAttendance($event, $member);
    }

    public function test_attendance_with_3digit_code_and_qr_rotation()
    {
        $division = Division::create(['name' => 'Iptek']);
        $user = User::create([
            'name' => 'Jane Doe',
            'email' => 'jane@himasi.org',
            'password' => bcrypt('password'),
            'role' => 'anggota',
        ]);

        $member = Member::create([
            'user_id' => $user->id,
            'division_id' => $division->id,
            'kode_presensi' => '007',
            'nim' => '2026101007',
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@himasi.org',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $initialToken = (string) Str::uuid();
        $event = Event::create([
            'name' => 'Workshop UI/UX',
            'location' => 'Lab Komputer',
            'start_time' => Carbon::now()->subMinutes(10),
            'end_time' => Carbon::now()->addHour(),
            'qr_token' => $initialToken,
            'created_by' => $admin->id,
        ]);

        // Submit presensi via 3-digit code
        $response = $this->post(route('presensi.submit', $initialToken), [
            'kode_presensi' => '007',
        ]);

        // Assert attendance recorded
        $this->assertDatabaseHas('attendances', [
            'event_id' => $event->id,
            'member_id' => $member->id,
        ]);

        // Assert event QR token automatically rotated
        $event->refresh();
        $this->assertNotEquals($initialToken, $event->qr_token);
    }

    public function test_unregistered_member_can_register_and_check_in()
    {
        $division = Division::create(['name' => 'Humas']);
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin2@himasi.org',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $qrToken = (string) Str::uuid();
        $event = Event::create([
            'name' => 'Seminar Karir',
            'location' => 'Aula',
            'start_time' => Carbon::now()->subMinutes(10),
            'end_time' => Carbon::now()->addHour(),
            'qr_token' => $qrToken,
            'created_by' => $admin->id,
        ]);

        // Post to public registration
        $response = $this->post(route('presensi.register.submit'), [
            'name' => 'Anggota Baru',
            'email' => 'baru@himasi.org',
            'nim' => '2026999999',
            'division_id' => $division->id,
            'phone' => '0899999999',
            'kode_presensi' => '999',
            'qr_token' => $qrToken,
        ]);

        $this->assertDatabaseHas('users', ['email' => 'baru@himasi.org']);
        $this->assertDatabaseHas('members', ['kode_presensi' => '999']);

        $member = Member::where('kode_presensi', '999')->first();
        $this->assertDatabaseHas('attendances', [
            'event_id' => $event->id,
            'member_id' => $member->id,
        ]);
    }
}
