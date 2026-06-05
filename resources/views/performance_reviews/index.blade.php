<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            @if(Auth::user()->isAdminHrd())
                {{ __('Kelola Penilaian Kinerja (KPI) Perusahaan') }}
            @elseif(Auth::user()->isManager())
                {{ __('Penilaian Kinerja (KPI) Divisi') }}
            @else
                {{ __('Penilaian Kinerja (KPI) Saya') }}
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

            <!-- Filters Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral p-6">
                <form method="GET" action="{{ route('performance-reviews.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <!-- Search Input (Only for Admin/Manager) -->
                    @if(!Auth::user()->isKaryawan())
                        <div class="md:col-span-2">
                            <label for="search" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Cari Karyawan</label>
                            <div class="relative">
                                <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                       placeholder="Nama / NIK..." 
                                       class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 pl-3 pr-10 text-slate-700 font-semibold shadow-sm transition">
                                @if(request('search'))
                                    <a href="{{ route('performance-reviews.index', request()->except('search')) }}" class="absolute right-3 top-3 text-slate-400 hover:text-slate-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Period Filter -->
                    <div class="{{ Auth::user()->isKaryawan() ? 'md:col-span-2' : '' }}">
                        <label for="period" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Periode Evaluasi</label>
                        <input type="month" name="period" id="period" value="{{ request('period') }}" 
                               class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2 text-slate-700 font-semibold shadow-sm transition">
                    </div>

                    <!-- Buttons -->
                    <div class="flex space-x-2">
                        <button type="submit" class="flex-1 py-2 px-4 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold rounded-xl text-xs uppercase tracking-wider shadow-sm transition transform hover:scale-[1.02] flex justify-center items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <span>Filter</span>
                        </button>
                        <a href="{{ route('performance-reviews.index') }}" class="py-2 px-4 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl text-xs uppercase tracking-wider shadow-sm transition flex justify-center items-center">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Table List -->
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral overflow-hidden">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-500">
                            <thead class="text-xs text-slate-700 uppercase bg-slate-50/50 border-b border-kerjaku-neutral">
                                <tr>
                                    <th scope="col" class="px-6 py-4 font-bold">Periode</th>
                                    @if(!Auth::user()->isKaryawan())
                                        <th scope="col" class="px-6 py-4 font-bold">Karyawan</th>
                                        <th scope="col" class="px-6 py-4 font-bold">Divisi</th>
                                    @endif
                                    <th scope="col" class="px-6 py-4 font-bold">Skor KPI</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Grade</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Catatan Ulasan (Notes)</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Penilai (Reviewer)</th>
                                    @if(!Auth::user()->isKaryawan())
                                        <th scope="col" class="px-6 py-4 font-bold text-center">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kerjaku-neutral">
                                @forelse ($performanceReviews as $review)
                                    <tr class="hover:bg-kerjaku-bg/20 transition duration-150 align-top">
                                        <!-- Periode -->
                                        <td class="px-6 py-4 font-bold text-slate-800">
                                            {{ \Carbon\Carbon::parse($review->period . '-01')->translatedFormat('F Y') }}
                                        </td>
                                        
                                        <!-- Karyawan & Divisi (Admin/Manager only) -->
                                        @if(!Auth::user()->isKaryawan())
                                            <td class="px-6 py-4">
                                                <div class="font-bold text-slate-800">{{ $review->employee->name }}</div>
                                                <div class="text-xs text-slate-400 font-semibold">NIK: {{ $review->employee->employee_code }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="font-semibold text-slate-700 text-xs uppercase tracking-wider">
                                                    {{ $review->employee->department ? $review->employee->department->name : '-' }}
                                                </div>
                                                <div class="text-[10px] text-slate-400 font-medium">
                                                    {{ $review->employee->position ? $review->employee->position->name : '-' }}
                                                </div>
                                            </td>
                                        @endif

                                        <!-- KPI Score -->
                                        <td class="px-6 py-4 font-extrabold text-slate-800 text-lg">
                                            {{ number_format($review->kpi_score, 1) }}
                                        </td>

                                        <!-- Grade -->
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold {{ $review->grade_badge_class }}">
                                                {{ $review->grade }}
                                            </span>
                                        </td>

                                        <!-- Notes -->
                                        <td class="px-6 py-4 max-w-xs text-xs font-medium text-slate-500 whitespace-pre-line leading-relaxed">
                                            {{ $review->notes ?? '-' }}
                                        </td>

                                        <!-- Reviewer -->
                                        <td class="px-6 py-4 font-semibold text-slate-700">
                                            {{ $review->reviewer ? $review->reviewer->name : 'N/A' }}
                                        </td>

                                        <!-- Aksi (Manager/HRD only) -->
                                        @if(!Auth::user()->isKaryawan())
                                            <td class="px-6 py-4 text-center">
                                                @php
                                                    $canManage = false;
                                                    if (Auth::user()->isAdminHrd()) {
                                                        $canManage = true;
                                                    } elseif (Auth::user()->isManager()) {
                                                        // Can manage only if in same department and not self review
                                                        if ($review->employee->department_id === Auth::user()->employee->department_id && $review->employee_id !== Auth::user()->employee->id) {
                                                            $canManage = true;
                                                        }
                                                    }
                                                @endphp

                                                @if($canManage)
                                                    <div class="flex items-center justify-center space-x-2">
                                                        <a href="{{ route('performance-reviews.edit', $review) }}" class="inline-flex items-center px-2.5 py-1.5 bg-amber-50 text-amber-700 hover:bg-amber-500 hover:text-white border border-amber-200/60 text-xs font-bold rounded-lg transition shadow-sm space-x-1">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                            <span>Edit</span>
                                                        </a>
                                                        <form action="{{ route('performance-reviews.destroy', $review) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus penilaian kinerja ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="inline-flex items-center px-2.5 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-500 hover:text-white border border-rose-200/60 text-xs font-bold rounded-lg transition shadow-sm space-x-1">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                                <span>Hapus</span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <span class="text-xs text-slate-400 italic font-semibold">Terkunci</span>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ Auth::user()->isKaryawan() ? 5 : 7 }}" class="px-6 py-12 text-center text-slate-400">
                                            <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Belum ada catatan evaluasi kinerja KPI untuk ditampilkan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 flex justify-between items-center">
                        <div>
                            {{ $performanceReviews->links() }}
                        </div>
                        @if(!Auth::user()->isKaryawan())
                            <a href="{{ route('performance-reviews.create') }}" class="inline-flex items-center px-4 py-2.5 bg-kerjaku-primary border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-wider hover:bg-opacity-95 shadow-sm transition ease-in-out duration-150 transform hover:scale-105">
                                + Beri Penilaian KPI
                            </a>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
