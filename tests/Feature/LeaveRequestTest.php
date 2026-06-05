<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\Department;
use App\Models\Position;
use App\Models\LeaveRequest;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveRequestTest extends TestCase
{
    use RefreshDatabase;

    private Shift $shift;
    private Department $departmentIt;
    private Department $departmentHrd;
    private Position $positionDev;
    private User $karyawanUser;
    private Employee $karyawanEmployee;
    private User $managerUser;
    private Employee $managerEmployee;
    private User $hrdUser;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Setup Shifts
        $this->shift = Shift::create([
            'name' => 'Regular',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
        ]);

        // 2. Setup Departments
        $this->departmentIt = Department::create(['name' => 'IT Department']);
        $this->departmentHrd = Department::create(['name' => 'HRD Department']);

        // 3. Setup Positions
        $this->positionDev = Position::create([
            'name' => 'Software Engineer',
            'basic_salary' => 5000000.00,
            'allowance' => 1000000.00
        ]);

        // 4. Setup Karyawan
        $this->karyawanUser = User::create([
            'name' => 'Candra Karyawan',
            'email' => 'candra@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
        $this->karyawanEmployee = Employee::create([
            'user_id' => $this->karyawanUser->id,
            'department_id' => $this->departmentIt->id,
            'position_id' => $this->positionDev->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-IT-002',
            'name' => $this->karyawanUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // 5. Setup Manager
        $this->managerUser = User::create([
            'name' => 'Budi Manager',
            'email' => 'budi@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
        ]);
        $this->managerEmployee = Employee::create([
            'user_id' => $this->managerUser->id,
            'department_id' => $this->departmentIt->id,
            'position_id' => $this->positionDev->id, // simplified
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-IT-001',
            'name' => $this->managerUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // 6. Setup HRD Admin
        $this->hrdUser = User::create([
            'name' => 'Ahmad HRD',
            'email' => 'ahmad@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'admin_hrd',
        ]);
    }

    /**
     * Guest is redirected to login
     */
    public function test_guests_cannot_access_leave_requests(): void
    {
        $this->get(route('leave-requests.index'))->assertRedirect(route('login'));
        $this->get(route('leave-requests.create'))->assertRedirect(route('login'));
        $this->post(route('leave-requests.store'))->assertRedirect(route('login'));
    }

    /**
     * Karyawan can view create form and submit request
     */
    public function test_karyawan_can_submit_leave_request(): void
    {
        $startDate = Carbon::today()->addDay()->toDateString();
        $endDate = Carbon::today()->addDays(3)->toDateString();

        $this->actingAs($this->karyawanUser)
            ->get(route('leave-requests.create'))
            ->assertStatus(200);

        $response = $this->actingAs($this->karyawanUser)
            ->post(route('leave-requests.store'), [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'reason' => 'Keperluan keluarga penting',
            ]);

        $response->assertRedirect(route('leave-requests.index'));
        
        $this->assertDatabaseHas('leave_requests', [
            'employee_id' => $this->karyawanEmployee->id,
            'start_date' => $startDate . ' 00:00:00', // SQLite date formatting cast
            'end_date' => $endDate . ' 00:00:00',
            'reason' => 'Keperluan keluarga penting',
            'status' => 'pending',
        ]);
    }

    /**
     * Date validation: end date cannot be before start date
     */
    public function test_cannot_submit_leave_with_invalid_dates(): void
    {
        $response = $this->actingAs($this->karyawanUser)
            ->from(route('leave-requests.create'))
            ->post(route('leave-requests.store'), [
                'start_date' => Carbon::today()->addDays(3)->toDateString(),
                'end_date' => Carbon::today()->addDay()->toDateString(), // Invalid: before start_date
                'reason' => 'Mencoba merusak sistem',
            ]);

        $response->assertRedirect(route('leave-requests.create'));
        $response->assertSessionHasErrors(['end_date']);
    }

    /**
     * Manager cannot approve own request
     */
    public function test_manager_cannot_approve_own_leave_request(): void
    {
        // 1. Create a leave request for the manager
        $leave = LeaveRequest::create([
            'employee_id' => $this->managerEmployee->id,
            'start_date' => Carbon::today()->addDay()->toDateString(),
            'end_date' => Carbon::today()->addDay()->toDateString(),
            'reason' => 'Cuti Manager',
            'status' => 'pending',
        ]);

        // 2. Try to approve as that manager
        $response = $this->actingAs($this->managerUser)
            ->post(route('leave-requests.approve', $leave));

        $response->assertSessionHas('error');
        $this->assertEquals('pending', $leave->fresh()->status);
    }

    /**
     * Manager can approve employee request in same department
     */
    public function test_manager_can_approve_department_employee(): void
    {
        $leave = LeaveRequest::create([
            'employee_id' => $this->karyawanEmployee->id,
            'start_date' => Carbon::today()->addDay()->toDateString(),
            'end_date' => Carbon::today()->addDay()->toDateString(),
            'reason' => 'Cuti Karyawan',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->managerUser)
            ->post(route('leave-requests.approve', $leave));

        $response->assertSessionHas('success');
        $this->assertEquals('approved_manager', $leave->fresh()->status);
        $this->assertEquals($this->managerUser->id, $leave->fresh()->approved_by_manager_id);
    }

    /**
     * Manager cannot approve employee request in other department
     */
    public function test_manager_cannot_approve_other_department_employee(): void
    {
        // Setup another department employee
        $otherUser = User::create([
            'name' => 'HRD Employee',
            'email' => 'hrd_emp@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
        $otherEmployee = Employee::create([
            'user_id' => $otherUser->id,
            'department_id' => $this->departmentHrd->id, // Different department
            'position_id' => $this->positionDev->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-HRD-002',
            'name' => $otherUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        $leave = LeaveRequest::create([
            'employee_id' => $otherEmployee->id,
            'start_date' => Carbon::today()->addDay()->toDateString(),
            'end_date' => Carbon::today()->addDay()->toDateString(),
            'reason' => 'Cuti HRD',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->managerUser)
            ->post(route('leave-requests.approve', $leave));

        $response->assertSessionHas('error');
        $this->assertEquals('pending', $leave->fresh()->status);
    }

    /**
     * HRD final approval generates attendances of status 'izin'
     */
    public function test_hrd_approval_generates_attendances(): void
    {
        // 1. Create a request already approved by manager
        $leave = LeaveRequest::create([
            'employee_id' => $this->karyawanEmployee->id,
            'start_date' => '2026-06-10',
            'end_date' => '2026-06-12', // 3 days
            'reason' => 'Cuti panjang',
            'status' => 'approved_manager',
            'approved_by_manager_id' => $this->managerUser->id,
        ]);

        // 2. Approve as HRD
        $response = $this->actingAs($this->hrdUser)
            ->post(route('leave-requests.approve', $leave));

        $response->assertSessionHas('success');
        $this->assertEquals('approved_hrd', $leave->fresh()->status);
        $this->assertEquals($this->hrdUser->id, $leave->fresh()->approved_by_hrd_id);

        // 3. Verify attendance rows are generated in DB
        $this->assertDatabaseHas('attendances', [
            'employee_id' => $this->karyawanEmployee->id,
            'date' => '2026-06-10 00:00:00',
            'status' => 'izin',
            'check_in' => null,
            'check_out' => null,
        ]);
        $this->assertDatabaseHas('attendances', [
            'employee_id' => $this->karyawanEmployee->id,
            'date' => '2026-06-11 00:00:00',
            'status' => 'izin',
        ]);
        $this->assertDatabaseHas('attendances', [
            'employee_id' => $this->karyawanEmployee->id,
            'date' => '2026-06-12 00:00:00',
            'status' => 'izin',
        ]);

        // Total of 3 attendance records should be generated
        $this->assertEquals(3, Attendance::where('employee_id', $this->karyawanEmployee->id)->count());
    }

    /**
     * Manager reject requires a reason
     */
    public function test_manager_reject_requires_reason(): void
    {
        $leave = LeaveRequest::create([
            'employee_id' => $this->karyawanEmployee->id,
            'start_date' => Carbon::today()->addDay()->toDateString(),
            'end_date' => Carbon::today()->addDay()->toDateString(),
            'reason' => 'Cuti Karyawan',
            'status' => 'pending',
        ]);

        // Reject with empty reason
        $response = $this->actingAs($this->managerUser)
            ->post(route('leave-requests.reject', $leave), [
                'reject_reason' => '',
            ]);

        $response->assertSessionHasErrors(['reject_reason']);
        $this->assertEquals('pending', $leave->fresh()->status);

        // Reject with valid reason
        $response2 = $this->actingAs($this->managerUser)
            ->post(route('leave-requests.reject', $leave), [
                'reject_reason' => 'Sedang banyak deadline rilis produk',
            ]);

        $response2->assertSessionHas('success');
        $this->assertEquals('rejected', $leave->fresh()->status);
        $this->assertEquals('Sedang banyak deadline rilis produk', $leave->fresh()->reject_reason);
    }
}
