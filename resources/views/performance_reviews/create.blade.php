<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Beri Evaluasi Kinerja (KPI)') }}
            </h2>
            <a href="{{ route('performance-reviews.index') }}" class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-xl shadow-sm transition">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if(session('error'))
                <div class="mb-6 p-4 bg-rose-100 border border-rose-200 text-rose-800 rounded-xl flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-rose-100 border border-rose-200 text-rose-800 rounded-xl shadow-sm">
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

            <!-- Form Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral overflow-hidden">
                <div class="bg-gradient-to-r from-kerjaku-primary to-kerjaku-secondary/60 px-8 py-6 text-white flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold">Form Penilaian KPI Karyawan</h3>
                        <p class="text-sm text-white/95 mt-0.5 font-medium">Beri ulasan dan skor kinerja secara objektif.</p>
                    </div>
                    <div class="bg-white/20 p-2.5 rounded-xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <div class="p-8">
                    <form method="POST" action="{{ route('performance-reviews.store') }}" class="space-y-6">
                        @csrf

                        <!-- Employee Selection -->
                        <div>
                            <label for="employee_id" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pilih Karyawan</label>
                            <select name="employee_id" id="employee_id" required 
                                    class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 text-slate-700 font-semibold shadow-sm transition">
                                <option value="">-- Pilih Anggota Staf --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->name }} (NIK: {{ $emp->employee_code }}) - {{ $emp->position ? $emp->position->name : '-' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Period YYYY-MM -->
                            <div>
                                <label for="period" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Periode Penilaian (Bulan & Tahun)</label>
                                <input type="month" name="period" id="period" 
                                       value="{{ old('period', date('Y-m')) }}" 
                                       required
                                       class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 text-slate-700 font-semibold shadow-sm transition">
                            </div>

                            <!-- Score 0-100 -->
                            <div>
                                <label for="kpi_score" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Skor KPI (0.0 - 100.0)</label>
                                <div class="flex items-center space-x-4">
                                    <input type="range" id="score_range" min="0" max="100" step="0.5" value="{{ old('kpi_score', '80') }}" 
                                           class="w-full accent-kerjaku-primary transition">
                                    <input type="number" name="kpi_score" id="kpi_score" min="0" max="100" step="0.1" 
                                           value="{{ old('kpi_score', '80') }}" 
                                           required
                                           class="w-24 bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 text-center text-slate-800 font-bold shadow-sm transition">
                                </div>
                            </div>
                        </div>

                        <!-- Notes / Feedback -->
                        <div>
                            <label for="notes" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Catatan Evaluasi / Feedback</label>
                            <textarea name="notes" id="notes" rows="6" 
                                      placeholder="Tuliskan umpan balik yang membangun, kelebihan kerja karyawan, maupun aspek-aspek penting yang perlu diperbaiki..." 
                                      class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 text-slate-700 font-semibold shadow-sm transition">{{ old('notes') }}</textarea>
                            <p class="mt-1 text-[10px] text-slate-400 font-semibold">Feedback yang konstruktif membantu karyawan meningkatkan kinerja mereka di masa depan.</p>
                        </div>

                        <!-- Action buttons -->
                        <div class="pt-4 border-t border-slate-100 flex justify-end space-x-3">
                            <a href="{{ route('performance-reviews.index') }}" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl text-sm transition">
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-2.5 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold rounded-xl text-sm shadow-sm transition transform hover:scale-[1.01]">
                                Simpan Penilaian
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- Sync slider and number inputs -->
    <script>
        const slider = document.getElementById('score_range');
        const numInput = document.getElementById('kpi_score');

        slider.addEventListener('input', function() {
            numInput.value = this.value;
        });

        numInput.addEventListener('input', function() {
            if (this.value >= 0 && this.value <= 100) {
                slider.value = this.value;
            }
        });
    </script>
</x-app-layout>
