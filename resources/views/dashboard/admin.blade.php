<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Dashboard Admin HRD') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Greeting & Stats Overview -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-8 border border-kerjaku-neutral transition-all duration-300 hover:shadow-md">
                <h3 class="text-xl font-bold text-slate-800 mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h3>
                <p class="text-slate-500">Berikut adalah ikhtisar operasional sumber daya manusia pada sistem <strong class="text-kerjaku-primary">KerjaKu</strong> hari ini.</p>
            </div>

            <!-- Panduan Penggunaan Sistem (Interactive Guide) -->
            <div x-data="{ open: false }" class="bg-gradient-to-r from-kerjaku-bg to-kerjaku-neutral/30 border border-kerjaku-neutral rounded-2xl p-6 transition-all duration-300 hover:shadow-sm">
                <div class="flex items-center justify-between cursor-pointer select-none" @click="open = !open">
                    <div class="flex items-center space-x-3 text-slate-800">
                        <div class="bg-kerjaku-primary text-white p-2 rounded-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm md:text-base text-[#3E4E54]">Panduan Fitur KerjaKu Admin HRD</h4>
                            <p class="text-xs text-slate-500">Klik untuk melihat panduan Kiosk QR Code, Geofencing GPS, dan interpretasi grafik.</p>
                        </div>
                    </div>
                    <button class="text-slate-500 hover:text-slate-700 focus:outline-none">
                        <svg class="w-5 h-5 transform transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                </div>
                
                <div x-show="open" x-transition class="mt-6 pt-6 border-t border-slate-200 grid grid-cols-1 md:grid-cols-3 gap-6 text-sm text-slate-600">
                    <div class="space-y-2">
                        <div class="font-bold text-slate-800 flex items-center space-x-2">
                            <span class="bg-[#89A8B2]/20 text-[#3E4E54] px-2 py-0.5 rounded text-xs font-mono">1</span>
                            <span>Kiosk QR Absensi</span>
                        </div>
                        <p class="text-xs leading-relaxed text-slate-500">
                            Buka menu <strong class="text-slate-700">Generator QR Absensi</strong> di sidebar kiri untuk menayangkan QR Code dinamis di kantor (merotasi token acak setiap 30 detik untuk memblokir kecurangan lokasi).
                        </p>
                    </div>
                    <div class="space-y-2">
                        <div class="font-bold text-slate-800 flex items-center space-x-2">
                            <span class="bg-[#89A8B2]/20 text-[#3E4E54] px-2 py-0.5 rounded text-xs font-mono">2</span>
                            <span>Geofencing GPS</span>
                        </div>
                        <p class="text-xs leading-relaxed text-slate-500">
                            Setiap departemen dan shift dapat diatur batas radius lokasinya. Koordinat kantor diverifikasi otomatis saat karyawan melakukan check-in melalui browser mereka.
                        </p>
                    </div>
                    <div class="space-y-2">
                        <div class="font-bold text-slate-800 flex items-center space-x-2">
                            <span class="bg-[#89A8B2]/20 text-[#3E4E54] px-2 py-0.5 rounded text-xs font-mono">3</span>
                            <span>Grafik Tren Kehadiran</span>
                        </div>
                        <p class="text-xs leading-relaxed text-slate-500">
                            Grafik <strong class="text-slate-700">Tren Mingguan</strong> melacak rasio (Tepat Waktu, Telat, Izin, Mangkir) 7 hari terakhir. Gunakan ini untuk menganalisis kedisiplinan kumulatif seluruh tim.
                        </p>
                    </div>
                </div>
            </div>


            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
                <!-- Total Karyawan -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 transform transition duration-300 hover:scale-105">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-semibold tracking-wider uppercase text-slate-500">Total Karyawan</span>
                        <div class="bg-kerjaku-primary/10 text-kerjaku-primary p-2 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ $stats['total_karyawan'] }}</div>
                    <div class="text-xs mt-2 text-slate-400">Karyawan terdaftar</div>
                </div>

                <!-- Karyawan Aktif -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 transform transition duration-300 hover:scale-105">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-semibold tracking-wider uppercase text-slate-500">Karyawan Aktif</span>
                        <div class="bg-emerald-50 text-emerald-600 p-2 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ $stats['karyawan_aktif'] }}</div>
                    <div class="text-xs mt-2 text-slate-400">Sedang aktif bekerja</div>
                </div>

                <!-- Total Departemen -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 transform transition duration-300 hover:scale-105">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-semibold tracking-wider uppercase text-slate-500">Departemen</span>
                        <div class="bg-kerjaku-secondary/20 text-kerjaku-dark p-2 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ $stats['total_departemen'] }}</div>
                    <div class="text-xs mt-2 text-slate-400">Divisi operasional</div>
                </div>

                <!-- Total Jabatan -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 transform transition duration-300 hover:scale-105">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-semibold tracking-wider uppercase text-slate-500">Jabatan</span>
                        <div class="bg-rose-50 text-rose-600 p-2 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ $stats['total_jabatan'] }}</div>
                    <div class="text-xs mt-2 text-slate-400">Posisi struktural</div>
                </div>

                <!-- Total Shift -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 transform transition duration-300 hover:scale-105">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-semibold tracking-wider uppercase text-slate-500">Shift Kerja</span>
                        <div class="bg-amber-50 text-amber-600 p-2 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ $stats['total_shift'] }}</div>
                    <div class="text-xs mt-2 text-slate-400">Jadwal kerja aktif</div>
                </div>
            </div>

            <!-- Quick Actions Section -->
            <div class="bg-white rounded-2xl shadow-sm p-8 border border-kerjaku-neutral">
                <h3 class="text-lg font-bold text-slate-800 mb-6">Menu Kelola Master Data</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Kelola Departemen -->
                    <a href="{{ route('departments.index') }}" class="group bg-white border border-kerjaku-neutral hover:border-kerjaku-primary rounded-xl p-6 transition-all duration-300 hover:shadow-md flex items-center space-x-4">
                        <div class="bg-kerjaku-bg text-kerjaku-dark group-hover:bg-kerjaku-primary group-hover:text-white p-3 rounded-xl transition duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <div>
                            <div class="font-bold text-slate-800">Kelola Departemen</div>
                            <div class="text-xs text-slate-400">Atur divisi & unit kerja perusahaan</div>
                        </div>
                    </a>

                    <!-- Kelola Jabatan -->
                    <a href="{{ route('positions.index') }}" class="group bg-white border border-kerjaku-neutral hover:border-kerjaku-primary rounded-xl p-6 transition-all duration-300 hover:shadow-md flex items-center space-x-4">
                        <div class="bg-kerjaku-bg text-kerjaku-dark group-hover:bg-kerjaku-primary group-hover:text-white p-3 rounded-xl transition duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <div class="font-bold text-slate-800">Kelola Jabatan</div>
                            <div class="text-xs text-slate-400">Atur posisi, gaji pokok, & tunjangan</div>
                        </div>
                    </a>

                    <!-- Kelola Karyawan -->
                    <a href="{{ route('employees.index') }}" class="group bg-white border border-kerjaku-neutral hover:border-kerjaku-primary rounded-xl p-6 transition-all duration-300 hover:shadow-md flex items-center space-x-4">
                        <div class="bg-kerjaku-bg text-kerjaku-dark group-hover:bg-kerjaku-primary group-hover:text-white p-3 rounded-xl transition duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <div>
                            <div class="font-bold text-slate-800">Kelola Karyawan</div>
                            <div class="text-xs text-slate-400">Atur data karyawan & akun sistem</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Analytics Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Panel: Grafik Tren Kehadiran Mingguan (Stacked Bar) -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 lg:col-span-2">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Tren Kehadiran Mingguan (7 Hari Terakhir) 📅</h3>
                    @if (!empty($weeklyAttendance))
                        <div class="relative w-full" style="height: 300px;">
                            <canvas id="weeklyAttendanceChart"></canvas>
                        </div>
                    @else
                        <div class="text-center py-12 text-slate-400">
                            Belum ada data kehadiran tercatat.
                        </div>
                    @endif
                </div>

                <!-- Right Panel: Sebaran Karyawan per Departemen (Doughnut) -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Sebaran Karyawan per Departemen 📊</h3>
                    @if ($departmentsDistribution->isNotEmpty() && $departmentsDistribution->sum('count') > 0)
                        <div class="relative w-full flex items-center justify-center" style="height: 300px;">
                            <canvas id="departmentDistributionChart"></canvas>
                        </div>
                    @else
                        <div class="text-center py-12 text-slate-400 flex items-center justify-center h-[300px]">
                            Belum ada data departemen atau karyawan.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Additional Analytics Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Panel: Grafik Tren Kehadiran Bulanan (Line Chart) -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 lg:col-span-2">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Tren Persentase Kehadiran Bulanan (6 Bulan Terakhir) 📈</h3>
                    @if (!empty($monthlyAttendanceRates))
                        <div class="relative w-full" style="height: 300px;">
                            <canvas id="monthlyAttendanceChart"></canvas>
                        </div>
                    @else
                        <div class="text-center py-12 text-slate-400">
                            Belum ada data tren kehadiran bulanan.
                        </div>
                    @endif
                </div>

                <!-- Right Panel: Grafik Akumulasi Jam Lembur per Departemen (Bar Chart) -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Akumulasi Jam Lembur per Departemen (Approved) ⏰</h3>
                    @if ($overtimePerDepartment->isNotEmpty() && $overtimePerDepartment->sum('total_hours') > 0)
                        <div class="relative w-full flex items-center justify-center" style="height: 300px;">
                            <canvas id="overtimePerDepartmentChart"></canvas>
                        </div>
                    @else
                        <div class="text-center py-12 text-slate-400 flex items-center justify-center h-[300px]">
                            Belum ada data lembur yang disetujui.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Activity Logs Section (Full Width) -->
            <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-slate-800">Log Aktivitas Terbaru (Audit Trail) 🛡️</h3>
                    <a href="{{ route('activity-logs.index') }}" class="text-xs font-bold text-kerjaku-primary hover:underline">Lihat Semua</a>
                </div>
                
                <div class="divide-y divide-slate-100">
                    @forelse ($recentLogs as $log)
                        <div class="py-3.5 flex items-start space-x-3 text-sm">
                            <div class="w-2.5 h-2.5 rounded-full bg-kerjaku-primary mt-1.5 shrink-0"></div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-center">
                                    <span class="font-bold text-slate-800">
                                        {{ $log->user ? $log->user->name : 'Sistem/Guest' }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-semibold">
                                        {{ $log->created_at->timezone('Asia/Jakarta')->diffForHumans() }}
                                    </span>
                                </div>
                                <div class="text-xs text-slate-600 font-medium mt-1">
                                    <span class="font-bold text-slate-700 bg-slate-100 px-1.5 py-0.5 rounded text-[10px]">
                                        {{ $log->activity }}
                                    </span>
                                    - {{ $log->description }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-slate-400">
                            Belum ada log aktivitas yang tercatat.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js Integration -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Stacked Bar Chart for Weekly Attendance
            const canvasWeekly = document.getElementById('weeklyAttendanceChart');
            if (canvasWeekly) {
                const ctxWeekly = canvasWeekly.getContext('2d');
                new Chart(ctxWeekly, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode(array_column($weeklyAttendance, 'label')) !!},
                        datasets: [
                            {
                                label: 'Hadir',
                                data: {!! json_encode(array_column($weeklyAttendance, 'hadir')) !!},
                                backgroundColor: '#10B981',
                                borderRadius: 6,
                            },
                            {
                                label: 'Telat',
                                data: {!! json_encode(array_column($weeklyAttendance, 'telat')) !!},
                                backgroundColor: '#89A8B2',
                                borderRadius: 6,
                            },
                            {
                                label: 'Izin',
                                data: {!! json_encode(array_column($weeklyAttendance, 'izin')) !!},
                                backgroundColor: '#3E4E54',
                                borderRadius: 6,
                            },
                            {
                                label: 'Mangkir',
                                data: {!! json_encode(array_column($weeklyAttendance, 'mangkir')) !!},
                                backgroundColor: '#EF4444',
                                borderRadius: 6,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        family: 'Outfit, sans-serif',
                                        size: 12,
                                        weight: '500'
                                    },
                                    color: '#475569'
                                }
                            },
                            tooltip: {
                                bodyFont: {
                                    family: 'Outfit, sans-serif'
                                },
                                titleFont: {
                                    family: 'Outfit, sans-serif'
                                }
                            }
                        },
                        scales: {
                            x: {
                                stacked: true,
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: {
                                        family: 'Outfit, sans-serif',
                                        size: 11
                                    },
                                    color: '#64748B'
                                }
                            },
                            y: {
                                stacked: true,
                                grid: {
                                    color: '#F1F5F9'
                                },
                                ticks: {
                                    precision: 0,
                                    font: {
                                        family: 'Outfit, sans-serif',
                                        size: 11
                                    },
                                    color: '#64748B'
                                }
                            }
                        }
                    }
                });
            }

            // Doughnut Chart for Department Distribution
            const canvasDept = document.getElementById('departmentDistributionChart');
            if (canvasDept) {
                const ctxDept = canvasDept.getContext('2d');
                new Chart(ctxDept, {
                    type: 'doughnut',
                    data: {
                        labels: {!! json_encode($departmentsDistribution->pluck('name')->toArray()) !!},
                        datasets: [{
                            data: {!! json_encode($departmentsDistribution->pluck('count')->toArray()) !!},
                            backgroundColor: [
                                '#89A8B2',
                                '#3E4E54',
                                '#10B981',
                                '#EF4444',
                                '#F59E0B',
                                '#6366F1',
                                '#EC4899',
                                '#14B8A6'
                            ],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    font: {
                                        family: 'Outfit, sans-serif',
                                        size: 11,
                                        weight: '500'
                                    },
                                    color: '#475569',
                                    boxWidth: 12,
                                    padding: 15
                                }
                            },
                            tooltip: {
                                bodyFont: {
                                    family: 'Outfit, sans-serif'
                                },
                                titleFont: {
                                    family: 'Outfit, sans-serif'
                                }
                            }
                        },
                        cutout: '60%'
                    }
                });
            }

            // Line Chart for Monthly Attendance
            const canvasMonthly = document.getElementById('monthlyAttendanceChart');
            if (canvasMonthly) {
                const ctxMonthly = canvasMonthly.getContext('2d');
                new Chart(ctxMonthly, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode(array_column($monthlyAttendanceRates, 'label')) !!},
                        datasets: [{
                            label: 'Persentase Kehadiran (%)',
                            data: {!! json_encode(array_column($monthlyAttendanceRates, 'rate')) !!},
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3,
                            pointBackgroundColor: '#10B981',
                            pointHoverRadius: 7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                bodyFont: {
                                    family: 'Outfit, sans-serif'
                                },
                                titleFont: {
                                    family: 'Outfit, sans-serif'
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: {
                                        family: 'Outfit, sans-serif',
                                        size: 11
                                    },
                                    color: '#64748B'
                                }
                            },
                            y: {
                                min: 0,
                                max: 100,
                                grid: {
                                    color: '#F1F5F9'
                                },
                                ticks: {
                                    font: {
                                        family: 'Outfit, sans-serif',
                                        size: 11
                                    },
                                    color: '#64748B',
                                    callback: function(value) {
                                        return value + '%';
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Bar Chart for Overtime per Department
            const canvasOvertime = document.getElementById('overtimePerDepartmentChart');
            if (canvasOvertime) {
                const ctxOvertime = canvasOvertime.getContext('2d');
                new Chart(ctxOvertime, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($overtimePerDepartment->pluck('name')->toArray()) !!},
                        datasets: [{
                            label: 'Total Jam Lembur',
                            data: {!! json_encode($overtimePerDepartment->pluck('total_hours')->toArray()) !!},
                            backgroundColor: '#F59E0B',
                            borderRadius: 6,
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                bodyFont: {
                                    family: 'Outfit, sans-serif'
                                },
                                titleFont: {
                                    family: 'Outfit, sans-serif'
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: {
                                        family: 'Outfit, sans-serif',
                                        size: 11
                                    },
                                    color: '#64748B'
                                }
                            },
                            y: {
                                grid: {
                                    color: '#F1F5F9'
                                },
                                ticks: {
                                    font: {
                                        family: 'Outfit, sans-serif',
                                        size: 11
                                    },
                                    color: '#64748B'
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
