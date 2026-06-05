<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Slip Gaji - {{ $payroll->employee->name }} - {{ $payroll->period }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css'])

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #F1F0E8;
        }
        @media print {
            body {
                background-color: #fff !important;
                color: #000 !important;
            }
            .no-print {
                display: none !important;
            }
            .print-card {
                border: none !important;
                box-shadow: none !important;
                background-color: #fff !important;
                max-width: 100% !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
        }
    </style>
</head>
<body class="antialiased min-h-screen py-12 px-4">
    
    <!-- Top Action Bar (No Print) -->
    <div class="max-w-3xl mx-auto mb-6 flex justify-between items-center no-print">
        <h1 class="text-lg font-bold text-slate-800">Pratinjau Slip Gaji</h1>
        <div class="flex space-x-2">
            <button onclick="window.print()" class="px-5 py-2.5 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold rounded-xl text-sm shadow-sm transition transform hover:scale-[1.02] flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Cetak / Simpan PDF</span>
            </button>
            <button onclick="window.close()" class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold rounded-xl text-sm transition">
                Tutup Halaman
            </button>
        </div>
    </div>

    <!-- Main Payslip Card -->
    <div class="max-w-3xl mx-auto bg-white border border-kerjaku-neutral rounded-2xl shadow-md p-8 md:p-12 print-card transition duration-200">
        
        <!-- Header Company & Logo -->
        <div class="flex flex-col md:flex-row justify-between items-center border-b-2 border-slate-800 pb-6 mb-8 text-center md:text-left space-y-4 md:space-y-0">
            <div class="flex items-center space-x-3">
                <div class="bg-kerjaku-dark p-2 rounded-xl text-white shadow-md">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 009 11V7a2 2 0 00-2-2H6a2 2 0 00-2 2v1.5a2.5 2.5 0 002.5 2.5h.079m12.13-3.241a13.963 13.963 0 00-2.28-4.67C13.752 2.23 11.97 1 10 1s-3.752 1.23-5.23 2.59A13.963 13.963 0 002.49 8.26M18 16a6 6 0 01-2 2h-2c-.512 0-1.024-.195-1.414-.586l-3-3M21 21l-6-6m6 0a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <div>
                    <h2 class="font-extrabold text-2xl text-slate-850 tracking-wider">KerjaKu</h2>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mt-0.5">Sistem Manajemen Sumber Daya Manusia</p>
                </div>
            </div>
            <div class="text-center md:text-right">
                <h3 class="font-extrabold text-xl text-slate-800 uppercase tracking-wide">SLIP GAJI RESMI</h3>
                <p class="text-sm font-semibold text-kerjaku-primary mt-1">Periode: {{ \Carbon\Carbon::parse($payroll->period . '-01')->translatedFormat('F Y') }}</p>
            </div>
        </div>

        <!-- Metadata / Employee Details Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-50 border border-slate-100 rounded-2xl p-6 mb-8 text-sm text-slate-700">
            <div class="space-y-2">
                <div class="flex justify-between md:justify-start">
                    <span class="font-semibold text-slate-400 w-32 block shrink-0">Nama Karyawan</span>
                    <span class="font-bold text-slate-800">: {{ $payroll->employee->name }}</span>
                </div>
                <div class="flex justify-between md:justify-start">
                    <span class="font-semibold text-slate-400 w-32 block shrink-0">NIK Karyawan</span>
                    <span class="font-bold text-slate-800">: {{ $payroll->employee->employee_code }}</span>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between md:justify-start">
                    <span class="font-semibold text-slate-400 w-32 block shrink-0">Departemen</span>
                    <span class="font-bold text-slate-800">: {{ $payroll->employee->department ? $payroll->employee->department->name : '-' }}</span>
                </div>
                <div class="flex justify-between md:justify-start">
                    <span class="font-semibold text-slate-400 w-32 block shrink-0">Jabatan</span>
                    <span class="font-bold text-slate-800">: {{ $payroll->employee->position ? $payroll->employee->position->name : '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Earnings and Deductions Columns -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 align-top">
            <!-- 1. Earnings Column -->
            <div class="border border-slate-100 rounded-2xl overflow-hidden shadow-sm flex flex-col h-full bg-white">
                <div class="bg-slate-800 text-white px-5 py-3 font-bold text-xs uppercase tracking-wider">
                    A. Penerimaan (Earnings)
                </div>
                <div class="p-5 flex-1 space-y-4">
                    <!-- Gaji Pokok -->
                    <div class="flex justify-between items-center text-sm">
                        <span class="font-semibold text-slate-500">Gaji Pokok</span>
                        <span class="font-bold text-slate-800">Rp {{ number_format($payroll->basic_salary, 0, ',', '.') }}</span>
                    </div>

                    <!-- Tunjangan Details -->
                    @php
                        $allowances = $payroll->details->where('type', 'allowance');
                    @endphp
                    @foreach($allowances as $detail)
                        <div class="flex justify-between items-center text-sm border-t border-slate-50 pt-3">
                            <span class="font-semibold text-slate-500">{{ $detail->name }}</span>
                            <span class="font-bold text-slate-800">Rp {{ number_format($detail->amount, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
                <!-- Earning Subtotal -->
                <div class="bg-emerald-50 px-5 py-3.5 border-t border-slate-100 flex justify-between items-center text-xs font-bold text-emerald-800">
                    <span>Subtotal Penerimaan</span>
                    <span>Rp {{ number_format($payroll->basic_salary + $payroll->allowances, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- 2. Deductions Column -->
            <div class="border border-slate-100 rounded-2xl overflow-hidden shadow-sm flex flex-col h-full bg-white">
                <div class="bg-slate-800 text-white px-5 py-3 font-bold text-xs uppercase tracking-wider">
                    B. Potongan (Deductions)
                </div>
                <div class="p-5 flex-1 space-y-4">
                    @php
                        $deductions = $payroll->details->where('type', 'deduction');
                    @endphp
                    @forelse($deductions as $detail)
                        <div class="flex justify-between items-center text-sm {{ !$loop->first ? 'border-t border-slate-50 pt-3' : '' }}">
                            <span class="font-semibold text-rose-500">{{ $detail->name }}</span>
                            <span class="font-bold text-rose-600">Rp {{ number_format($detail->amount, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <div class="text-center py-6 text-slate-400 text-xs italic font-medium">
                            Tidak ada potongan gaji pada bulan ini.
                        </div>
                    @endforelse
                </div>
                <!-- Deduction Subtotal -->
                <div class="bg-rose-50 px-5 py-3.5 border-t border-slate-100 flex justify-between items-center text-xs font-bold text-rose-800">
                    <span>Subtotal Potongan</span>
                    <span>Rp {{ number_format($payroll->deductions, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Net Salary Summary Block -->
        <div class="bg-slate-800 text-white rounded-2xl p-6 mb-12 flex flex-col sm:flex-row justify-between items-center shadow-md">
            <div>
                <h4 class="font-extrabold text-base uppercase tracking-wider text-white/90">Gaji Bersih Diterima (Net Salary)</h4>
                <p class="text-xs text-white/70 mt-1 font-semibold">Total A. Penerimaan dikurangi Total B. Potongan</p>
            </div>
            <div class="text-center sm:text-right mt-4 sm:mt-0">
                <span class="text-3xl font-extrabold text-white tracking-wide">
                    Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <!-- Signature/Approval Block -->
        <div class="grid grid-cols-2 gap-8 text-center text-sm text-slate-600 pt-6">
            <div class="flex flex-col justify-between h-32">
                <span>Penerima,</span>
                <div class="space-y-1">
                    <span class="font-bold text-slate-800 border-b border-slate-300 pb-1 px-8 inline-block">{{ $payroll->employee->name }}</span>
                    <span class="block text-[10px] text-slate-400 font-semibold">Karyawan</span>
                </div>
            </div>
            <div class="flex flex-col justify-between h-32">
                <span>Disahkan Oleh,</span>
                <div class="space-y-1">
                    <span class="font-bold text-slate-800 border-b border-slate-300 pb-1 px-8 inline-block">
                        {{ $payroll->approvedByHrd ? $payroll->approvedByHrd->name : 'Divisi HRD KerjaKu' }}
                    </span>
                    <span class="block text-[10px] text-slate-400 font-semibold">Admin HRD Utama</span>
                </div>
            </div>
        </div>

        <!-- Footnote (Only shown in print/PDF) -->
        <div class="hidden print:block text-[10px] text-center text-slate-400 border-t border-dashed border-slate-200 mt-12 pt-4">
            Dokumen ini dicetak otomatis secara resmi oleh sistem KerjaKu HRIS. Valid dan sah tanpa memerlukan cap basah.
        </div>
    </div>
</body>
</html>
