<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Shift;
use App\Models\Attendance;
use App\Models\PerformanceReview;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        switch ($user->role) {
            case 'admin_hrd':
                return $this->adminDashboard($user);
            case 'manager':
                return $this->managerDashboard($user);
            case 'karyawan':
                return $this->karyawanDashboard($user);
            case 'direktur':
                return $this->direkturDashboard($user);
            default:
                abort(403, 'Role tidak terdefinisi.');
        }
    }

    private function adminDashboard($user)
    {
        $stats = [
            'total_karyawan' => Employee::count(),
            'karyawan_aktif' => Employee::where('status_aktif', true)->count(),
            'total_departemen' => Department::count(),
            'total_jabatan' => Position::count(),
            'total_shift' => Shift::count(),
        ];

        // Sebaran karyawan per departemen
        $departmentsDistribution = Department::withCount('employees')->get()->map(function ($dept) {
            return [
                'name' => $dept->name,
                'count' => $dept->employees_count,
            ];
        });

        // Agregasi data kehadiran 7 hari terakhir (termasuk hari ini)
        $startDate = Carbon::today()->subDays(6)->startOfDay();
        $endDate = Carbon::today()->endOfDay();

        $attendances = Attendance::whereBetween('date', [$startDate, $endDate])
            ->get()
            ->groupBy(function ($attendance) {
                return Carbon::parse($attendance->date)->toDateString();
            });

        $weeklyAttendance = [];
        $activeEmployeesCount = $stats['karyawan_aktif'];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateString = $date->toDateString();
            
            $dayAttendances = $attendances->get($dateString, collect());
            
            $hadir = $dayAttendances->where('status', 'hadir')->count();
            $telat = $dayAttendances->where('status', 'telat')->count();
            $izin = $dayAttendances->where('status', 'izin')->count();
            $mangkir = max(0, $activeEmployeesCount - ($hadir + $telat + $izin));
            
            $weeklyAttendance[] = [
                'date' => $dateString,
                'label' => $date->locale('id')->translatedFormat('D, d M'),
                'hadir' => $hadir,
                'telat' => $telat,
                'izin' => $izin,
                'mangkir' => $mangkir,
            ];
        }

        // Log Aktivitas Terbaru (Audit Trail)
        $recentLogs = \App\Models\ActivityLog::with('user')->latest()->take(5)->get();

        // Agregasi persentase kehadiran bulanan (6 bulan terakhir)
        $attendancesByMonth = Attendance::select('date', 'status')->get()
            ->groupBy(function ($attendance) {
                return Carbon::parse($attendance->date)->format('Y-m');
            });

        $monthlyAttendanceRates = [];
        $sortedMonths = $attendancesByMonth->sortKeys();
        $monthsToTake = $sortedMonths->slice(-6);

        foreach ($monthsToTake as $month => $records) {
            $present = $records->whereIn('status', ['hadir', 'telat'])->count();
            $total = $records->count();
            $rate = $total > 0 ? round(($present / $total) * 100, 1) : 0;
            $label = Carbon::parse($month . '-01')->locale('id')->translatedFormat('M Y');
            $monthlyAttendanceRates[] = [
                'label' => $label,
                'rate' => $rate
            ];
        }

        // Agregasi jam lembur disetujui per departemen
        $prefix = \DB::getTablePrefix();
        $overtimePerDepartment = \App\Models\OvertimeRequest::where('status', 'approved')
            ->join('employees', 'overtime_requests.employee_id', '=', 'employees.id')
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->selectRaw("{$prefix}departments.name as dept_name, SUM({$prefix}overtime_requests.duration_hours) as total_hours")
            ->groupBy('departments.name')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->dept_name,
                    'total_hours' => round($item->total_hours, 1)
                ];
            });
        
        return view('dashboard.admin', compact(
            'stats', 
            'departmentsDistribution', 
            'recentLogs', 
            'weeklyAttendance',
            'monthlyAttendanceRates',
            'overtimePerDepartment'
        ));
    }

    private function managerDashboard($user)
    {
        $employee = $user->employee;
        $departmentId = $employee ? $employee->department_id : null;
        
        $avgKpi = 0;
        $totalReviews = 0;
        if ($departmentId) {
            $totalReviews = PerformanceReview::whereHas('employee', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            })->count();

            $avgKpi = PerformanceReview::whereHas('employee', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            })->avg('kpi_score');
        }

        $stats = [
            'total_tim' => $departmentId ? Employee::where('department_id', $departmentId)->count() : 0,
            'tim_aktif' => $departmentId ? Employee::where('department_id', $departmentId)->where('status_aktif', true)->count() : 0,
            'department_name' => $employee && $employee->department ? $employee->department->name : 'N/A',
            'avg_kpi' => $avgKpi ? round($avgKpi, 1) : 0,
            'total_reviews' => $totalReviews,
        ];

        $today = Carbon::today()->toDateString();
        $attendance = $employee ? Attendance::where('employee_id', $employee->id)->whereDate('date', $today)->first() : null;
        $shift = $employee ? $employee->shift : null;

        // Ambil pengajuan cuti & lembur pending milik departemen terkait (kecuali milik manager sendiri)
        $pendingLeaves = collect();
        $pendingOvertimes = collect();

        if ($employee && $departmentId) {
            $pendingLeaves = \App\Models\LeaveRequest::where('status', 'pending')
                ->where('employee_id', '!=', $employee->id)
                ->whereHas('employee', function ($q) use ($departmentId) {
                    $q->where('department_id', $departmentId);
                })
                ->with('employee.user')
                ->latest()
                ->get();

            $pendingOvertimes = \App\Models\OvertimeRequest::where('status', 'pending')
                ->where('employee_id', '!=', $employee->id)
                ->whereHas('employee', function ($q) use ($departmentId) {
                    $q->where('department_id', $departmentId);
                })
                ->with('employee.user')
                ->latest()
                ->get();
        }
        
        return view('dashboard.manager', compact('stats', 'employee', 'attendance', 'shift', 'pendingLeaves', 'pendingOvertimes'));
    }

    private function karyawanDashboard($user)
    {
        $employee = $user->employee;
        $today = Carbon::today()->toDateString();
        $attendance = $employee ? Attendance::where('employee_id', $employee->id)->whereDate('date', $today)->first() : null;
        $shift = $employee ? $employee->shift : null;
        
        $latestKpi = $employee ? PerformanceReview::where('employee_id', $employee->id)
            ->with('reviewer')
            ->orderBy('period', 'desc')
            ->orderBy('created_at', 'desc')
            ->first() : null;
            
        $kpiHistory = $employee ? PerformanceReview::where('employee_id', $employee->id)
            ->orderBy('period', 'asc')
            ->get() : collect();
            
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();
        
        $monthlyAttendances = $employee ? Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->get() : collect();
            
        $attendanceSummary = [
            'hadir' => $monthlyAttendances->where('status', 'hadir')->count(),
            'telat' => $monthlyAttendances->where('status', 'telat')->count(),
            'izin' => $monthlyAttendances->where('status', 'izin')->count(),
            'alpha' => $monthlyAttendances->where('status', 'alpha')->count(),
        ];

        // Petakan absensi bulanan dengan key format Y-m-d
        $monthlyAttendancesKeyed = $monthlyAttendances->keyBy(function ($att) {
            return Carbon::parse($att->date)->toDateString();
        });
        
        return view('dashboard.karyawan', compact(
            'employee', 
            'attendance', 
            'shift', 
            'latestKpi', 
            'kpiHistory', 
            'attendanceSummary', 
            'monthlyAttendancesKeyed'
        ));
    }

    private function direkturDashboard($user)
    {
        $totalAttendances = Attendance::count();
        $presentAttendances = Attendance::whereIn('status', ['hadir', 'telat'])->count();
        $attendanceRate = $totalAttendances > 0 ? round(($presentAttendances / $totalAttendances) * 100, 1) : 0;

        $topReviews = PerformanceReview::with(['employee.department', 'employee.position'])
            ->orderBy('kpi_score', 'desc')
            ->get();
        $topKaryawan = $topReviews->unique('employee_id')->take(5);

        $departmentsData = Department::all()->map(function ($dept) {
            $avg = PerformanceReview::whereHas('employee', function ($q) use ($dept) {
                $q->where('department_id', $dept->id);
            })->avg('kpi_score');
            
            return [
                'name' => $dept->name,
                'avg_score' => $avg ? round($avg, 1) : 0
            ];
        });

        $totalPayrollPaid = \App\Models\Payroll::where('status', 'paid')->sum('net_salary');

        $stats = [
            'total_karyawan' => Employee::count(),
            'karyawan_aktif' => Employee::where('status_aktif', true)->count(),
            'total_departemen' => Department::count(),
            'total_jabatan' => Position::count(),
            'avg_kpi' => PerformanceReview::avg('kpi_score') ? round(PerformanceReview::avg('kpi_score'), 1) : 0,
            'attendance_rate' => $attendanceRate,
            'total_payroll_paid' => $totalPayrollPaid,
        ];

        // Agregasi jam lembur disetujui per departemen
        $prefix = \DB::getTablePrefix();
        $overtimePerDepartment = \App\Models\OvertimeRequest::where('status', 'approved')
            ->join('employees', 'overtime_requests.employee_id', '=', 'employees.id')
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->selectRaw("{$prefix}departments.name as dept_name, SUM({$prefix}overtime_requests.duration_hours) as total_hours")
            ->groupBy('departments.name')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->dept_name,
                    'total_hours' => round($item->total_hours, 1)
                ];
            });

        // Agregasi pengeluaran payroll bulanan (6 bulan terakhir)
        $monthlyPayrollExpenses = \App\Models\Payroll::where('status', 'paid')
            ->selectRaw("period, SUM(net_salary) as total_expense")
            ->groupBy('period')
            ->orderBy('period', 'asc')
            ->get()
            ->take(-6)
            ->map(function ($item) {
                $label = Carbon::parse($item->period . '-01')->locale('id')->translatedFormat('M Y');
                return [
                    'label' => $label,
                    'expense' => (int)$item->total_expense
                ];
            })
            ->values();
        
        return view('dashboard.direktur', compact('stats', 'topKaryawan', 'departmentsData', 'overtimePerDepartment', 'monthlyPayrollExpenses'));
    }
}
