<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\User;
use App\Models\ActivityLog;
use App\Notifications\SystemAlertNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    /**
     * Tampilkan form pembuatan pengumuman
     */
    public function create()
    {
        $user = Auth::user();
        if ($user->isKaryawan() || $user->isDirektur()) {
            abort(403, 'Anda tidak memiliki wewenang untuk membuat pengumuman.');
        }

        if ($user->isAdminHrd()) {
            // HRD can select any active employee or department
            $employees = Employee::where('status_aktif', true)->orderBy('name')->get();
            $departments = Department::orderBy('name')->get();
        } else {
            // Manager: only employees in their own department (excluding themselves)
            $managerEmployee = $user->employee;
            if ($managerEmployee && $managerEmployee->department_id) {
                $employees = Employee::where('status_aktif', true)
                    ->where('department_id', $managerEmployee->department_id)
                    ->where('id', '!=', $managerEmployee->id)
                    ->orderBy('name')
                    ->get();
                $departments = Department::where('id', $managerEmployee->department_id)->get();
            } else {
                $employees = collect();
                $departments = collect();
            }
        }

        return view('announcements.create', compact('employees', 'departments'));
    }

    /**
     * Simpan dan siarkan pengumuman
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->isKaryawan() || $user->isDirektur()) {
            abort(403);
        }

        // Validasi dasar
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'category' => 'required|in:info,penting,urgent',
            'target' => 'required|in:all,department,employee',
            'department_id' => 'nullable|exists:departments,id',
            'employee_id' => 'nullable|exists:employees,id',
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'message.required' => 'Isi pengumuman wajib diisi.',
            'category.required' => 'Kategori pengumuman wajib dipilih.',
            'target.required' => 'Target penerima wajib ditentukan.',
        ]);

        $target = $request->input('target');

        // Validasi Hak Akses Khusus Manager
        if ($user->isManager()) {
            $managerEmployee = $user->employee;
            if (!$managerEmployee) {
                abort(403, 'Profil karyawan Anda tidak ditemukan.');
            }

            if ($target === 'all') {
                return redirect()->back()->withInput()->with('error', 'Sebagai Manager, Anda hanya dapat mengirim pengumuman ke departemen Anda sendiri.');
            }

            if ($target === 'department') {
                if ($request->input('department_id') != $managerEmployee->department_id) {
                    return redirect()->back()->withInput()->with('error', 'Anda hanya dapat mengirim pengumuman ke departemen Anda sendiri.');
                }
            }

            if ($target === 'employee') {
                $targetEmployee = Employee::findOrFail($request->input('employee_id'));
                if ($targetEmployee->department_id !== $managerEmployee->department_id) {
                    return redirect()->back()->withInput()->with('error', 'Anda hanya dapat mengirim pengumuman ke karyawan di departemen Anda.');
                }
            }
        }

        // Tentukan daftar user penerima
        $targetUsers = collect();

        if ($target === 'all') {
            $targetUsers = User::whereHas('employee', function ($q) {
                $q->where('status_aktif', true);
            })->where('id', '!=', $user->id)->get();
        } elseif ($target === 'department') {
            $deptId = $request->input('department_id');
            $targetUsers = User::whereHas('employee', function ($q) use ($deptId) {
                $q->where('status_aktif', true)->where('department_id', $deptId);
            })->where('id', '!=', $user->id)->get();
        } elseif ($target === 'employee') {
            $empId = $request->input('employee_id');
            $targetEmployee = Employee::findOrFail($empId);
            if ($targetEmployee->user && $targetEmployee->user->id !== $user->id) {
                $targetUsers->push($targetEmployee->user);
            }
        }

        if ($targetUsers->isEmpty()) {
            return redirect()->back()->withInput()->with('error', 'Tidak ada karyawan aktif yang cocok dengan kriteria penerima saat ini.');
        }

        // Kirim notifikasi ke masing-masing user target
        $title = $request->input('title');
        $message = $request->input('message');
        $category = $request->input('category');
        $priority = ($category === 'urgent') ? 'high' : 'normal';

        foreach ($targetUsers as $targetUser) {
            $targetUser->notify(new SystemAlertNotification(
                $title,
                $message,
                route('notifications.index'),
                $category,
                $priority
            ));
        }

        // Log Aktivitas
        ActivityLog::log('Broadcast Pengumuman', "Kirim pengumuman: '{$title}' ke target {$target} (Total Penerima: " . $targetUsers->count() . ")");

        return redirect()->route('notifications.index')
            ->with('success', 'Pengumuman berhasil dikirim ke ' . $targetUsers->count() . ' karyawan.');
    }
}
