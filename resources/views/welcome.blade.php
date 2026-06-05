<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>KerjaKu - Sistem Manajemen Karyawan Modern</title>

        <!-- Google Fonts: Outfit & Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
            <script>
                tailwind.config = {
                    darkMode: 'media',
                    theme: {
                        extend: {
                            fontFamily: {
                                sans: ['Outfit', 'Plus Jakarta Sans', 'sans-serif'],
                            },
                            colors: {
                                kerjaku: {
                                    primary: '#89A8B2',
                                    secondary: '#B3C8CF',
                                    neutral: '#E5E1DA',
                                    bg: '#F1F0E8',
                                    dark: '#3E4E54',
                                }
                            }
                        }
                    }
                }
            </script>
        @endif

        <style>
            body {
                font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif;
            }

            /* Custom Premium Animations & Blurs */
            .glass-panel {
                background: rgba(255, 255, 255, 0.55);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border: 1px solid rgba(229, 225, 218, 0.6);
            }

            .animate-scanner {
                animation: scan 2s linear infinite;
            }

            @keyframes scan {
                0% { top: 0%; opacity: 0; }
                5% { opacity: 1; }
                95% { opacity: 1; }
                100% { top: 100%; opacity: 0; }
            }

            .animate-float {
                animation: float 6s ease-in-out infinite;
            }

            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
            }

            /* Dynamic Ring Timer Progress */
            .timer-ring__circle {
                transition: stroke-dashoffset 0.1s linear;
                transform: rotate(-90deg);
                transform-origin: 50% 50%;
            }
        </style>
    </head>
    <body class="bg-kerjaku-bg text-kerjaku-dark min-h-screen relative overflow-x-hidden selection:bg-kerjaku-primary selection:text-white transition-colors duration-300">
        
        <!-- Background Decorative Gradients -->
        <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-kerjaku-primary/20 rounded-full blur-[100px] -z-10 pointer-events-none"></div>
        <div class="absolute top-1/3 right-10 w-[600px] h-[600px] bg-kerjaku-secondary/30 rounded-full blur-[120px] -z-10 pointer-events-none animate-float"></div>
        <div class="absolute bottom-10 left-10 w-[400px] h-[400px] bg-kerjaku-primary/15 rounded-full blur-[80px] -z-10 pointer-events-none"></div>

        <!-- Header / Navbar -->
        <header class="sticky top-0 z-50 w-full px-6 py-4 transition-all duration-300">
            <div class="max-w-7xl mx-auto flex items-center justify-between glass-panel px-6 py-3.5 rounded-2xl shadow-sm">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#3E4E54] to-[#89A8B2] flex items-center justify-center text-white font-bold shadow-md shadow-[#89A8B2]/20">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-xl font-bold tracking-tight text-kerjaku-dark font-sans">Kerja<span class="text-kerjaku-primary">Ku</span></span>
                        <span class="block text-[9px] uppercase tracking-wider text-slate-500 font-semibold font-sans">Enterprise Portal</span>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                    <a href="#fitur" class="hover:text-kerjaku-primary transition-colors duration-200">Fitur Utama</a>
                    <a href="#qr-demo" class="hover:text-kerjaku-primary transition-colors duration-200">Demo QR Kiosk</a>
                    <a href="#statistik" class="hover:text-kerjaku-primary transition-colors duration-200">Keunggulan</a>
                    <a href="#kontak" class="hover:text-kerjaku-primary transition-colors duration-200">Hubungi Kami</a>
                </nav>

                <!-- Auth Navigation -->
                <div class="flex items-center gap-3">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 px-5 py-2 rounded-xl bg-kerjaku-dark text-white hover:bg-slate-800 font-medium text-sm transition-all duration-200 shadow-sm">
                                <span>Dashboard</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 text-slate-600 hover:text-kerjaku-dark font-medium text-sm transition-colors duration-200">
                                Masuk
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-5 py-2 rounded-xl bg-kerjaku-dark hover:bg-slate-800 text-white font-medium text-sm transition-all duration-200 shadow-sm border border-transparent">
                                    Daftar Akun
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="max-w-7xl mx-auto px-6 pt-10 pb-20 md:pt-20 md:pb-32 grid md:grid-cols-12 gap-12 items-center">
            
            <!-- Left Info -->
            <div class="md:col-span-7 flex flex-col gap-6 text-left">
                <!-- Tagline Badge -->
                <div class="inline-flex items-center gap-2 self-start px-3 py-1.5 rounded-full bg-kerjaku-primary/10 text-kerjaku-dark font-semibold text-xs tracking-wide uppercase border border-kerjaku-primary/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-kerjaku-primary animate-pulse"></span>
                    <span>Modul Absensi QR Dinamis & GPS Geofencing</span>
                </div>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight text-kerjaku-dark leading-[1.1]">
                    Kelola Karyawan Anda <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-kerjaku-primary to-kerjaku-dark">
                        Lebih Pintar & Presisi
                    </span>
                </h1>

                <p class="text-slate-600 text-base md:text-lg leading-relaxed max-w-xl">
                    KerjaKu menyatukan absensi QR Code dinamis berbasis Kiosk (anti-kecurangan), geofencing GPS presisi, pengajuan cuti & lembur, evaluasi KPI, hingga slip gaji payroll dalam satu sistem terintegrasi.
                </p>

                <!-- Action Button -->
                <div class="flex flex-wrap items-center gap-4 mt-2">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-7 py-3.5 rounded-xl bg-gradient-to-r from-kerjaku-dark to-kerjaku-primary text-white font-semibold text-base shadow-lg shadow-kerjaku-primary/20 hover:opacity-95 transition-all duration-200 transform hover:-translate-y-0.5">
                            Buka Dashboard Anda
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="px-7 py-3.5 rounded-xl bg-kerjaku-dark hover:bg-slate-800 text-white font-semibold text-base shadow-md transition-all duration-200 transform hover:-translate-y-0.5">
                            Mulai Sekarang
                        </a>
                        <a href="#fitur" class="px-7 py-3.5 rounded-xl bg-white hover:bg-slate-100 text-kerjaku-dark border border-kerjaku-neutral font-semibold text-base transition-all duration-200">
                            Pelajari Fitur
                        </a>
                    @endauth
                </div>

                <!-- Small Trust Indicator -->
                <div class="mt-4 flex items-center gap-6 border-t border-kerjaku-neutral pt-6">
                    <div>
                        <span class="block text-2xl font-extrabold text-kerjaku-dark">99.9%</span>
                        <span class="text-xs text-slate-500">Akurasi Geofence & QR</span>
                    </div>
                    <div class="w-px h-8 bg-kerjaku-neutral"></div>
                    <div>
                        <span class="block text-2xl font-extrabold text-kerjaku-dark">&lt; 1 Detik</span>
                        <span class="text-xs text-slate-500">Kecepatan Pindai Absen</span>
                    </div>
                    <div class="w-px h-8 bg-kerjaku-neutral"></div>
                    <div>
                        <span class="block text-2xl font-extrabold text-kerjaku-dark">100%</span>
                        <span class="text-xs text-slate-500">Transparansi Data Log</span>
                    </div>
                </div>
            </div>

            <!-- Right Interactive Graphic / QR Scanner Mockup -->
            <div class="md:col-span-5 relative w-full justify-self-center max-w-sm md:max-w-none">
                <!-- Decorative Blur Background -->
                <div class="absolute inset-0 bg-gradient-to-tr from-kerjaku-primary/30 to-kerjaku-secondary/30 rounded-3xl blur-2xl transform rotate-3"></div>
                
                <!-- Main Mockup Container -->
                <div class="relative glass-panel rounded-3xl p-6 shadow-xl border border-white flex flex-col gap-6 overflow-hidden">
                    
                    <!-- Scanner Panel Header -->
                    <div class="flex items-center justify-between border-b border-kerjaku-neutral/50 pb-4">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-red-500"></span>
                            <span class="w-3 h-3 rounded-full bg-yellow-500"></span>
                            <span class="w-3 h-3 rounded-full bg-green-500"></span>
                        </div>
                        <span class="text-xs text-kerjaku-dark font-semibold uppercase tracking-widest">Absensi QR Scanner</span>
                    </div>

                    <!-- Interactive Camera Live Mockup -->
                    <div class="relative aspect-video rounded-2xl bg-[#3E4E54] flex flex-col items-center justify-center overflow-hidden border border-kerjaku-primary/20">
                        <!-- Neon Scanning Line Animation -->
                        <div class="absolute left-0 w-full h-0.5 bg-kerjaku-primary shadow-[0_0_10px_#89A8B2] animate-scanner z-10"></div>
                        
                        <!-- Simulated Camera Feed -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-20">
                            <!-- Matrix dot pattern -->
                            <div class="w-full h-full bg-[radial-gradient(#89A8B2_1px,transparent_1px)] [background-size:16px_16px]"></div>
                        </div>

                        <!-- Mockup QR Code Frame -->
                        <div class="relative z-10 w-28 h-28 border-2 border-kerjaku-primary/80 rounded-xl p-2 flex items-center justify-center bg-white/5 backdrop-blur-md">
                            <!-- QR Dots -->
                            <svg class="w-full h-full text-kerjaku-neutral" viewBox="0 0 100 100" fill="currentColor">
                                <path d="M0,0h30v10H10v20H0V0z M70,0h30v30H90V10H70V0z M0,70h10v20h20v10H0V70z M90,70h10v30H70v-10h20V70z M20,20h20v20H20V20z M60,20h20v20H60V20z M20,60h20v20H20V60z M60,60h10v10H60V60z M70,70h10v10H70V70z M80,60h10v10H80V60z M60,80h10v10H60V80z M80,80h10v10H80V80z" />
                            </svg>
                            <!-- Mini Success Badge -->
                            <div class="absolute -bottom-2 -right-2 bg-kerjaku-primary text-white rounded-full p-1 shadow-md shadow-kerjaku-primary/30">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-3.5 h-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </div>
                        </div>

                        <!-- Camera Guide text -->
                        <span class="absolute bottom-3 text-[10px] text-kerjaku-secondary font-mono tracking-wider">KAMERA AKTIF - MENUNGGU PEMINDAIAN</span>
                    </div>

                    <!-- Bottom Mockup Details -->
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500">Verifikasi Lokasi:</span>
                            <span class="font-semibold text-kerjaku-dark flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3 h-3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                </svg>
                                Di Dalam Radius (Office Kiosk)
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500">Metode Validasi:</span>
                            <span class="font-semibold text-kerjaku-dark">KerjaKu QR Token</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Showcase Section -->
        <section id="fitur" class="py-20 bg-white/45 border-y border-kerjaku-neutral/50">
            <div class="max-w-7xl mx-auto px-6">
                <!-- Section Header -->
                <div class="text-center max-w-2xl mx-auto flex flex-col gap-4 mb-16">
                    <span class="text-kerjaku-dark text-sm font-bold uppercase tracking-widest">Solusi All-in-One</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-kerjaku-dark tracking-tight">
                        Fitur Utama Sistem KerjaKu
                    </h2>
                    <p class="text-slate-600 text-sm md:text-base leading-relaxed">
                        Kami menyederhanakan birokrasi internal perusahaan Anda menjadi sistem digital yang otomatis, transparan, dan sangat ramah pengguna.
                    </p>
                </div>

                <!-- Grid Feature Cards -->
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    
                    <!-- Card 1: QR Absensi -->
                    <div class="glass-panel p-6 rounded-2xl flex flex-col gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-kerjaku-primary/30 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-xl bg-kerjaku-primary/10 text-kerjaku-dark flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 12v1.5m0 0v1.5m0-1.5h1.5m-1.5 0h-1.5M13.5 12h1.5M13.5 15h1.5M13.5 18H15M17.25 18h1.5M16.5 21h3M12 21h1.5M21 16.5v3M21 12h1.5M21 13.5h-1.5" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-kerjaku-dark">QR Code Absensi Dinamis</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Admin HRD memutar token absensi unik setiap 30 detik di kiosk kantor. Karyawan melakukan scan melalui browser mereka untuk absensi instan dan aman.
                        </p>
                    </div>

                    <!-- Card 2: GPS Geofencing -->
                    <div class="glass-panel p-6 rounded-2xl flex flex-col gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-kerjaku-primary/30 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-xl bg-kerjaku-secondary/20 text-kerjaku-dark flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm11.378-3.917c-.89-.777-2.366-.777-3.255 0a.75.75 0 01-.988-1.117c1.444-1.28 3.79-1.28 5.234 0a.75.75 0 01-.991 1.117z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-kerjaku-dark">Geofencing GPS Presisi</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Mencegah absensi di luar area kantor. Sistem mengukur radius lokasi koordinat secara presisi untuk memastikan kehadiran fisik sesungguhnya.
                        </p>
                    </div>

                    <!-- Card 3: Cuti & Lembur -->
                    <div class="glass-panel p-6 rounded-2xl flex flex-col gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-kerjaku-primary/30 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-xl bg-kerjaku-primary/15 text-kerjaku-dark flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-kerjaku-dark">Cuti & Lembur Digital</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Mengajukan cuti dan jam lembur langsung dari gadget. Proses persetujuan otomatis bertingkat (SPV/HRD) terdokumentasi tanpa kertas.
                        </p>
                    </div>

                    <!-- Card 4: Gaji & Slip Gaji -->
                    <div class="glass-panel p-6 rounded-2xl flex flex-col gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-kerjaku-primary/30 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-xl bg-kerjaku-primary/10 text-kerjaku-dark flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.214.19c1.077.95 2.884.95 3.96 0L13.5 15m0 0l.214-.19c1.077-.95 2.884-.95 3.96 0l.154.134M3 9l9-6 9 6m-9 2.25v-2.25M3 9v8.25A2.25 2.25 0 005.25 19.5h13.5A2.25 2.25 0 0021 17.25V9m-18 0l9 6 9-6" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-kerjaku-dark">Payroll Otomatis</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Menghitung gaji pokok, tunjangan departemen/jabatan, lembur disetujui, dan potongan ketidakhadiran secara real-time dengan generate slip gaji otomatis.
                        </p>
                    </div>

                    <!-- Card 5: KPI & Kinerja -->
                    <div class="glass-panel p-6 rounded-2xl flex flex-col gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-kerjaku-primary/30 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-xl bg-kerjaku-secondary/20 text-kerjaku-dark flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v5.25c0 .621-.504 1.125-1.125 1.125h-2.25A1.125 1.125 0 013 18.375v-5.25zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125v-9.75zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v14.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-kerjaku-dark">Review Kinerja & KPI</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Memonitor evaluasi KPI berkala. Bantu pimpinan menilai produktivitas secara transparan untuk promosi jabatan maupun penghargaan objektif.
                        </p>
                    </div>

                    <!-- Card 6: Log Aktivitas -->
                    <div class="glass-panel p-6 rounded-2xl flex flex-col gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-kerjaku-primary/30 transition-all duration-300 group">
                        <div class="w-12 h-12 rounded-xl bg-kerjaku-primary/15 text-kerjaku-dark flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-kerjaku-dark">Audit Trail Keamanan</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Pencatatan ketat semua aktivitas manajemen data. Mencegah manipulasi oleh admin eksternal dan menjamin keamanan informasi sensitif.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- Live QR Code Kiosk Simulation Section (WOW Element) -->
        <section id="qr-demo" class="py-20 max-w-7xl mx-auto px-6">
            <div class="glass-panel rounded-3xl p-8 md:p-12 shadow-xl border border-white grid md:grid-cols-2 gap-12 items-center">
                <!-- Info Left -->
                <div class="flex flex-col gap-6">
                    <span class="text-kerjaku-dark text-sm font-bold uppercase tracking-widest">Simulator Kiosk KerjaKu</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-kerjaku-dark tracking-tight">
                        Mekanisme Kiosk QR Dinamis Anti-Kecurangan
                    </h2>
                    <p class="text-slate-600 text-sm md:text-base leading-relaxed">
                        Di kantor, admin HRD menayangkan panel ini di layar TV atau tablet. Setiap 30 detik, sistem menghasilkan token unik. Di samping adalah demo interaktif yang berjalan secara real-time. Coba amati bagaimana token dan hitung mundur lingkaran berputar!
                    </p>
                    <div class="flex flex-col gap-4 border-l-4 border-kerjaku-primary pl-4">
                        <p class="text-xs text-slate-500 italic">
                            "Mekanisme dual-cache (current & previous) server kami memastikan scan tetap sukses tanpa kendala race condition saat perpindahan detik."
                        </p>
                    </div>
                </div>

                <!-- Simulation Widget Right -->
                <div class="flex flex-col items-center justify-center p-6 bg-white text-kerjaku-dark rounded-3xl border border-kerjaku-neutral shadow-lg max-w-sm mx-auto w-full">
                    <div class="text-center mb-4">
                        <span class="text-[10px] text-kerjaku-primary font-bold uppercase tracking-widest block">KERJAKU OFFICE KIOSK</span>
                        <span class="text-xs text-slate-500">Silakan Pindai Absensi Anda</span>
                    </div>

                    <!-- Mock QR Box -->
                    <div class="w-48 h-48 bg-[#F1F0E8] p-4 rounded-2xl border border-kerjaku-neutral relative flex items-center justify-center mb-6 shadow-sm">
                        <!-- Simulation QR Image -->
                        <div id="mock-qr-code" class="w-full h-full text-kerjaku-dark flex items-center justify-center">
                            <!-- SVG QR Generator placeholder that changes pattern slightly every 30s -->
                            <svg class="w-full h-full text-kerjaku-dark transition-all duration-300" id="qr-svg" viewBox="0 0 100 100" fill="currentColor">
                                <path d="M0,0h30v30H0V0z M10,10v10h10V10H10z M70,0h30v30H70V0z M80,10v10h10V10H80z M0,70h30v30H0V70z M10,80v10h10V80H10z M40,10h10v10H40V10z M50,40h10v10H50V40z M20,45h10v10H20V45z M80,45h10v10H80V45z M45,75h10v10H45V75z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Ring Timer and Token info -->
                    <div class="flex items-center gap-6 w-full px-4 border-t border-kerjaku-neutral/60 pt-4">
                        <!-- Ring circle -->
                        <div class="relative w-12 h-12 flex items-center justify-center shrink-0">
                            <svg class="w-12 h-12">
                                <circle class="text-kerjaku-neutral" stroke-width="4" stroke="currentColor" fill="transparent" r="20" cx="24" cy="24"/>
                                <circle class="text-kerjaku-primary timer-ring__circle" stroke-width="4" stroke-dasharray="125.6" stroke-dashoffset="0" stroke-linecap="round" stroke="currentColor" fill="transparent" r="20" cx="24" cy="24" id="countdown-ring"/>
                            </svg>
                            <span class="absolute text-xs font-mono font-bold text-kerjaku-dark" id="countdown-seconds">30</span>
                        </div>

                        <!-- Token Value info -->
                        <div class="flex flex-col text-left">
                            <span class="text-[9px] text-slate-500 uppercase tracking-widest">Active Token</span>
                            <span class="text-xs font-mono font-bold text-kerjaku-primary tracking-wider truncate max-w-[180px]" id="token-val">KERJAKU-QR-LOADING...</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats & Highlights -->
        <section id="statistik" class="py-20 bg-kerjaku-dark text-slate-100 relative overflow-hidden">
            <!-- Decorative circle -->
            <div class="absolute -right-20 -bottom-20 w-[400px] h-[400px] bg-kerjaku-primary/10 rounded-full blur-[100px]"></div>
            
            <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-8 text-center relative z-10">
                <div class="flex flex-col gap-2">
                    <span class="text-4xl md:text-5xl font-extrabold text-[#89A8B2]">&lt; 0.5%</span>
                    <span class="text-sm text-white font-semibold">Tingkat Fraud Absen</span>
                    <p class="text-xs text-slate-300">Verifikasi ganda GPS dan token dinamis meminimalisir kecurangan hingga nol.</p>
                </div>
                <div class="flex flex-col gap-2">
                    <span class="text-4xl md:text-5xl font-extrabold text-[#89A8B2]">1 Menit</span>
                    <span class="text-sm text-white font-semibold">Setup Akun Perusahaan</span>
                    <p class="text-xs text-slate-300">Sistem siap digunakan langsung tanpa instalasi software server rumit.</p>
                </div>
                <div class="flex flex-col gap-2">
                    <span class="text-4xl md:text-5xl font-extrabold text-[#89A8B2]">100%</span>
                    <span class="text-sm text-white font-semibold">Berbasis Cloud Browser</span>
                    <p class="text-xs text-slate-300">Akses aman dari desktop kantor, laptop remote, maupun smartphone lapangan.</p>
                </div>
                <div class="flex flex-col gap-2">
                    <span class="text-4xl md:text-5xl font-extrabold text-[#89A8B2]">Auto</span>
                    <span class="text-sm text-white font-semibold">Backup Bulanan Data</span>
                    <p class="text-xs text-slate-300">Data absensi, pengajuan cuti, dan payroll tersimpan aman dan terenkripsi.</p>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 max-w-4xl mx-auto text-center px-6 flex flex-col gap-6 items-center">
            <h2 class="text-3xl md:text-4xl font-extrabold text-kerjaku-dark tracking-tight">
                Siap Meningkatkan Produktivitas Tim Anda?
            </h2>
            <p class="text-slate-600 text-sm md:text-base max-w-xl leading-relaxed">
                Bergabunglah dengan ratusan perusahaan modern yang mengoptimalkan birokrasi, menghemat waktu, dan menjamin validitas operasional bersama KerjaKu.
            </p>
            <div class="mt-4 flex flex-wrap items-center justify-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-8 py-3.5 rounded-xl bg-gradient-to-r from-kerjaku-dark to-kerjaku-primary text-white font-semibold text-base shadow-lg shadow-kerjaku-primary/20 hover:opacity-95 transition-all duration-200">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="px-8 py-3.5 rounded-xl bg-kerjaku-dark hover:bg-slate-800 text-white font-semibold text-base shadow-md transition-all duration-200">
                        Daftar Gratis Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="px-8 py-3.5 rounded-xl bg-white hover:bg-slate-100 text-kerjaku-dark border border-kerjaku-neutral font-semibold text-base transition-all duration-200">
                        Masuk Akun
                    </a>
                @endauth
            </div>
        </section>

        <!-- Contact Us Section -->
        <section id="kontak" class="py-20 bg-white/45 border-t border-kerjaku-neutral/50">
            <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-12 gap-12 items-start">
                
                <!-- Contact Info Left (5 Cols) -->
                <div class="md:col-span-5 flex flex-col gap-8">
                    <div class="flex flex-col gap-4">
                        <span class="text-kerjaku-primary text-sm font-bold uppercase tracking-widest">Hubungi Kami</span>
                        <h2 class="text-3xl font-extrabold text-kerjaku-dark tracking-tight">
                            Ada Pertanyaan? Kami Siap Membantu Anda
                        </h2>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Butuh bantuan integrasi, demonstrasi produk langsung, atau penawaran kustom untuk enterprise? Hubungi tim support kami hari ini.
                        </p>
                    </div>

                    <!-- Info Cards -->
                    <div class="flex flex-col gap-6">
                        <!-- Address -->
                        <div class="flex gap-4 items-start">
                            <div class="w-10 h-10 rounded-xl bg-kerjaku-primary/10 text-kerjaku-dark flex items-center justify-center shrink-0 shadow-sm border border-kerjaku-primary/10">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-kerjaku-dark">Kantor Utama</h4>
                                <p class="text-xs text-slate-500 mt-1">Jl. Kerjasama No. 89, Jakarta Selatan, DKI Jakarta</p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex gap-4 items-start">
                            <div class="w-10 h-10 rounded-xl bg-kerjaku-secondary/20 text-kerjaku-dark flex items-center justify-center shrink-0 shadow-sm border border-kerjaku-secondary/25">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-kerjaku-dark">Surat Elektronik</h4>
                                <p class="text-xs text-slate-500 mt-1">support@kerjaku.co.id</p>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="flex gap-4 items-start">
                            <div class="w-10 h-10 rounded-xl bg-kerjaku-primary/10 text-kerjaku-dark flex items-center justify-center shrink-0 shadow-sm border border-kerjaku-primary/10">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.824-1.435-5.18-3.79-6.615-6.615l1.293-.97a1.242 1.242 0 00.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v1.75z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-kerjaku-dark">Telepon Layanan</h4>
                                <p class="text-xs text-slate-500 mt-1">+62 21-8976-5432</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form Right (7 Cols) -->
                <div class="md:col-span-7 w-full">
                    <form onsubmit="event.preventDefault(); alert('Terima kasih! Pesan Anda telah terkirim.'); this.reset();" class="glass-panel p-8 rounded-3xl border border-white shadow-xl flex flex-col gap-5">
                        <div class="grid sm:grid-cols-2 gap-5">
                            <div class="flex flex-col gap-2">
                                <label for="contact-name" class="text-xs font-bold text-kerjaku-dark">Nama Lengkap</label>
                                <input type="text" id="contact-name" required placeholder="Nama Lengkap" class="px-4 py-3 rounded-xl bg-[#F1F0E8]/50 border border-kerjaku-neutral text-sm text-kerjaku-dark focus:outline-none focus:ring-2 focus:ring-kerjaku-primary/40 focus:border-kerjaku-primary transition-all duration-200" />
                            </div>
                            <div class="flex flex-col gap-2">
                                <label for="contact-email" class="text-xs font-bold text-kerjaku-dark">Alamat Email</label>
                                <input type="email" id="contact-email" required placeholder="john@example.com" class="px-4 py-3 rounded-xl bg-[#F1F0E8]/50 border border-kerjaku-neutral text-sm text-kerjaku-dark focus:outline-none focus:ring-2 focus:ring-kerjaku-primary/40 focus:border-kerjaku-primary transition-all duration-200" />
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="contact-subject" class="text-xs font-bold text-kerjaku-dark">Subjek Pesan</label>
                            <input type="text" id="contact-subject" required placeholder="Pertanyaan Kemitraan / Demo Kiosk" class="px-4 py-3 rounded-xl bg-[#F1F0E8]/50 border border-kerjaku-neutral text-sm text-kerjaku-dark focus:outline-none focus:ring-2 focus:ring-kerjaku-primary/40 focus:border-kerjaku-primary transition-all duration-200" />
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="contact-message" class="text-xs font-bold text-kerjaku-dark">Pesan Anda</label>
                            <textarea id="contact-message" rows="4" required placeholder="Tuliskan pesan detail Anda di sini..." class="px-4 py-3 rounded-xl bg-[#F1F0E8]/50 border border-kerjaku-neutral text-sm text-kerjaku-dark focus:outline-none focus:ring-2 focus:ring-kerjaku-primary/40 focus:border-kerjaku-primary transition-all duration-200 resize-none"></textarea>
                        </div>
                        <button type="submit" class="w-full py-3.5 rounded-xl bg-kerjaku-dark hover:bg-slate-800 text-white font-semibold text-sm transition-all duration-200 shadow-md transform hover:-translate-y-0.5">
                            Kirim Pesan
                        </button>
                    </form>
                </div>

            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-kerjaku-neutral/30 text-slate-600 border-t border-kerjaku-neutral py-12 px-6">
            <div class="max-w-7xl mx-auto grid md:grid-cols-4 gap-8">
                <!-- Branding -->
                <div class="md:col-span-2 flex flex-col gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-[#3E4E54] to-[#89A8B2] flex items-center justify-center text-white font-bold">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="text-lg font-bold text-kerjaku-dark tracking-tight">KerjaKu</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed max-w-sm">
                        Sistem manajemen karyawan handal dan presisi. Memberikan efisiensi maksimal pada operasional HRD dan kenyamanan kerja bagi karyawan.
                    </p>
                </div>

                <!-- Footer Links -->
                <div class="flex flex-col gap-2">
                    <span class="text-xs text-kerjaku-dark font-bold uppercase tracking-wider mb-2">Produk</span>
                    <a href="#fitur" class="text-xs text-slate-500 hover:text-kerjaku-primary transition-colors duration-200">Fitur Absensi</a>
                    <a href="#qr-demo" class="text-xs text-slate-500 hover:text-kerjaku-primary transition-colors duration-200">Kiosk QR Code</a>
                    <a href="#statistik" class="text-xs text-slate-500 hover:text-kerjaku-primary transition-colors duration-200">Statistik Sistem</a>
                    <a href="#kontak" class="text-xs text-slate-500 hover:text-kerjaku-primary transition-colors duration-200">Hubungi Kami</a>
                </div>

                <!-- Copyright / Version -->
                <div class="flex flex-col gap-2 text-left md:text-right md:justify-self-end">
                    <span class="text-xs text-slate-500">&copy; 2026 KerjaKu Enterprise.</span>
                    <span class="text-xs text-slate-500">Seluruh Hak Cipta Dilindungi.</span>
                    <div class="mt-2 text-[10px] text-slate-500 font-mono">
                        Powered by Laravel v{{ app()->version() }} (PHP v{{ PHP_VERSION }})
                    </div>
                </div>
            </div>
        </footer>

        <!-- Demo QR Token Generator Script (Real-time Live Simulator) -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const ring = document.getElementById('countdown-ring');
                const secondsText = document.getElementById('countdown-seconds');
                const tokenValText = document.getElementById('token-val');
                const qrSvg = document.getElementById('qr-svg');

                const circleRadius = 20;
                const circleCircumference = 2 * Math.PI * circleRadius; // 125.6
                
                let timeLeft = 30;
                let activeToken = generateRandomToken();
                tokenValText.textContent = activeToken;

                // Function to generate simulated random token
                function generateRandomToken() {
                    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                    let token = 'KERJAKU-QR-';
                    for (let i = 0; i < 8; i++) {
                        token += chars.charAt(Math.floor(Math.random() * chars.length));
                    }
                    return token;
                }

                // Function to simulate shifting QR paths visually
                function rotateQrDesign() {
                    const paths = [
                        "M0,0h30v30H0V0z M10,10v10h10V10H10z M70,0h30v30H70V0z M80,10v10h10V10H80z M0,70h30v30H0V70z M10,80v10h10V80H10z M40,10h10v10H40V10z M50,40h10v10H50V40z M20,45h10v10H20V45z M80,45h10v10H80V45z M45,75h10v10H45V75z",
                        "M0,0h30v30H0V0z M10,10v10h10V10H10z M70,0h30v30H70V0z M80,10v10h10V10H80z M0,70h30v30H0V70z M10,80v10h10V80H10z M45,15h10v10H45V15z M50,50h10v10H50V50z M15,45h10v10H15V45z M75,45h10v10H75V45z M40,75h10v10H40V75z M60,70h10v10H60V70z",
                        "M0,0h30v30H0V0z M10,10v10h10V10H10z M70,0h30v30H70V0z M80,10v10h10V10H80z M0,70h30v30H0V70z M10,80v10h10V80H10z M40,20h10v10H40V20z M60,35h10v10H60V35z M25,45h10v10H25V45z M85,50h10v10H85V50z M50,75h10v10H50V75z M70,80h10v10H70V80z M40,55h10v10H40V55z"
                    ];
                    const randomPath = paths[Math.floor(Math.random() * paths.length)];
                    qrSvg.querySelector('path').setAttribute('d', randomPath);
                }

                // Countdown Timer Simulation
                setInterval(() => {
                    timeLeft--;
                    if (timeLeft < 0) {
                        timeLeft = 30;
                        activeToken = generateRandomToken();
                        tokenValText.textContent = activeToken;
                        rotateQrDesign();
                    }

                    secondsText.textContent = timeLeft;
                    
                    // Update countdown ring circle
                    const offset = circleCircumference - (timeLeft / 30) * circleCircumference;
                    ring.style.strokeDashoffset = offset;
                }, 1000);
            });
        </script>
    </body>
</html>
