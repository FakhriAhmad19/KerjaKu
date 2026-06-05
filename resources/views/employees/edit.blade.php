<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Edit Karyawan') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral overflow-hidden">
                <div class="p-8">
                    <form method="POST" action="{{ route('employees.update', $employee) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="border-b border-kerjaku-neutral pb-4">
                            <h3 class="font-bold text-lg text-slate-800">Informasi Pribadi & Pekerjaan</h3>
                            <p class="text-xs text-slate-400">Ubah data pokok karyawan di bawah ini.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- NIK -->
                            <div>
                                <label for="employee_code" class="block text-sm font-semibold text-slate-700 mb-2">Nomor Induk Karyawan (NIK)</label>
                                <input type="text" name="employee_code" id="employee_code" value="{{ old('employee_code', $employee->employee_code) }}" class="w-full px-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150" required placeholder="cth: EMP-IT-002">
                                @error('employee_code')
                                    <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Nama Lengkap -->
                            <div>
                                <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $employee->name) }}" class="w-full px-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150" required placeholder="Masukkan nama lengkap">
                                @error('name')
                                    <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Departemen -->
                            <div>
                                <label for="department_id" class="block text-sm font-semibold text-slate-700 mb-2">Departemen</label>
                                <select name="department_id" id="department_id" class="w-full px-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150">
                                    <option value="">Pilih Departemen</option>
                                    @foreach ($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                    <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Jabatan -->
                            <div>
                                <label for="position_id" class="block text-sm font-semibold text-slate-700 mb-2">Jabatan</label>
                                <select name="position_id" id="position_id" class="w-full px-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150">
                                    <option value="">Pilih Jabatan</option>
                                    @foreach ($positions as $pos)
                                        <option value="{{ $pos->id }}" {{ old('position_id', $employee->position_id) == $pos->id ? 'selected' : '' }}>{{ $pos->name }} (Rp {{ number_format($pos->basic_salary, 0, ',', '.') }})</option>
                                    @endforeach
                                </select>
                                @error('position_id')
                                    <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Telepon -->
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-slate-700 mb-2">Nomor Telepon</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone', $employee->phone) }}" class="w-full px-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150" placeholder="cth: 0812xxxxxxxx">
                                @error('phone')
                                    <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Tanggal Bergabung -->
                            <div>
                                <label for="join_date" class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Bergabung</label>
                                <input type="date" name="join_date" id="join_date" value="{{ old('join_date', $employee->join_date ? $employee->join_date->format('Y-m-d') : '') }}" class="w-full px-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150" required>
                                @error('join_date')
                                    <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Shift Kerja -->
                            <div>
                                <label for="shift_id" class="block text-sm font-semibold text-slate-700 mb-2">Shift Kerja Default</label>
                                <select name="shift_id" id="shift_id" class="w-full px-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150">
                                    <option value="">Pilih Shift Kerja</option>
                                    @foreach ($shifts as $shift)
                                        <option value="{{ $shift->id }}" {{ old('shift_id', $employee->shift_id) == $shift->id ? 'selected' : '' }}>{{ $shift->name }} ({{ date('H:i', strtotime($shift->start_time)) }} - {{ date('H:i', strtotime($shift->end_time)) }})</option>
                                    @endforeach
                                </select>
                                @error('shift_id')
                                    <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div>
                            <label for="address" class="block text-sm font-semibold text-slate-700 mb-2">Alamat Tinggal</label>
                            <textarea name="address" id="address" rows="3" class="w-full px-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150" placeholder="Masukkan alamat lengkap">{{ old('address', $employee->address) }}</textarea>
                            @error('address')
                                <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="border-b border-kerjaku-neutral pb-4 pt-6">
                            <h3 class="font-bold text-lg text-slate-800">Akun Sistem & Akses</h3>
                            <p class="text-xs text-slate-400">Ubah kredensial email login dan password. Kosongkan password jika tidak ingin diubah.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email Login</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $employee->user->email) }}" class="w-full px-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150" required placeholder="cth: nama@perusahaan.com">
                                @error('email')
                                    <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password Baru (Opsional)</label>
                                <input type="password" name="password" id="password" class="w-full px-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150" placeholder="Kosongkan jika tidak ingin diubah">
                                @error('password')
                                    <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Role -->
                            <div>
                                <label for="role" class="block text-sm font-semibold text-slate-700 mb-2">Role Sistem</label>
                                <select name="role" id="role" class="w-full px-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150" required>
                                    <option value="karyawan" {{ old('role', $employee->user->role) == 'karyawan' ? 'selected' : '' }}>Karyawan (Staff)</option>
                                    <option value="manager" {{ old('role', $employee->user->role) == 'manager' ? 'selected' : '' }}>Manager (Kepala Divisi)</option>
                                    <option value="admin_hrd" {{ old('role', $employee->user->role) == 'admin_hrd' ? 'selected' : '' }}>Admin HRD (HR Operator)</option>
                                    <option value="direktur" {{ old('role', $employee->user->role) == 'direktur' ? 'selected' : '' }}>Direktur (Executive Board)</option>
                                </select>
                                @error('role')
                                    <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Status Aktif -->
                            <div>
                                <label for="status_aktif" class="block text-sm font-semibold text-slate-700 mb-2">Status Akun Karyawan</label>
                                <select name="status_aktif" id="status_aktif" class="w-full px-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150" required>
                                    <option value="1" {{ old('status_aktif', $employee->status_aktif ? '1' : '0') == '1' ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('status_aktif', $employee->status_aktif ? '1' : '0') == '0' ? 'selected' : '' }}>Non-Aktif</option>
                                </select>
                                @error('status_aktif')
                                    <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-end space-x-3 pt-6 border-t border-kerjaku-neutral">
                            <a href="{{ route('employees.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-sm transition duration-150">
                                Batal
                            </a>
                            <button type="submit" class="px-5 py-2.5 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold rounded-xl text-sm shadow-sm transition duration-150 transform hover:scale-105">
                                Perbarui Karyawan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
