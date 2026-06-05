<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\ActivityLog;
use App\Models\User;
use App\Notifications\SystemAlertNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LeaveRequestController extends Controller
{
    /**
     * Tampilkan daftar pengajuan cuti & izin
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Eager load data terkait
        $query = LeaveRequest::with(['employee.user', 'employee.department', 'employee.position', 'approvedByManager', 'approvedByHrd']);

        // Filter berdasarkan peran (Role Isolation)
        if ($user->isKaryawan()) {
            $employee = $user->employee;
            if ($employee) {
                $query->where('employee_id', $employee->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($user->isManager()) {
            $employee = $user->employee;
            $departmentId = $employee ? $employee->department_id : null;
            
            if ($departmentId) {
                // Manager melihat semua pengajuan di departemennya (termasuk dirinya sendiri)
                $query->whereHas('employee', function ($q) use ($departmentId) {
                    $q->where('department_id', $departmentId);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }
        // Admin HRD & Direktur melihat seluruh data (tanpa modifikasi query dasar)

        // Filter Pencarian (Nama / NIK) - tidak berlaku bagi Karyawan
        if ($request->filled('search') && !$user->isKaryawan()) {
            $search = $request->input('search');
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('employee_code', 'like', '%' . $search . '%');
            });
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter Rentang Tanggal Mulai
        if ($request->filled('date_start')) {
            $query->whereDate('start_date', '>=', $request->input('date_start'));
        }
        if ($request->filled('date_end')) {
            $query->whereDate('start_date', '<=', $request->input('date_end'));
        }

        $leaveRequests = $query->orderBy('created_at', 'desc')
                              ->paginate(15)
                              ->withQueryString();

        return view('leave_requests.index', compact('leaveRequests'));
    }

    /**
     * Tampilkan form pengajuan cuti
     */
    public function create()
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return redirect()->route('leave-requests.index')
                ->with('error', 'Profil karyawan Anda belum terkonfigurasi. Silakan hubungi HRD.');
        }

        return view('leave_requests.create', compact('employee'));
    }

    /**
     * Simpan pengajuan cuti baru
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return redirect()->route('leave-requests.index')
                ->with('error', 'Profil karyawan Anda belum terkonfigurasi.');
        }

        // Validasi input
        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:5|max:1000',
        ], [
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh di masa lalu.',
            'end_date.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
            'reason.min' => 'Alasan pengajuan minimal harus 5 karakter.',
        ]);

        LeaveRequest::create([
            'employee_id' => $employee->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        ActivityLog::log('Pengajuan Cuti', "Mengajukan cuti dari tanggal {$request->start_date} hingga {$request->end_date} dengan alasan: {$request->reason}");

        // Notifikasi pengajuan cuti baru
        $notification = new SystemAlertNotification(
            'Pengajuan Cuti Baru',
            "Karyawan {$employee->name} mengajukan cuti pada tanggal {$request->start_date} s.d. {$request->end_date}.",
            route('leave-requests.index'),
            'leave',
            'normal'
        );

        // Kirim ke HRD
        $hrds = User::where('role', 'admin_hrd')->get();
        foreach ($hrds as $hrd) {
            $hrd->notify($notification);
        }

        // Kirim ke Manager departemen
        if ($employee->department_id) {
            $managers = User::where('role', 'manager')
                ->whereHas('employee', function ($q) use ($employee) {
                    $q->where('department_id', $employee->department_id);
                })->get();
            foreach ($managers as $manager) {
                if ($manager->id !== $user->id) {
                    $manager->notify($notification);
                }
            }
        }

        return redirect()->route('leave-requests.index')
            ->with('success', 'Permohonan cuti/izin Anda berhasil diajukan dan sedang menunggu persetujuan.');
    }

    /**
     * Setujui pengajuan cuti (Manager / HRD)
     */
    public function approve(Request $request, LeaveRequest $leaveRequest)
    {
        $user = Auth::user();

        // 1. Persetujuan tingkat Manager
        if ($user->isManager()) {
            // Cek apakah pengajuan milik diri sendiri
            if ($leaveRequest->employee_id === $user->employee->id) {
                return redirect()->back()->with('error', 'Anda tidak dapat menyetujui pengajuan cuti Anda sendiri. Harus disetujui secara langsung oleh HRD.');
            }

            // Pastikan pemohon berada di departemen yang sama dengan manager
            if ($leaveRequest->employee->department_id !== $user->employee->department_id) {
                return redirect()->back()->with('error', 'Anda hanya memiliki wewenang untuk menyetujui pengajuan divisi Anda.');
            }

            if ($leaveRequest->status !== 'pending') {
                return redirect()->back()->with('error', 'Status pengajuan saat ini tidak dapat disetujui oleh Manager.');
            }

            $leaveRequest->update([
                'status' => 'approved_manager',
                'approved_by_manager_id' => $user->id,
            ]);

            ActivityLog::log('Persetujuan Cuti (Manager)', "Menyetujui permohonan cuti Karyawan {$leaveRequest->employee->name} tingkat Manager (Tanggal Cuti: {$leaveRequest->start_date} s.d. {$leaveRequest->end_date})");

            // Notifikasi ke Karyawan
            if ($leaveRequest->employee->user) {
                $leaveRequest->employee->user->notify(new SystemAlertNotification(
                    'Persetujuan Cuti (Manager)',
                    'Pengajuan cuti Anda telah disetujui oleh Manager dan sedang diteruskan ke HRD.',
                    route('leave-requests.index'),
                    'leave',
                    'normal'
                ));
            }

            // Notifikasi ke HRD
            $hrdNotification = new SystemAlertNotification(
                'Cuti Disetujui Manager',
                "Pengajuan cuti Karyawan {$leaveRequest->employee->name} telah disetujui Manager, menunggu persetujuan final HRD.",
                route('leave-requests.index'),
                'leave',
                'normal'
            );
            $hrds = User::where('role', 'admin_hrd')->get();
            foreach ($hrds as $hrd) {
                $hrd->notify($hrdNotification);
            }

            return redirect()->back()->with('success', 'Pengajuan cuti telah disetujui di tingkat Manager dan diteruskan ke HRD.');
        }

        // 2. Persetujuan tingkat Admin HRD
        if ($user->isAdminHrd()) {
            if (!in_array($leaveRequest->status, ['pending', 'approved_manager'])) {
                return redirect()->back()->with('error', 'Status pengajuan saat ini tidak dapat disetujui secara final oleh HRD.');
            }

            DB::transaction(function () use ($leaveRequest, $user) {
                // Update status cuti
                $leaveRequest->update([
                    'status' => 'approved_hrd',
                    'approved_by_hrd_id' => $user->id,
                ]);

                // Generate otomatis data absensi berstatus 'izin' dalam rentang tanggal
                $start = Carbon::parse($leaveRequest->start_date);
                $end = Carbon::parse($leaveRequest->end_date);

                for ($date = $start; $date->lte($end); $date->addDay()) {
                    // Check if record already exists
                    $existing = Attendance::where('employee_id', $leaveRequest->employee_id)
                        ->whereDate('date', $date->toDateString())
                        ->first();

                    if (!$existing) {
                        Attendance::create([
                            'employee_id' => $leaveRequest->employee_id,
                            'shift_id' => $leaveRequest->employee->shift_id,
                            'date' => $date->toDateString(),
                            'status' => 'izin',
                            'check_in' => null,
                            'check_out' => null,
                            'gps_latitude' => null,
                            'gps_longitude' => null,
                        ]);
                    }
                }
            });

            ActivityLog::log('Persetujuan Cuti (HRD)', "Menyetujui permohonan cuti Karyawan {$leaveRequest->employee->name} secara final (Tanggal Cuti: {$leaveRequest->start_date} s.d. {$leaveRequest->end_date})");

            // Notifikasi ke Karyawan
            if ($leaveRequest->employee->user) {
                $leaveRequest->employee->user->notify(new SystemAlertNotification(
                    'Cuti Disetujui (Final)',
                    "Pengajuan cuti Anda dari tanggal {$leaveRequest->start_date} s.d. {$leaveRequest->end_date} telah disetujui secara final oleh HRD.",
                    route('leave-requests.index'),
                    'leave',
                    'normal'
                ));
            }

            return redirect()->back()->with('success', 'Pengajuan cuti telah disetujui secara final dan data kehadiran telah terupdate.');
        }

        return redirect()->back()->with('error', 'Anda tidak memiliki wewenang untuk melakukan persetujuan.');
    }

    /**
     * Tolak pengajuan cuti (Manager / HRD)
     */
    public function reject(Request $request, LeaveRequest $leaveRequest)
    {
        $user = Auth::user();

        // Validasi alasan penolakan
        $request->validate([
            'reject_reason' => 'required|string|min:5|max:500',
        ], [
            'reject_reason.required' => 'Alasan penolakan wajib diisi.',
            'reject_reason.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        // 1. Penolakan tingkat Manager
        if ($user->isManager()) {
            if ($leaveRequest->employee_id === $user->employee->id) {
                return redirect()->back()->with('error', 'Anda tidak dapat memproses pengajuan cuti Anda sendiri.');
            }

            if ($leaveRequest->employee->department_id !== $user->employee->department_id) {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menolak pengajuan divisi ini.');
            }

            if ($leaveRequest->status !== 'pending') {
                return redirect()->back()->with('error', 'Pengajuan saat ini tidak dapat ditolak di tingkat Manager.');
            }

            $leaveRequest->update([
                'status' => 'rejected',
                'approved_by_manager_id' => $user->id,
                'reject_reason' => $request->reject_reason,
            ]);

            ActivityLog::log('Penolakan Cuti (Manager)', "Menolak permohonan cuti Karyawan {$leaveRequest->employee->name} tingkat Manager dengan alasan: {$request->reject_reason}");

            // Notifikasi ke Karyawan
            if ($leaveRequest->employee->user) {
                $leaveRequest->employee->user->notify(new SystemAlertNotification(
                    'Pengajuan Cuti Ditolak',
                    "Pengajuan cuti Anda ditolak oleh Manager dengan alasan: {$request->reject_reason}.",
                    route('leave-requests.index'),
                    'leave',
                    'high'
                ));
            }

            return redirect()->back()->with('success', 'Pengajuan cuti telah ditolak oleh Manager.');
        }

        // 2. Penolakan tingkat Admin HRD
        if ($user->isAdminHrd()) {
            if (!in_array($leaveRequest->status, ['pending', 'approved_manager'])) {
                return redirect()->back()->with('error', 'Pengajuan saat ini tidak dapat ditolak.');
            }

            $leaveRequest->update([
                'status' => 'rejected',
                'approved_by_hrd_id' => $user->id,
                'reject_reason' => $request->reject_reason,
            ]);

            ActivityLog::log('Penolakan Cuti (HRD)', "Menolak permohonan cuti Karyawan {$leaveRequest->employee->name} secara final dengan alasan: {$request->reject_reason}");

            // Notifikasi ke Karyawan
            if ($leaveRequest->employee->user) {
                $leaveRequest->employee->user->notify(new SystemAlertNotification(
                    'Pengajuan Cuti Ditolak',
                    "Pengajuan cuti Anda ditolak oleh HRD dengan alasan: {$request->reject_reason}.",
                    route('leave-requests.index'),
                    'leave',
                    'high'
                ));
            }

            return redirect()->back()->with('success', 'Pengajuan cuti telah ditolak secara final oleh HRD.');
        }

        return redirect()->back()->with('error', 'Anda tidak memiliki wewenang untuk menolak pengajuan.');
    }

    /**
     * Ekspor data permohonan cuti ke CSV
     */
    public function export(Request $request)
    {
        $user = Auth::user();
        if ($user->isKaryawan()) {
            abort(403, 'Akses ditolak.');
        }

        $query = LeaveRequest::with(['employee.user', 'employee.department', 'employee.position', 'approvedByManager', 'approvedByHrd']);

        // Filter berdasarkan peran (Role Isolation)
        if ($user->isManager()) {
            $employee = $user->employee;
            $departmentId = $employee ? $employee->department_id : null;
            if ($departmentId) {
                $query->whereHas('employee', function ($q) use ($departmentId) {
                    $q->where('department_id', $departmentId);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        // Terapkan Filter Pencarian & Kriteria
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('employee_code', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('date_start')) {
            $query->whereDate('start_date', '>=', $request->input('date_start'));
        }

        if ($request->filled('date_end')) {
            $query->whereDate('start_date', '<=', $request->input('date_end'));
        }

        $leaveRequests = $query->orderBy('created_at', 'desc')->get();

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=laporan_cuti_' . date('Ymd_His') . '.csv',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($leaveRequests) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // CSV Headers
            fputcsv($file, [
                'No', 
                'NIK', 
                'Nama Karyawan', 
                'Departemen', 
                'Jabatan', 
                'Tanggal Mulai', 
                'Tanggal Selesai', 
                'Durasi (Hari)', 
                'Alasan', 
                'Status', 
                'Disetujui Manager', 
                'Disetujui HRD'
            ]);

            foreach ($leaveRequests as $index => $leave) {
                $days = \Carbon\Carbon::parse($leave->start_date)->diffInDays(\Carbon\Carbon::parse($leave->end_date)) + 1;
                fputcsv($file, [
                    $index + 1,
                    $leave->employee ? $leave->employee->employee_code : '-',
                    $leave->employee ? $leave->employee->name : '-',
                    $leave->employee && $leave->employee->department ? $leave->employee->department->name : '-',
                    $leave->employee && $leave->employee->position ? $leave->employee->position->name : '-',
                    $leave->start_date ? $leave->start_date->format('Y-m-d') : '-',
                    $leave->end_date ? $leave->end_date->format('Y-m-d') : '-',
                    $days . ' Hari',
                    $leave->reason ?? '-',
                    strtoupper($leave->status),
                    $leave->approvedByManager ? $leave->approvedByManager->name : '-',
                    $leave->approvedByHrd ? $leave->approvedByHrd->name : '-'
                ]);
            }

            fclose($file);
        };

        ActivityLog::log('Ekspor Cuti', 'Mengekspor laporan cuti karyawan ke CSV. Jumlah data: ' . $leaveRequests->count());

        return response()->stream($callback, 200, $headers);
    }
}
