<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            @if(Auth::user()->isAdminHrd())
                {{ __('Kelola Cuti & Izin Perusahaan') }}
            @elseif(Auth::user()->isManager())
                {{ __('Persetujuan Cuti & Izin Divisi') }}
            @else
                {{ __('Permohonan Cuti & Izin Saya') }}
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

            @if($errors->any())
                <div class="p-4 bg-rose-100 border border-rose-200 text-rose-800 rounded-xl shadow-sm">
                    <div class="flex items-center mb-2">
                        <svg class="w-5 h-5 mr-3 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-sm font-bold">Terjadi Kesalahan Validasi:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs font-semibold pl-8 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Filters Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral p-6">
                <form method="GET" action="{{ route('leave-requests.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <!-- Search Input (Only for Admin/Manager) -->
                    @if(!Auth::user()->isKaryawan())
                        <div class="md:col-span-1">
                            <label for="search" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Cari Karyawan</label>
                            <div class="relative">
                                <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                       placeholder="Nama / NIK..." 
                                       class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 pl-3 pr-10 text-slate-700 font-semibold shadow-sm transition">
                                @if(request('search'))
                                    <a href="{{ route('leave-requests.index', request()->except('search')) }}" class="absolute right-3 top-3 text-slate-400 hover:text-slate-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Date Start -->
                    <div>
                        <label for="date_start" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Mulai Tanggal</label>
                        <input type="date" name="date_start" id="date_start" value="{{ request('date_start') }}" 
                               class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2 text-slate-700 font-semibold shadow-sm transition">
                    </div>

                    <!-- Date End -->
                    <div>
                        <label for="date_end" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Sampai Tanggal</label>
                        <input type="date" name="date_end" id="date_end" value="{{ request('date_end') }}" 
                               class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2 text-slate-700 font-semibold shadow-sm transition">
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Status Pengajuan</label>
                        <select name="status" id="status" 
                                class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2 text-slate-700 font-semibold shadow-sm transition">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved_manager" {{ request('status') === 'approved_manager' ? 'selected' : '' }}>Disetujui Manager</option>
                            <option value="approved_hrd" {{ request('status') === 'approved_hrd' ? 'selected' : '' }}>Disetujui HRD</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="flex space-x-2 {{ Auth::user()->isKaryawan() ? 'md:col-span-1' : '' }}">
                        <button type="submit" class="flex-1 py-2 px-4 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold rounded-xl text-sm shadow-sm transition transform hover:scale-[1.02] flex justify-center items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <span>Filter</span>
                        </button>
                        <a href="{{ route('leave-requests.index') }}" class="py-2 px-4 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl text-sm shadow-sm transition flex justify-center items-center">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral overflow-hidden">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-500">
                            <thead class="text-xs text-slate-700 uppercase bg-slate-50/50 border-b border-kerjaku-neutral">
                                <tr>
                                    @if(!Auth::user()->isKaryawan())
                                        <th scope="col" class="px-6 py-4 font-bold">Karyawan</th>
                                    @endif
                                    <th scope="col" class="px-6 py-4 font-bold">Tanggal Mulai</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Tanggal Selesai</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Durasi</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Alasan Pengajuan</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Status</th>
                                    <th scope="col" class="px-6 py-4 font-bold text-center">Persetujuan / Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kerjaku-neutral">
                                @forelse ($leaveRequests as $leave)
                                    <tr class="hover:bg-kerjaku-bg/20 transition duration-150 align-top">
                                        <!-- Karyawan (Admin/Manager only) -->
                                        @if(!Auth::user()->isKaryawan())
                                            <td class="px-6 py-4">
                                                <div class="font-bold text-slate-800">{{ $leave->employee->name }}</div>
                                                <div class="text-xs text-slate-400 font-semibold">NIK: {{ $leave->employee->employee_code }}</div>
                                                <div class="text-[10px] text-slate-400 uppercase tracking-wider font-bold">
                                                    {{ $leave->employee->department ? $leave->employee->department->name : '-' }}
                                                </div>
                                            </td>
                                        @endif

                                        <!-- Tanggal Mulai -->
                                        <td class="px-6 py-4 font-semibold text-slate-800">
                                            {{ \Carbon\Carbon::parse($leave->start_date)->translatedFormat('d M Y') }}
                                        </td>

                                        <!-- Tanggal Selesai -->
                                        <td class="px-6 py-4 font-semibold text-slate-800">
                                            {{ \Carbon\Carbon::parse($leave->end_date)->translatedFormat('d M Y') }}
                                        </td>

                                        <!-- Durasi -->
                                        <td class="px-6 py-4 font-bold text-slate-700">
                                            @php
                                                $days = \Carbon\Carbon::parse($leave->start_date)->diffInDays(\Carbon\Carbon::parse($leave->end_date)) + 1;
                                            @endphp
                                            {{ $days }} Hari
                                        </td>

                                        <!-- Alasan Pengajuan -->
                                        <td class="px-6 py-4 max-w-xs">
                                            <p class="text-slate-600 font-medium text-xs whitespace-pre-line">{{ $leave->reason }}</p>
                                        </td>

                                        <!-- Status -->
                                        <td class="px-6 py-4">
                                            @if($leave->status === 'pending')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                                    Pending
                                                </span>
                                            @elseif($leave->status === 'approved_manager')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">
                                                    Disetujui Manager
                                                </span>
                                            @elseif($leave->status === 'approved_hrd')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                    Disetujui HRD (Final)
                                                </span>
                                            @elseif($leave->status === 'rejected')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">
                                                    Ditolak
                                                </span>
                                            @endif

                                            <!-- Tampilkan Info Penolak/Penyetuju -->
                                            @if($leave->status === 'rejected' && $leave->reject_reason)
                                                <div class="mt-2 text-[11px] text-rose-600 font-semibold bg-rose-50 p-2 rounded-lg border border-rose-100 max-w-xs">
                                                    <span class="block uppercase font-bold text-[9px] tracking-wider mb-0.5">Alasan Penolakan:</span>
                                                    {{ $leave->reject_reason }}
                                                </div>
                                            @endif
                                        </td>

                                        <!-- Persetujuan / Tindakan -->
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col space-y-1.5 justify-center items-stretch text-xs">
                                                <!-- Karyawan / Pemohon view -->
                                                @if(Auth::user()->isKaryawan() || (Auth::user()->isManager() && $leave->employee_id === Auth::user()->employee->id))
                                                    <div class="text-[10px] text-slate-400 font-medium space-y-1">
                                                        <div>Manager: 
                                                            @if($leave->approvedByManager)
                                                                <span class="text-emerald-600 font-bold">✔️ {{ $leave->approvedByManager->name }}</span>
                                                            @elseif($leave->status === 'rejected' && !$leave->approved_by_hrd_id)
                                                                <span class="text-rose-600 font-bold">❌ Ditolak</span>
                                                            @else
                                                                <span class="italic text-slate-400">Menunggu...</span>
                                                            @endif
                                                        </div>
                                                        <div>HRD Final: 
                                                            @if($leave->approvedByHrd)
                                                                <span class="text-emerald-600 font-bold">✔️ {{ $leave->approvedByHrd->name }}</span>
                                                            @elseif($leave->status === 'rejected' && $leave->approved_by_hrd_id)
                                                                <span class="text-rose-600 font-bold">❌ Ditolak</span>
                                                            @else
                                                                <span class="italic text-slate-400">Menunggu...</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endif

                                                <!-- Manager Action -->
                                                @if(Auth::user()->isManager() && $leave->employee_id !== Auth::user()->employee->id)
                                                    @if($leave->status === 'pending' && $leave->employee->department_id === Auth::user()->employee->department_id)
                                                        <form action="{{ route('leave-requests.approve', $leave) }}" method="POST" class="inline-block w-full">
                                                            @csrf
                                                            <button type="submit" class="w-full inline-flex justify-center items-center px-2.5 py-1.5 bg-emerald-50 text-emerald-700 hover:bg-emerald-500 hover:text-white border border-emerald-200/60 text-xs font-bold rounded-lg transition shadow-sm space-x-1">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                                                <span>Setujui (Manager)</span>
                                                            </button>
                                                        </form>
                                                        <button type="button" 
                                                                onclick="openRejectModal({{ $leave->id }}, '{{ route('leave-requests.reject', $leave) }}', '{{ addslashes($leave->employee->name) }}')"
                                                                class="w-full inline-flex justify-center items-center px-2.5 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-500 hover:text-white border border-rose-200/60 text-xs font-bold rounded-lg transition shadow-sm space-x-1">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                            <span>Tolak</span>
                                                        </button>
                                                    @else
                                                        <div class="text-[10px] text-slate-400 text-center font-semibold italic">
                                                            @if($leave->status === 'approved_manager')
                                                                Telah Anda setujui. Menunggu HRD.
                                                            @elseif($leave->status === 'approved_hrd')
                                                                Selesai disetujui HRD.
                                                            @elseif($leave->status === 'rejected')
                                                                Ditolak.
                                                            @else
                                                                Di luar wewenang.
                                                            @endif
                                                        </div>
                                                    @endif
                                                @endif

                                                <!-- Admin HRD Action -->
                                                @if(Auth::user()->isAdminHrd())
                                                    @if(in_array($leave->status, ['pending', 'approved_manager']))
                                                        <!-- HRD Can approve directly -->
                                                        <form action="{{ route('leave-requests.approve', $leave) }}" method="POST" class="inline-block w-full">
                                                            @csrf
                                                            <button type="submit" class="w-full inline-flex justify-center items-center px-2.5 py-1.5 bg-emerald-50 text-emerald-700 hover:bg-emerald-500 hover:text-white border border-emerald-200/60 text-xs font-bold rounded-lg transition shadow-sm space-x-1">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                                                <span>Setujui Final (HRD)</span>
                                                            </button>
                                                        </form>
                                                        <button type="button" 
                                                                onclick="openRejectModal({{ $leave->id }}, '{{ route('leave-requests.reject', $leave) }}', '{{ addslashes($leave->employee->name) }}')"
                                                                class="w-full inline-flex justify-center items-center px-2.5 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-500 hover:text-white border border-rose-200/60 text-xs font-bold rounded-lg transition shadow-sm space-x-1">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                            <span>Tolak Final</span>
                                                        </button>
                                                    @else
                                                        <div class="text-[10px] text-slate-400 text-center font-semibold italic">
                                                            @if($leave->status === 'approved_hrd')
                                                                Selesai disetujui secara final.
                                                            @else
                                                                Selesai ditolak.
                                                            @endif
                                                        </div>
                                                    @endif
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ Auth::user()->isKaryawan() ? 6 : 7 }}" class="px-6 py-12 text-center text-slate-400">
                                            <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            Belum ada log permohonan cuti / izin yang ditemukan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div>
                            {{ $leaveRequests->links() }}
                        </div>
                        <div class="flex items-center space-x-2">
                            @if(!Auth::user()->isKaryawan())
                                <a href="{{ route('leave-requests.export', request()->all()) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-sm transform hover:scale-105">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Ekspor CSV
                                </a>
                            @endif
                            @if(Auth::user()->isKaryawan() || Auth::user()->isManager())
                                <a href="{{ route('leave-requests.create') }}" class="inline-flex items-center px-4 py-2.5 bg-kerjaku-primary border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-wider hover:bg-opacity-95 shadow-sm transition ease-in-out duration-150 transform hover:scale-105">
                                    + Ajukan Cuti / Izin
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Reject Reason Dialog Modal -->
    <div id="reject-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all duration-300">
        <div class="relative w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-100 flex flex-col">
            <form id="reject-form" method="POST" action="">
                @csrf
                <!-- Modal Header -->
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-slate-800 text-base">Tolak Pengajuan Cuti</h3>
                        <p class="text-xs text-slate-400 font-semibold mt-0.5" id="reject-employee-name">Nama Pemohon</p>
                    </div>
                    <button type="button" onclick="closeRejectModal()" class="text-slate-400 hover:text-slate-600 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <!-- Modal Body -->
                <div class="p-6 space-y-4">
                    <div>
                        <label for="reject_reason" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Alasan Penolakan</label>
                        <textarea name="reject_reason" id="reject_reason" required rows="4" 
                                  placeholder="Tulis alasan penolakan secara rinci agar karyawan memahaminya..." 
                                  class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 text-slate-700 font-semibold shadow-sm transition"></textarea>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end space-x-3">
                    <button type="button" onclick="closeRejectModal()" class="px-5 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold rounded-xl text-sm transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-rose-500 hover:bg-rose-600 text-white font-bold rounded-xl text-sm transition shadow-sm">
                        Kirim Penolakan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JS Helper for Modal -->
    <script>
        function openRejectModal(id, actionUrl, employeeName) {
            const modal = document.getElementById('reject-modal');
            const form = document.getElementById('reject-form');
            const nameSpan = document.getElementById('reject-employee-name');
            const textarea = document.getElementById('reject_reason');
            
            form.action = actionUrl;
            nameSpan.textContent = `Pemohon: ${employeeName}`;
            textarea.value = ''; // Reset input
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            textarea.focus();
        }

        function closeRejectModal() {
            const modal = document.getElementById('reject-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Close on backdrop click
        document.getElementById('reject-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeRejectModal();
            }
        });
    </script>
</x-app-layout>
