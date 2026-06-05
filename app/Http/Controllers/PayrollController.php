<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\PayrollDetail;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Models\OvertimeRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    /**
     * Tampilkan rekapitulasi penggajian
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Payroll::with(['employee.department', 'employee.position']);

        // Filter Hak Akses (Role Isolation)
        if ($user->isAdminHrd() || $user->isDirektur()) {
            // Admin HRD & Direktur dapat melihat semua slip
            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->whereHas('employee', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('employee_code', 'like', '%' . $search . '%');
                });
            }
            if ($request->filled('period')) {
                $query->where('period', $request->input('period'));
            }
            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            }
        } else {
            // Karyawan & Manager hanya melihat slip mereka sendiri yang berstatus 'paid'
            $employee = $user->employee;
            if ($employee) {
                $query->where('employee_id', $employee->id)->where('status', 'paid');
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $payrolls = $query->orderBy('period', 'desc')
                          ->orderBy('created_at', 'desc')
                          ->paginate(15)
                          ->withQueryString();

        return view('payrolls.index', compact('payrolls'));
    }

    /**
     * Generate otomatis payroll massal berdasarkan absensi bulanan
     */
    public function generate(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdminHrd()) {
            abort(403, 'Anda tidak memiliki wewenang untuk men-generate payroll.');
        }

        // Validasi format Periode: YYYY-MM
        $request->validate([
            'period' => 'required|regex:/^\d{4}-\d{2}$/',
        ], [
            'period.required' => 'Periode penggajian wajib diisi.',
            'period.regex' => 'Format periode harus YYYY-MM (misal: 2026-06).',
        ]);

        $period = $request->input('period');
        
        // Ambil awal dan akhir bulan dari periode tersebut
        $startDate = Carbon::parse($period . '-01')->startOfMonth()->toDateString();
        $endDate = Carbon::parse($period . '-01')->endOfMonth()->toDateString();

        // Ambil semua karyawan aktif
        $employees = Employee::where('status_aktif', true)->with('position')->get();
        $generatedCount = 0;

        DB::transaction(function () use ($employees, $period, $startDate, $endDate, &$generatedCount) {
            foreach ($employees as $employee) {
                // Cek apakah payroll untuk karyawan ini pada periode ini sudah ada
                $existing = Payroll::where('employee_id', $employee->id)
                    ->where('period', $period)
                    ->first();

                if ($existing) {
                    continue; // Skip jika sudah ada
                }

                $basicSalary = $employee->position->basic_salary ?? 0;
                $allowance = $employee->position->allowance ?? 0;

                // Ambil tarif lembur dari setting
                $overtimeRate = Setting::get('overtime_rate', 25000);

                // Hitung total jam lembur yang disetujui
                $totalOvertimeHours = OvertimeRequest::where('employee_id', $employee->id)
                    ->whereDate('date', '>=', $startDate)
                    ->whereDate('date', '<=', $endDate)
                    ->where('status', 'approved')
                    ->sum('duration_hours');

                $overtimePay = $totalOvertimeHours * $overtimeRate;
                $totalAllowances = $allowance + $overtimePay;

                // Hitung statistik absensi karyawan dalam bulan tersebut
                $latenessCount = Attendance::where('employee_id', $employee->id)
                    ->whereDate('date', '>=', $startDate)
                    ->whereDate('date', '<=', $endDate)
                    ->where('status', 'telat')
                    ->count();

                $alphaCount = Attendance::where('employee_id', $employee->id)
                    ->whereDate('date', '>=', $startDate)
                    ->whereDate('date', '<=', $endDate)
                    ->where('status', 'alpha')
                    ->count();

                // Hitung Potongan (keterlambatan @50k, mangkir @100k)
                $latenessDeduction = $latenessCount * 50000;
                $alphaDeduction = $alphaCount * 100000;
                $totalDeductions = $latenessDeduction + $alphaDeduction;

                $netSalary = max(0, ($basicSalary + $totalAllowances) - $totalDeductions);

                // Buat record Payroll
                $payroll = Payroll::create([
                    'employee_id' => $employee->id,
                    'period' => $period,
                    'basic_salary' => $basicSalary,
                    'allowances' => $totalAllowances,
                    'deductions' => $totalDeductions,
                    'net_salary' => $netSalary,
                    'status' => 'draft',
                ]);

                // Buat record detail rincian Payroll
                // 1. Rincian Tunjangan Jabatan
                PayrollDetail::create([
                    'payroll_id' => $payroll->id,
                    'type' => 'allowance',
                    'name' => 'Tunjangan Jabatan',
                    'amount' => $allowance,
                ]);

                // 1b. Rincian Uang Lembur (jika ada)
                if ($overtimePay > 0) {
                    PayrollDetail::create([
                        'payroll_id' => $payroll->id,
                        'type' => 'allowance',
                        'name' => 'Uang Lembur (' . (float)$totalOvertimeHours . ' Jam)',
                        'amount' => $overtimePay,
                    ]);
                }

                // 2. Rincian Potongan Terlambat (jika ada)
                if ($latenessDeduction > 0) {
                    PayrollDetail::create([
                        'payroll_id' => $payroll->id,
                        'type' => 'deduction',
                        'name' => 'Potongan Terlambat (' . $latenessCount . 'x)',
                        'amount' => $latenessDeduction,
                    ]);
                }

                // 3. Rincian Potongan Mangkir/Alpha (jika ada)
                if ($alphaDeduction > 0) {
                    PayrollDetail::create([
                        'payroll_id' => $payroll->id,
                        'type' => 'deduction',
                        'name' => 'Potongan Mangkir (' . $alphaCount . ' hari)',
                        'amount' => $alphaDeduction,
                    ]);
                }

                $generatedCount++;
            }
        });

        if ($generatedCount > 0) {
            ActivityLog::log('Generasi Payroll', "Membangkitkan draft payroll bulanan baru untuk periode {$period}. Jumlah data dibuat: {$generatedCount}");

            return redirect()->route('payrolls.index')
                ->with('success', $generatedCount . ' data penggajian (draft) berhasil di-generate untuk periode ' . $period . '.');
        } else {
            return redirect()->route('payrolls.index')
                ->with('error', 'Tidak ada data penggajian baru yang di-generate. Seluruh karyawan aktif mungkin sudah ter-generate payroll-nya untuk periode ini.');
        }
    }

    /**
     * Proses Pembayaran Gaji (Ubah status Draft ke Paid)
     */
    public function pay(Payroll $payroll)
    {
        $user = Auth::user();
        if (!$user->isAdminHrd()) {
            abort(403);
        }

        if ($payroll->status !== 'draft') {
            return redirect()->back()->with('error', 'Status payroll saat ini tidak dapat dibayarkan.');
        }

        $payroll->update([
            'status' => 'paid',
        ]);

        ActivityLog::log('Pembayaran Payroll', "Mengonfirmasi pembayaran gaji Karyawan {$payroll->employee->name} untuk periode {$payroll->period} sebesar Rp " . number_format($payroll->net_salary, 0, ',', '.'));

        return redirect()->back()->with('success', 'Pembayaran gaji telah dikonfirmasi dan slip gaji sekarang dapat diakses oleh karyawan.');
    }

    /**
     * Hapus record Payroll (Hanya jika masih berstatus draft)
     */
    public function destroy(Payroll $payroll)
    {
        $user = Auth::user();
        if (!$user->isAdminHrd()) {
            abort(403);
        }

        if ($payroll->status !== 'draft') {
            return redirect()->back()->with('error', 'Payroll yang sudah dibayarkan (Paid) tidak dapat dihapus.');
        }

        $payroll->delete(); // Detail rincian terhapus otomatis karena onDelete cascade

        ActivityLog::log('Penghapusan Payroll', "Menghapus draft payroll Karyawan {$payroll->employee->name} untuk periode {$payroll->period}");

        return redirect()->route('payrolls.index')
            ->with('success', 'Draft penggajian berhasil dihapus.');
    }

    /**
     * Tampilkan slip gaji premium ramah cetak
     */
    public function slip(Payroll $payroll)
    {
        $user = Auth::user();

        // Cek Otoritas Akses
        if ($user->isAdminHrd() || $user->isDirektur()) {
            // HRD & Direktur dapat melihat semua slip (draft/paid) untuk preview
        } else {
            // Karyawan/Manager hanya boleh melihat slip pribadinya yang statusnya PAID
            $employee = $user->employee;
            if (!$employee || $payroll->employee_id !== $employee->id || $payroll->status !== 'paid') {
                abort(403, 'Anda tidak memiliki hak akses untuk melihat slip gaji ini.');
            }
        }

        return view('payrolls.slip', compact('payroll'));
    }

    /**
     * Ekspor data payroll (Admin HRD) ke CSV
     */
    public function export(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdminHrd()) {
            abort(403, 'Akses ditolak.');
        }

        $query = Payroll::with(['employee.department', 'employee.position']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('employee_code', 'like', '%' . $search . '%');
            });
        }
        if ($request->filled('period')) {
            $query->where('period', $request->input('period'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $payrolls = $query->orderBy('period', 'desc')
                          ->orderBy('created_at', 'desc')
                          ->get();

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=laporan_payroll_' . date('Ymd_His') . '.csv',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($payrolls) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // CSV Headers
            fputcsv($file, [
                'No',
                'Periode',
                'NIK',
                'Nama Karyawan',
                'Departemen',
                'Jabatan',
                'Gaji Pokok',
                'Tunjangan',
                'Potongan',
                'Gaji Bersih',
                'Status'
            ]);

            foreach ($payrolls as $index => $payroll) {
                fputcsv($file, [
                    $index + 1,
                    $payroll->period,
                    $payroll->employee ? $payroll->employee->employee_code : '-',
                    $payroll->employee ? $payroll->employee->name : '-',
                    $payroll->employee && $payroll->employee->department ? $payroll->employee->department->name : '-',
                    $payroll->employee && $payroll->employee->position ? $payroll->employee->position->name : '-',
                    (int)$payroll->basic_salary,
                    (int)$payroll->allowances,
                    (int)$payroll->deductions,
                    (int)$payroll->net_salary,
                    strtoupper($payroll->status)
                ]);
            }

            fclose($file);
        };

        // Log Aktivitas
        ActivityLog::log('Ekspor Payroll', 'Mengekspor laporan payroll karyawan ke CSV. Jumlah data: ' . $payrolls->count());

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Ekspor rekapitulasi payroll ke PDF (Admin HRD & Direktur)
     */
    public function reportPdf(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdminHrd() && !$user->isDirektur()) {
            abort(403, 'Akses ditolak.');
        }

        $query = Payroll::with(['employee.department', 'employee.position']);

        // Filter Pencarian & Kriteria
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('employee_code', 'like', '%' . $search . '%');
            });
        }
        if ($request->filled('period')) {
            $query->where('period', $request->input('period'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $payrolls = $query->orderBy('period', 'desc')
                          ->orderBy('created_at', 'desc')
                          ->get();

        // Calculate summary
        $summary = [
            'total_basic' => $payrolls->sum('basic_salary'),
            'total_allowances' => $payrolls->sum('allowances'),
            'total_deductions' => $payrolls->sum('deductions'),
            'total_net' => $payrolls->sum('net_salary'),
            'total_records' => $payrolls->count(),
            'paid_records' => $payrolls->where('status', 'paid')->count(),
            'draft_records' => $payrolls->where('status', 'draft')->count(),
        ];

        // Format period for display on header
        $periodFormatted = $request->filled('period') ? Carbon::parse($request->input('period') . '-01')->locale('id')->translatedFormat('F Y') : null;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('payrolls.report_pdf', compact('payrolls', 'summary', 'periodFormatted'));
        
        // Log Aktivitas
        ActivityLog::log('Ekspor PDF Payroll', 'Mengekspor laporan payroll karyawan ke PDF. Jumlah data: ' . $payrolls->count());

        return $pdf->download('laporan_payroll_' . date('Ymd_His') . '.pdf');
    }

    /**
     * Kirim slip gaji via email ke karyawan
     */
    public function sendEmail(Payroll $payroll)
    {
        $user = Auth::user();
        if (!$user->isAdminHrd()) {
            abort(403, 'Akses ditolak.');
        }

        if ($payroll->status !== 'paid') {
            return redirect()->back()->with('error', 'Hanya slip gaji yang telah dibayar (Paid) yang dapat dikirim via email.');
        }

        $employee = $payroll->employee;
        if (!$employee || !$employee->user || !$employee->user->email) {
            return redirect()->back()->with('error', 'Alamat email karyawan tidak ditemukan.');
        }

        try {
            \Illuminate\Support\Facades\Mail::to($employee->user->email)->send(new \App\Mail\PayrollSlipMail($payroll));
            
            // Log Aktivitas
            ActivityLog::log('Kirim Slip Gaji via Email', "Mengirim slip gaji karyawan {$employee->name} periode {$payroll->period} via email ke {$employee->user->email}");

            return redirect()->back()->with('success', "Slip gaji berhasil dikirim ke email {$employee->user->email}");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }
    }
}
