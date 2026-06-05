<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\Department;
use App\Models\Position;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class QrAttendanceTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $karyawanUser;
    private Employee $empKaryawan;
    private Shift $shift;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2026-06-03 07:30:00'));

        $this->shift = Shift::create([
            'name' => 'Morning Shift',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
        ]);

        $dept = Department::create([
            'name' => 'Engineering',
            'description' => 'Software engineering division'
        ]);

        $pos = Position::create([
            'name' => 'Backend Developer',
            'basic_salary' => 8000000.00,
            'allowance' => 1500000.00
        ]);

        $this->adminUser = User::create([
            'name' => 'HRD Admin',
            'email' => 'admin.hrd@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'admin_hrd',
        ]);

        $this->karyawanUser = User::create([
            'name' => 'Candra Karyawan',
            'email' => 'karyawan.dev@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);

        $this->empKaryawan = Employee::create([
            'user_id' => $this->karyawanUser->id,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-DEV-007',
            'name' => $this->karyawanUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);
    }

    public function test_guests_cannot_access_qr_generator(): void
    {
        $this->get(route('attendance.qr-code-generator'))->assertRedirect(route('login'));
        $this->get(route('attendance.qr-token'))->assertStatus(401);
    }

    public function test_karyawan_cannot_access_qr_generator(): void
    {
        $this->actingAs($this->karyawanUser)
            ->get(route('attendance.qr-code-generator'))
            ->assertStatus(403);

        $this->actingAs($this->karyawanUser)
            ->get(route('attendance.qr-token'))
            ->assertStatus(403);
    }

    public function test_admin_can_access_qr_generator_and_token_endpoint(): void
    {
        $responseView = $this->actingAs($this->adminUser)
            ->get(route('attendance.qr-code-generator'));
        $responseView->assertStatus(200);

        $responseToken = $this->actingAs($this->adminUser)
            ->get(route('attendance.qr-token'));
        
        $responseToken->assertStatus(200)
            ->assertJsonStructure(['token', 'expires_in']);

        $token = $responseToken->json('token');
        $this->assertNotEmpty($token);
        $this->assertStringStartsWith('KERJAKU-QR-', $token);
    }

    public function test_karyawan_checkin_via_valid_qr_token_succeeds(): void
    {
        // Cache a fake token
        $testToken = 'KERJAKU-QR-XYZ1234567890TEST';
        Cache::put('attendance_qr_token_current', $testToken, 40);

        // Access check-in as Karyawan with the valid token
        $response = $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-in'), [
                'qr_token' => $testToken,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true
            ]);

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $this->empKaryawan->id,
            'status' => 'hadir', // Mocking current time in test is inside shift start time 08:00 (since setUp didn't change Carbon::now())
        ]);
    }

    public function test_karyawan_checkin_via_previous_qr_token_succeeds(): void
    {
        // Cache a previous token
        $previousToken = 'KERJAKU-QR-PREVIOUS-XYZ';
        Cache::put('attendance_qr_token_previous', $previousToken, 60);

        $response = $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-in'), [
                'qr_token' => $previousToken,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true
            ]);

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $this->empKaryawan->id,
        ]);
    }

    public function test_karyawan_checkin_via_invalid_qr_token_fails(): void
    {
        $invalidToken = 'KERJAKU-QR-INVALID-TOKEN';

        $response = $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-in'), [
                'qr_token' => $invalidToken,
            ]);

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'message' => 'QR Code tidak valid atau sudah kedaluwarsa. Harap pindai QR Code terbaru yang ditampilkan di kantor.'
            ]);

        $this->assertDatabaseMissing('attendances', [
            'employee_id' => $this->empKaryawan->id,
        ]);
    }
}
