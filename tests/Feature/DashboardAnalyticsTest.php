<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use App\Models\Shift;
use App\Models\Attendance;
use App\Models\OvertimeRequest;
use App\Models\Payroll;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $direkturUser;
    private Employee $employee;
    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();

        $shift = Shift::create([
            'name' => 'Regular Shift',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
        ]);

        $this->department = Department::create([
            'name' => 'IT Department',
            'description' => 'Information Technology'
        ]);

        $pos = Position::create([
            'name' => 'Senior Developer',
            'basic_salary' => 8000000.00,
            'allowance' => 2000000.00
        ]);

        $this->adminUser = User::create([
            'name' => 'HR Admin User',
            'email' => 'hrd@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'admin_hrd',
        ]);

        $this->employee = Employee::create([
            'user_id' => $this->adminUser->id,
            'department_id' => $this->department->id,
            'position_id' => $pos->id,
            'shift_id' => $shift->id,
            'employee_code' => 'EMP-IT-01',
            'name' => $this->adminUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonths(8),
        ]);

        $this->direkturUser = User::create([
            'name' => 'Direktur Utama',
            'email' => 'direktur@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'direktur',
        ]);
    }

    public function test_admin_dashboard_aggregates_analytics_correctly(): void
    {
        // 1. Seed monthly attendance to check monthly rates
        Attendance::create([
            'employee_id' => $this->employee->id,
            'date' => Carbon::now()->subMonths(1)->startOfMonth()->toDateString(),
            'status' => 'hadir',
        ]);
        Attendance::create([
            'employee_id' => $this->employee->id,
            'date' => Carbon::now()->subMonths(1)->startOfMonth()->addDay()->toDateString(),
            'status' => 'telat',
        ]);
        Attendance::create([
            'employee_id' => $this->employee->id,
            'date' => Carbon::now()->subMonths(1)->startOfMonth()->addDays(2)->toDateString(),
            'status' => 'alpha', // present rate should be 2/3 = 66.7%
        ]);

        // 2. Seed approved overtime for this department
        OvertimeRequest::create([
            'employee_id' => $this->employee->id,
            'date' => Carbon::now()->subDays(2)->toDateString(),
            'duration_hours' => 3.5,
            'reason' => 'Bug fixing',
            'status' => 'approved'
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('monthlyAttendanceRates');
        $response->assertViewHas('overtimePerDepartment');

        $rates = $response->viewData('monthlyAttendanceRates');
        $this->assertNotEmpty($rates);
        // Find rate for previous month
        $prevMonthLabel = Carbon::now()->subMonths(1)->startOfMonth()->locale('id')->translatedFormat('M Y');
        $targetRate = collect($rates)->firstWhere('label', $prevMonthLabel);
        $this->assertNotNull($targetRate);
        $this->assertEquals(66.7, $targetRate['rate']);

        $overtimes = $response->viewData('overtimePerDepartment');
        $this->assertNotEmpty($overtimes);
        $targetOvertime = collect($overtimes)->firstWhere('name', 'IT Department');
        $this->assertNotNull($targetOvertime);
        $this->assertEquals(3.5, $targetOvertime['total_hours']);
    }

    public function test_direktur_dashboard_aggregates_analytics_correctly(): void
    {
        // 1. Seed paid payroll expenses
        Payroll::create([
            'employee_id' => $this->employee->id,
            'period' => Carbon::now()->subMonths(1)->format('Y-m'),
            'basic_salary' => 8000000.00,
            'allowances' => 2000000.00,
            'deductions' => 0.00,
            'net_salary' => 10000000.00,
            'status' => 'paid'
        ]);

        // 2. Seed approved overtime
        OvertimeRequest::create([
            'employee_id' => $this->employee->id,
            'date' => Carbon::now()->subDays(2)->toDateString(),
            'duration_hours' => 5.0,
            'reason' => 'Data migration',
            'status' => 'approved'
        ]);

        $response = $this->actingAs($this->direkturUser)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('monthlyPayrollExpenses');
        $response->assertViewHas('overtimePerDepartment');

        $expenses = $response->viewData('monthlyPayrollExpenses');
        $this->assertNotEmpty($expenses);
        $prevMonthLabel = Carbon::now()->subMonths(1)->startOfMonth()->locale('id')->translatedFormat('M Y');
        $targetExpense = collect($expenses)->firstWhere('label', $prevMonthLabel);
        $this->assertNotNull($targetExpense);
        $this->assertEquals(10000000, $targetExpense['expense']);

        $overtimes = $response->viewData('overtimePerDepartment');
        $this->assertNotEmpty($overtimes);
        $targetOvertime = collect($overtimes)->firstWhere('name', 'IT Department');
        $this->assertNotNull($targetOvertime);
        $this->assertEquals(5.0, $targetOvertime['total_hours']);
    }
}
