<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\Department;
use App\Models\Position;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use App\Models\PerformanceReview;
use App\Notifications\SystemAlertNotification;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    private User $karyawanUser;
    private User $managerUser;
    private User $hrdUser;

    private Employee $empKaryawan;
    private Employee $empManager;

    private Shift $shift;
    private Department $department;
    private Position $position;

    protected function setUp(): void
    {
        parent::setUp();
        config(['attendance.office_longitude' => 106.816666]);

        // Setup base data
        $this->shift = Shift::create([
            'name' => 'Regular Shift',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
        ]);

        $this->department = Department::create([
            'name' => 'IT Division',
            'description' => 'Information Technology'
        ]);

        $this->position = Position::create([
            'name' => 'Developer',
            'basic_salary' => 6000000.00,
            'allowance' => 1000000.00
        ]);

        $this->karyawanUser = User::create([
            'name' => 'Karyawan Satu',
            'email' => 'karyawan@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'karyawan',
        ]);
        $this->empKaryawan = Employee::create([
            'user_id' => $this->karyawanUser->id,
            'department_id' => $this->department->id,
            'position_id' => $this->position->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-001',
            'name' => $this->karyawanUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        $this->managerUser = User::create([
            'name' => 'Manager Satu',
            'email' => 'manager@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
        ]);
        $this->empManager = Employee::create([
            'user_id' => $this->managerUser->id,
            'department_id' => $this->department->id,
            'position_id' => $this->position->id,
            'shift_id' => $this->shift->id,
            'employee_code' => 'EMP-002',
            'name' => $this->managerUser->name,
            'status_aktif' => true,
            'join_date' => Carbon::now()->subMonth(),
        ]);

        $this->hrdUser = User::create([
            'name' => 'HRD Satu',
            'email' => 'hrd@kerjaku.com',
            'password' => bcrypt('password'),
            'role' => 'admin_hrd',
        ]);
    }

    public function test_guest_cannot_access_notifications()
    {
        $this->get(route('notifications.index'))->assertRedirect(route('login'));
        $this->get(route('notifications.unread'))->assertStatus(401);
    }

    public function test_user_can_access_notifications()
    {
        $response = $this->actingAs($this->karyawanUser)->get(route('notifications.index'));
        $response->assertStatus(200);

        $responseUnread = $this->actingAs($this->karyawanUser)->get(route('notifications.unread'));
        $responseUnread->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'notifications',
                'unread_count'
            ]);
    }

    public function test_user_can_mark_notification_as_read()
    {
        // Send a notification first
        $this->karyawanUser->notify(new SystemAlertNotification(
            'Test Notification',
            'This is a test notification message',
            '#',
            'system'
        ));

        $notification = $this->karyawanUser->unreadNotifications->first();
        $this->assertNotNull($notification);

        $response = $this->actingAs($this->karyawanUser)->post("/api/notifications/{$notification->id}/read");
        $response->assertStatus(200)->assertJson(['success' => true]);

        $this->karyawanUser->refresh();
        $this->assertEquals(0, $this->karyawanUser->unreadNotifications->count());
    }

    public function test_user_can_mark_all_notifications_as_read()
    {
        // Send multiple notifications
        $this->karyawanUser->notify(new SystemAlertNotification('Notif 1', 'Msg 1', '#', 'system'));
        $this->karyawanUser->notify(new SystemAlertNotification('Notif 2', 'Msg 2', '#', 'system'));

        $this->assertEquals(2, $this->karyawanUser->unreadNotifications->count());

        $response = $this->actingAs($this->karyawanUser)->post(route('notifications.read-all'));
        $response->assertRedirect();

        $this->karyawanUser->refresh();
        $this->assertEquals(0, $this->karyawanUser->unreadNotifications->count());
    }

    public function test_late_attendance_triggers_notification_to_hr_and_manager()
    {
        // Set time to be after shift start time
        // shift start is 08:00:00
        Carbon::setTestNow(Carbon::today()->setTime(9, 0, 0));

        $this->actingAs($this->karyawanUser)->post(route('attendance.check-in'), [
            'latitude' => -6.200000,
            'longitude' => 106.816666
        ])->assertStatus(200);

        // Check if HRD and Manager received notifications
        $this->hrdUser->refresh();
        $this->assertEquals(1, $this->hrdUser->unreadNotifications->count());
        $this->assertEquals('Keterlambatan Absensi', $this->hrdUser->unreadNotifications->first()->data['title']);

        $this->managerUser->refresh();
        $this->assertEquals(1, $this->managerUser->unreadNotifications->count());
        $this->assertEquals('Keterlambatan Absensi', $this->managerUser->unreadNotifications->first()->data['title']);

        Carbon::setTestNow(); // reset time
    }

    public function test_leave_request_triggers_notification_to_hr_and_manager()
    {
        $this->actingAs($this->karyawanUser)->post(route('leave-requests.store'), [
            'start_date' => Carbon::tomorrow()->toDateString(),
            'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
            'reason' => 'Perlu urusan keluarga penting'
        ])->assertRedirect();

        // Check if HRD and Manager received notifications
        $this->hrdUser->refresh();
        $this->assertEquals(1, $this->hrdUser->unreadNotifications->count());
        $this->assertEquals('Pengajuan Cuti Baru', $this->hrdUser->unreadNotifications->first()->data['title']);

        $this->managerUser->refresh();
        $this->assertEquals(1, $this->managerUser->unreadNotifications->count());
        $this->assertEquals('Pengajuan Cuti Baru', $this->managerUser->unreadNotifications->first()->data['title']);
    }

    public function test_leave_approval_triggers_notification_to_karyawan()
    {
        $leaveRequest = LeaveRequest::create([
            'employee_id' => $this->empKaryawan->id,
            'start_date' => Carbon::tomorrow()->toDateString(),
            'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
            'reason' => 'Perlu libur keluarga',
            'status' => 'pending'
        ]);

        // Manager approves
        $this->actingAs($this->managerUser)->post(route('leave-requests.approve', $leaveRequest))->assertRedirect();

        // Check if karyawan is notified about manager approval
        $this->karyawanUser->refresh();
        $this->assertEquals(1, $this->karyawanUser->unreadNotifications->count());
        $this->assertEquals('Persetujuan Cuti (Manager)', $this->karyawanUser->unreadNotifications->first()->data['title']);

        // Travel 1 minute forward in time to ensure different timestamp
        Carbon::setTestNow(Carbon::now()->addMinute());

        // HRD approves final
        $this->actingAs($this->hrdUser)->post(route('leave-requests.approve', $leaveRequest))->assertRedirect();

        // Check if karyawan is notified about final HRD approval
        $this->karyawanUser->refresh();
        $this->assertEquals(2, $this->karyawanUser->unreadNotifications->count());
        $this->assertEquals('Cuti Disetujui (Final)', $this->karyawanUser->unreadNotifications()->latest()->first()->data['title']);

        Carbon::setTestNow(); // Reset time
    }

    public function test_leave_rejection_triggers_notification_to_karyawan()
    {
        $leaveRequest = LeaveRequest::create([
            'employee_id' => $this->empKaryawan->id,
            'start_date' => Carbon::tomorrow()->toDateString(),
            'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
            'reason' => 'Perlu libur keluarga',
            'status' => 'pending'
        ]);

        // Manager rejects
        $this->actingAs($this->managerUser)->post(route('leave-requests.reject', $leaveRequest), [
            'reject_reason' => 'Karyawan di divisi IT sedang sibuk'
        ])->assertRedirect();

        // Check if karyawan is notified
        $this->karyawanUser->refresh();
        $this->assertEquals(1, $this->karyawanUser->unreadNotifications->count());
        $this->assertEquals('Pengajuan Cuti Ditolak', $this->karyawanUser->unreadNotifications->first()->data['title']);
    }

    public function test_overtime_request_and_approval_triggers_notifications()
    {
        // 1. Store Overtime
        $this->actingAs($this->karyawanUser)->post(route('overtime-requests.store'), [
            'date' => Carbon::today()->toDateString(),
            'duration_hours' => 2.5,
            'reason' => 'Menyelesaikan debugging bug produksi'
        ])->assertRedirect();

        $this->hrdUser->refresh();
        $this->assertEquals(1, $this->hrdUser->unreadNotifications->count());
        $this->assertEquals('Pengajuan Lembur Baru', $this->hrdUser->unreadNotifications->first()->data['title']);

        $overtime = OvertimeRequest::first();

        // 2. Approve Overtime by Manager
        $this->actingAs($this->managerUser)->post(route('overtime-requests.approve', $overtime))->assertRedirect();

        $this->karyawanUser->refresh();
        $this->assertEquals(1, $this->karyawanUser->unreadNotifications->count());
        $this->assertEquals('Pengajuan Lembur Disetujui', $this->karyawanUser->unreadNotifications->first()->data['title']);
    }

    public function test_kpi_reviews_trigger_notifications_to_karyawan()
    {
        $this->actingAs($this->hrdUser)->post(route('performance-reviews.store'), [
            'employee_id' => $this->empKaryawan->id,
            'period' => '2026-05',
            'kpi_score' => 88.5,
            'notes' => 'Kerja yang luar biasa bulan ini!'
        ])->assertRedirect();

        // Karyawan should receive a notification
        $this->karyawanUser->refresh();
        $this->assertEquals(1, $this->karyawanUser->unreadNotifications->count());
        $this->assertEquals('Nilai KPI Diterbitkan', $this->karyawanUser->unreadNotifications->first()->data['title']);

        // Travel 1 minute forward in time to ensure different timestamp
        Carbon::setTestNow(Carbon::now()->addMinute());

        $kpi = PerformanceReview::first();

        // HRD updates KPI
        $this->actingAs($this->hrdUser)->put(route('performance-reviews.update', $kpi), [
            'kpi_score' => 90.0,
            'notes' => 'Koreksi ulasan, kerja yang sangat amat luar biasa!'
        ])->assertRedirect();

        // Karyawan should receive updated notification
        $this->karyawanUser->refresh();
        $this->assertEquals(2, $this->karyawanUser->unreadNotifications->count());
        $this->assertEquals('Nilai KPI Diperbarui', $this->karyawanUser->unreadNotifications()->latest()->first()->data['title']);

        Carbon::setTestNow(); // Reset time
    }
}
