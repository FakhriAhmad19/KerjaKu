<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\Department;
use App\Models\Position;
use App\Models\OvertimeRequest;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OvertimeRequestTest extends TestCase
{
    use RefreshDatabase;

    private Shift $shift;
    private Department $deptIT;
    private Department $deptHRD;
    private Position $positionDev;
    private Position $positionMgr;
    private User $karyawanUser1;
    private User $karyawanUser2;
    private User $managerUser;
    private User $hrdUser;
    
    private Employee $empKaryawan1;
    private Employee $empKaryawan2;
    private Employee $empManager;
    private Employee $empHrd;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Setup Shift
        $this->shift = Shift::create([
            'name' => 'Regular Shift',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
        ]);

        // 2. Setup Departments
        $this->deptIT = Department::create([
            'name' => 'IT Division',
            'description' => 'Information Technology'
        ]);

        $this->deptHRD = Department::create([
            'name' => 'HRD Division',
            'description' => 'Human Resources Department'
        ]);

        // 3. Setup Positions
        $this->positionDev = Position::create([
            'name' => 'Developer',
            'basic_salary' => 6000000.00,
            'allowance' => 1000000.00
        ]);

        $this->positionMgr = Position::create([
            'name' => 'IT Manager',
            'basic_salary' => 12000000.00,
            'allowance' => 3000000.00
        ]);

        // 4. Setup Karyawan 1 (IT Department)
        $this->karyawanUser1 = User::create([
            'name' => 'Karyawan IT Satu',
            'email' => 'karyawan1@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
        $this->empKaryawan1 = Employee::create([
            'user_id' => $this->karyawanUser1->id,
            'department_id' => $this->deptIT->id,
            'position_id' => $this->positionDev->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-IT-001',
            'name' => $this->karyawanUser1->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // 5. Setup Karyawan 2 (HRD Department)
        $this->karyawanUser2 = User::create([
            'name' => 'Karyawan HRD Dua',
            'email' => 'karyawan2@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
        $this->empKaryawan2 = Employee::create([
            'user_id' => $this->karyawanUser2->id,
            'department_id' => $this->deptHRD->id,
            'position_id' => $this->positionDev->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-HRD-001',
            'name' => $this->karyawanUser2->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // 6. Setup Manager (IT Department)
        $this->managerUser = User::create([
            'name' => 'Manager IT',
            'email' => 'manager@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
        ]);
        $this->empManager = Employee::create([
            'user_id' => $this->managerUser->id,
            'department_id' => $this->deptIT->id,
            'position_id' => $this->positionMgr->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-IT-MGR',
            'name' => $this->managerUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // 7. Setup HRD Admin
        $this->hrdUser = User::create([
            'name' => 'Admin HRD',
            'email' => 'admin@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'admin_hrd',
        ]);
        $this->empHrd = Employee::create([
            'user_id' => $this->hrdUser->id,
            'department_id' => $this->deptHRD->id,
            'position_id' => $this->positionMgr->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-HRD-MGR',
            'name' => $this->hrdUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);
    }

    /**
     * Guest cannot access overtime requests
     */
    public function test_guests_cannot_access_overtime_requests(): void
    {
        $this->get(route('overtime-requests.index'))->assertRedirect(route('login'));
        $this->get(route('overtime-requests.create'))->assertRedirect(route('login'));
        $this->post(route('overtime-requests.store'))->assertRedirect(route('login'));
    }

    /**
     * Karyawan can only see their own overtime requests
     */
    public function test_karyawan_can_only_see_own_requests(): void
    {
        // Overtime for Karyawan 1
        $ot1 = OvertimeRequest::create([
            'employee_id' => $this->empKaryawan1->id,
            'date' => '2026-06-10',
            'duration_hours' => 2.5,
            'reason' => 'Fix bug 1'
        ]);

        // Overtime for Karyawan 2
        $ot2 = OvertimeRequest::create([
            'employee_id' => $this->empKaryawan2->id,
            'date' => '2026-06-10',
            'duration_hours' => 3.0,
            'reason' => 'Fix bug 2'
        ]);

        $response = $this->actingAs($this->karyawanUser1)
            ->get(route('overtime-requests.index'));

        $response->assertStatus(200)
            ->assertSee('Fix bug 1')
            ->assertDontSee('Fix bug 2');
    }

    /**
     * Karyawan can create overtime request
     */
    public function test_karyawan_can_create_overtime_request(): void
    {
        $response = $this->actingAs($this->karyawanUser1)
            ->post(route('overtime-requests.store'), [
                'date' => '2026-06-12',
                'duration_hours' => 2.5,
                'reason' => 'Overtime task description.'
            ]);

        $response->assertRedirect(route('overtime-requests.index'));
        $this->assertDatabaseHas('overtime_requests', [
            'employee_id' => $this->empKaryawan1->id,
            'date' => '2026-06-12 00:00:00',
            'duration_hours' => 2.5,
            'status' => 'pending'
        ]);
    }

    /**
     * Duration hours validation
     */
    public function test_duration_hours_validation(): void
    {
        // 1. Too low duration
        $responseTooLow = $this->actingAs($this->karyawanUser1)
            ->post(route('overtime-requests.store'), [
                'date' => '2026-06-12',
                'duration_hours' => 0.2,
                'reason' => 'Short'
            ]);
        $responseTooLow->assertSessionHasErrors(['duration_hours']);

        // 2. Too high duration
        $responseTooHigh = $this->actingAs($this->karyawanUser1)
            ->post(route('overtime-requests.store'), [
                'date' => '2026-06-12',
                'duration_hours' => 10.0,
                'reason' => 'Too long'
            ]);
        $responseTooHigh->assertSessionHasErrors(['duration_hours']);
    }

    /**
     * Prevents duplicate requests on the same date
     */
    public function test_prevents_duplicate_requests_on_same_date(): void
    {
        // First request
        OvertimeRequest::create([
            'employee_id' => $this->empKaryawan1->id,
            'date' => '2026-06-12',
            'duration_hours' => 2.0,
            'reason' => 'First task'
        ]);

        // Duplicate date request
        $response = $this->actingAs($this->karyawanUser1)
            ->post(route('overtime-requests.store'), [
                'date' => '2026-06-12',
                'duration_hours' => 3.0,
                'reason' => 'Second task'
            ]);

        $response->assertSessionHas('error');
        $this->assertEquals(1, OvertimeRequest::count());
    }

    /**
     * Manager can approve department employee but not self
     */
    public function test_manager_approval_rules(): void
    {
        // 1. Staf IT request
        $otStaff = OvertimeRequest::create([
            'employee_id' => $this->empKaryawan1->id,
            'date' => '2026-06-12',
            'duration_hours' => 2.0,
            'reason' => 'Developer overtime'
        ]);

        // 2. Manager IT request
        $otManager = OvertimeRequest::create([
            'employee_id' => $this->empManager->id,
            'date' => '2026-06-12',
            'duration_hours' => 2.0,
            'reason' => 'Manager overtime'
        ]);

        // 3. Staf HRD request (different department)
        $otHrdStaff = OvertimeRequest::create([
            'employee_id' => $this->empKaryawan2->id,
            'date' => '2026-06-12',
            'duration_hours' => 2.0,
            'reason' => 'HRD overtime'
        ]);

        // Manager approves staff IT (allowed)
        $response1 = $this->actingAs($this->managerUser)
            ->post(route('overtime-requests.approve', $otStaff));
        $response1->assertRedirect();
        $this->assertEquals('approved', $otStaff->fresh()->status);
        $this->assertEquals($this->managerUser->id, $otStaff->fresh()->approved_by_id);

        // Manager tries to approve self (blocked)
        $responseSelf = $this->actingAs($this->managerUser)
            ->post(route('overtime-requests.approve', $otManager));
        $responseSelf->assertSessionHas('error');
        $this->assertEquals('pending', $otManager->fresh()->status);

        // Manager tries to approve HRD staff (blocked)
        $responseOutside = $this->actingAs($this->managerUser)
            ->post(route('overtime-requests.approve', $otHrdStaff));
        $responseOutside->assertSessionHas('error');
        $this->assertEquals('pending', $otHrdStaff->fresh()->status);
    }

    /**
     * Rejection requires reason
     */
    public function test_rejection_requires_reason(): void
    {
        $ot = OvertimeRequest::create([
            'employee_id' => $this->empKaryawan1->id,
            'date' => '2026-06-12',
            'duration_hours' => 2.0,
            'reason' => 'Overtime reason'
        ]);

        // Try reject without reason
        $responseNoReason = $this->actingAs($this->managerUser)
            ->post(route('overtime-requests.reject', $ot), []);
        $responseNoReason->assertSessionHasErrors(['reject_reason']);
        $this->assertEquals('pending', $ot->fresh()->status);

        // Try reject with too short reason
        $responseShortReason = $this->actingAs($this->managerUser)
            ->post(route('overtime-requests.reject', $ot), [
                'reject_reason' => 'No'
            ]);
        $responseShortReason->assertSessionHasErrors(['reject_reason']);
        $this->assertEquals('pending', $ot->fresh()->status);

        // Reject with valid reason
        $response = $this->actingAs($this->managerUser)
            ->post(route('overtime-requests.reject', $ot), [
                'reject_reason' => 'Alasan penolakan lembur yang valid.'
            ]);
        $response->assertRedirect();
        $this->assertEquals('rejected', $ot->fresh()->status);
        $this->assertEquals('Alasan penolakan lembur yang valid.', $ot->fresh()->reject_reason);
    }
}
