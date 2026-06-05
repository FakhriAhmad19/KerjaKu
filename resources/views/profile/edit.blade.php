<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Pengaturan Profil') }}
        </h2>
    </x-slot>

    @php
        $employee = Auth::user()->employee;
    @endphp

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Profile Hero Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral overflow-hidden">
                <!-- Top Banner with Gradient -->
                <div class="h-32 bg-gradient-to-r from-kerjaku-primary to-kerjaku-secondary/60"></div>
                <!-- Profile Avatar and Initials -->
                <div class="px-8 pb-8 relative flex flex-col md:flex-row md:items-end -mt-16 md:space-x-6">
                    <div class="w-32 h-32 rounded-2xl bg-white border-4 border-white shadow-md overflow-hidden shrink-0 flex items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 select-none uppercase">
                        @if(Auth::user()->avatar)
                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-4xl font-black text-slate-700">
                                {{ substr(Auth::user()->name, 0, 2) }}
                            </span>
                        @endif
                    </div>
                    <div class="mt-4 md:mt-0 flex-1">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                            <div>
                                <h3 class="text-2xl font-black text-slate-800">{{ Auth::user()->name }}</h3>
                                <p class="text-sm font-semibold text-slate-500 mt-0.5">
                                    @if($employee)
                                        {{ $employee->position ? $employee->position->name : str_replace('_', ' ', strtoupper(Auth::user()->role)) }} 
                                        <span class="mx-1.5 text-slate-300">•</span> 
                                        Departemen {{ $employee->department ? $employee->department->name : '-' }}
                                    @else
                                        {{ str_replace('_', ' ', strtoupper(Auth::user()->role)) }}
                                    @endif
                                </p>
                            </div>
                            <div class="mt-4 md:mt-0">
                                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold {{ $employee && $employee->status_aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $employee && $employee->status_aktif ? 'bg-emerald-500' : 'bg-blue-500' }} mr-2 animate-pulse"></span>
                                    {{ $employee ? 'Karyawan Aktif' : 'System Access' }}
                                </span>
                            </div>
                        </div>
                        
                        @if($employee)
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-100 text-xs font-semibold text-slate-500">
                                <div>
                                    <div class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Nomor Induk Karyawan</div>
                                    <div class="text-slate-800 font-mono font-bold mt-1 text-sm">{{ $employee->employee_code }}</div>
                                </div>
                                <div>
                                    <div class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Email Perusahaan</div>
                                    <div class="text-slate-800 mt-1 truncate">{{ Auth::user()->email }}</div>
                                </div>
                                <div>
                                    <div class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Default Shift</div>
                                    <div class="text-slate-800 mt-1">{{ $employee->shift ? $employee->shift->name : '-' }}</div>
                                </div>
                                <div>
                                    <div class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Tanggal Bergabung</div>
                                    <div class="text-slate-800 mt-1">{{ $employee->join_date ? $employee->join_date->translatedFormat('d F Y') : '-' }}</div>
                                </div>
                            </div>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6 pt-6 border-t border-slate-100 text-xs font-semibold text-slate-500">
                                <div>
                                    <div class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Email Sistem</div>
                                    <div class="text-slate-800 mt-1 text-sm">{{ Auth::user()->email }}</div>
                                </div>
                                <div>
                                    <div class="text-slate-400 font-bold uppercase tracking-wider text-[10px]">Akses Level</div>
                                    <div class="text-slate-800 mt-1 capitalize font-bold text-slate-700">{{ str_replace('_', ' ', Auth::user()->role) }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Forms Column (takes 2/3 space) -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Profile Information Form Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral p-6 sm:p-8">
                        <div class="w-full">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <!-- Update Password Form Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral p-6 sm:p-8">
                        <div class="w-full">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>
                </div>

                <!-- Right Details Column (takes 1/3 space) -->
                <div class="space-y-6">
                    @if($employee)
                        <!-- Job Detail Cards -->
                        <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral p-6">
                            <h3 class="font-bold text-slate-800 text-base mb-4 pb-2.5 border-b border-slate-100 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-kerjaku-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                Detail Kepegawaian
                            </h3>
                            <div class="space-y-4 text-sm">
                                <div>
                                    <span class="block text-slate-400 font-bold uppercase tracking-wider text-[10px]">Jabatan & Gaji Pokok</span>
                                    <span class="block font-bold text-slate-700 mt-0.5">{{ $employee->position ? $employee->position->name : '-' }}</span>
                                    <span class="text-xs text-slate-500 font-semibold">Rp {{ number_format($employee->position ? $employee->position->basic_salary : 0, 0, ',', '.') }} + Tunjangan Rp {{ number_format($employee->position ? $employee->position->allowance : 0, 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-slate-400 font-bold uppercase tracking-wider text-[10px]">Nomor Telepon</span>
                                    <span class="block font-semibold text-slate-700 mt-0.5">{{ $employee->phone ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="block text-slate-400 font-bold uppercase tracking-wider text-[10px]">Alamat Tinggal</span>
                                    <span class="block text-xs font-semibold text-slate-600 mt-1 bg-slate-50 border border-slate-100 rounded-xl p-3 leading-relaxed whitespace-pre-line">{{ $employee->address ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Delete Account Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral p-6">
                        <h3 class="font-bold text-rose-800 text-base mb-4 pb-2.5 border-b border-rose-100 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            Zona Berbahaya
                        </h3>
                        <p class="text-xs font-medium text-slate-500 mb-4 leading-relaxed">Setelah akun Anda dihapus, semua data dan log aktivitas Anda akan dihapus secara permanen dari database sistem.</p>
                        <div class="w-full">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
