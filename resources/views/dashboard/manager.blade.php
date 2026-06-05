<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Dashboard Manager') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Greeting & Stats Overview -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-8 border border-kerjaku-neutral transition-all duration-300 hover:shadow-md">
                <h3 class="text-xl font-bold text-slate-800 mb-2">Selamat Datang, {{ Auth::user()->name }}! 👔</h3>
                <p class="text-slate-500">Anda masuk sebagai Manager untuk Departemen: <span class="font-semibold text-kerjaku-primary">{{ $stats['department_name'] }}</span>.</p>
            </div>

            <!-- Attendance Widget -->
            @include('dashboard.attendance-widget')

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Anggota Tim -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 transform transition duration-300 hover:scale-105">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-semibold tracking-wider uppercase text-slate-500">Anggota Tim</span>
                        <div class="bg-kerjaku-primary/10 text-kerjaku-primary p-2 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ $stats['total_tim'] }}</div>
                    <div class="text-xs mt-2 text-slate-400">Karyawan di divisi Anda</div>
                </div>

                <!-- Tim Aktif -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 transform transition duration-300 hover:scale-105">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-semibold tracking-wider uppercase text-slate-500">Tim Aktif Hari Ini</span>
                        <div class="bg-emerald-50 text-emerald-600 p-2 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ $stats['tim_aktif'] }}</div>
                    <div class="text-xs mt-2 text-slate-400">Status karyawan aktif</div>
                </div>

                <!-- Rata-rata KPI Divisi -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 transform transition duration-300 hover:scale-105">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-semibold tracking-wider uppercase text-slate-500">Rerata KPI Divisi</span>
                        <div class="bg-kerjaku-secondary/20 text-kerjaku-dark p-2 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ number_format($stats['avg_kpi'] ?? 0, 1) }}</div>
                    <div class="text-xs mt-2 text-slate-400">Skala penilaian 0 - 100</div>
                </div>

                <!-- Total Evaluasi KPI -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 transform transition duration-300 hover:scale-105">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-semibold tracking-wider uppercase text-slate-500">Total Evaluasi KPI</span>
                        <div class="bg-amber-50 text-amber-600 p-2 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-800">{{ $stats['total_reviews'] }}</div>
                    <div class="text-xs mt-2 text-slate-400">Jumlah ulasan terdaftar</div>
                </div>
            </div>

            <!-- Pending Approvals Grid -->
            <div x-data="{
                showRejectModal: false,
                rejectUrl: '',
                rejectReason: '',
                openRejectModal(url) {
                    this.rejectUrl = url;
                    this.rejectReason = '';
                    this.showRejectModal = true;
                },
                closeRejectModal() {
                    this.showRejectModal = false;
                }
            }" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- Pending Leaves Card -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 overflow-hidden">
                    <h4 class="font-bold text-slate-800 text-lg flex items-center mb-6 border-b border-slate-100 pb-3">
                        <svg class="w-5 h-5 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Persetujuan Cuti & Izin Pending
                        <span class="ml-2 px-2 py-0.5 text-xs bg-amber-100 text-amber-800 rounded-full font-extrabold">{{ $pendingLeaves->count() }}</span>
                    </h4>

                    @if($pendingLeaves->isEmpty())
                        <div class="flex flex-col items-center justify-center py-12 text-slate-400">
                            <svg class="w-12 h-12 mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-sm font-semibold">Tidak ada pengajuan cuti tertunda.</p>
                        </div>
                    @else
                        <div class="space-y-4 max-h-[400px] overflow-y-auto pr-1">
                            @foreach($pendingLeaves as $leave)
                                <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 flex flex-col justify-between hover:shadow-sm transition duration-150">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <h5 class="font-bold text-slate-800 text-sm">{{ $leave->employee->name }}</h5>
                                            <p class="text-xs text-slate-400 font-mono mt-0.5">{{ $leave->employee->employee_code }}</p>
                                        </div>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 uppercase">
                                            Cuti / Izin
                                        </span>
                                    </div>
                                    <div class="text-xs text-slate-600 space-y-1 mb-4">
                                        <div class="flex items-center">
                                            <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            {{ \Carbon\Carbon::parse($leave->start_date)->locale('id')->translatedFormat('d M Y') }} s.d. {{ \Carbon\Carbon::parse($leave->end_date)->locale('id')->translatedFormat('d M Y') }}
                                        </div>
                                        <div class="flex items-start">
                                            <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                                            <span class="italic font-semibold break-all text-slate-500">"{{ $leave->reason }}"</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2 pt-3 border-t border-slate-200/60 justify-end">
                                        <!-- Approve Action -->
                                        <form method="POST" action="{{ route('leave-requests.approve', $leave->id) }}">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-emerald-700 rounded-xl font-bold text-xs shadow-sm transition duration-150">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                                Setujui
                                            </button>
                                        </form>
                                        <!-- Reject Action Trigger -->
                                        <button type="button" @click="openRejectModal('{{ route('leave-requests.reject', $leave->id) }}')" class="inline-flex items-center px-3 py-1.5 bg-rose-50 border border-rose-100 hover:bg-rose-100 text-rose-700 rounded-xl font-bold text-xs shadow-sm transition duration-150">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            Tolak
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Pending Overtimes Card -->
                <div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm p-6 overflow-hidden">
                    <h4 class="font-bold text-slate-800 text-lg flex items-center mb-6 border-b border-slate-100 pb-3">
                        <svg class="w-5 h-5 mr-2 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Persetujuan Lembur Pending
                        <span class="ml-2 px-2 py-0.5 text-xs bg-violet-100 text-violet-800 rounded-full font-extrabold">{{ $pendingOvertimes->count() }}</span>
                    </h4>

                    @if($pendingOvertimes->isEmpty())
                        <div class="flex flex-col items-center justify-center py-12 text-slate-400">
                            <svg class="w-12 h-12 mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-sm font-semibold">Tidak ada pengajuan lembur tertunda.</p>
                        </div>
                    @else
                        <div class="space-y-4 max-h-[400px] overflow-y-auto pr-1">
                            @foreach($pendingOvertimes as $ot)
                                <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 flex flex-col justify-between hover:shadow-sm transition duration-150">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <h5 class="font-bold text-slate-800 text-sm">{{ $ot->employee->name }}</h5>
                                            <p class="text-xs text-slate-400 font-mono mt-0.5">{{ $ot->employee->employee_code }}</p>
                                        </div>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-violet-100 text-violet-800 uppercase">
                                            Lembur
                                        </span>
                                    </div>
                                    <div class="text-xs text-slate-600 space-y-1 mb-4">
                                        <div class="flex items-center">
                                            <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            {{ \Carbon\Carbon::parse($ot->date)->locale('id')->translatedFormat('d M Y') }}
                                        </div>
                                        <div class="flex items-center">
                                            <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Durasi: <span class="font-bold text-slate-700 ml-1">{{ $ot->duration_hours }} Jam</span>
                                        </div>
                                        <div class="flex items-start">
                                            <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                                            <span class="italic font-semibold break-all text-slate-500">"{{ $ot->reason }}"</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2 pt-3 border-t border-slate-200/60 justify-end">
                                        <!-- Approve Action -->
                                        <form method="POST" action="{{ route('overtime-requests.approve', $ot->id) }}">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-emerald-700 rounded-xl font-bold text-xs shadow-sm transition duration-150">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                                Setujui
                                            </button>
                                        </form>
                                        <!-- Reject Action Trigger -->
                                        <button type="button" @click="openRejectModal('{{ route('overtime-requests.reject', $ot->id) }}')" class="inline-flex items-center px-3 py-1.5 bg-rose-50 border border-rose-100 hover:bg-rose-100 text-rose-700 rounded-xl font-bold text-xs shadow-sm transition duration-150">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            Tolak
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Rejection Modal Backdrop -->
                <div x-show="showRejectModal" 
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     style="display: none;">
                    
                    <!-- Modal Box -->
                    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-100"
                         @click.away="closeRejectModal()"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                        
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <h3 class="text-base font-bold text-slate-800 flex items-center">
                                <svg class="w-5 h-5 text-rose-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                Konfirmasi Penolakan
                            </h3>
                            <button type="button" @click="closeRejectModal()" class="text-slate-400 hover:text-slate-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                        
                        <!-- Form -->
                        <form method="POST" :action="rejectUrl" class="mt-4 space-y-4">
                            @csrf
                            <div>
                                <label for="reject_reason" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Alasan Penolakan</label>
                                <textarea name="reject_reason" id="reject_reason" required rows="4" 
                                          class="w-full text-sm rounded-xl bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-secondary p-3"
                                          placeholder="Tulis alasan penolakan secara jelas..."
                                          x-model="rejectReason"></textarea>
                            </div>
                            
                            <div class="flex justify-end space-x-2 pt-2">
                                <button type="button" @click="closeRejectModal()" 
                                        class="px-4 py-2 text-xs font-bold bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 transition duration-150">
                                    Batal
                                </button>
                                <button type="submit" 
                                        class="px-4 py-2 text-xs font-bold bg-rose-600 text-white rounded-xl hover:bg-rose-700 transition duration-150 shadow-sm"
                                        :disabled="rejectReason.trim().length < 5">
                                    Tolak Pengajuan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>

             <!-- Features Info -->
             <div class="bg-kerjaku-primary/10 border border-kerjaku-primary/20 rounded-2xl p-6 flex items-start space-x-4">
                 <div class="text-kerjaku-primary mt-1">
                     <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                 </div>
                 <div>
                     <h4 class="font-bold text-slate-800">Menu Persetujuan & Penilaian Aktif</h4>
                     <p class="text-slate-500 text-sm mt-1">Sebagai Manager, Anda dapat menyetujui permohonan Cuti & Izin serta Lembur anggota departemen Anda. Anda juga dapat melakukan ulasan kinerja tim secara berkala di menu Penilaian KPI.</p>
                 </div>
             </div>

        </div>
    </div>
</x-app-layout>
