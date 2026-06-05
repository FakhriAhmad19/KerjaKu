<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Position;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    private Shift $shift;
    private User $karyawanUser;
    private Employee $employee;

    protected function setUp(): void
    {
        parent::setUp();

        // Setup master data for test
        $this->shift = Shift::create([
            'name' => 'Shift Pagi Test',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
        ]);

        $department = Department::create([
            'name' => 'IT Test',
            'description' => 'Test Division'
        ]);

        $position = Position::create([
            'name' => 'Developer Test',
            'basic_salary' => 5000000.00,
            'allowance' => 1000000.00
        ]);

        $this->karyawanUser = User::create([
            'name' => 'Karyawan Test',
            'email' => 'karyawan.test@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);

        $this->employee = Employee::create([
            'user_id' => $this->karyawanUser->id,
            'department_id' => $department->id,
            'position_id' => $position->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-TEST-001',
            'name' => $this->karyawanUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);
    }

    /**
     * Guest cannot check-in or check-out or see logs
     */
    public function test_guests_are_redirected_to_login(): void
    {
        $this->post(route('attendance.check-in'), ['latitude' => -6.2, 'longitude' => 106.8])
            ->assertRedirect(route('login'));

        $this->post(route('attendance.check-out'))
            ->assertRedirect(route('login'));

        $this->get(route('attendances.index'))
            ->assertRedirect(route('login'));
    }

    /**
     * Successful check-in on-time (early check-in)
     */
    public function test_employee_can_check_in_on_time(): void
    {
        // Mock time to 07:55 AM
        $this->travelTo(Carbon::parse('2026-06-03 07:55:00'));

        $response = $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-in'), [
                'latitude' => -6.200000,
                'longitude' => 106.800000,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Check In berhasil! Status: Hadir',
                'data' => [
                    'check_in' => '07:55',
                    'status' => 'hadir'
                ]
            ]);

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $this->employee->id,
            'date' => '2026-06-03 00:00:00',
            'check_in' => '07:55:00',
            'gps_latitude' => '-6.2',
            'gps_longitude' => '106.8',
            'status' => 'hadir'
        ]);
    }

    /**
     * Successful check-in late (past shift start time)
     */
    public function test_employee_check_in_late_sets_status_to_telat(): void
    {
        // Mock time to 08:05 AM (shift starts at 08:00)
        $this->travelTo(Carbon::parse('2026-06-03 08:05:00'));

        $response = $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-in'), [
                'latitude' => -6.200000,
                'longitude' => 106.800000,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Check In berhasil! Status: Telat',
                'data' => [
                    'check_in' => '08:05',
                    'status' => 'telat'
                ]
            ]);

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $this->employee->id,
            'date' => '2026-06-03 00:00:00',
            'status' => 'telat'
        ]);
    }

    /**
     * Double check-in restriction
     */
    public function test_employee_cannot_check_in_twice_on_same_day(): void
    {
        $this->travelTo(Carbon::parse('2026-06-03 07:50:00'));

        // First check-in
        $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-in'), [
                'latitude' => -6.2,
                'longitude' => 106.8,
            ])->assertStatus(200);

        // Second check-in
        $response = $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-in'), [
                'latitude' => -6.2,
                'longitude' => 106.8,
            ]);

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'message' => 'Anda sudah melakukan Check In hari ini.'
            ]);
    }

    /**
     * Check out without checking in first
     */
    public function test_employee_cannot_check_out_without_check_in(): void
    {
        $this->travelTo(Carbon::parse('2026-06-03 17:00:00'));

        $response = $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-out'));

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'message' => 'Anda belum melakukan Check In hari ini.'
            ]);
    }

    /**
     * Successful check-out
     */
    public function test_employee_can_check_out(): void
    {
        // Check in first
        $this->travelTo(Carbon::parse('2026-06-03 07:55:00'));
        $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-in'), [
                'latitude' => -6.2,
                'longitude' => 106.8,
            ])->assertStatus(200);

        // Check out later
        $this->travelTo(Carbon::parse('2026-06-03 17:02:00'));
        $response = $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-out'));

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Check Out berhasil!',
                'data' => [
                    'check_out' => '17:02'
                ]
            ]);

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $this->employee->id,
            'date' => '2026-06-03 00:00:00',
            'check_out' => '17:02:00'
        ]);
    }

    /**
     * Double check-out restriction
     */
    public function test_employee_cannot_check_out_twice_on_same_day(): void
    {
        // Check in
        $this->travelTo(Carbon::parse('2026-06-03 07:55:00'));
        $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-in'), [
                'latitude' => -6.2,
                'longitude' => 106.8,
            ])->assertStatus(200);

        // First check out
        $this->travelTo(Carbon::parse('2026-06-03 17:00:00'));
        $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-out'))
            ->assertStatus(200);

        // Second check out
        $response = $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-out'));

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'message' => 'Anda sudah menyelesaikan Check Out hari ini.'
            ]);
    }

    /**
     * Accessing attendance index page
     */
    public function test_employee_can_view_own_attendance_history(): void
    {
        Attendance::create([
            'employee_id' => $this->employee->id,
            'shift_id' => $this->shift->id,
            'date' => '2026-06-02',
            'check_in' => '07:58:00',
            'check_out' => '17:01:00',
            'gps_latitude' => '-6.2',
            'gps_longitude' => '106.8',
            'status' => 'hadir'
        ]);

        $response = $this->actingAs($this->karyawanUser)
            ->get(route('attendances.index'));

        $response->assertStatus(200)
            ->assertSee('Histori Kehadiran Saya')
            ->assertSee('07:58')
            ->assertSee('17:01');
    }

    /**
     * Employee check-in is rejected if outside office geofence radius
     */
    public function test_employee_cannot_check_in_outside_geofence(): void
    {
        $this->travelTo(Carbon::parse('2026-06-03 07:55:00'));

        // Check-in coordinates far away: latitude -6.3, longitude 106.9
        $response = $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-in'), [
                'latitude' => -6.300000,
                'longitude' => 106.900000,
            ]);

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
            ]);

        $this->assertStringContainsString('Anda berada di luar radius kantor', $response->json('message'));
    }

    /**
     * HR Admin can export attendance data successfully
     */
    public function test_hr_admin_can_export_attendance(): void
    {
        $hrdUser = User::create([
            'name' => 'HRD Admin',
            'email' => 'hrd.test@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'admin_hrd',
        ]);

        $response = $this->actingAs($hrdUser)
            ->get(route('attendances.export'));

        $response->assertStatus(200)
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
            
        $this->assertStringContainsString('attachment; filename=laporan_kehadiran_', $response->headers->get('Content-Disposition'));
    }

    /**
     * Karyawan is forbidden from exporting attendance data
     */
    public function test_karyawan_cannot_export_attendance(): void
    {
        $response = $this->actingAs($this->karyawanUser)
            ->get(route('attendances.export'));

        $response->assertStatus(403);
    }

    /**
     * Karyawan can check-in with a selfie photo successfully
     */
    public function test_karyawan_can_check_in_with_selfie(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        
        $this->travelTo(Carbon::parse('2026-06-03 07:55:00'));

        // Mock base64 selfie image (red 1x1 dot)
        $selfieBase64 = 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=';

        $response = $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-in'), [
                'latitude' => -6.200000,
                'longitude' => 106.800000,
                'selfie' => $selfieBase64
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true
            ]);

        $attendance = Attendance::first();
        $this->assertNotNull($attendance->selfie_in);
        $this->assertEquals('selfies/selfie_in_' . $this->employee->id . '_2026-06-03.jpg', $attendance->selfie_in);

        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($attendance->selfie_in);
    }

    /**
     * Karyawan can check-out with a selfie photo successfully
     */
    public function test_karyawan_can_check_out_with_selfie(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        
        $this->travelTo(Carbon::parse('2026-06-03 07:55:00'));

        // Precreate check-in attendance
        $attendance = Attendance::create([
            'employee_id' => $this->employee->id,
            'shift_id' => $this->shift->id,
            'date' => '2026-06-03',
            'check_in' => '07:55:00',
            'gps_latitude' => -6.200000,
            'gps_longitude' => 106.800000,
            'status' => 'hadir'
        ]);

        $this->travelTo(Carbon::parse('2026-06-03 17:05:00'));

        $selfieBase64 = 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=';

        $response = $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-out'), [
                'selfie' => $selfieBase64
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true
            ]);

        $attendance->refresh();
        $this->assertNotNull($attendance->selfie_out);
        $this->assertEquals('selfies/selfie_out_' . $this->employee->id . '_2026-06-03.jpg', $attendance->selfie_out);

        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($attendance->selfie_out);
    }
}
