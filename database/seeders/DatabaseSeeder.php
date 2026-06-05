<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use App\Models\Shift;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Shifts
        $shiftRegular = Shift::create([
            'name' => 'Regular (Pagi)',
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
        ]);

        $shiftPagi = Shift::create([
            'name' => 'Shift Pagi (Frontline)',
            'start_time' => '06:00:00',
            'end_time' => '14:00:00',
        ]);

        $shiftSore = Shift::create([
            'name' => 'Shift Sore (Support)',
            'start_time' => '14:00:00',
            'end_time' => '22:00:00',
        ]);

        // 2. Seed Departments
        $deptHRD = Department::create([
            'name' => 'Human Resources (HRD)',
            'description' => 'Mengelola sumber daya manusia dan rekrutmen perusahaan.',
        ]);

        $deptIT = Department::create([
            'name' => 'Information Technology (IT)',
            'description' => 'Mengelola infrastruktur IT, sistem, dan pengembangan software.',
        ]);

        $deptMarketing = Department::create([
            'name' => 'Marketing & Sales',
            'description' => 'Menangani pemasaran produk dan penjualan perusahaan.',
        ]);

        $deptDireksi = Department::create([
            'name' => 'Direksi Utama',
            'description' => 'Eksekutif kepemimpinan perusahaan.',
        ]);

        // 3. Seed Positions
        $posDirector = Position::create([
            'name' => 'Director',
            'basic_salary' => 25000000.00,
            'allowance' => 5000000.00,
        ]);

        $posHRManager = Position::create([
            'name' => 'HR Manager',
            'basic_salary' => 12000000.00,
            'allowance' => 2000000.00,
        ]);

        $posITLead = Position::create([
            'name' => 'IT Lead',
            'basic_salary' => 15000000.00,
            'allowance' => 2500000.00,
        ]);

        $posITStaff = Position::create([
            'name' => 'IT Software Engineer',
            'basic_salary' => 8000000.00,
            'allowance' => 1000000.00,
        ]);

        $posHRStaff = Position::create([
            'name' => 'HR Operations Staff',
            'basic_salary' => 6000000.00,
            'allowance' => 800000.00,
        ]);

        // 4. Seed Users and Employees

        // 4a. Admin HRD Account
        $adminUser = User::create([
            'name' => 'Ahmad HRD (Admin)',
            'email' => 'admin@kerjaku.com',
            'password' => Hash::make('password'),
            'role' => 'admin_hrd',
        ]);
        Employee::create([
            'user_id' => $adminUser->id,
            'department_id' => $deptHRD->id,
            'position_id' => $posHRStaff->id,
            'shift_id' => $shiftRegular->id,
            'employee_code' => 'EMP-HRD-001',
            'name' => $adminUser->name,
            'phone' => '081234567890',
            'address' => 'Jl. HRD Kebayoran Baru, Jakarta Selatan',
            'status_aktif' => true,
            'join_date' => Carbon::parse('2024-01-15'),
        ]);

        // 4b. Manager IT Account
        $managerUser = User::create([
            'name' => 'Budi Manager IT',
            'email' => 'manager@kerjaku.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);
        Employee::create([
            'user_id' => $managerUser->id,
            'department_id' => $deptIT->id,
            'position_id' => $posITLead->id,
            'shift_id' => $shiftRegular->id,
            'employee_code' => 'EMP-IT-001',
            'name' => $managerUser->name,
            'phone' => '081234567891',
            'address' => 'Jl. Manager IT BSD City, Tangerang',
            'status_aktif' => true,
            'join_date' => Carbon::parse('2024-02-10'),
        ]);

        // 4c. Karyawan IT Account
        $karyawanUser = User::create([
            'name' => 'Candra Developer (Karyawan)',
            'email' => 'karyawan@kerjaku.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
        ]);
        Employee::create([
            'user_id' => $karyawanUser->id,
            'department_id' => $deptIT->id,
            'position_id' => $posITStaff->id,
            'shift_id' => $shiftRegular->id,
            'employee_code' => 'EMP-IT-002',
            'name' => $karyawanUser->name,
            'phone' => '081234567892',
            'address' => 'Jl. Karyawan Depok Jaya, Depok',
            'status_aktif' => true,
            'join_date' => Carbon::parse('2024-03-01'),
        ]);

        // 4d. Direktur Account
        $direkturUser = User::create([
            'name' => 'Dharmawan Direktur Utama',
            'email' => 'direktur@kerjaku.com',
            'password' => Hash::make('password'),
            'role' => 'direktur',
        ]);
        Employee::create([
            'user_id' => $direkturUser->id,
            'department_id' => $deptDireksi->id,
            'position_id' => $posDirector->id,
            'shift_id' => $shiftRegular->id,
            'employee_code' => 'EMP-DIR-001',
            'name' => $direkturUser->name,
            'phone' => '081234567893',
            'address' => 'Menteng Raya, Jakarta Pusat',
            'status_aktif' => true,
            'join_date' => Carbon::parse('2023-01-01'),
        ]);
    }
}
