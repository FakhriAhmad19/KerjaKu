<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'KerjaKu') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body {
                font-family: 'Outfit', sans-serif;
            }
        </style>
    </head>
    <body class="bg-kerjaku-bg text-slate-800 antialiased">
        <div class="min-h-screen flex flex-col lg:flex-row">
            
            <!-- Left Branding Panel (Hidden on Mobile) -->
            <div class="hidden lg:flex lg:w-5/12 bg-kerjaku-dark text-white p-12 flex-col justify-between relative overflow-hidden shrink-0">
                <!-- Ambient Glow Elements -->
                <div class="absolute -top-20 -left-20 w-80 h-80 rounded-full bg-kerjaku-primary/15 blur-3xl"></div>
                <div class="absolute -bottom-20 -right-20 w-80 h-80 rounded-full bg-kerjaku-secondary/25 blur-3xl"></div>

                <!-- Brand Logo & Title -->
                <div class="relative z-10 flex items-center space-x-3">
                    <div class="bg-white p-2.5 rounded-2xl text-kerjaku-dark shadow-lg">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 009 11V7a2 2 0 00-2-2H6a2 2 0 00-2 2v1.5a2.5 2.5 0 002.5 2.5h.079m12.13-3.241a13.963 13.963 0 00-2.28-4.67C13.752 2.23 11.97 1 10 1s-3.752 1.23-5.23 2.59A13.963 13.963 0 002.49 8.26M18 16a6 6 0 01-2 2h-2c-.512 0-1.024-.195-1.414-.586l-3-3M21 21l-6-6m6 0a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <span class="font-extrabold text-2xl tracking-wider text-white">KerjaKu</span>
                </div>

                <!-- Branding Content -->
                <div class="relative z-10 my-auto pr-6">
                    <h1 class="text-4xl font-extrabold leading-tight tracking-tight text-white mb-6">
                        Solusi Manajemen Kehadiran & Kinerja Karyawan Modern
                    </h1>
                    <p class="text-white/80 text-base leading-relaxed mb-8">
                        Kelola absensi GPS real-time, pengajuan cuti, rekap lembur, perhitungan payroll otomatis, dan evaluasi KPI tim secara transparan dalam satu platform terintegrasi.
                    </p>

                    <!-- Feature Bullet Points -->
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3 text-sm">
                            <div class="w-6 h-6 rounded-lg bg-white/10 flex items-center justify-center text-kerjaku-secondary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="font-medium text-white/90">Absensi GPS Anti-Fraud & Verifikasi Lokasi</span>
                        </div>
                        <div class="flex items-center space-x-3 text-sm">
                            <div class="w-6 h-6 rounded-lg bg-white/10 flex items-center justify-center text-kerjaku-secondary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="font-medium text-white/90">Persetujuan Cuti & Lembur Instan</span>
                        </div>
                        <div class="flex items-center space-x-3 text-sm">
                            <div class="w-6 h-6 rounded-lg bg-white/10 flex items-center justify-center text-kerjaku-secondary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="font-medium text-white/90">Dashboard Penilaian KPI & Kinerja Dinamis</span>
                        </div>
                    </div>
                </div>

                <!-- Footer / Credits -->
                <div class="relative z-10 text-white/40 text-xs">
                    &copy; 2026 KerjaKu. All rights reserved.
                </div>
            </div>

            <!-- Right Content Panel -->
            <div class="flex-1 flex flex-col justify-center items-center p-6 md:p-12 min-h-screen">
                <!-- Mobile Brand Header (Visible only on mobile/tablet) -->
                <div class="lg:hidden flex flex-col items-center mb-8">
                    <div class="bg-kerjaku-dark text-white p-3 rounded-2xl shadow-md mb-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 009 11V7a2 2 0 00-2-2H6a2 2 0 00-2 2v1.5a2.5 2.5 0 002.5 2.5h.079m12.13-3.241a13.963 13.963 0 00-2.28-4.67C13.752 2.23(11.97 1) 10 1s-3.752 1.23-5.23 2.59A13.963 13.963 0 002.49 8.26M18 16a6 6 0 01-2 2h-2c-.512 0-1.024-.195-1.414-.586l-3-3M21 21l-6-6m6 0a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <span class="font-extrabold text-2xl tracking-wider text-slate-800">KerjaKu</span>
                </div>

                <!-- Form Card Wrapper -->
                <div class="w-full sm:max-w-md bg-white p-8 rounded-2xl shadow-sm border border-kerjaku-neutral">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
