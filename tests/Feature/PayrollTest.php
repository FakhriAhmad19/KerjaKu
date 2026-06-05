<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\Department;
use App\Models\Position;
use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\PayrollDetail;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollTest extends TestCase
{
    use RefreshDatabase;

    private Shift $shift;
    private Department $department;
    private Position $position;
    private User $karyawanUser;
    private Employee $employee;
    private User $hrdUser;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Setup Shift
        $this->shift = Shift::create([
            'name' => 'Regular',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
        ]);

        // 2. Setup Department
        $this->department = Department::create([
            'name' => 'IT Division',
            'description' => 'IT Department'
        ]);

        // 3. Setup Position with Salary & Allowance
        $this->position = Position::create([
            'name' => 'Senior Developer',
            'basic_salary' => 8000000.00,
            'allowance' => 2000000.00
        ]);

        // 4. Setup Karyawan
        $this->karyawanUser = User::create([
            'name' => 'Candra Developer',
            'email' => 'candra@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
        $this->employee = Employee::create([
            'user_id' => $this->karyawanUser->id,
            'department_id' => $this->department->id,
            'position_id' => $this->position->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-IT-002',
            'name' => $this->karyawanUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // 5. Setup HRD Admin
        $this->hrdUser = User::create([
            'name' => 'Ahmad HRD',
            'email' => 'admin@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'admin_hrd',
        ]);
    }

    /**
     * Guest cannot access payroll pages
     */
    public function test_guests_cannot_access_payroll(): void
    {
        $this->get(route('payrolls.index'))->assertRedirect(route('login'));
        $this->post(route('payrolls.generate'))->assertRedirect(route('login'));
    }

    /**
     * Admin HRD can generate payroll and correctly calculate deductions
     */
    public function test_hrd_can_generate_payroll_with_correct_calculations(): void
    {
        // 1. Create simulated attendance records for 2026-06 (June)
        // Lateness 1: status = 'telat'
        Attendance::create([
            'employee_id' => $this->employee->id,
            'shift_id' => $this->shift->id,
            'date' => '2026-06-10 00:00:00',
            'check_in' => '08:05:00',
            'status' => 'telat'
        ]);

        // Lateness 2: status = 'telat'
        Attendance::create([
            'employee_id' => $this->employee->id,
            'shift_id' => $this->shift->id,
            'date' => '2026-06-11 00:00:00',
            'check_in' => '08:15:00',
            'status' => 'telat'
        ]);

        // Alpha 1: status = 'alpha'
        Attendance::create([
            'employee_id' => $this->employee->id,
            'shift_id' => $this->shift->id,
            'date' => '2026-06-12 00:00:00',
            'status' => 'alpha'
        ]);

        // 2. Generate payroll for June 2026
        $response = $this->actingAs($this->hrdUser)
            ->post(route('payrolls.generate'), [
                'period' => '2026-06'
            ]);

        $response->assertRedirect(route('payrolls.index'));
        $response->assertSessionHas('success');

        // Deductions = (2 * 50k) + (1 * 100k) = 200,000
        // Net salary = (8,000,000 + 2,000,000) - 200,000 = 9,800,000
        $this->assertDatabaseHas('payrolls', [
            'employee_id' => $this->employee->id,
            'period' => '2026-06',
            'basic_salary' => '8000000.00',
            'allowances' => '2000000.00',
            'deductions' => '200000.00',
            'net_salary' => '9800000.00',
            'status' => 'draft',
        ]);

        $payroll = Payroll::where('employee_id', $this->employee->id)->where('period', '2026-06')->first();

        // Check details generated
        $this->assertDatabaseHas('payroll_details', [
            'payroll_id' => $payroll->id,
            'type' => 'allowance',
            'name' => 'Tunjangan Jabatan',
            'amount' => '2000000.00',
        ]);

        $this->assertDatabaseHas('payroll_details', [
            'payroll_id' => $payroll->id,
            'type' => 'deduction',
            'name' => 'Potongan Terlambat (2x)',
            'amount' => '100000.00',
        ]);

        $this->assertDatabaseHas('payroll_details', [
            'payroll_id' => $payroll->id,
            'type' => 'deduction',
            'name' => 'Potongan Mangkir (1 hari)',
            'amount' => '100000.00',
        ]);
    }

    /**
     * Karyawan cannot view draft payroll in history list
     */
    public function test_karyawan_cannot_view_draft_payroll(): void
    {
        // 1. Create a draft payroll
        $payroll = Payroll::create([
            'employee_id' => $this->employee->id,
            'period' => '2026-06',
            'basic_salary' => 8000000,
            'allowances' => 2000000,
            'deductions' => 0,
            'net_salary' => 10000000,
            'status' => 'draft',
        ]);

        // 2. Karyawan accesses index page
        $response = $this->actingAs($this->karyawanUser)
            ->get(route('payrolls.index'));

        $response->assertStatus(200)
            ->assertDontSee('Juni 2026') // Should not render June 2026
            ->assertSee('Belum ada catatan payroll');
    }

    /**
     * HRD can pay draft payroll and then Karyawan can view/print slip
     */
    public function test_karyawan_can_view_paid_payroll_only(): void
    {
        $payroll = Payroll::create([
            'employee_id' => $this->employee->id,
            'period' => '2026-06',
            'basic_salary' => 8000000,
            'allowances' => 2000000,
            'deductions' => 0,
            'net_salary' => 10000000,
            'status' => 'draft',
        ]);

        // Karyawan cannot access slip page
        $this->actingAs($this->karyawanUser)
            ->get(route('payrolls.slip', $payroll))
            ->assertStatus(403);

        // HRD pays the payroll
        $response = $this->actingAs($this->hrdUser)
            ->post(route('payrolls.pay', $payroll));

        $response->assertSessionHas('success');
        $this->assertEquals('paid', $payroll->fresh()->status);

        // Now Karyawan can view history and open slip
        $this->actingAs($this->karyawanUser)
            ->get(route('payrolls.index'))
            ->assertSee(Carbon::parse($payroll->period . '-01')->translatedFormat('F Y'))
            ->assertSee('Paid');

        $this->actingAs($this->karyawanUser)
            ->get(route('payrolls.slip', $payroll))
            ->assertStatus(200)
            ->assertSee('SLIP GAJI RESMI')
            ->assertSee('Candra Developer')
            ->assertSee('Rp 10.000.000');
    }

    /**
     * Karyawan cannot see another employee's slip
     */
    public function test_karyawan_cannot_see_other_employee_slip(): void
    {
        // 1. Setup another employee
        $otherUser = User::create([
            'name' => 'Budi Tester',
            'email' => 'budi@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
        $otherEmployee = Employee::create([
            'user_id' => $otherUser->id,
            'department_id' => $this->department->id,
            'position_id' => $this->position->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-IT-003',
            'name' => $otherUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // 2. Create paid payroll for Budi Tester
        $payroll = Payroll::create([
            'employee_id' => $otherEmployee->id,
            'period' => '2026-06',
            'basic_salary' => 8000000,
            'allowances' => 2000000,
            'deductions' => 0,
            'net_salary' => 10000000,
            'status' => 'paid',
        ]);

        // 3. Candra tries to access Budi's slip
        $this->actingAs($this->karyawanUser)
            ->get(route('payrolls.slip', $payroll))
            ->assertStatus(403);
    }

    /**
     * HRD cannot delete paid payroll, only draft
     */
    public function test_hrd_cannot_delete_paid_payroll(): void
    {
        $payroll = Payroll::create([
            'employee_id' => $this->employee->id,
            'period' => '2026-06',
            'basic_salary' => 8000000,
            'allowances' => 2000000,
            'deductions' => 0,
            'net_salary' => 10000000,
            'status' => 'paid', // Already paid
        ]);

        $response = $this->actingAs($this->hrdUser)
            ->delete(route('payrolls.destroy', $payroll));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('payrolls', [
            'id' => $payroll->id
        ]);
    }

    /**
     * Payroll calculates approved overtime hours automatically using the overtime rate from settings
     */
    public function test_payroll_calculates_approved_overtime_automatically(): void
    {
        // 1. Set dynamic overtime rate
        \App\Models\Setting::set('overtime_rate', 30000);

        // 2. Create approved overtime requests for June 2026
        \App\Models\OvertimeRequest::create([
            'employee_id' => $this->employee->id,
            'date' => '2026-06-15',
            'duration_hours' => 2.00,
            'reason' => 'Pekerjaan tambahan',
            'status' => 'approved',
            'approved_by_id' => $this->hrdUser->id,
        ]);

        \App\Models\OvertimeRequest::create([
            'employee_id' => $this->employee->id,
            'date' => '2026-06-16',
            'duration_hours' => 3.50,
            'reason' => 'Perbaikan bug kritis',
            'status' => 'approved',
            'approved_by_id' => $this->hrdUser->id,
        ]);

        // Create a pending overtime request (should NOT be counted)
        \App\Models\OvertimeRequest::create([
            'employee_id' => $this->employee->id,
            'date' => '2026-06-17',
            'duration_hours' => 4.00,
            'reason' => 'Rapat larut malam',
            'status' => 'pending',
        ]);

        // Total approved hours: 2.00 + 3.50 = 5.5 hours
        // Expected overtime pay: 5.5 * 30,000 = 165,000
        // Position basic salary: 8,000,000; Allowance: 2,000,000
        // Expected total allowances: 2,000,000 + 165,000 = 2,165,000
        // Expected net salary (no deductions): 8,000,000 + 2,165,000 = 10,165,000

        // 3. Generate payroll
        $response = $this->actingAs($this->hrdUser)
            ->post(route('payrolls.generate'), [
                'period' => '2026-06'
            ]);

        $response->assertRedirect(route('payrolls.index'));

        $this->assertDatabaseHas('payrolls', [
            'employee_id' => $this->employee->id,
            'period' => '2026-06',
            'basic_salary' => '8000000.00',
            'allowances' => '2165000.00',
            'deductions' => '0.00',
            'net_salary' => '10165000.00',
            'status' => 'draft',
        ]);

        $payroll = Payroll::where('employee_id', $this->employee->id)->where('period', '2026-06')->first();

        // 4. Verify payroll details
        $this->assertDatabaseHas('payroll_details', [
            'payroll_id' => $payroll->id,
            'type' => 'allowance',
            'name' => 'Tunjangan Jabatan',
            'amount' => '2000000.00',
        ]);

        $this->assertDatabaseHas('payroll_details', [
            'payroll_id' => $payroll->id,
            'type' => 'allowance',
            'name' => 'Uang Lembur (5.5 Jam)',
            'amount' => '165000.00',
        ]);
    }

    /**
     * HRD admin can export payroll to CSV
     */
    public function test_hrd_admin_can_export_payroll(): void
    {
        // Create a payroll record
        Payroll::create([
            'employee_id' => $this->employee->id,
            'period' => '2026-06',
            'basic_salary' => 8000000,
            'allowances' => 2000000,
            'deductions' => 0,
            'net_salary' => 10000000,
            'status' => 'draft',
        ]);

        $response = $this->actingAs($this->hrdUser)
            ->get(route('payrolls.export', ['period' => '2026-06']));

        $response->assertStatus(200)
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        
        $content = $response->streamedContent();
        
        // Check for Excel BOM
        $this->assertStringStartsWith(chr(0xEF).chr(0xBB).chr(0xBF), $content);
        
        // Check headers and data
        $this->assertStringContainsString('Periode', $content);
        $this->assertStringContainsString('NIK', $content);
        $this->assertStringContainsString('Nama Karyawan', $content);
        $this->assertStringContainsString('Departemen', $content);
        $this->assertStringContainsString('Jabatan', $content);
        $this->assertStringContainsString('Gaji Pokok', $content);
        $this->assertStringContainsString('Tunjangan', $content);
        $this->assertStringContainsString('Potongan', $content);
        $this->assertStringContainsString('Gaji Bersih', $content);
        $this->assertStringContainsString('Status', $content);
        
        $this->assertStringContainsString('2026-06', $content);
        $this->assertStringContainsString('EMP-IT-002', $content);
        $this->assertStringContainsString('Candra Developer', $content);
        $this->assertStringContainsString('8000000', $content);
        $this->assertStringContainsString('DRAFT', $content);

        // Assert ActivityLog created
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->hrdUser->id,
            'activity' => 'Ekspor Payroll'
        ]);
    }

    /**
     * Non-HRD admin cannot export payroll to CSV
     */
    public function test_non_hrd_cannot_export_payroll(): void
    {
        $response = $this->actingAs($this->karyawanUser)
            ->get(route('payrolls.export'));

        $response->assertStatus(403);
    }
}
