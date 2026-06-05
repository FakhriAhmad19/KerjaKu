<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use App\Models\Shift;
use App\Models\Attendance;
use App\Models\Payroll;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportPdfTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $direkturUser;
    private User $managerUser;
    private User $karyawanUser;
    private Employee $employee;

    protected function setUp(): void
    {
        parent::setUp();

        $shift = Shift::create([
            'name' => 'Regular Shift',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
        ]);

        $dept = Department::create([
            'name' => 'IT Department',
            'description' => 'Information Technology'
        ]);

        $pos = Position::create([
            'name' => 'Developer',
            'basic_salary' => 6000000.00,
            'allowance' => 1000000.00
        ]);

        $this->adminUser = User::create([
            'name' => 'HR Admin User',
            'email' => 'hrd@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'admin_hrd',
        ]);

        $this->employee = Employee::create([
            'user_id' => $this->adminUser->id,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'shift_id' => $shift->id,
            'employee_code' => 'EMP-IT-01',
            'name' => $this->adminUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonths(2),
        ]);

        $this->direkturUser = User::create([
            'name' => 'Direktur Utama',
            'email' => 'direktur@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'direktur',
        ]);

        $this->managerUser = User::create([
            'name' => 'Manager IT',
            'email' => 'manager@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
        ]);

        $this->karyawanUser = User::create([
            'name' => 'Karyawan Dev',
            'email' => 'karyawan@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
    }

    public function test_admin_hrd_and_direktur_can_download_attendance_pdf(): void
    {
        // Seed some attendance data
        Attendance::create([
            'employee_id' => $this->employee->id,
            'date' => Carbon::today()->toDateString(),
            'status' => 'hadir',
        ]);

        // 1. Admin HRD
        $response1 = $this->actingAs($this->adminUser)->get(route('attendances.report-pdf'));
        $response1->assertStatus(200);
        $response1->assertHeader('Content-Type', 'application/pdf');

        // 2. Direktur
        $response2 = $this->actingAs($this->direkturUser)->get(route('attendances.report-pdf'));
        $response2->assertStatus(200);
        $response2->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_manager_and_karyawan_cannot_download_attendance_pdf(): void
    {
        // 1. Manager
        $response1 = $this->actingAs($this->managerUser)->get(route('attendances.report-pdf'));
        $response1->assertStatus(403);

        // 2. Karyawan
        $response2 = $this->actingAs($this->karyawanUser)->get(route('attendances.report-pdf'));
        $response2->assertStatus(403);
    }

    public function test_admin_hrd_and_direktur_can_download_payroll_pdf(): void
    {
        // Seed some payroll data
        Payroll::create([
            'employee_id' => $this->employee->id,
            'period' => Carbon::now()->format('Y-m'),
            'basic_salary' => 6000000.00,
            'allowances' => 1000000.00,
            'deductions' => 0.00,
            'net_salary' => 7000000.00,
            'status' => 'paid'
        ]);

        // 1. Admin HRD
        $response1 = $this->actingAs($this->adminUser)->get(route('payrolls.report-pdf'));
        $response1->assertStatus(200);
        $response1->assertHeader('Content-Type', 'application/pdf');

        // 2. Direktur
        $response2 = $this->actingAs($this->direkturUser)->get(route('payrolls.report-pdf'));
        $response2->assertStatus(200);
        $response2->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_manager_and_karyawan_cannot_download_payroll_pdf(): void
    {
        // 1. Manager
        $response1 = $this->actingAs($this->managerUser)->get(route('payrolls.report-pdf'));
        $response1->assertStatus(403);

        // 2. Karyawan
        $response2 = $this->actingAs($this->karyawanUser)->get(route('payrolls.report-pdf'));
        $response2->assertStatus(403);
    }
}
