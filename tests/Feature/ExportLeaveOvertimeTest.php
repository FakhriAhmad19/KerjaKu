<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\Department;
use App\Models\Position;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportLeaveOvertimeTest extends TestCase
{
    use RefreshDatabase;

    private Shift $shift;
    private Department $departmentIt;
    private Department $departmentHrd;
    private Position $positionDev;
    private User $karyawanItUser;
    private Employee $karyawanItEmployee;
    private User $karyawanHrdUser;
    private Employee $karyawanHrdEmployee;
    private User $managerItUser;
    private Employee $managerItEmployee;
    private User $hrdAdminUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Setup Shift
        $this->shift = Shift::create([
            'name' => 'Regular',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
        ]);

        // Setup Departments
        $this->departmentIt = Department::create(['name' => 'IT Department']);
        $this->departmentHrd = Department::create(['name' => 'HRD Department']);

        // Setup Position
        $this->positionDev = Position::create([
            'name' => 'Developer',
            'basic_salary' => 5000000.00,
            'allowance' => 1000000.00
        ]);

        // Setup Karyawan IT
        $this->karyawanItUser = User::create([
            'name' => 'Candra Karyawan IT',
            'email' => 'candra.it@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
        $this->karyawanItEmployee = Employee::create([
            'user_id' => $this->karyawanItUser->id,
            'department_id' => $this->departmentIt->id,
            'position_id' => $this->positionDev->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-IT-001',
            'name' => $this->karyawanItUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // Setup Karyawan HRD
        $this->karyawanHrdUser = User::create([
            'name' => 'Dian Karyawan HRD',
            'email' => 'dian.hrd@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
        $this->karyawanHrdEmployee = Employee::create([
            'user_id' => $this->karyawanHrdUser->id,
            'department_id' => $this->departmentHrd->id,
            'position_id' => $this->positionDev->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-HRD-001',
            'name' => $this->karyawanHrdUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // Setup Manager IT
        $this->managerItUser = User::create([
            'name' => 'Budi Manager IT',
            'email' => 'budi.manager@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
        ]);
        $this->managerItEmployee = Employee::create([
            'user_id' => $this->managerItUser->id,
            'department_id' => $this->departmentIt->id,
            'position_id' => $this->positionDev->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-IT-MGR',
            'name' => $this->managerItUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // Setup HRD Admin
        $this->hrdAdminUser = User::create([
            'name' => 'Ahmad HRD Admin',
            'email' => 'ahmad.hrd@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'admin_hrd',
        ]);

        // Seed some Leave Requests
        LeaveRequest::create([
            'employee_id' => $this->karyawanItEmployee->id,
            'start_date' => '2026-06-10',
            'end_date' => '2026-06-12',
            'reason' => 'Cuti IT Karyawan',
            'status' => 'pending',
        ]);

        LeaveRequest::create([
            'employee_id' => $this->karyawanHrdEmployee->id,
            'start_date' => '2026-06-15',
            'end_date' => '2026-06-16',
            'reason' => 'Cuti HRD Karyawan',
            'status' => 'pending',
        ]);

        // Seed some Overtime Requests
        OvertimeRequest::create([
            'employee_id' => $this->karyawanItEmployee->id,
            'date' => '2026-06-05',
            'duration_hours' => 3.0,
            'reason' => 'Lembur IT Karyawan',
            'status' => 'pending',
        ]);

        OvertimeRequest::create([
            'employee_id' => $this->karyawanHrdEmployee->id,
            'date' => '2026-06-06',
            'duration_hours' => 2.0,
            'reason' => 'Lembur HRD Karyawan',
            'status' => 'pending',
        ]);
    }

    public function test_guests_cannot_export_leave_or_overtime(): void
    {
        $this->get(route('leave-requests.export'))->assertRedirect(route('login'));
        $this->get(route('overtime-requests.export'))->assertRedirect(route('login'));
    }

    public function test_karyawan_cannot_export_leave_or_overtime(): void
    {
        $this->actingAs($this->karyawanItUser)
            ->get(route('leave-requests.export'))
            ->assertStatus(403);

        $this->actingAs($this->karyawanItUser)
            ->get(route('overtime-requests.export'))
            ->assertStatus(403);
    }

    public function test_manager_can_only_export_own_department_leave_and_overtime(): void
    {
        // Manager IT exports leave
        $leaveResponse = $this->actingAs($this->managerItUser)
            ->get(route('leave-requests.export'));
        $leaveResponse->assertStatus(200);
        $leaveResponse->assertHeader('Content-type', 'text/csv; charset=utf-8');
        $leaveContent = $leaveResponse->streamedContent();
        
        $this->assertStringContainsString('Cuti IT Karyawan', $leaveContent);
        $this->assertStringNotContainsString('Cuti HRD Karyawan', $leaveContent);

        // Manager IT exports overtime
        $overtimeResponse = $this->actingAs($this->managerItUser)
            ->get(route('overtime-requests.export'));
        $overtimeResponse->assertStatus(200);
        $overtimeResponse->assertHeader('Content-type', 'text/csv; charset=utf-8');
        $overtimeContent = $overtimeResponse->streamedContent();

        $this->assertStringContainsString('Lembur IT Karyawan', $overtimeContent);
        $this->assertStringNotContainsString('Lembur HRD Karyawan', $overtimeContent);
    }

    public function test_hrd_admin_can_export_all_leave_and_overtime(): void
    {
        // HRD Admin exports leave
        $leaveResponse = $this->actingAs($this->hrdAdminUser)
            ->get(route('leave-requests.export'));
        $leaveResponse->assertStatus(200);
        $leaveContent = $leaveResponse->streamedContent();
        
        $this->assertStringContainsString('Cuti IT Karyawan', $leaveContent);
        $this->assertStringContainsString('Cuti HRD Karyawan', $leaveContent);

        // HRD Admin exports overtime
        $overtimeResponse = $this->actingAs($this->hrdAdminUser)
            ->get(route('overtime-requests.export'));
        $overtimeResponse->assertStatus(200);
        $overtimeContent = $overtimeResponse->streamedContent();

        $this->assertStringContainsString('Lembur IT Karyawan', $overtimeContent);
        $this->assertStringContainsString('Lembur HRD Karyawan', $overtimeContent);
    }
}
