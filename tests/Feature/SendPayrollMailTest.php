<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\Department;
use App\Models\Position;
use App\Models\Payroll;
use App\Mail\PayrollSlipMail;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SendPayrollMailTest extends TestCase
{
    use RefreshDatabase;

    private Shift $shift;
    private Department $department;
    private Position $position;
    private User $karyawanUser;
    private Employee $karyawanEmployee;
    private User $hrdAdminUser;
    private User $managerUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Setup Shift
        $this->shift = Shift::create([
            'name' => 'Regular',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
        ]);

        // Setup Department
        $this->department = Department::create(['name' => 'IT Department']);

        // Setup Position
        $this->position = Position::create([
            'name' => 'Developer',
            'basic_salary' => 5000000.00,
            'allowance' => 1000000.00
        ]);

        // Setup Karyawan
        $this->karyawanUser = User::create([
            'name' => 'Candra Karyawan',
            'email' => 'candra@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
        $this->karyawanEmployee = Employee::create([
            'user_id' => $this->karyawanUser->id,
            'department_id' => $this->department->id,
            'position_id' => $this->position->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-IT-001',
            'name' => $this->karyawanUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        // Setup HRD Admin
        $this->hrdAdminUser = User::create([
            'name' => 'Ahmad HRD',
            'email' => 'ahmad@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'admin_hrd',
        ]);

        // Setup Manager
        $this->managerUser = User::create([
            'name' => 'Budi Manager',
            'email' => 'budi@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
        ]);
    }

    public function test_guests_cannot_send_payroll_email(): void
    {
        $payroll = Payroll::create([
            'employee_id' => $this->karyawanEmployee->id,
            'period' => '2026-06',
            'basic_salary' => 5000000,
            'allowances' => 1000000,
            'deductions' => 0,
            'net_salary' => 6000000,
            'status' => 'paid',
        ]);

        $this->post(route('payrolls.send-email', $payroll))->assertRedirect(route('login'));
    }

    public function test_non_hrd_cannot_send_payroll_email(): void
    {
        $payroll = Payroll::create([
            'employee_id' => $this->karyawanEmployee->id,
            'period' => '2026-06',
            'basic_salary' => 5000000,
            'allowances' => 1000000,
            'deductions' => 0,
            'net_salary' => 6000000,
            'status' => 'paid',
        ]);

        // Karyawan fails
        $this->actingAs($this->karyawanUser)
            ->post(route('payrolls.send-email', $payroll))
            ->assertStatus(403);

        // Manager fails
        $this->actingAs($this->managerUser)
            ->post(route('payrolls.send-email', $payroll))
            ->assertStatus(403);
    }

    public function test_cannot_send_payroll_email_if_status_is_draft(): void
    {
        $payroll = Payroll::create([
            'employee_id' => $this->karyawanEmployee->id,
            'period' => '2026-06',
            'basic_salary' => 5000000,
            'allowances' => 1000000,
            'deductions' => 0,
            'net_salary' => 6000000,
            'status' => 'draft', // Draft status
        ]);

        $response = $this->actingAs($this->hrdAdminUser)
            ->post(route('payrolls.send-email', $payroll));

        $response->assertSessionHas('error', 'Hanya slip gaji yang telah dibayar (Paid) yang dapat dikirim via email.');
    }

    public function test_hrd_can_send_payroll_email_successfully(): void
    {
        Mail::fake();

        $payroll = Payroll::create([
            'employee_id' => $this->karyawanEmployee->id,
            'period' => '2026-06',
            'basic_salary' => 5000000,
            'allowances' => 1000000,
            'deductions' => 0,
            'net_salary' => 6000000,
            'status' => 'paid',
        ]);

        $response = $this->actingAs($this->hrdAdminUser)
            ->post(route('payrolls.send-email', $payroll));

        $response->assertSessionHas('success');
        $response->assertRedirect();

        Mail::assertSent(PayrollSlipMail::class, function ($mail) use ($payroll) {
            return $mail->hasTo($this->karyawanUser->email) && $mail->payroll->id === $payroll->id;
        });
    }
}
