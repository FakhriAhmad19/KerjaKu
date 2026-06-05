<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            @if(Auth::user()->isAdminHrd())
                {{ __('Kelola Payroll & Gaji Karyawan') }}
            @else
                {{ __('Riwayat Slip Gaji Saya') }}
            @endif
        </h2>
    </x-slot>

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="p-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-xl flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-100 border border-rose-200 text-rose-800 rounded-xl flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Admin Action Panels: Bulk Generator & Search filters -->
            @if(Auth::user()->isAdminHrd() || Auth::user()->isDirektur())
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Bulk Generator Card -->
                    @if(Auth::user()->isAdminHrd())
                        <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral p-6">
                            <h3 class="font-bold text-slate-800 text-base mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-kerjaku-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                Generate Payroll Bulanan
                            </h3>
                            <form method="POST" action="{{ route('payrolls.generate') }}" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="gen_period" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pilih Bulan & Tahun</label>
                                    <input type="month" name="period" id="gen_period" 
                                           value="{{ date('Y-m') }}" 
                                           required
                                           class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 text-slate-700 font-semibold shadow-sm transition">
                                </div>
                                <button type="submit" class="w-full py-2.5 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold rounded-xl text-xs uppercase tracking-wider shadow-sm transition transform hover:scale-[1.01] flex justify-center items-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span>Generate Draft Gaji</span>
                                </button>
                            </form>
                            <p class="mt-3 text-[10px] text-slate-400 font-medium leading-relaxed">Proses ini akan mengalkulasi gaji pokok, tunjangan, serta memotong otomatis keterlambatan (Rp 50rb) & mangkir (Rp 100rb) dari log absensi karyawan terkait.</p>
                        </div>
                    @endif

                    <!-- Filters Card -->
                    <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral p-6 {{ Auth::user()->isAdminHrd() ? 'lg:col-span-2' : 'lg:col-span-3' }}">
                        <h3 class="font-bold text-slate-800 text-base mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-kerjaku-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                            Filter Pencarian
                        </h3>
                        <form method="GET" action="{{ route('payrolls.index') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4 items-end">
                            <div>
                                <label for="search" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Cari Karyawan</label>
                                <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                       placeholder="Nama / NIK..." 
                                       class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2 text-slate-700 font-semibold shadow-sm transition">
                            </div>

                            <div>
                                <label for="period" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Periode Penggajian</label>
                                <input type="month" name="period" id="period" value="{{ request('period') }}" 
                                       class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2 text-slate-700 font-semibold shadow-sm transition">
                            </div>

                            <div>
                                <label for="status" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Status Pembayaran</label>
                                <select name="status" id="status" 
                                        class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2 text-slate-700 font-semibold shadow-sm transition">
                                    <option value="">Semua Status</option>
                                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft (Belum Dibayar)</option>
                                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid (Telah Dibayar)</option>
                                </select>
                            </div>

                            <div class="flex space-x-2">
                                <button type="submit" class="flex-1 py-2 px-4 bg-slate-800 hover:bg-opacity-95 text-white font-bold rounded-xl text-xs uppercase tracking-wider shadow-sm transition transform hover:scale-[1.01]">
                                    Cari
                                </button>
                                <a href="{{ route('payrolls.index') }}" class="py-2 px-4 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl text-xs uppercase tracking-wider shadow-sm transition flex justify-center items-center">
                                    Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Payroll List Table Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral overflow-hidden">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-500">
                            <thead class="text-xs text-slate-700 uppercase bg-slate-50/50 border-b border-kerjaku-neutral">
                                <tr>
                                    <th scope="col" class="px-6 py-4 font-bold">Periode</th>
                                    @if(Auth::user()->isAdminHrd() || Auth::user()->isDirektur())
                                        <th scope="col" class="px-6 py-4 font-bold">Karyawan</th>
                                    @endif
                                    <th scope="col" class="px-6 py-4 font-bold">Gaji Pokok</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Tunjangan</th>
                                    <th scope="col" class="px-6 py-4 font-bold text-rose-600">Potongan</th>
                                    <th scope="col" class="px-6 py-4 font-bold text-slate-800">Gaji Bersih</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Status</th>
                                    <th scope="col" class="px-6 py-4 font-bold text-center">Aksi / Slip</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kerjaku-neutral">
                                @forelse ($payrolls as $pay)
                                    <tr class="hover:bg-kerjaku-bg/20 transition duration-150 align-middle">
                                        <!-- Periode -->
                                        <td class="px-6 py-4 font-bold text-slate-800">
                                            {{ \Carbon\Carbon::parse($pay->period . '-01')->translatedFormat('F Y') }}
                                        </td>
                                        
                                        <!-- Karyawan (Admin HRD & Direktur) -->
                                        @if(Auth::user()->isAdminHrd() || Auth::user()->isDirektur())
                                            <td class="px-6 py-4">
                                                <div class="font-bold text-slate-800">{{ $pay->employee->name }}</div>
                                                <div class="text-xs text-slate-400 font-semibold">NIK: {{ $pay->employee->employee_code }}</div>
                                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                                                    {{ $pay->employee->department ? $pay->employee->department->name : '-' }}
                                                </div>
                                            </td>
                                        @endif

                                        <!-- Gaji Pokok -->
                                        <td class="px-6 py-4 font-semibold text-slate-600">
                                            Rp {{ number_format($pay->basic_salary, 0, ',', '.') }}
                                        </td>

                                        <!-- Tunjangan -->
                                        <td class="px-6 py-4 font-semibold text-emerald-600">
                                            Rp {{ number_format($pay->allowances, 0, ',', '.') }}
                                        </td>

                                        <!-- Potongan -->
                                        <td class="px-6 py-4 font-semibold text-rose-600">
                                            Rp {{ number_format($pay->deductions, 0, ',', '.') }}
                                        </td>

                                        <!-- Gaji Bersih -->
                                        <td class="px-6 py-4 font-extrabold text-slate-800">
                                            Rp {{ number_format($pay->net_salary, 0, ',', '.') }}
                                        </td>

                                        <!-- Status -->
                                        <td class="px-6 py-4">
                                            @if($pay->status === 'draft')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                                    Draft
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                    Paid (Lunas)
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Aksi / Slip -->
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center space-x-2">
                                                <!-- Action for HRD & Direktur -->
                                                @if(Auth::user()->isAdminHrd() || Auth::user()->isDirektur())
                                                    @if(Auth::user()->isAdminHrd() && $pay->status === 'draft')
                                                        <form action="{{ route('payrolls.pay', $pay) }}" method="POST" class="inline-block" onsubmit="return confirm('Konfirmasi pembayaran gaji bulan ini?')">
                                                            @csrf
                                                            <button type="submit" class="inline-flex items-center px-2.5 py-1.5 bg-emerald-50 text-emerald-700 hover:bg-emerald-500 hover:text-white border border-emerald-200/60 text-xs font-bold rounded-lg transition shadow-sm space-x-1">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                                                <span>Bayar</span>
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('payrolls.destroy', $pay) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus draft payroll ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="inline-flex items-center px-2.5 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-500 hover:text-white border border-rose-200/60 text-xs font-bold rounded-lg transition shadow-sm space-x-1">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                                <span>Hapus</span>
                                                            </button>
                                                        </form>
                                                    @elseif(Auth::user()->isAdminHrd() && $pay->status === 'paid')
                                                        <!-- Kirim Email (Only for paid payrolls) -->
                                                        <form action="{{ route('payrolls.send-email', $pay) }}" method="POST" class="inline-block">
                                                            @csrf
                                                            <button type="submit" class="inline-flex items-center px-2.5 py-1.5 bg-blue-50 text-blue-700 hover:bg-blue-500 hover:text-white border border-blue-200/60 text-xs font-bold rounded-lg transition shadow-sm space-x-1">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                                                <span>Kirim Email</span>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    
                                                    <!-- Preview / Print (Always allowed for HRD & Direktur) -->
                                                    <a href="{{ route('payrolls.slip', $pay) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-lg transition shadow-sm space-x-1">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                                        <span>Preview Slip</span>
                                                    </a>
                                                @else
                                                    <!-- Action for Employee -->
                                                    <a href="{{ route('payrolls.slip', $pay) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-kerjaku-primary hover:bg-opacity-90 text-white text-xs font-bold rounded-lg transition shadow-sm space-x-1">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                                        <span>Cetak Slip Gaji</span>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ (Auth::user()->isAdminHrd() || Auth::user()->isDirektur()) ? 8 : 7 }}" class="px-6 py-12 text-center text-slate-400">
                                            <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 8h6m-6 4h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            Belum ada catatan payroll yang diterbitkan untuk ditampilkan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination & Export -->
                    <div class="mt-6 flex justify-between items-center">
                        <div>
                            {{ $payrolls->links() }}
                        </div>
                        @if(Auth::user()->isAdminHrd() || Auth::user()->isDirektur())
                            <div class="flex space-x-2">
                                <a href="{{ route('payrolls.report-pdf', request()->all()) }}" class="inline-flex items-center px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-sm transform hover:scale-105">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                    Laporan PDF
                                </a>
                                @if(Auth::user()->isAdminHrd())
                                    <a href="{{ route('payrolls.export', request()->all()) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-sm transform hover:scale-105">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        Ekspor CSV
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
