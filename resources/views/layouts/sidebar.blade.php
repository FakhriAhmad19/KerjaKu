<div :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}" 
     class="fixed inset-y-0 left-0 z-30 w-64 lg:w-72 bg-kerjaku-dark text-white border-r border-kerjaku-neutral/30 transition duration-300 transform lg:translate-x-0 lg:static lg:inset-0 flex flex-col justify-between shrink-0 shadow-lg">
    
    <div class="flex flex-col flex-1 min-h-0">
        <!-- Sidebar Brand / Logo -->
        <div class="h-16 flex items-center justify-between px-6 border-b border-kerjaku-neutral/30 bg-black/10 shrink-0">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                <div class="bg-white p-2 rounded-xl text-kerjaku-dark shadow-md transform group-hover:rotate-6 transition duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 009 11V7a2 2 0 00-2-2H6a2 2 0 00-2 2v1.5a2.5 2.5 0 002.5 2.5h.079m12.13-3.241a13.963 13.963 0 00-2.28-4.67C13.752 2.23 11.97 1 10 1s-3.752 1.23-5.23 2.59A13.963 13.963 0 002.49 8.26M18 16a6 6 0 01-2 2h-2c-.512 0-1.024-.195-1.414-.586l-3-3M21 21l-6-6m6 0a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <span class="font-extrabold text-xl text-white tracking-wider group-hover:text-kerjaku-secondary transition">KerjaKu</span>
            </a>
            <button @click="sidebarOpen = false" class="text-white hover:text-kerjaku-secondary lg:hidden">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 mt-6 px-4 space-y-7 overflow-y-auto min-h-0">
            
            <!-- Category: Menu Utama -->
            <div>
                <span class="px-3 text-xs font-bold text-white/50 uppercase tracking-widest block mb-3">Menu Utama</span>
                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl font-semibold text-sm transition duration-150 {{ request()->routeIs('dashboard') ? 'bg-white/20 text-white font-bold shadow-sm' : 'hover:bg-white/10 hover:text-white text-white/80' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        Dashboard
                    </a>
                </div>
            </div>

            <!-- Category: Master Data (HRD only) -->
            @if (Auth::user()->isAdminHrd())
                <div>
                    <span class="px-3 text-xs font-bold text-white/50 uppercase tracking-widest block mb-3">Master Data</span>
                    <div class="space-y-1">
                        <a href="{{ route('departments.index') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl font-semibold text-sm transition duration-150 {{ request()->routeIs('departments.*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'hover:bg-white/10 hover:text-white text-white/80' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            Departemen
                        </a>
                        
                        <a href="{{ route('positions.index') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl font-semibold text-sm transition duration-150 {{ request()->routeIs('positions.*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'hover:bg-white/10 hover:text-white text-white/80' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            Jabatan
                        </a>
                        
                        <a href="{{ route('employees.index') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl font-semibold text-sm transition duration-150 {{ request()->routeIs('employees.*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'hover:bg-white/10 hover:text-white text-white/80' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            Karyawan
                        </a>

                        <a href="{{ route('shifts.index') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl font-semibold text-sm transition duration-150 {{ request()->routeIs('shifts.*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'hover:bg-white/10 hover:text-white text-white/80' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Shift Kerja
                        </a>
                    </div>
                </div>
            @endif

            <!-- Category: Modul Transaksi -->
            <div>
                <span class="px-3 text-xs font-bold text-white/50 uppercase tracking-widest block mb-3">Modul Transaksi</span>
                <div class="space-y-1 text-white/60">
                    <a href="{{ route('attendances.index') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl font-semibold text-sm transition duration-150 {{ request()->routeIs('attendances.index') ? 'bg-white/20 text-white font-bold shadow-sm' : 'hover:bg-white/10 hover:text-white text-white/80' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Kehadiran
                    </a>

                    @if (Auth::user()->isAdminHrd())
                        <a href="{{ route('attendance.qr-code-generator') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl font-semibold text-sm transition duration-150 {{ request()->routeIs('attendance.qr-code-generator') ? 'bg-white/20 text-white font-bold shadow-sm' : 'hover:bg-white/10 hover:text-white text-white/80' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                            Generator QR Absensi
                        </a>
                    @endif
                    
                    <a href="{{ route('leave-requests.index') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl font-semibold text-sm transition duration-150 {{ request()->routeIs('leave-requests.*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'hover:bg-white/10 hover:text-white text-white/80' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Cuti & Izin
                    </a>

                    <a href="{{ route('overtime-requests.index') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl font-semibold text-sm transition duration-150 {{ request()->routeIs('overtime-requests.*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'hover:bg-white/10 hover:text-white text-white/80' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Lembur
                    </a>

                    <a href="{{ route('payrolls.index') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl font-semibold text-sm transition duration-150 {{ request()->routeIs('payrolls.*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'hover:bg-white/10 hover:text-white text-white/80' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 8h6m-6 4h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Payroll
                    </a>

                    <a href="{{ route('performance-reviews.index') }}" 
                       class="flex items-center px-3 py-2.5 rounded-xl font-semibold text-sm transition duration-150 {{ request()->routeIs('performance-reviews.*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'hover:bg-white/10 hover:text-white text-white/80' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.36 1.252.588 1.81l-3.97 2.883a1 1 0 00-.364 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.971-2.883a1 1 0 00-1.18 0l-3.97 2.883c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.364-1.118L2.98 10.1c-.773-.558-.375-1.81.587-1.81h4.907a1 1 0 00.95-.69l1.519-4.674z"></path></svg>
                        Penilaian KPI
                    </a>

                    @if (Auth::user()->isAdminHrd() || Auth::user()->isManager())
                        <a href="{{ route('announcements.create') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl font-semibold text-sm transition duration-150 {{ request()->routeIs('announcements.create') ? 'bg-white/20 text-white font-bold shadow-sm' : 'hover:bg-white/10 hover:text-white text-white/80' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                            Kirim Pengumuman
                        </a>
                    @endif
                </div>
            </div>

            @if (Auth::user()->isAdminHrd() || Auth::user()->isDirektur())
                <!-- Category: Sistem & Audit -->
                <div>
                    <span class="px-3 text-xs font-bold text-white/50 uppercase tracking-widest block mb-3">Sistem & Audit</span>
                    <div class="space-y-1">
                        <a href="{{ route('activity-logs.index') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl font-semibold text-sm transition duration-150 {{ request()->routeIs('activity-logs.*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'hover:bg-white/10 hover:text-white text-white/80' }}">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            Log Aktivitas
                        </a>

                        @if (Auth::user()->isAdminHrd())
                            <a href="{{ route('settings.index') }}" 
                               class="flex items-center px-3 py-2.5 rounded-xl font-semibold text-sm transition duration-150 {{ request()->routeIs('settings.*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'hover:bg-white/10 hover:text-white text-white/80' }}">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Pengaturan Sistem
                            </a>
                        @endif
                    </div>
                </div>
            @endif

        </nav>
    </div>

    <!-- User Profile Summary at bottom -->
    <div class="p-4 border-t border-kerjaku-neutral/30 bg-black/20 shrink-0">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-white text-kerjaku-dark flex items-center justify-center font-bold shadow-md overflow-hidden bg-gradient-to-br from-slate-100 to-slate-200 uppercase shrink-0">
                @if(Auth::user()->avatar)
                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
                @else
                    {{ substr(Auth::user()->name, 0, 1) }}
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded bg-kerjaku-secondary text-slate-800 tracking-wider">
                    {{ str_replace('_', ' ', Auth::user()->role) }}
                </span>
            </div>
        </div>
    </div>

</div>
