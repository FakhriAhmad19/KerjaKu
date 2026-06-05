<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Dashboard Karyawan') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Greeting & Stats Overview -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-8 border border-kerjaku-neutral transition-all duration-300 hover:shadow-md">
                <h3 class="text-xl font-bold text-slate-800 mb-2">Selamat Datang, {{ Auth::user()->name }}! 👤</h3>
                <p class="text-slate-500">Berikut adalah profil data pribadi Anda di sistem <strong class="text-kerjaku-primary">KerjaKu</strong>.</p>
            </div>

            <!-- Attendance Widget -->
            @include('dashboard.attendance-widget')

            <!-- KPI / Kinerja Karyawan Widget -->
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral overflow-hidden">
                <div class="bg-gradient-to-r from-kerjaku-primary to-kerjaku-secondary/60 px-8 py-6 text-white flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold">Evaluasi Kinerja & KPI</h3>
                        <p class="text-sm text-white/90">Hasil penilaian kinerja KPI terakhir Anda</p>
                    </div>
                    <div class="bg-white/20 p-2.5 rounded-xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"></path></svg>
                    </div>
                </div>
                
                <div class="p-8">
                    @if ($latestKpi)
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
                            <!-- Large Score & Grade -->
                            <div class="flex flex-col items-center justify-center text-center p-6 bg-kerjaku-bg/50 rounded-2xl border border-kerjaku-neutral">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Skor Kinerja KPI</span>
                                <span class="text-5xl font-extrabold text-slate-800">{{ number_format($latestKpi->kpi_score, 1) }}</span>
                                <span class="text-sm font-semibold text-slate-400 mt-1">Skala 0 - 100</span>
                                
                                <div class="mt-4 px-4 py-1.5 rounded-full text-xs font-bold {{ $latestKpi->grade_badge_class }}">
                                    Grade: {{ $latestKpi->grade }}
                                </div>
                            </div>
                            
                            <!-- KPI Info & Feedback Notes -->
                            <div class="md:col-span-2 space-y-4">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="border-b border-slate-100 pb-2">
                                        <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">Periode Penilaian</span>
                                        <span class="text-lg font-bold text-slate-800">{{ \Carbon\Carbon::parse($latestKpi->period)->translatedFormat('F Y') }}</span>
                                    </div>
                                    <div class="border-b border-slate-100 pb-2">
                                        <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">Penilai (Reviewer)</span>
                                        <span class="text-lg font-bold text-slate-800">{{ $latestKpi->reviewer->name }}</span>
                                    </div>
                                </div>
                                
                                <div class="bg-white p-4 rounded-xl border border-kerjaku-neutral mt-2">
                                    <span class="text-xs font-bold text-slate-400 block uppercase tracking-wider mb-2">Catatan Evaluasi / Umpan Balik:</span>
                                    <p class="text-slate-700 leading-relaxed text-sm whitespace-pre-line">{{ $latestKpi->notes ?? 'Tidak ada catatan ulasan tambahan.' }}</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8 text-slate-400 flex flex-col items-center justify-center">
                            <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <p class="text-slate-500 font-medium">Belum ada evaluasi KPI terdaftar untuk Anda pada sistem.</p>
                            <p class="text-slate-400 text-xs mt-1">Hubungi Manager Divisi atau Admin HRD Anda untuk informasi lebih lanjut.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Analytics Charts (KPI History & Attendance Doughnut) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- KPI History Chart -->
                <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral p-6 transition-all duration-300 hover:shadow-md flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-bold text-slate-800">Tren Kinerja KPI</h3>
                                <p class="text-xs text-slate-500">Histori perkembangan skor KPI Anda dari waktu ke waktu</p>
                            </div>
                            <span class="p-2 bg-indigo-50 text-indigo-600 rounded-xl">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            </span>
                        </div>
                        <div class="h-64 relative flex items-center justify-center">
                            @if ($kpiHistory->count() > 0)
                                <canvas id="kpiHistoryChart"></canvas>
                            @else
                                <div class="text-center text-slate-400">
                                    <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <p class="text-sm">Belum ada riwayat KPI untuk dirender.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Attendance Doughnut Chart -->
                <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral p-6 transition-all duration-300 hover:shadow-md flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-bold text-slate-800">Kehadiran Bulan Ini</h3>
                                <p class="text-xs text-slate-500">Proporsi status absensi pada bulan {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</p>
                            </div>
                            <span class="p-2 bg-emerald-50 text-emerald-600 rounded-xl">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.003 9.003 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                            </span>
                        </div>
                        <div class="h-64 relative flex items-center justify-center">
                            @if (array_sum($attendanceSummary) > 0)
                                <canvas id="attendanceDoughnutChart"></canvas>
                            @else
                                <div class="text-center text-slate-400">
                                    <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <p class="text-sm">Belum ada aktivitas absensi pada bulan ini.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Attendance Calendar Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral p-6">
                <div class="flex items-center justify-between mb-6 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Kalender Kehadiran</h3>
                        <p class="text-xs text-slate-500">Histori kehadiran visual untuk bulan {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</p>
                    </div>
                    <!-- Legend Indicators -->
                    <div class="flex flex-wrap gap-3 text-[10px] font-bold">
                        <div class="flex items-center space-x-1">
                            <span class="w-2.5 h-2.5 rounded bg-emerald-500"></span>
                            <span class="text-slate-500">Hadir</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span class="w-2.5 h-2.5 rounded bg-amber-500"></span>
                            <span class="text-slate-500">Telat</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span class="w-2.5 h-2.5 rounded bg-blue-500"></span>
                            <span class="text-slate-500">Izin</span>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span class="w-2.5 h-2.5 rounded bg-rose-500"></span>
                            <span class="text-slate-500">Mangkir</span>
                        </div>
                    </div>
                </div>

                @php
                    $todayDate = \Carbon\Carbon::today();
                    $startOfMonth = \Carbon\Carbon::now()->startOfMonth();
                    $daysInMonth = $startOfMonth->daysInMonth;
                    $dayOfWeek = $startOfMonth->dayOfWeek; // 0 (Sunday) to 6 (Saturday)
                @endphp

                <div class="grid grid-cols-7 gap-3 text-center text-xs">
                    <!-- Day Labels -->
                    <div class="py-2 font-extrabold text-slate-400 uppercase tracking-wider">Min</div>
                    <div class="py-2 font-extrabold text-slate-400 uppercase tracking-wider">Sen</div>
                    <div class="py-2 font-extrabold text-slate-400 uppercase tracking-wider">Sel</div>
                    <div class="py-2 font-extrabold text-slate-400 uppercase tracking-wider">Rab</div>
                    <div class="py-2 font-extrabold text-slate-400 uppercase tracking-wider">Kam</div>
                    <div class="py-2 font-extrabold text-slate-400 uppercase tracking-wider">Jum</div>
                    <div class="py-2 font-extrabold text-slate-400 uppercase tracking-wider">Sab</div>

                    <!-- Padding cells before start of month -->
                    @for($i = 0; $i < $dayOfWeek; $i++)
                        <div class="aspect-square bg-slate-50/20 rounded-xl"></div>
                    @endfor

                    <!-- Days Grid -->
                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php
                            $currentDate = \Carbon\Carbon::now()->setDate(\Carbon\Carbon::now()->year, \Carbon\Carbon::now()->month, $day);
                            $dateString = $currentDate->toDateString();
                            $att = $monthlyAttendancesKeyed->get($dateString);
                            
                            $bgClass = 'bg-slate-50 border-slate-200/60 text-slate-700 hover:bg-slate-100/50';
                            $statusDot = '';
                            $statusLabel = 'Belum Ada Data';

                            if ($att) {
                                if ($att->status === 'hadir') {
                                    $bgClass = 'bg-emerald-50 border-emerald-200 text-emerald-800 font-bold';
                                    $statusDot = '<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>';
                                    $statusLabel = 'Hadir';
                                } elseif ($att->status === 'telat') {
                                    $bgClass = 'bg-amber-50 border-amber-200 text-amber-800 font-bold';
                                    $statusDot = '<span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>';
                                    $statusLabel = 'Terlambat';
                                } elseif ($att->status === 'izin') {
                                    $bgClass = 'bg-blue-50 border-blue-200 text-blue-800 font-bold';
                                    $statusDot = '<span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>';
                                    $statusLabel = 'Izin';
                                } elseif ($att->status === 'alpha') {
                                    $bgClass = 'bg-rose-50 border-rose-200 text-rose-800 font-bold';
                                    $statusDot = '<span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>';
                                    $statusLabel = 'Mangkir';
                                }
                            }
                            
                            $isToday = ($todayDate->day === $day && $todayDate->month === \Carbon\Carbon::now()->month && $todayDate->year === \Carbon\Carbon::now()->year);
                        @endphp
                        
                        <div class="aspect-square flex flex-col items-center justify-center p-1 rounded-2xl border transition duration-150 relative cursor-default {{ $bgClass }} {{ $isToday ? 'ring-2 ring-kerjaku-primary ring-offset-2' : '' }}"
                             title="{{ $currentDate->locale('id')->translatedFormat('d F Y') }} - {{ $statusLabel }}">
                            <span class="text-sm font-extrabold">{{ $day }}</span>
                            <div class="absolute bottom-2 flex justify-center">
                                {!! $statusDot !!}
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Profile Details Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral overflow-hidden">
                <div class="bg-gradient-to-r from-kerjaku-primary to-kerjaku-secondary/60 px-8 py-6 text-white">
                    <h3 class="text-lg font-bold">Profil Karyawan</h3>
                    <p class="text-sm text-white/90">ID Karyawan Resmi Perusahaan</p>
                </div>
                
                <div class="p-8">
                    @if ($employee)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-4">
                                <div class="border-b border-slate-100 pb-2">
                                    <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">Nomor Induk Karyawan (NIK)</span>
                                    <span class="text-lg font-bold text-slate-800">{{ $employee->employee_code }}</span>
                                </div>
                                <div class="border-b border-slate-100 pb-2">
                                    <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">Nama Lengkap</span>
                                    <span class="text-lg font-bold text-slate-800">{{ $employee->name }}</span>
                                </div>
                                <div class="border-b border-slate-100 pb-2">
                                    <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">Departemen / Divisi</span>
                                    <span class="text-lg font-bold text-slate-800">{{ $employee->department ? $employee->department->name : 'Belum Ditentukan' }}</span>
                                </div>
                                <div class="border-b border-slate-100 pb-2">
                                    <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">Jabatan Pekerjaan</span>
                                    <span class="text-lg font-bold text-slate-800">{{ $employee->position ? $employee->position->name : 'Belum Ditentukan' }}</span>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div class="border-b border-slate-100 pb-2">
                                    <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">Nomor Telepon</span>
                                    <span class="text-lg font-bold text-slate-800">{{ $employee->phone ?? '-' }}</span>
                                </div>
                                <div class="border-b border-slate-100 pb-2">
                                    <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">Alamat Tinggal</span>
                                    <span class="text-slate-700 font-medium block">{{ $employee->address ?? '-' }}</span>
                                </div>
                                <div class="border-b border-slate-100 pb-2">
                                    <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">Tanggal Bergabung</span>
                                    <span class="text-lg font-bold text-slate-800">{{ $employee->join_date ? $employee->join_date->format('d M Y') : '-' }}</span>
                                </div>
                                <div class="border-b border-slate-100 pb-2">
                                    <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">Status Keaktifan</span>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                        {{ $employee->status_aktif ? 'Aktif Bekerja' : 'Non-Aktif' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-6 text-slate-400">
                            Profil Karyawan belum ditautkan dengan akun ini. Hubungi HRD Anda.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Features Info Grid -->
            <div class="grid grid-cols-1 gap-6">
                <!-- Slip Gaji Info -->
                <div class="bg-kerjaku-primary/10 border border-kerjaku-primary/20 rounded-2xl p-6 flex items-start space-x-4">
                    <div class="text-kerjaku-primary mt-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 8h6m-6 4h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800">Modul Slip Gaji (Fase 4)</h4>
                        <p class="text-slate-500 text-sm mt-1">Fitur melihat detail slip gaji bulanan, penghitungan potongan, tunjangan, dan unduhan slip gaji dalam format PDF akan hadir pada Fase 4.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js and Custom Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // KPI History Chart
            @if ($kpiHistory->count() > 0)
                const kpiCtx = document.getElementById('kpiHistoryChart').getContext('2d');
                const kpiPeriods = @json($kpiHistory->map(fn($item) => \Carbon\Carbon::parse($item->period)->translatedFormat('M Y')));
                const kpiScores = @json($kpiHistory->pluck('kpi_score'));

                new Chart(kpiCtx, {
                    type: 'line',
                    data: {
                        labels: kpiPeriods,
                        datasets: [{
                            label: 'Skor KPI',
                            data: kpiScores,
                            borderColor: '#4f46e5', // Indigo-600
                            backgroundColor: 'rgba(79, 70, 229, 0.1)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3,
                            pointBackgroundColor: '#4f46e5',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 5,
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
                                backgroundColor: '#1e293b',
                                titleColor: '#fff',
                                bodyColor: '#fff',
                                padding: 12,
                                borderRadius: 8,
                                displayColors: false
                            }
                        },
                        scales: {
                            y: {
                                min: 0,
                                max: 100,
                                grid: {
                                    color: '#f1f5f9'
                                },
                                ticks: {
                                    font: {
                                        family: 'Outfit, sans-serif'
                                    }
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: {
                                        family: 'Outfit, sans-serif'
                                    }
                                }
                            }
                        }
                    }
                });
            @endif

            // Attendance Doughnut Chart
            @if (array_sum($attendanceSummary) > 0)
                const attCtx = document.getElementById('attendanceDoughnutChart').getContext('2d');
                const attSummary = @json($attendanceSummary);

                new Chart(attCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Hadir', 'Telat', 'Izin', 'Mangkir (Alpha)'],
                        datasets: [{
                            data: [
                                attSummary.hadir,
                                attSummary.telat,
                                attSummary.izin,
                                attSummary.alpha
                            ],
                            backgroundColor: [
                                '#10b981', // Hadir
                                '#f59e0b', // Telat
                                '#3b82f6', // Izin
                                '#ef4444'  // Alpha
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
                                    boxWidth: 12,
                                    padding: 16,
                                    font: {
                                        family: 'Outfit, sans-serif',
                                        size: 12
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: '#1e293b',
                                padding: 12,
                                borderRadius: 8,
                                callbacks: {
                                    label: function(context) {
                                        const value = context.raw;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = Math.round((value / total) * 100);
                                        return ` ${context.label}: ${value} hari (${percentage}%)`;
                                    }
                                }
                            }
                        },
                        cutout: '70%'
                    }
                });
            @endif
        });
    </script>
</x-app-layout>
