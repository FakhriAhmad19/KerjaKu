<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    use RefreshDatabase;

    private Shift $shift;
    private Department $deptIT;
    private Department $deptHRD;
    private Position $position;
    private User $hrdUser;
    private User $managerUser;
    private User $karyawanUser;
    private Employee $hrdEmployee;
    private Employee $managerEmployee;
    private Employee $karyawanEmployee;

    protected function setUp(): void
    {
        parent::setUp();

        $this->shift = Shift::create([
            'name' => 'Regular Shift',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
        ]);

        $this->deptHRD = Department::create([
            'name' => 'HRD',
            'description' => 'Human Resources'
        ]);

        $this->deptIT = Department::create([
            'name' => 'IT',
            'description' => 'Information Technology'
        ]);

        $this->position = Position::create([
            'name' => 'Staff',
            'basic_salary' => 5000000.00,
            'allowance' => 1000000.00
        ]);

        $this->hrdUser = User::create([
            'name' => 'HRD Admin',
            'email' => 'hrd@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin_hrd',
        ]);

        $this->hrdEmployee = Employee::create([
            'user_id' => $this->hrdUser->id,
            'department_id' => $this->deptHRD->id,
            'position_id' => $this->position->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-HRD-01',
            'name' => $this->hrdUser->name,
            'status_aktif' => true,
        ]);

        $this->managerUser = User::create([
            'name' => 'Manager IT',
            'email' => 'manager@test.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
        ]);

        $this->managerEmployee = Employee::create([
            'user_id' => $this->managerUser->id,
            'department_id' => $this->deptIT->id,
            'position_id' => $this->position->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-MGR-01',
            'name' => $this->managerUser->name,
            'status_aktif' => true,
        ]);

        $this->karyawanUser = User::create([
            'name' => 'Karyawan IT',
            'email' => 'karyawan@test.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);

        $this->karyawanEmployee = Employee::create([
            'user_id' => $this->karyawanUser->id,
            'department_id' => $this->deptIT->id,
            'position_id' => $this->position->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-IT-01',
            'name' => $this->karyawanUser->name,
            'status_aktif' => true,
        ]);
    }

    /**
     * Tamu tidak bisa mengakses form
     */
    public function test_guest_cannot_access_announcement_form(): void
    {
        $this->get(route('announcements.create'))
            ->assertRedirect(route('login'));

        $this->post(route('announcements.store'), [
            'title' => 'Test',
            'message' => 'Test',
            'category' => 'info',
            'target' => 'all',
        ])->assertRedirect(route('login'));
    }

    /**
     * Karyawan biasa tidak bisa mengakses form
     */
    public function test_karyawan_cannot_access_announcement_form(): void
    {
        $this->actingAs($this->karyawanUser)
            ->get(route('announcements.create'))
            ->assertStatus(403);

        $this->actingAs($this->karyawanUser)
            ->post(route('announcements.store'), [
                'title' => 'Test',
                'message' => 'Test',
                'category' => 'info',
                'target' => 'all',
            ])->assertStatus(403);
    }

    /**
     * HRD & Manager bisa mengakses form
     */
    public function test_hrd_and_manager_can_access_announcement_form(): void
    {
        $this->actingAs($this->hrdUser)
            ->get(route('announcements.create'))
            ->assertStatus(200)
            ->assertViewHas('departments')
            ->assertViewHas('employees');

        $this->actingAs($this->managerUser)
            ->get(route('announcements.create'))
            ->assertStatus(200)
            ->assertViewHas('departments')
            ->assertViewHas('employees');
    }

    /**
     * HRD dapat melakukan broadcast ke seluruh karyawan
     */
    public function test_hrd_can_broadcast_to_all_employees(): void
    {
        $response = $this->actingAs($this->hrdUser)
            ->post(route('announcements.store'), [
                'title' => 'Pengumuman Penting Perusahaan',
                'message' => 'Ini adalah pesan siaran seluruh perusahaan.',
                'category' => 'penting',
                'target' => 'all',
            ]);

        $response->assertRedirect(route('notifications.index'))
            ->assertSessionHas('success');

        // Pastikan karyawan & manager menerima notifikasi di database
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $this->karyawanUser->id,
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $this->managerUser->id,
        ]);
        // Dan HRD sebagai pengirim tidak menerima notifikasi untuk dirinya sendiri
        $this->assertDatabaseMissing('notifications', [
            'notifiable_id' => $this->hrdUser->id,
        ]);
    }

    /**
     * HRD dapat melakukan broadcast ke departemen spesifik
     */
    public function test_hrd_can_broadcast_to_department(): void
    {
        $response = $this->actingAs($this->hrdUser)
            ->post(route('announcements.store'), [
                'title' => 'Info Tim IT',
                'message' => 'Pesan khusus anak IT.',
                'category' => 'info',
                'target' => 'department',
                'department_id' => $this->deptIT->id,
            ]);

        $response->assertRedirect(route('notifications.index'))
            ->assertSessionHas('success');

        // Anggota IT (Karyawan & Manager IT) menerima
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $this->karyawanUser->id,
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $this->managerUser->id,
        ]);
        // HRD (bukan anggota IT) tidak menerima
        $this->assertDatabaseMissing('notifications', [
            'notifiable_id' => $this->hrdUser->id,
        ]);
    }

    /**
     * Manager dapat mengirim pengumuman ke departemen sendiri
     */
    public function test_manager_can_broadcast_to_own_department(): void
    {
        $response = $this->actingAs($this->managerUser)
            ->post(route('announcements.store'), [
                'title' => 'Pengumuman Divisi IT',
                'message' => 'Pesan divisi IT.',
                'category' => 'info',
                'target' => 'department',
                'department_id' => $this->deptIT->id,
            ]);

        $response->assertRedirect(route('notifications.index'))
            ->assertSessionHas('success');

        // Anggota divisi (Candra) menerima
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $this->karyawanUser->id,
        ]);
        // Manager sendiri tidak menerima
        $this->assertDatabaseMissing('notifications', [
            'notifiable_id' => $this->managerUser->id,
        ]);
    }

    /**
     * Manager dilarang melakukan broadcast ke luar departemennya sendiri
     */
    public function test_manager_cannot_broadcast_to_other_departments_or_all(): void
    {
        // 1. Manager mencoba mengirim ke target 'all' (seluruh perusahaan) -> ditolak
        $response1 = $this->actingAs($this->managerUser)
            ->post(route('announcements.store'), [
                'title' => 'Pengumuman Seluruh Perusahaan',
                'message' => 'Mencoba bypass.',
                'category' => 'info',
                'target' => 'all',
            ]);
        $response1->assertSessionHas('error');

        // 2. Manager mencoba mengirim ke departemen HRD -> ditolak
        $response2 = $this->actingAs($this->managerUser)
            ->post(route('announcements.store'), [
                'title' => 'Pengumuman HRD',
                'message' => 'Mencoba kirim ke HRD.',
                'category' => 'info',
                'target' => 'department',
                'department_id' => $this->deptHRD->id,
            ]);
        $response2->assertSessionHas('error');
    }

    /**
     * Manager dilarang mengirim ke karyawan di departemen lain
     */
    public function test_manager_cannot_broadcast_to_other_department_employee(): void
    {
        $response = $this->actingAs($this->managerUser)
            ->post(route('announcements.store'), [
                'title' => 'Pesan Karyawan HRD',
                'message' => 'Mencoba kirim ke staf HRD.',
                'category' => 'info',
                'target' => 'employee',
                'employee_id' => $this->hrdEmployee->id,
            ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('notifications', [
            'notifiable_id' => $this->hrdUser->id,
        ]);
    }
}
