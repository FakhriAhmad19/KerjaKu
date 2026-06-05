<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\Department;
use App\Models\Position;
use App\Models\Setting;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $karyawanUser;
    private Employee $employee;
    private Shift $shift;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::create([
            'name' => 'HR Admin',
            'email' => 'hrd@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'admin_hrd',
        ]);

        $this->karyawanUser = User::create([
            'name' => 'Karyawan Biasa',
            'email' => 'karyawan@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);

        $this->shift = Shift::create([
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

        $this->employee = Employee::create([
            'user_id' => $this->karyawanUser->id,
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-HR-01',
            'name' => $this->karyawanUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);
    }

    public function test_guests_cannot_access_settings(): void
    {
        $this->get(route('settings.index'))->assertRedirect(route('login'));
        $this->post(route('settings.update'), [])->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_access_settings(): void
    {
        $this->actingAs($this->karyawanUser)
            ->get(route('settings.index'))
            ->assertStatus(403);

        $this->actingAs($this->karyawanUser)
            ->post(route('settings.update'), [])
            ->assertStatus(403);
    }

    public function test_admin_can_access_settings_page(): void
    {
        $response = $this->actingAs($this->adminUser)
            ->get(route('settings.index'));

        $response->assertStatus(200)
            ->assertSee('Konfigurasi Geofence')
            ->assertSee('Radius Aman Geofence');
    }

    public function test_admin_can_update_settings(): void
    {
        $data = [
            'office_latitude' => -6.212345,
            'office_longitude' => 106.823456,
            'office_radius' => 150,
            'overtime_rate' => 30000,
        ];

        $response = $this->actingAs($this->adminUser)
            ->post(route('settings.update'), $data);

        $response->assertRedirect(route('settings.index'));
        $response->assertSessionHas('success');

        $this->assertEquals(-6.212345, Setting::get('office_latitude'));
        $this->assertEquals(106.823456, Setting::get('office_longitude'));
        $this->assertEquals(150, Setting::get('office_radius'));
        $this->assertEquals(30000, Setting::get('overtime_rate'));

        $this->assertDatabaseHas('activity_logs', [
            'activity' => 'Ubah Pengaturan',
        ]);
    }

    public function test_geofence_checks_are_dynamic(): void
    {
        // 1. Set office geofence very close to coordinates
        Setting::set('office_latitude', -6.200000);
        Setting::set('office_longitude', 106.800000);
        Setting::set('office_radius', 100); // 100 meters

        // 2. Try to check in from a point outside (e.g. 500m away)
        // -6.200000, 106.805000 is ~550m away from office
        $response = $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-in'), [
                'latitude' => -6.200000,
                'longitude' => 106.805000,
            ]);

        $response->assertStatus(400)
            ->assertJsonPath('success', false);

        // 3. Move office coordinate closer or expand radius (e.g. 1000m)
        Setting::set('office_radius', 1000);

        // 4. Try checking in again from the same location
        // Mock current time to shift start time to avoid other errors
        Carbon::setTestNow(Carbon::today()->setTime(8, 0, 0));

        $response = $this->actingAs($this->karyawanUser)
            ->postJson(route('attendance.check-in'), [
                'latitude' => -6.200000,
                'longitude' => 106.805000,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        Carbon::setTestNow(); // Reset test time
    }
}
