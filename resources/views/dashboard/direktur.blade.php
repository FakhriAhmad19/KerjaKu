<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Dashboard Direktur Utama') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Greeting & Stats Overview -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-8 border border-kerjaku-neutral transition-all duration-300 hover:shadow-md">
                <h3 class="text-xl font-bold text-slate-800 mb-2">Selamat Datang, {{ Auth::user()->name }}! 📈</h3>
                <p class="text-slate-500">Anda masuk sebagai Direktur Utama <strong class="text-kerjaku-primary">KerjaKu</strong>. Berikut adalah ringkasan performa dan data karyawan secara keseluruhan.</p>
            </div>

            <!-- Panduan Penggunaan Sistem (Interactive Guide) -->
            <div x-data="{ open: false }" class="bg-gradient-to-r from-kerjaku-bg to-kerjaku-neutral/30 border border-kerjaku-neutral rounded-2xl p-6 transition-all duration-300 hover:shadow-sm">
                <div class="flex items-center justify-between cursor-pointer select-none" @click="open = !open">
                    <div class="flex items-center space-x-3 text-slate-800">
                        <div class="bg-kerjaku-primary text-white p-2 rounded-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm md:text-base text-[#3E4E54]">Panduan Fitur KerjaKu Direktur Utama</h4>
                            <p class="text-xs text-slate-500">Klik untuk melihat panduan rasio kehadiran makro, penilaian KPI, dan performa divisi.</p>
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
                            <span>Rasio Kehadiran Makro</span>
                        </div>
                        <p class="text-xs leading-relaxed text-slate-500">
                            Grafik melingkar di panel kanan menunjukkan persentase total kehadiran staf hari ini terhadap total karyawan terdaftar. Pantau kestabilan kehadiran operasional secara berkala.
                        </p>
                    </div>
                    <div class="space-y-2">
                        <div class="font-bold text-slate-800 flex items-center space-x-2">
                            <span class="bg-[#89A8B2]/20 text-[#3E4E54] px-2 py-0.5 rounded text-xs font-mono">2</span>
                            <span>Peringkat Kinerja (KPI)</span>
                        </div>
                        <p class="text-xs leading-relaxed text-slate-500">
                            Daftar di bawah menunjukkan Top 5 Karyawan dengan perolehan skor KPI tertinggi berdasarkan penilaian terakhir. Bagus digunakan sebagai referensi promosi atau reward.
                        </p>
                    </div>
                    <div class="space-y-2">
                        <div class="font-bold text-slate-800 flex items-center space-x-2">
                            <span class="bg-[#89A8B2]/20 text-[#3E4E54] px-2 py-0.5 rounded text-xs font-mono">3</span>
                            <span>Performa Rerata per Divisi</span>
                        </div>
                        <p class="text-xs leading-relaxed text-slate-500">
                            Grafik batang horizontal menunjukkan perbandingan rerata nilai KPI per departemen. Gunakan ini untuk menganalisis divisi mana yang memerlukan peningkatan kapasitas atau dukungan tambahan.
                        </p>
                    </div>
                </div>
            </div>


            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Karyawan -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 transform transition duration-300 hover:scale-105">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-semibold tracking-wider uppercase text-slate-500">Total Karyawan</span>
                        <div class="bg-kerjaku-primary/10 text-kerjaku-primary p-2 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ $stats['total_karyawan'] }}</div>
                    <div class="text-xs mt-2 text-slate-400">Terdaftar ({{ $stats['karyawan_aktif'] }} aktif)</div>
                </div>

                <!-- Rerata KPI Perusahaan -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 transform transition duration-300 hover:scale-105">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-semibold tracking-wider uppercase text-slate-500">Rerata KPI Perusahaan</span>
                        <div class="bg-emerald-50 text-emerald-600 p-2 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ number_format($stats['avg_kpi'], 1) }}</div>
                    <div class="text-xs mt-2 text-slate-400">Skala penilaian 0 - 100</div>
                </div>

                <!-- Struktur Organisasi -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 transform transition duration-300 hover:scale-105">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-semibold tracking-wider uppercase text-slate-500">Struktur Org</span>
                        <div class="bg-kerjaku-secondary/20 text-kerjaku-dark p-2 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ $stats['total_departemen'] }} / {{ $stats['total_jabatan'] }}</div>
                    <div class="text-xs mt-2 text-slate-400">Departemen / Posisi Jabatan</div>
                </div>

                <!-- Total Gaji Terbayar -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 transform transition duration-300 hover:scale-105">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-semibold tracking-wider uppercase text-slate-500">Gaji Terbayar</span>
                        <div class="bg-rose-50 text-rose-600 p-2 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="text-2xl font-extrabold text-slate-800">Rp{{ number_format($stats['total_payroll_paid'], 0, ',', '.') }}</div>
                    <div class="text-xs mt-2 text-slate-400">Total payroll status paid</div>
                </div>
            </div>

            <!-- Analytics & Charts Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Top Performing Employees (Ranking) -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 lg:col-span-2">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Peringkat Kinerja Karyawan (Top 5) 🏆</h3>
                    
                    @if ($topKaryawan->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-slate-600">
                                <thead class="text-xs text-slate-400 uppercase tracking-wider border-b border-slate-100 bg-slate-50">
                                    <tr>
                                        <th class="py-3 px-4 font-bold">Karyawan</th>
                                        <th class="py-3 px-4 font-bold">Departemen</th>
                                        <th class="py-3 px-4 font-bold text-center">Skor KPI</th>
                                        <th class="py-3 px-4 font-bold text-center">Grade</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($topKaryawan as $review)
                                        <tr class="hover:bg-slate-50/50 transition-colors">
                                            <td class="py-4 px-4">
                                                <div class="font-bold text-slate-800">{{ $review->employee->name }}</div>
                                                <div class="text-xs text-slate-400">{{ $review->employee->position ? $review->employee->position->name : '-' }}</div>
                                            </td>
                                            <td class="py-4 px-4 font-medium text-slate-700">
                                                {{ $review->employee->department ? $review->employee->department->name : '-' }}
                                            </td>
                                            <td class="py-4 px-4 text-center font-extrabold text-kerjaku-primary">
                                                {{ number_format($review->kpi_score, 1) }}
                                            </td>
                                            <td class="py-4 px-4 text-center">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $review->grade_badge_class }}">
                                                    {{ $review->grade }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12 text-slate-400">
                            <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <p class="font-medium text-slate-500">Belum ada data penilaian kinerja terdaftar.</p>
                        </div>
                    @endif
                </div>

                <!-- Division KPI & Attendance Rates -->
                <div class="space-y-8">
                    <!-- Rasio Kehadiran Bulanan -->
                    <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6">
                        <h3 class="text-lg font-bold text-slate-800 mb-4">Rasio Kehadiran Keseluruhan</h3>
                        <div class="flex items-center space-x-6 justify-center sm:justify-start">
                            <div class="relative flex items-center justify-center">
                                <!-- Dynamic SVG Ring -->
                                <svg class="w-28 h-28 transform -rotate-90">
                                    <circle cx="56" cy="56" r="46" stroke="#F1F0E8" stroke-width="10" fill="transparent" />
                                    <circle cx="56" cy="56" r="46" stroke="#89A8B2" stroke-width="10" fill="transparent" 
                                            stroke-dasharray="289" 
                                            stroke-dashoffset="{{ 289 - (289 * $stats['attendance_rate']) / 100 }}" />
                                </svg>
                                <div class="absolute text-center">
                                    <span class="text-xl font-extrabold text-slate-800">{{ $stats['attendance_rate'] }}%</span>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div class="flex items-center space-x-2">
                                    <span class="w-3 h-3 rounded-full bg-kerjaku-primary"></span>
                                    <span class="text-xs text-slate-600 font-medium">Hadir & Telat</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="w-3 h-3 rounded-full bg-slate-200"></span>
                                    <span class="text-xs text-slate-600 font-medium">Lainnya</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Departemen KPI Average Bars (Horizontal Bar Chart) -->
                    <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6">
                        <h3 class="text-lg font-bold text-slate-800 mb-4">Performa Rerata per Divisi 📊</h3>
                        
                        @if ($departmentsData->isNotEmpty() && $departmentsData->pluck('avg_score')->sum() > 0)
                            <div class="relative w-full" style="height: 300px;">
                                <canvas id="kpiAverageChart"></canvas>
                            </div>
                        @else
                            <div class="text-center py-12 text-slate-400">
                                Belum ada data nilai KPI per divisi.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Additional Analytics Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Panel: Grafik Tren Pengeluaran Payroll Bulanan (Area Chart) -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 lg:col-span-2">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Tren Pengeluaran Gaji Bulanan (6 Bulan Terakhir) 💰</h3>
                    @if (!empty($monthlyPayrollExpenses) && count($monthlyPayrollExpenses) > 0)
                        <div class="relative w-full" style="height: 300px;">
                            <canvas id="payrollExpensesChart"></canvas>
                        </div>
                    @else
                        <div class="text-center py-12 text-slate-400">
                            Belum ada data pengeluaran payroll bulanan yang disetujui.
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

        </div>
    </div>

    <!-- Chart.js Integration -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvasKpi = document.getElementById('kpiAverageChart');
            if (canvasKpi) {
                const ctxKpi = canvasKpi.getContext('2d');
                new Chart(ctxKpi, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($departmentsData->pluck('name')->toArray()) !!},
                        datasets: [{
                            label: 'Rerata KPI',
                            data: {!! json_encode($departmentsData->pluck('avg_score')->toArray()) !!},
                            backgroundColor: '#89A8B2',
                            hoverBackgroundColor: '#3E4E54',
                            borderRadius: 6,
                            borderWidth: 0
                        }]
                    },
                    options: {
                        indexAxis: 'y',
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
                                },
                                callbacks: {
                                    label: function (context) {
                                        return ' ' + context.dataset.label + ': ' + context.raw + ' / 100';
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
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
                                    color: '#64748B'
                                }
                            },
                            y: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: {
                                        family: 'Outfit, sans-serif',
                                        size: 11,
                                        weight: '600'
                                    },
                                    color: '#475569'
                                }
                            }
                        }
                    }
                });
            }

            // Area Chart for Monthly Payroll Expenses
            const canvasPayroll = document.getElementById('payrollExpensesChart');
            if (canvasPayroll) {
                const ctxPayroll = canvasPayroll.getContext('2d');
                new Chart(ctxPayroll, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode(array_column($monthlyPayrollExpenses->toArray(), 'label')) !!},
                        datasets: [{
                            label: 'Pengeluaran Gaji (Rp)',
                            data: {!! json_encode(array_column($monthlyPayrollExpenses->toArray(), 'expense')) !!},
                            borderColor: '#EF4444',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3,
                            pointBackgroundColor: '#EF4444',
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
                                },
                                callbacks: {
                                    label: function (context) {
                                        return ' Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                                    }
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
                                    color: '#64748B',
                                    callback: function(value) {
                                        return 'Rp' + new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value);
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
