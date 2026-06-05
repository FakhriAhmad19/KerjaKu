<?php

namespace App\Http\Controllers;

use App\Models\OvertimeRequest;
use App\Models\Employee;
use App\Models\ActivityLog;
use App\Models\User;
use App\Notifications\SystemAlertNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OvertimeRequestController extends Controller
{
    /**
     * Tampilkan daftar pengajuan lembur
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = OvertimeRequest::with(['employee.department', 'employee.position', 'approvedBy']);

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
                // Manager melihat lembur anggota departemennya
                $query->whereHas('employee', function ($q) use ($departmentId) {
                    $q->where('department_id', $departmentId);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }
        // Admin HRD & Direktur melihat seluruh data

        // Filter Pencarian (Nama / NIK) - Tidak berlaku untuk Karyawan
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

        // Filter Rentang Tanggal
        if ($request->filled('date_start')) {
            $query->whereDate('date', '>=', $request->input('date_start'));
        }
        if ($request->filled('date_end')) {
            $query->whereDate('date', '<=', $request->input('date_end'));
        }

        $overtimeRequests = $query->orderBy('date', 'desc')
                                  ->orderBy('created_at', 'desc')
                                  ->paginate(15)
                                  ->withQueryString();

        return view('overtime_requests.index', compact('overtimeRequests'));
    }

    /**
     * Tampilkan form pengajuan lembur
     */
    public function create()
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return redirect()->route('overtime-requests.index')
                ->with('error', 'Profil karyawan Anda belum terkonfigurasi. Silakan hubungi HRD.');
        }

        return view('overtime_requests.create', compact('employee'));
    }

    /**
     * Simpan pengajuan lembur baru
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return redirect()->route('overtime-requests.index')
                ->with('error', 'Profil karyawan Anda belum terkonfigurasi.');
        }

        // Validasi input
        $request->validate([
            'date' => 'required|date',
            'duration_hours' => 'required|numeric|min:0.5|max:8',
            'reason' => 'required|string|min:5|max:1000',
        ], [
            'duration_hours.min' => 'Durasi lembur minimal adalah 0.5 jam.',
            'duration_hours.max' => 'Durasi lembur maksimal adalah 8 jam.',
            'reason.min' => 'Alasan pengajuan lembur minimal harus 5 karakter.',
        ]);

        // Cek duplikasi pengajuan lembur pada tanggal yang sama
        $duplicate = OvertimeRequest::where('employee_id', $employee->id)
            ->whereDate('date', $request->date)
            ->exists();

        if ($duplicate) {
            return redirect()->back()->withInput()->with('error', 'Anda sudah mengajukan permohonan lembur pada tanggal ' . $request->date . '.');
        }

        OvertimeRequest::create([
            'employee_id' => $employee->id,
            'date' => $request->date,
            'duration_hours' => $request->duration_hours,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        ActivityLog::log('Pengajuan Lembur', "Mengajukan lembur pada tanggal {$request->date} selama {$request->duration_hours} jam. Alasan: {$request->reason}");

        // Kirim notifikasi pengajuan lembur baru
        $notification = new SystemAlertNotification(
            'Pengajuan Lembur Baru',
            "Karyawan {$employee->name} mengajukan lembur pada tanggal {$request->date} selama {$request->duration_hours} jam.",
            route('overtime-requests.index'),
            'overtime',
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

        return redirect()->route('overtime-requests.index')
            ->with('success', 'Permohonan lembur berhasil diajukan dan sedang menunggu persetujuan.');
    }

    /**
     * Setujui permohonan lembur
     */
    public function approve(OvertimeRequest $overtimeRequest)
    {
        $user = Auth::user();

        // Validasi Hak Akses & Aturan
        if ($user->isKaryawan()) {
            abort(403, 'Akses ditolak.');
        }

        if ($user->isManager()) {
            // Manager dilarang menyetujui lembur sendiri
            if ($overtimeRequest->employee_id === $user->employee?->id) {
                return redirect()->back()->with('error', 'Anda tidak dapat menyetujui lembur Anda sendiri. Harus disetujui oleh HRD.');
            }

            // Harus divisi yang sama
            if ($overtimeRequest->employee->department_id !== $user->employee?->department_id) {
                return redirect()->back()->with('error', 'Anda hanya dapat memproses pengajuan divisi Anda.');
            }
        }

        if ($overtimeRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'Status pengajuan saat ini tidak dapat disetujui.');
        }

        $overtimeRequest->update([
            'status' => 'approved',
            'approved_by_id' => $user->id,
        ]);

        ActivityLog::log('Persetujuan Lembur', "Menyetujui permohonan lembur Karyawan {$overtimeRequest->employee->name} (Tanggal Lembur: {$overtimeRequest->date}, Durasi: {$overtimeRequest->duration_hours} jam)");

        // Notifikasi ke Karyawan
        if ($overtimeRequest->employee->user) {
            $overtimeRequest->employee->user->notify(new SystemAlertNotification(
                'Pengajuan Lembur Disetujui',
                "Pengajuan lembur Anda pada tanggal {$overtimeRequest->date} selama {$overtimeRequest->duration_hours} jam telah disetujui.",
                route('overtime-requests.index'),
                'overtime',
                'normal'
            ));
        }

        return redirect()->back()->with('success', 'Pengajuan lembur berhasil disetujui.');
    }

    /**
     * Tolak permohonan lembur
     */
    public function reject(Request $request, OvertimeRequest $overtimeRequest)
    {
        $user = Auth::user();

        // Validasi Hak Akses & Aturan
        if ($user->isKaryawan()) {
            abort(403, 'Akses ditolak.');
        }

        if ($user->isManager()) {
            if ($overtimeRequest->employee_id === $user->employee?->id) {
                return redirect()->back()->with('error', 'Anda tidak dapat memproses lembur Anda sendiri.');
            }

            if ($overtimeRequest->employee->department_id !== $user->employee?->department_id) {
                return redirect()->back()->with('error', 'Anda hanya dapat memproses pengajuan divisi Anda.');
            }
        }

        if ($overtimeRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'Status pengajuan saat ini tidak dapat ditolak.');
        }

        // Validasi alasan penolakan
        $request->validate([
            'reject_reason' => 'required|string|min:5|max:500',
        ], [
            'reject_reason.required' => 'Alasan penolakan wajib diisi.',
            'reject_reason.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $overtimeRequest->update([
            'status' => 'rejected',
            'approved_by_id' => $user->id,
            'reject_reason' => $request->reject_reason,
        ]);

        ActivityLog::log('Penolakan Lembur', "Menolak permohonan lembur Karyawan {$overtimeRequest->employee->name} (Tanggal Lembur: {$overtimeRequest->date}) dengan alasan: {$request->reject_reason}");

        // Notifikasi ke Karyawan
        if ($overtimeRequest->employee->user) {
            $overtimeRequest->employee->user->notify(new SystemAlertNotification(
                'Pengajuan Lembur Ditolak',
                "Pengajuan lembur Anda pada tanggal {$overtimeRequest->date} ditolak dengan alasan: {$request->reject_reason}.",
                route('overtime-requests.index'),
                'overtime',
                'high'
            ));
        }

        return redirect()->back()->with('success', 'Pengajuan lembur telah ditolak.');
    }

    /**
     * Ekspor data permohonan lembur ke CSV
     */
    public function export(Request $request)
    {
        $user = Auth::user();
        if ($user->isKaryawan()) {
            abort(403, 'Akses ditolak.');
        }

        $query = OvertimeRequest::with(['employee.department', 'employee.position', 'approvedBy']);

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
            $query->whereDate('date', '>=', $request->input('date_start'));
        }

        if ($request->filled('date_end')) {
            $query->whereDate('date', '<=', $request->input('date_end'));
        }

        $overtimeRequests = $query->orderBy('date', 'desc')->orderBy('created_at', 'desc')->get();

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=laporan_lembur_' . date('Ymd_His') . '.csv',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($overtimeRequests) {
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
                'Tanggal Lembur', 
                'Durasi (Jam)', 
                'Alasan', 
                'Status', 
                'Disetujui Oleh'
            ]);

            foreach ($overtimeRequests as $index => $overtime) {
                fputcsv($file, [
                    $index + 1,
                    $overtime->employee ? $overtime->employee->employee_code : '-',
                    $overtime->employee ? $overtime->employee->name : '-',
                    $overtime->employee && $overtime->employee->department ? $overtime->employee->department->name : '-',
                    $overtime->employee && $overtime->employee->position ? $overtime->employee->position->name : '-',
                    $overtime->date ? $overtime->date->format('Y-m-d') : '-',
                    $overtime->duration_hours ?? '-',
                    $overtime->reason ?? '-',
                    strtoupper($overtime->status),
                    $overtime->approvedBy ? $overtime->approvedBy->name : '-'
                ]);
            }

            fclose($file);
        };

        ActivityLog::log('Ekspor Lembur', 'Mengekspor laporan lembur karyawan ke CSV. Jumlah data: ' . $overtimeRequests->count());

        return response()->stream($callback, 200, $headers);
    }
}
