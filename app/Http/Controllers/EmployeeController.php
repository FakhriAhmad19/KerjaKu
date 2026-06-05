<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['user', 'department', 'position', 'shift'])->latest()->paginate(10);
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $departments = Department::all();
        $positions = Position::all();
        $shifts = Shift::all();
        return view('employees.create', compact('departments', 'positions', 'shifts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_code' => 'required|string|max:50|unique:employees,employee_code',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin_hrd,manager,karyawan,direktur',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'shift_id' => 'nullable|exists:shifts,id',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'join_date' => 'required|date',
            'status_aktif' => 'required|boolean',
        ]);

        DB::transaction(function () use ($request) {
            // Create user first
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);

            // Create employee record
            Employee::create([
                'user_id' => $user->id,
                'department_id' => $request->department_id,
                'position_id' => $request->position_id,
                'shift_id' => $request->shift_id,
                'employee_code' => $request->employee_code,
                'name' => $request->name,
                'phone' => $request->phone,
                'address' => $request->address,
                'status_aktif' => $request->status_aktif,
                'join_date' => $request->join_date,
            ]);
        });

        return redirect()->route('employees.index')
            ->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(Employee $employee)
    {
        $departments = Department::all();
        $positions = Position::all();
        $shifts = Shift::all();
        return view('employees.edit', compact('employee', 'departments', 'positions', 'shifts'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'employee_code' => 'required|string|max:50|unique:employees,employee_code,' . $employee->id,
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $employee->user_id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:admin_hrd,manager,karyawan,direktur',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'shift_id' => 'nullable|exists:shifts,id',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'join_date' => 'required|date',
            'status_aktif' => 'required|boolean',
        ]);

        DB::transaction(function () use ($request, $employee) {
            $user = $employee->user;
            
            // Update User
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $user->update($userData);

            // Update Employee
            $employee->update([
                'department_id' => $request->department_id,
                'position_id' => $request->position_id,
                'shift_id' => $request->shift_id,
                'employee_code' => $request->employee_code,
                'name' => $request->name,
                'phone' => $request->phone,
                'address' => $request->address,
                'status_aktif' => $request->status_aktif,
                'join_date' => $request->join_date,
            ]);
        });

        return redirect()->route('employees.index')
            ->with('success', 'Karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        // Deleting user will cascade-delete the employee record
        $user = $employee->user;
        
        if ($user->id === auth()->id()) {
            return redirect()->route('employees.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Karyawan berhasil dihapus.');
    }
}
