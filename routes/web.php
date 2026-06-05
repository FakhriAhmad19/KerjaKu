<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\OvertimeRequestController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PerformanceReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Modul Notifikasi (Semua Karyawan terautentikasi)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/api/notifications/unread', [NotificationController::class, 'unread'])->name('notifications.unread');
    Route::post('/api/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/api/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Modul Absensi (Semua Karyawan terautentikasi)
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check-in');
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check-out');
    Route::get('/attendances/report-pdf', [AttendanceController::class, 'reportPdf'])->middleware('role:admin_hrd,direktur')->name('attendances.report-pdf');
    Route::get('/attendances/export', [AttendanceController::class, 'export'])->name('attendances.export');
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');

    // Modul Cuti & Izin (Semua Karyawan terautentikasi)
    Route::get('/leave-requests/export', [LeaveRequestController::class, 'export'])->name('leave-requests.export');
    Route::resource('leave-requests', LeaveRequestController::class)->only(['index', 'create', 'store']);
    Route::post('/leave-requests/{leaveRequest}/approve', [LeaveRequestController::class, 'approve'])->name('leave-requests.approve');
    Route::post('/leave-requests/{leaveRequest}/reject', [LeaveRequestController::class, 'reject'])->name('leave-requests.reject');

    // Modul Lembur (Semua Karyawan terautentikasi)
    Route::get('/overtime-requests/export', [OvertimeRequestController::class, 'export'])->name('overtime-requests.export');
    Route::resource('overtime-requests', OvertimeRequestController::class)->only(['index', 'create', 'store']);
    Route::post('/overtime-requests/{overtimeRequest}/approve', [OvertimeRequestController::class, 'approve'])->name('overtime-requests.approve');
    Route::post('/overtime-requests/{overtimeRequest}/reject', [OvertimeRequestController::class, 'reject'])->name('overtime-requests.reject');

    // Modul Payroll (Semua Karyawan terautentikasi)
    Route::resource('payrolls', PayrollController::class)->only(['index', 'destroy']);
    Route::post('/payrolls/generate', [PayrollController::class, 'generate'])->name('payrolls.generate');
    Route::post('/payrolls/{payroll}/pay', [PayrollController::class, 'pay'])->name('payrolls.pay');
    Route::get('/payrolls/report-pdf', [PayrollController::class, 'reportPdf'])->middleware('role:admin_hrd,direktur')->name('payrolls.report-pdf');
    Route::get('/payrolls/{payroll}/slip', [PayrollController::class, 'slip'])->name('payrolls.slip');
    Route::post('/payrolls/{payroll}/send-email', [PayrollController::class, 'sendEmail'])->name('payrolls.send-email');

    // Modul KPI & Penilaian Kinerja (Semua Karyawan terautentikasi)
    Route::resource('performance-reviews', PerformanceReviewController::class);

    // Modul Pengumuman (Admin HRD & Manager)
    Route::get('/announcements/create', [\App\Http\Controllers\AnnouncementController::class, 'create'])
        ->middleware('role:admin_hrd,manager')
        ->name('announcements.create');
    Route::post('/announcements', [\App\Http\Controllers\AnnouncementController::class, 'store'])
        ->middleware('role:admin_hrd,manager')
        ->name('announcements.store');

    // Log Aktivitas (Admin HRD & Direktur)
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->middleware('role:admin_hrd,direktur')
        ->name('activity-logs.index');
    Route::get('/activity-logs/export', [ActivityLogController::class, 'export'])
        ->middleware('role:admin_hrd,direktur')
        ->name('activity-logs.export');

    // Admin HRD only routes
    Route::middleware('role:admin_hrd')->group(function () {
        Route::resource('departments', DepartmentController::class);
        Route::resource('positions', PositionController::class);
        Route::resource('employees', EmployeeController::class);
        Route::resource('shifts', ShiftController::class);
        Route::get('/payrolls/export', [PayrollController::class, 'export'])->name('payrolls.export');

        // QR Code Attendance Generator
        Route::get('/admin/attendance/qr-code', [AttendanceController::class, 'showQrCodeGenerator'])->name('attendance.qr-code-generator');
        Route::get('/api/attendance/qr-token', [AttendanceController::class, 'generateQrToken'])->name('attendance.qr-token');

        // System Settings (Geofence & Overtime Rate)
        Route::get('/admin/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/admin/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});

require __DIR__.'/auth.php';
