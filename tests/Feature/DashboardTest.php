<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use App\Models\Shift;
use App\Models\Attendance;
use App\Models\PerformanceReview;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $direkturUser;
    private Employee $adminEmployee;

    protected function setUp(): void
    {
        parent::setUp();

        $shift = Shift::create([
            'name' => 'Regular Shift',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
        ]);

        $dept = Department::create([
            'name' => 'HR Division',
            'description' => 'Human Resources'
        ]);

        $pos = Position::create([
            'name' => 'HR Specialist',
            'basic_salary' => 5000000.00,
            'allowance' => 1000000.00
        ]);

        $this->adminUser = User::create([
            'name' => 'HR Admin User',
            'email' => 'hrd@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'admin_hrd',
        ]);

        $this->adminEmployee = Employee::create([
            'user_id' => $this->adminUser->id,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'shift_id' => $shift->id,
            'employee_code' => 'EMP-HR-99',
            'name' => $this->adminUser->name,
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

    public function test_admin_dashboard_returns_correct_data(): void
    {
        // Seed some attendance data for the last few days
        Attendance::create([
            'employee_id' => $this->adminEmployee->id,
            'date' => Carbon::today()->toDateString(),
            'check_in' => '08:00:00',
            'status' => 'hadir',
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        Attendance::create([
            'employee_id' => $this->adminEmployee->id,
            'date' => Carbon::today()->subDay()->toDateString(),
            'check_in' => '08:15:00',
            'status' => 'telat',
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('weeklyAttendance');
        $response->assertViewHas('departmentsDistribution');
        
        $weeklyAttendance = $response->viewData('weeklyAttendance');
        $this->assertCount(7, $weeklyAttendance);
        
        // The last element is today (index 6)
        $this->assertEquals(1, $weeklyAttendance[6]['hadir']);
        $this->assertEquals(0, $weeklyAttendance[6]['telat']);
        
        // The second to last element is yesterday (index 5)
        $this->assertEquals(0, $weeklyAttendance[5]['hadir']);
        $this->assertEquals(1, $weeklyAttendance[5]['telat']);
    }

    public function test_direktur_dashboard_returns_correct_data(): void
    {
        // Seed performance review to calculate department averages
        PerformanceReview::create([
            'employee_id' => $this->adminEmployee->id,
            'reviewer_id' => $this->adminUser->id,
            'period' => '2026-06',
            'kpi_score' => 88.5,
            'notes' => 'Kerja bagus.'
        ]);

        $response = $this->actingAs($this->direkturUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('stats');
        $response->assertViewHas('departmentsData');

        $departmentsData = $response->viewData('departmentsData');
        $this->assertCount(1, $departmentsData);
        $this->assertEquals('HR Division', $departmentsData[0]['name']);
        $this->assertEquals(88.5, $departmentsData[0]['avg_score']);
    }

    public function test_karyawan_dashboard_returns_analytics_data(): void
    {
        $karyawanUser = User::create([
            'name' => 'Candra Developer',
            'email' => 'candra2@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
        
        $dept = Department::first();
        $pos = Position::first();
        $shift = Shift::first();

        $employee = Employee::create([
            'user_id' => $karyawanUser->id,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'shift_id' => $shift->id,
            'employee_code' => 'EMP-IT-002',
            'name' => $karyawanUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // Seed some attendance data for current month
        Attendance::create([
            'employee_id' => $employee->id,
            'date' => Carbon::now()->startOfMonth()->toDateString(),
            'status' => 'hadir',
        ]);

        Attendance::create([
            'employee_id' => $employee->id,
            'date' => Carbon::now()->startOfMonth()->addDay()->toDateString(),
            'status' => 'telat',
        ]);

        // Seed performance review for KPI history
        PerformanceReview::create([
            'employee_id' => $employee->id,
            'reviewer_id' => $this->adminUser->id,
            'period' => '2026-05',
            'kpi_score' => 75.0,
            'notes' => 'Cukup.'
        ]);

        PerformanceReview::create([
            'employee_id' => $employee->id,
            'reviewer_id' => $this->adminUser->id,
            'period' => '2026-06',
            'kpi_score' => 85.0,
            'notes' => 'Baik.'
        ]);

        $response = $this->actingAs($karyawanUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('kpiHistory');
        $response->assertViewHas('attendanceSummary');

        $kpiHistory = $response->viewData('kpiHistory');
        $this->assertCount(2, $kpiHistory);
        $this->assertEquals('2026-05', $kpiHistory[0]->period);
        $this->assertEquals('2026-06', $kpiHistory[1]->period);

        $attendanceSummary = $response->viewData('attendanceSummary');
        $this->assertEquals(1, $attendanceSummary['hadir']);
        $this->assertEquals(1, $attendanceSummary['telat']);
        $this->assertEquals(0, $attendanceSummary['izin']);

        $response->assertViewHas('monthlyAttendancesKeyed');
        $monthlyAttendancesKeyed = $response->viewData('monthlyAttendancesKeyed');
        $this->assertCount(2, $monthlyAttendancesKeyed);
    }

    public function test_manager_dashboard_returns_correct_data(): void
    {
        $managerUser = User::create([
            'name' => 'Manager User',
            'email' => 'manager@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
        ]);
        
        $dept = Department::first();
        $pos = Position::first();
        $shift = Shift::first();

        $managerEmployee = Employee::create([
            'user_id' => $managerUser->id,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'shift_id' => $shift->id,
            'employee_code' => 'EMP-MG-001',
            'name' => $managerUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // Create a staff user in the same department
        $staffUser = User::create([
            'name' => 'Staff User',
            'email' => 'staff@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);

        $staffEmployee = Employee::create([
            'user_id' => $staffUser->id,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'shift_id' => $shift->id,
            'employee_code' => 'EMP-ST-001',
            'name' => $staffUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // Create a staff user in another department
        $otherDept = Department::create([
            'name' => 'Other Division',
            'description' => 'Other'
        ]);

        $otherUser = User::create([
            'name' => 'Other User',
            'email' => 'other@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);

        $otherEmployee = Employee::create([
            'user_id' => $otherUser->id,
            'department_id' => $otherDept->id,
            'position_id' => $pos->id,
            'shift_id' => $shift->id,
            'employee_code' => 'EMP-ST-002',
            'name' => $otherUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // Seed leave requests:
        // 1. Pending leave from staff in same department (should be visible)
        $leaveVisible = \App\Models\LeaveRequest::create([
            'employee_id' => $staffEmployee->id,
            'start_date' => Carbon::tomorrow()->toDateString(),
            'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
            'reason' => 'Sakit kepala',
            'status' => 'pending',
        ]);

        // 2. Pending leave from manager self (should not be visible)
        $leaveInvisibleSelf = \App\Models\LeaveRequest::create([
            'employee_id' => $managerEmployee->id,
            'start_date' => Carbon::tomorrow()->toDateString(),
            'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
            'reason' => 'Liburan',
            'status' => 'pending',
        ]);

        // 3. Pending leave from other department staff (should not be visible)
        $leaveInvisibleOther = \App\Models\LeaveRequest::create([
            'employee_id' => $otherEmployee->id,
            'start_date' => Carbon::tomorrow()->toDateString(),
            'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
            'reason' => 'Sakit perut',
            'status' => 'pending',
        ]);

        // Seed overtime requests:
        // 1. Pending overtime from staff in same department (should be visible)
        $otVisible = \App\Models\OvertimeRequest::create([
            'employee_id' => $staffEmployee->id,
            'date' => Carbon::tomorrow()->toDateString(),
            'duration_hours' => 2.0,
            'reason' => 'Server deploy',
            'status' => 'pending',
        ]);

        // 2. Pending overtime from manager self (should not be visible)
        $otInvisibleSelf = \App\Models\OvertimeRequest::create([
            'employee_id' => $managerEmployee->id,
            'date' => Carbon::tomorrow()->toDateString(),
            'duration_hours' => 3.0,
            'reason' => 'Meeting direktur',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($managerUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('pendingLeaves');
        $response->assertViewHas('pendingOvertimes');

        $pendingLeaves = $response->viewData('pendingLeaves');
        $pendingOvertimes = $response->viewData('pendingOvertimes');

        // Verify visible / invisible leave requests
        $this->assertTrue($pendingLeaves->contains($leaveVisible));
        $this->assertFalse($pendingLeaves->contains($leaveInvisibleSelf));
        $this->assertFalse($pendingLeaves->contains($leaveInvisibleOther));

        // Verify visible / invisible overtime requests
        $this->assertTrue($pendingOvertimes->contains($otVisible));
        $this->assertFalse($pendingOvertimes->contains($otInvisibleSelf));
    }
}
