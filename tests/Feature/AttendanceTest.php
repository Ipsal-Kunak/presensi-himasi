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
            'start_time' => Carbon::now()->subMinutes(5),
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
            'status' => 'terlambat',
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

        $qrService = new \App\Services\QRCodeService();
        $validPin = $qrService->generate3DigitPin($event);

        // Submit presensi via 3-digit PIN as logged in member
        $response = $this->actingAs($user)->post(route('presensi.submit', $initialToken), [
            'pin_3digit' => $validPin,
        ]);

        // Assert attendance recorded
        $this->assertDatabaseHas('attendances', [
            'event_id' => $event->id,
            'member_id' => $member->id,
        ]);
    }

    public function test_geofencing_gps_validation()
    {
        $division = Division::create(['name' => 'Iptek']);
        $user = User::create([
            'name' => 'Member GPS',
            'email' => 'gps@himasi.org',
            'password' => bcrypt('password'),
            'role' => 'anggota',
        ]);
        $member = Member::create([
            'user_id' => $user->id,
            'division_id' => $division->id,
            'kode_presensi' => '111',
            'nim' => '11111111',
        ]);

        // Event in Jakarta Monas (-6.175392, 106.827153) with 100m radius
        $event = Event::create([
            'name' => 'Acara Monas',
            'location' => 'Monas',
            'start_time' => Carbon::now()->subMinutes(5),
            'end_time' => Carbon::now()->addHour(),
            'qr_token' => (string) Str::uuid(),
            'created_by' => $user->id,
            'latitude' => -6.175392,
            'longitude' => 106.827153,
            'radius_meters' => 100,
            'is_geofence_active' => true,
        ]);

        $service = new AttendanceService();

        // 1. Without GPS should throw exception
        try {
            $service->recordAttendance($event, $member, 'hadir', null, null);
            $this->fail('Expected exception for missing GPS');
        } catch (Exception $e) {
            $this->assertStringContainsString('Izin lokasi (GPS) diperlukan', $e->getMessage());
        }

        // 2. Far away location (e.g., Bandung: -6.917464, 107.619123) should throw exception
        try {
            $service->recordAttendance($event, $member, 'hadir', -6.917464, 107.619123);
            $this->fail('Expected exception for out-of-bounds location');
        } catch (Exception $e) {
            $this->assertStringContainsString('Posisi Anda di luar radius presensi', $e->getMessage());
        }

        // 3. Exact location should succeed
        $attendance = $service->recordAttendance($event, $member, 'hadir', -6.175392, 106.827153);
        $this->assertNotNull($attendance);
    }

    public function test_automatic_late_status_determination()
    {
        $division = Division::create(['name' => 'Iptek']);
        $user = User::create([
            'name' => 'Late Member',
            'email' => 'late@himasi.org',
            'password' => bcrypt('password'),
            'role' => 'anggota',
        ]);
        $member = Member::create([
            'user_id' => $user->id,
            'division_id' => $division->id,
            'kode_presensi' => '222',
            'nim' => '22222222',
        ]);

        // Event started 15 minutes ago
        $event = Event::create([
            'name' => 'Acara Telat',
            'location' => 'Gedung B',
            'start_time' => Carbon::now()->subMinutes(15),
            'end_time' => Carbon::now()->addHour(),
            'qr_token' => (string) Str::uuid(),
            'created_by' => $user->id,
        ]);

        $service = new AttendanceService();
        $attendance = $service->recordAttendance($event, $member, 'hadir');

        // Status should automatically be set to 'terlambat'
        $this->assertEquals('terlambat', $attendance->status);
    }

    public function test_member_dashboard_access()
    {
        $user = User::create([
            'name' => 'Anggota User',
            'email' => 'member@himasi.org',
            'password' => bcrypt('password'),
            'role' => 'anggota',
        ]);

        $response = $this->actingAs($user)->get(route('member.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Portal Presensi Anggota');
    }

    public function test_panitia_live_scanner_submit()
    {
        $admin = User::create([
            'name' => 'Admin Operator',
            'email' => 'adminop@himasi.org',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $division = Division::create(['name' => 'Iptek']);
        $user = User::create([
            'name' => 'Member Card User',
            'email' => 'carduser@himasi.org',
            'password' => bcrypt('password'),
            'role' => 'anggota',
        ]);

        $member = Member::create([
            'user_id' => $user->id,
            'division_id' => $division->id,
            'kode_presensi' => '888',
            'nim' => '88888888',
        ]);

        $event = Event::create([
            'name' => 'Acara Gate Scan',
            'location' => 'Pintu Masuk',
            'start_time' => Carbon::now()->subMinutes(5),
            'end_time' => Carbon::now()->addHour(),
            'qr_token' => (string) Str::uuid(),
            'created_by' => $admin->id,
        ]);

        $this->assertNotEmpty($member->personal_qr_token);

        // Submit scan via personal_qr_token
        $response = $this->actingAs($admin)->postJson(route('events.scanner.submit', $event->id), [
            'qr_code' => $member->personal_qr_token,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'data' => [
                'member_name' => 'Member Card User',
                'nim' => '88888888',
                'kode_presensi' => '888',
            ],
        ]);

        $this->assertDatabaseHas('attendances', [
            'event_id' => $event->id,
            'member_id' => $member->id,
        ]);
    }

    public function test_dynamic_20sec_qr_and_3digit_pin_verification()
    {
        $division = Division::create(['name' => 'Iptek']);
        $user = User::create([
            'name' => 'Pin User',
            'email' => 'pinuser@himasi.org',
            'password' => bcrypt('password'),
            'role' => 'anggota',
        ]);
        $member = Member::create([
            'user_id' => $user->id,
            'division_id' => $division->id,
            'kode_presensi' => '333',
            'nim' => '33333333',
        ]);

        $event = Event::create([
            'name' => 'Acara PIN 3 Digit',
            'location' => 'Ruang 1',
            'start_time' => Carbon::now()->subMinutes(5),
            'end_time' => Carbon::now()->addHour(),
            'qr_token' => (string) Str::uuid(),
            'created_by' => $user->id,
        ]);

        $qrService = new \App\Services\QRCodeService();
        $validPin = $qrService->generate3DigitPin($event);

        $attendanceService = new AttendanceService();

        // Invalid 3-digit PIN should fail
        try {
            $attendanceService->recordAttendance($event, $member, 'hadir', null, null, '000');
            $this->fail('Expected exception for invalid 3-digit PIN');
        } catch (Exception $e) {
            $this->assertStringContainsString('PIN Presensi (3 Digit) tidak valid', $e->getMessage());
        }

        // Valid 3-digit PIN should succeed
        $attendance = $attendanceService->recordAttendance($event, $member, 'hadir', null, null, $validPin);
        $this->assertNotNull($attendance);
    }
}
