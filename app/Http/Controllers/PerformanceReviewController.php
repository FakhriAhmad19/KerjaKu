<?php

namespace App\Http\Controllers;

use App\Models\PerformanceReview;
use App\Models\Employee;
use App\Models\ActivityLog;
use App\Notifications\SystemAlertNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerformanceReviewController extends Controller
{
    /**
     * Tampilkan daftar ulasan kinerja KPI
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = PerformanceReview::with(['employee.department', 'employee.position', 'reviewer']);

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
                // Manager melihat ulasan anggota departemennya
                $query->whereHas('employee', function ($q) use ($departmentId) {
                    $q->where('department_id', $departmentId);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }
        // Admin HRD & Direktur melihat seluruh data

        // Filter Pencarian (Nama / NIK) - HRD / Manager only
        if ($request->filled('search') && !$user->isKaryawan()) {
            $search = $request->input('search');
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('employee_code', 'like', '%' . $search . '%');
            });
        }

        // Filter Periode (YYYY-MM)
        if ($request->filled('period')) {
            $query->where('period', $request->input('period'));
        }

        $performanceReviews = $query->orderBy('period', 'desc')
                                    ->orderBy('created_at', 'desc')
                                    ->paginate(15)
                                    ->withQueryString();

        return view('performance_reviews.index', compact('performanceReviews'));
    }

    /**
     * Tampilkan form penilaian kinerja baru
     */
    public function create()
    {
        $user = Auth::user();
        if ($user->isKaryawan()) {
            abort(403, 'Anda tidak memiliki wewenang untuk menilai kinerja.');
        }

        // Ambil karyawan aktif yang dapat dinilai
        if ($user->isAdminHrd()) {
            $employees = Employee::where('status_aktif', true)->orderBy('name')->get();
        } else {
            // Manager: hanya karyawan aktif di departemennya, excluding dirinya sendiri
            $managerEmployee = $user->employee;
            if ($managerEmployee && $managerEmployee->department_id) {
                $employees = Employee::where('status_aktif', true)
                    ->where('department_id', $managerEmployee->department_id)
                    ->where('id', '!=', $managerEmployee->id)
                    ->orderBy('name')
                    ->get();
            } else {
                $employees = collect();
            }
        }

        return view('performance_reviews.create', compact('employees'));
    }

    /**
     * Simpan penilaian kinerja baru
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->isKaryawan()) {
            abort(403);
        }

        // Validasi input
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'period' => 'required|regex:/^\d{4}-\d{2}$/',
            'kpi_score' => 'required|numeric|min:0|max:100',
            'notes' => 'nullable|string|max:2000',
        ], [
            'period.regex' => 'Format periode harus YYYY-MM.',
            'kpi_score.min' => 'Skor KPI minimal adalah 0.',
            'kpi_score.max' => 'Skor KPI maksimal adalah 100.',
        ]);

        $employee = Employee::findOrFail($request->employee_id);

        // Validasi Hak Akses Khusus Manager
        if ($user->isManager()) {
            $managerEmployee = $user->employee;
            
            // 1. Tidak boleh menilai diri sendiri
            if ($request->employee_id == $managerEmployee->id) {
                return redirect()->back()->withInput()->with('error', 'Anda tidak dapat menilai kinerja diri Anda sendiri.');
            }
            
            // 2. Harus anggota divisi/departemen yang sama
            if ($employee->department_id !== $managerEmployee->department_id) {
                return redirect()->back()->withInput()->with('error', 'Anda hanya berwenang menilai karyawan divisi Anda.');
            }
        }

        // Cek duplikasi penilaian pada periode yang sama
        $duplicate = PerformanceReview::where('employee_id', $request->employee_id)
            ->where('period', $request->period)
            ->exists();

        if ($duplicate) {
            return redirect()->back()->withInput()->with('error', 'Karyawan ini sudah memiliki catatan penilaian kinerja pada periode ' . $request->period . '.');
        }

        PerformanceReview::create([
            'employee_id' => $request->employee_id,
            'reviewer_id' => $user->id,
            'period' => $request->period,
            'kpi_score' => $request->kpi_score,
            'notes' => $request->notes,
        ]);

        ActivityLog::log('Simpan Nilai KPI', "Mengisi nilai KPI baru untuk Karyawan {$employee->name} periode {$request->period} dengan skor {$request->kpi_score}");

        // Kirim notifikasi ke karyawan
        if ($employee->user) {
            $employee->user->notify(new SystemAlertNotification(
                'Nilai KPI Diterbitkan',
                "Penilaian kinerja KPI Anda untuk periode {$request->period} telah diterbitkan dengan skor {$request->kpi_score}.",
                route('performance-reviews.index'),
                'performance',
                'normal'
            ));
        }

        return redirect()->route('performance-reviews.index')
            ->with('success', 'Penilaian kinerja KPI berhasil disimpan.');
    }

    /**
     * Tampilkan form ubah penilaian kinerja
     */
    public function edit(PerformanceReview $performanceReview)
    {
        $user = Auth::user();
        if ($user->isKaryawan()) {
            abort(403);
        }

        // Validasi Hak Akses Edit
        if ($user->isManager()) {
            $managerEmployee = $user->employee;
            if (!$managerEmployee || $performanceReview->employee->department_id !== $managerEmployee->department_id || $performanceReview->employee_id == $managerEmployee->id) {
                abort(403, 'Anda tidak memiliki hak akses untuk mengedit penilaian ini.');
            }
        }

        return view('performance_reviews.edit', compact('performanceReview'));
    }

    /**
     * Simpan pembaruan penilaian kinerja
     */
    public function update(Request $request, PerformanceReview $performanceReview)
    {
        $user = Auth::user();
        if ($user->isKaryawan()) {
            abort(403);
        }

        // Validasi Hak Akses Update
        if ($user->isManager()) {
            $managerEmployee = $user->employee;
            if (!$managerEmployee || $performanceReview->employee->department_id !== $managerEmployee->department_id || $performanceReview->employee_id == $managerEmployee->id) {
                abort(403);
            }
        }

        // Validasi input (hanya kpi_score & notes yang boleh diubah demi integritas data)
        $request->validate([
            'kpi_score' => 'required|numeric|min:0|max:100',
            'notes' => 'nullable|string|max:2000',
        ]);

        $performanceReview->update([
            'kpi_score' => $request->kpi_score,
            'notes' => $request->notes,
            'reviewer_id' => $user->id, // Perbarui reviewer jika ada perubahan
        ]);

        ActivityLog::log('Pembaruan Nilai KPI', "Memperbarui nilai KPI Karyawan {$performanceReview->employee->name} periode {$performanceReview->period} menjadi skor {$request->kpi_score}");

        // Kirim notifikasi ke karyawan
        if ($performanceReview->employee && $performanceReview->employee->user) {
            $performanceReview->employee->user->notify(new SystemAlertNotification(
                'Nilai KPI Diperbarui',
                "Penilaian kinerja KPI Anda untuk periode {$performanceReview->period} telah diperbarui dengan skor {$request->kpi_score}.",
                route('performance-reviews.index'),
                'performance',
                'normal'
            ));
        }

        return redirect()->route('performance-reviews.index')
            ->with('success', 'Penilaian kinerja KPI berhasil diperbarui.');
    }

    /**
     * Hapus penilaian kinerja
     */
    public function destroy(PerformanceReview $performanceReview)
    {
        $user = Auth::user();
        if ($user->isKaryawan()) {
            abort(403);
        }

        // Validasi Hak Akses Hapus
        if ($user->isManager()) {
            $managerEmployee = $user->employee;
            if (!$managerEmployee || $performanceReview->employee->department_id !== $managerEmployee->department_id || $performanceReview->employee_id == $managerEmployee->id) {
                abort(403, 'Anda tidak berwenang menghapus penilaian ini.');
            }
        }

        $performanceReview->delete();

        ActivityLog::log('Penghapusan Nilai KPI', "Menghapus nilai KPI Karyawan {$performanceReview->employee->name} periode {$performanceReview->period}");

        return redirect()->route('performance-reviews.index')
            ->with('success', 'Penilaian kinerja KPI berhasil dihapus.');
    }
}
