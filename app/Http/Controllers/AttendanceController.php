<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Setting;
use App\Notifications\SystemAlertNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * Tampilkan rekapitulasi kehadiran (Admin HRD & Manager)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Attendance::with(['employee.user', 'employee.department', 'employee.position', 'shift']);

        // Filter berdasarkan role
        if ($user->isManager()) {
            // Manager hanya melihat anggota departemennya
            $employee = $user->employee;
            if ($employee && $employee->department_id) {
                $query->whereHas('employee', function ($q) use ($employee) {
                    $q->where('department_id', $employee->department_id);
                });
            } else {
                // Jika manager tidak ditautkan departemen, batasi agar tidak melihat apa-apa
                $query->whereRaw('1 = 0');
            }
        } elseif ($user->isKaryawan()) {
            // Karyawan hanya bisa melihat histori pribadi
            $employee = $user->employee;
            if ($employee) {
                $query->where('employee_id', $employee->id);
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

        if ($request->filled('date_start')) {
            $query->whereDate('date', '>=', $request->input('date_start'));
        }

        if ($request->filled('date_end')) {
            $query->whereDate('date', '<=', $request->input('date_end'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $attendances = $query->orderBy('date', 'desc')
                            ->orderBy('check_in', 'desc')
                            ->paginate(15)
                            ->withQueryString();

        return view('attendances.index', compact('attendances'));
    }

    /**
     * Ekspor rekapitulasi kehadiran (Admin HRD & Manager) ke CSV
     */
    public function export(Request $request)
    {
        $user = Auth::user();
        if ($user->isKaryawan()) {
            abort(403, 'Akses ditolak.');
        }

        $query = Attendance::with(['employee.user', 'employee.department', 'employee.position', 'shift']);

        // Filter berdasarkan role
        if ($user->isManager()) {
            // Manager hanya mengekspor anggota departemennya
            $employee = $user->employee;
            if ($employee && $employee->department_id) {
                $query->whereHas('employee', function ($q) use ($employee) {
                    $q->where('department_id', $employee->department_id);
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

        if ($request->filled('date_start')) {
            $query->whereDate('date', '>=', $request->input('date_start'));
        }

        if ($request->filled('date_end')) {
            $query->whereDate('date', '<=', $request->input('date_end'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $attendances = $query->orderBy('date', 'desc')
                            ->orderBy('check_in', 'desc')
                            ->get();

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=laporan_kehadiran_' . date('Ymd_His') . '.csv',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($attendances) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // CSV Headers
            fputcsv($file, [
                'No', 
                'Tanggal', 
                'NIK', 
                'Nama Karyawan', 
                'Departemen', 
                'Jabatan', 
                'Shift Kerja', 
                'Jam Masuk Shift', 
                'Jam Pulang Shift', 
                'Jam Check In', 
                'Jam Check Out', 
                'Status', 
                'Latitude', 
                'Longitude'
            ]);

            foreach ($attendances as $index => $att) {
                fputcsv($file, [
                    $index + 1,
                    $att->date ? $att->date->format('Y-m-d') : '-',
                    $att->employee ? $att->employee->employee_code : '-',
                    $att->employee ? $att->employee->name : '-',
                    $att->employee && $att->employee->department ? $att->employee->department->name : '-',
                    $att->employee && $att->employee->position ? $att->employee->position->name : '-',
                    $att->shift ? $att->shift->name : '-',
                    $att->shift ? $att->shift->start_time : '-',
                    $att->shift ? $att->shift->end_time : '-',
                    $att->check_in ?? '-',
                    $att->check_out ?? '-',
                    strtoupper($att->status),
                    $att->gps_latitude ?? '-',
                    $att->gps_longitude ?? '-'
                ]);
            }

            fclose($file);
        };

        // Log Aktivitas Ekspor
        \App\Models\ActivityLog::log('Ekspor Absensi', 'Mengekspor laporan kehadiran karyawan ke CSV. Jumlah data: ' . $attendances->count());

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Ekspor rekapitulasi kehadiran ke PDF (Admin HRD & Direktur)
     */
    public function reportPdf(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdminHrd() && !$user->isDirektur()) {
            abort(403, 'Akses ditolak.');
        }

        $query = Attendance::with(['employee.user', 'employee.department', 'employee.position', 'shift']);

        // Terapkan Filter Pencarian & Kriteria
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('employee_code', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('date_start')) {
            $query->whereDate('date', '>=', $request->input('date_start'));
        }

        if ($request->filled('date_end')) {
            $query->whereDate('date', '<=', $request->input('date_end'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $attendances = $query->orderBy('date', 'desc')
                            ->orderBy('check_in', 'desc')
                            ->get();

        // Calculate summary
        $summary = [
            'hadir' => $attendances->where('status', 'hadir')->count(),
            'telat' => $attendances->where('status', 'telat')->count(),
            'izin' => $attendances->where('status', 'izin')->count(),
            'alpha' => $attendances->where('status', 'alpha')->count(),
            'total' => $attendances->count(),
        ];

        // Format dates for display on header
        $dateStartFormatted = $request->filled('date_start') ? Carbon::parse($request->input('date_start'))->locale('id')->translatedFormat('d F Y') : null;
        $dateEndFormatted = $request->filled('date_end') ? Carbon::parse($request->input('date_end'))->locale('id')->translatedFormat('d F Y') : null;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('attendances.report_pdf', compact('attendances', 'summary', 'dateStartFormatted', 'dateEndFormatted'));
        
        // Log Aktivitas
        \App\Models\ActivityLog::log('Ekspor PDF Absensi', 'Mengekspor laporan kehadiran karyawan ke PDF. Jumlah data: ' . $attendances->count());

        return $pdf->download('laporan_kehadiran_' . date('Ymd_His') . '.pdf');
    }

    /**
     * Transaksi Check In Kehadiran Karyawan
     */
    public function checkIn(Request $request)
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Profil karyawan tidak ditemukan untuk akun Anda.'
            ], 403);
        }

        if (!$employee->shift_id) {
            return response()->json([
                'success' => false,
                'message' => 'Shift kerja default Anda belum diatur oleh HRD. Harap hubungi admin.'
            ], 400);
        }

        $methodLabel = 'GPS Geofencing';

        if ($request->filled('qr_token')) {
            $qrToken = $request->input('qr_token');
            $currentToken = cache('attendance_qr_token_current');
            $previousToken = cache('attendance_qr_token_previous');

            if ($qrToken !== $currentToken && $qrToken !== $previousToken) {
                return response()->json([
                    'success' => false,
                    'message' => 'QR Code tidak valid atau sudah kedaluwarsa. Harap pindai QR Code terbaru yang ditampilkan di kantor.'
                ], 400);
            }
            $methodLabel = 'QR Code';
        } else {
            // Validasi input GPS
            $request->validate([
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric'
            ]);

            // Validasi Geofencing Jarak Kantor
            $officeLat = (float) Setting::get('office_latitude', config('attendance.office_latitude', -6.200000));
            $officeLng = (float) Setting::get('office_longitude', config('attendance.office_longitude', 106.816666));
            $officeRadius = (float) Setting::get('office_radius', config('attendance.office_radius', 100));

            $distance = $this->calculateDistance($request->latitude, $request->longitude, $officeLat, $officeLng);

            if ($distance > $officeRadius) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda berada di luar radius kantor (' . round($distance) . ' meter dari kantor). Jarak maksimal yang diperbolehkan adalah ' . $officeRadius . ' meter.'
                ], 400);
            }
        }

        $today = Carbon::today()->toDateString();

        // Cek apakah sudah check-in hari ini
        $existing = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan Check In hari ini.'
            ], 400);
        }

        $shift = $employee->shift;
        $now = Carbon::now();
        
        // Membandingkan jam saat ini dengan start_time dari shift
        $shiftStart = Carbon::parse($today . ' ' . $shift->start_time);
        
        // Default status adalah hadir. Jika lewat jam masuk, set ke telat
        $status = $now->greaterThan($shiftStart) ? 'telat' : 'hadir';

        // Decode and save selfie photo
        $selfiePath = null;
        if ($request->filled('selfie')) {
            $selfieData = $request->input('selfie');
            if (preg_match('/^data:image\/(\w+);base64,/', $selfieData, $type)) {
                $selfieData = substr($selfieData, strpos($selfieData, ',') + 1);
                $selfieData = base64_decode($selfieData);
                if ($selfieData !== false) {
                    $filename = 'selfie_in_' . $employee->id . '_' . $today . '.jpg';
                    \Illuminate\Support\Facades\Storage::disk('public')->put('selfies/' . $filename, $selfieData);
                    $selfiePath = 'selfies/' . $filename;
                }
            }
        }

        $attendance = Attendance::create([
            'employee_id' => $employee->id,
            'shift_id' => $shift->id,
            'date' => $today,
            'check_in' => $now->toTimeString(),
            'gps_latitude' => $request->latitude ?? null,
            'gps_longitude' => $request->longitude ?? null,
            'selfie_in' => $selfiePath,
            'status' => $status
        ]);

        ActivityLog::log('Check In', "Melakukan check in kehadiran via {$methodLabel} dengan selfie. Status: " . ucfirst($status));

        // Kirim notifikasi jika terlambat
        if ($status === 'telat') {
            $notification = new SystemAlertNotification(
                'Keterlambatan Absensi',
                "Karyawan {$employee->name} terlambat melakukan check-in pada shift {$shift->name} (masuk pukul {$now->format('H:i')}).",
                route('attendances.index', ['search' => $employee->name]),
                'attendance',
                'high'
            );

            // Kirim ke Admin HRD
            $hrds = User::where('role', 'admin_hrd')->get();
            foreach ($hrds as $hrd) {
                $hrd->notify($notification);
            }

            // Kirim ke Manager departemen terkait
            if ($employee->department_id) {
                $managers = User::where('role', 'manager')
                    ->whereHas('employee', function ($q) use ($employee) {
                        $q->where('department_id', $employee->department_id);
                    })->get();
                foreach ($managers as $manager) {
                    $manager->notify($notification);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Check In berhasil! Status: ' . ucfirst($status),
            'data' => [
                'check_in' => date('H:i', strtotime($attendance->check_in)),
                'status' => $attendance->status
            ]
        ]);
    }

    /**
     * Transaksi Check Out Kehadiran Karyawan
     */
    public function checkOut(Request $request)
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            return response()->json([
                'success' => false,
                'message' => 'Profil karyawan tidak ditemukan.'
            ], 403);
        }

        $today = Carbon::today()->toDateString();

        // Cari data absensi hari ini yang belum check-out
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->whereNull('check_out')
            ->first();

        if (!$attendance) {
            // Cek apakah sudah pernah check-out hari ini
            $alreadyCheckedOut = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', $today)
                ->whereNotNull('check_out')
                ->first();

            if ($alreadyCheckedOut) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah menyelesaikan Check Out hari ini.'
                ], 400);
            }

            return response()->json([
                'success' => false,
                'message' => 'Anda belum melakukan Check In hari ini.'
            ], 400);
        }

        // Decode and save selfie photo
        $selfiePath = null;
        if ($request->filled('selfie')) {
            $selfieData = $request->input('selfie');
            if (preg_match('/^data:image\/(\w+);base64,/', $selfieData, $type)) {
                $selfieData = substr($selfieData, strpos($selfieData, ',') + 1);
                $selfieData = base64_decode($selfieData);
                if ($selfieData !== false) {
                    $filename = 'selfie_out_' . $employee->id . '_' . $today . '.jpg';
                    \Illuminate\Support\Facades\Storage::disk('public')->put('selfies/' . $filename, $selfieData);
                    $selfiePath = 'selfies/' . $filename;
                }
            }
        }

        $now = Carbon::now();
        $attendance->update([
            'check_out' => $now->toTimeString(),
            'selfie_out' => $selfiePath
        ]);

        ActivityLog::log('Check Out', 'Melakukan check out kehadiran dengan selfie.');

        return response()->json([
            'success' => true,
            'message' => 'Check Out berhasil!',
            'data' => [
                'check_out' => date('H:i', strtotime($attendance->check_out))
            ]
        ]);
    }

    /**
     * Calculate distance between two GPS coordinates using Haversine formula
     * Returns distance in meters
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371000; // in meters

        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($lonDelta / 2) * sin($lonDelta / 2);
             
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Tampilkan Generator QR Code (Admin HRD & Direktur)
     */
    public function showQrCodeGenerator()
    {
        return view('attendances.qr-code-generator');
    }

    /**
     * Hasilkan dan rotasi token QR Code absensi
     */
    public function generateQrToken()
    {
        $token = 'KERJAKU-QR-' . \Illuminate\Support\Str::random(32);
        
        $oldToken = cache('attendance_qr_token_current');
        if ($oldToken) {
            cache(['attendance_qr_token_previous' => $oldToken], now()->addSeconds(60));
        }
        cache(['attendance_qr_token_current' => $token], now()->addSeconds(40));

        return response()->json([
            'token' => $token,
            'expires_in' => 30
        ]);
    }
}
