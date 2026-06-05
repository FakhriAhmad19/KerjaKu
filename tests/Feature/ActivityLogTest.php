<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\Department;
use App\Models\Position;
use App\Models\ActivityLog;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use App\Models\Payroll;
use App\Models\PerformanceReview;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    private User $karyawanUser;
    private User $managerUser;
    private User $hrdUser;
    private User $direkturUser;

    private Employee $empKaryawan;
    private Employee $empManager;
    private Employee $empHrd;

    private Shift $shift;
    private Department $department;
    private Position $position;

    protected function setUp(): void
    {
        parent::setUp();
        config(['attendance.office_longitude' => 106.816666]);

        // Setup base data
        $this->shift = Shift::create([
            'name' => 'Regular Shift',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
        ]);

        $this->department = Department::create([
            'name' => 'IT Division',
            'description' => 'Information Technology'
        ]);

        $this->position = Position::create([
            'name' => 'Developer',
            'basic_salary' => 6000000.00,
            'allowance' => 1000000.00
        ]);

        $this->karyawanUser = User::create([
            'name' => 'Karyawan Satu',
            'email' => 'karyawan@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
        $this->empKaryawan = Employee::create([
            'user_id' => $this->karyawanUser->id,
            'department_id' => $this->department->id,
            'position_id' => $this->position->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-001',
            'name' => $this->karyawanUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        $this->managerUser = User::create([
            'name' => 'Manager Satu',
            'email' => 'manager@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
        ]);
        $this->empManager = Employee::create([
            'user_id' => $this->managerUser->id,
            'department_id' => $this->department->id,
            'position_id' => $this->position->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-MGR',
            'name' => $this->managerUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        $this->hrdUser = User::create([
            'name' => 'HRD Admin',
            'email' => 'hrd@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'admin_hrd',
        ]);
        $this->empHrd = Employee::create([
            'user_id' => $this->hrdUser->id,
            'department_id' => $this->department->id,
            'position_id' => $this->position->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-HRD',
            'name' => $this->hrdUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        $this->direkturUser = User::create([
            'name' => 'Direktur Utama',
            'email' => 'direktur@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'direktur',
        ]);
    }

    /**
     * Test access controls for activity logs index
     */
    public function test_access_controls(): void
    {
        // 1. Guest redirected to login
        $this->get(route('activity-logs.index'))
            ->assertStatus(302)
            ->assertRedirect(route('login'));

        // 2. Karyawan gets 403
        $this->actingAs($this->karyawanUser)
            ->get(route('activity-logs.index'))
            ->assertStatus(403);

        // 3. Manager gets 403
        $this->actingAs($this->managerUser)
            ->get(route('activity-logs.index'))
            ->assertStatus(403);

        // 4. Admin HRD gets 200
        $this->actingAs($this->hrdUser)
            ->get(route('activity-logs.index'))
            ->assertStatus(200);

        // 5. Direktur gets 200
        $this->actingAs($this->direkturUser)
            ->get(route('activity-logs.index'))
            ->assertStatus(200);
    }

    /**
     * Test search and date filtering
     */
    public function test_filtering_and_search(): void
    {
        // Create manual logs
        \Illuminate\Support\Facades\DB::table('activity_logs')->insert([
            'user_id' => $this->karyawanUser->id,
            'activity' => 'Check In',
            'description' => 'Karyawan check in di kantor',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0',
            'created_at' => Carbon::now()->subDays(5),
            'updated_at' => Carbon::now()->subDays(5),
        ]);

        \Illuminate\Support\Facades\DB::table('activity_logs')->insert([
            'user_id' => $this->hrdUser->id,
            'activity' => 'Generasi Payroll',
            'description' => 'Membangkitkan payroll periode 2026-06',
            'ip_address' => '192.168.1.1',
            'user_agent' => 'Chrome',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Search check in (returns 1 log)
        $response = $this->actingAs($this->hrdUser)
            ->get(route('activity-logs.index', ['search' => 'Check In']));
        $response->assertStatus(200);
        $response->assertSee('Karyawan check in di kantor');
        $response->assertDontSee('Membangkitkan payroll');

        // Search by username
        $response = $this->actingAs($this->hrdUser)
            ->get(route('activity-logs.index', ['search' => 'HRD Admin']));
        $response->assertStatus(200);
        $response->assertSee('Membangkitkan payroll');
        $response->assertDontSee('Karyawan check in di kantor');

        // Date filter
        $response = $this->actingAs($this->hrdUser)
            ->get(route('activity-logs.index', [
                'start_date' => Carbon::now()->subDays(2)->toDateString(),
                'end_date' => Carbon::now()->addDay()->toDateString()
            ]));
        $response->assertStatus(200);
        $response->assertSee('Membangkitkan payroll');
        $response->assertDontSee('Karyawan check in di kantor');
    }

    /**
     * Test that Attendance Actions trigger Activity Logs
     */
    public function test_attendance_logging(): void
    {
        // 1. Check In
        $response = $this->actingAs($this->karyawanUser)
            ->post(route('attendance.check-in'), [
                'latitude' => -6.200000,
                'longitude' => 106.816666
            ]);
        $response->assertStatus(200);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->karyawanUser->id,
            'activity' => 'Check In',
        ]);

        // 2. Check Out
        $response = $this->actingAs($this->karyawanUser)
            ->post(route('attendance.check-out'));
        $response->assertStatus(200);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->karyawanUser->id,
            'activity' => 'Check Out',
        ]);
    }

    /**
     * Test that Leave Actions trigger Activity Logs
     */
    public function test_leave_request_logging(): void
    {
        // 1. Submit Leave Request
        $response = $this->actingAs($this->karyawanUser)
            ->post(route('leave-requests.store'), [
                'start_date' => Carbon::tomorrow()->toDateString(),
                'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
                'reason' => 'Ada keperluan keluarga mendesak.'
            ]);
        $response->assertStatus(302);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->karyawanUser->id,
            'activity' => 'Pengajuan Cuti',
        ]);

        $leave = LeaveRequest::first();

        // 2. Manager Approve
        $response = $this->actingAs($this->managerUser)
            ->post(route('leave-requests.approve', $leave));
        $response->assertStatus(302);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->managerUser->id,
            'activity' => 'Persetujuan Cuti (Manager)',
        ]);

        // 3. HRD Approve
        $response = $this->actingAs($this->hrdUser)
            ->post(route('leave-requests.approve', $leave));
        $response->assertStatus(302);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->hrdUser->id,
            'activity' => 'Persetujuan Cuti (HRD)',
        ]);
    }

    /**
     * Test that Overtime Actions trigger Activity Logs
     */
    public function test_overtime_request_logging(): void
    {
        // 1. Submit Overtime
        $response = $this->actingAs($this->karyawanUser)
            ->post(route('overtime-requests.store'), [
                'date' => Carbon::tomorrow()->toDateString(),
                'duration_hours' => 2.5,
                'reason' => 'Menyelesaikan debugging production.'
            ]);
        $response->assertStatus(302);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->karyawanUser->id,
            'activity' => 'Pengajuan Lembur',
        ]);

        $overtime = OvertimeRequest::first();

        // 2. Manager Approve
        $response = $this->actingAs($this->managerUser)
            ->post(route('overtime-requests.approve', $overtime));
        $response->assertStatus(302);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->managerUser->id,
            'activity' => 'Persetujuan Lembur',
        ]);
    }

    /**
     * Test that Payroll Actions trigger Activity Logs
     */
    public function test_payroll_logging(): void
    {
        // 1. Generate Payroll
        $response = $this->actingAs($this->hrdUser)
            ->post(route('payrolls.generate'), [
                'period' => '2026-06'
            ]);
        $response->assertStatus(302);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->hrdUser->id,
            'activity' => 'Generasi Payroll',
        ]);

        $payroll = Payroll::first();

        // 2. Pay Payroll
        $response = $this->actingAs($this->hrdUser)
            ->post(route('payrolls.pay', $payroll));
        $response->assertStatus(302);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->hrdUser->id,
            'activity' => 'Pembayaran Payroll',
        ]);

        // 3. Delete Payroll
        $payrollDraft = Payroll::create([
            'employee_id' => $this->empKaryawan->id,
            'period' => '2026-07',
            'basic_salary' => 5000000,
            'allowances' => 500000,
            'deductions' => 0,
            'net_salary' => 5500000,
            'status' => 'draft'
        ]);

        $response = $this->actingAs($this->hrdUser)
            ->delete(route('payrolls.destroy', $payrollDraft));
        $response->assertStatus(302);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->hrdUser->id,
            'activity' => 'Penghapusan Payroll',
        ]);
    }

    /**
     * Test that Performance Reviews Actions trigger Activity Logs
     */
    public function test_performance_review_logging(): void
    {
        // 1. Store KPI
        $response = $this->actingAs($this->managerUser)
            ->post(route('performance-reviews.store'), [
                'employee_id' => $this->empKaryawan->id,
                'period' => '2026-06',
                'kpi_score' => 88.5,
                'notes' => 'Kerja sangat bagus.'
            ]);
        $response->assertStatus(302);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->managerUser->id,
            'activity' => 'Simpan Nilai KPI',
        ]);

        $review = PerformanceReview::first();

        // 2. Update KPI
        $response = $this->actingAs($this->managerUser)
            ->put(route('performance-reviews.update', $review), [
                'kpi_score' => 92.0,
                'notes' => 'Kinerja ditingkatkan setelah evaluasi.'
            ]);
        $response->assertStatus(302);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->managerUser->id,
            'activity' => 'Pembaruan Nilai KPI',
        ]);

        // 3. Destroy KPI
        $response = $this->actingAs($this->managerUser)
            ->delete(route('performance-reviews.destroy', $review));
        $response->assertStatus(302);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->managerUser->id,
            'activity' => 'Penghapusan Nilai KPI',
        ]);
    }

    /**
     * Test login and logout logging
     */
    public function test_auth_logging(): void
    {
        // 1. Login
        $response = $this->post('/login', [
            'email' => 'karyawan@kerjaku.com',
            'password' => 'password',
        ]);
        $response->assertStatus(302);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->karyawanUser->id,
            'activity' => 'Login',
        ]);

        // 2. Logout
        $response = $this->actingAs($this->karyawanUser)
            ->post('/logout');
        $response->assertStatus(302);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->karyawanUser->id,
            'activity' => 'Logout',
        ]);
    }

    /**
     * Test that Admin HRD and Direktur can export activity logs as CSV
     */
    public function test_export_csv(): void
    {
        // Create manual logs
        \Illuminate\Support\Facades\DB::table('activity_logs')->insert([
            'user_id' => $this->karyawanUser->id,
            'activity' => 'Check In',
            'description' => 'Karyawan check in di kantor',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // 1. Guests cannot export
        $this->get(route('activity-logs.export'))
            ->assertStatus(302);

        // 2. Karyawan cannot export
        $this->actingAs($this->karyawanUser)
            ->get(route('activity-logs.export'))
            ->assertStatus(403);

        // 3. Admin HRD can export
        $response = $this->actingAs($this->hrdUser)
            ->get(route('activity-logs.export', ['search' => 'Check In']));
        
        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition', 'attachment; filename=log_aktivitas_' . date('Ymd_His') . '.csv');
        $this->assertStringContainsString('Karyawan check in di kantor', $response->streamedContent());
    }
}

