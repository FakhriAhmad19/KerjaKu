<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Ubah Evaluasi Kinerja (KPI)') }}
            </h2>
            <a href="{{ route('performance-reviews.index') }}" class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-xl shadow-sm transition">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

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
                        <h3 class="text-lg font-bold">Ubah Penilaian KPI Karyawan</h3>
                        <p class="text-sm text-white/95 mt-0.5 font-medium">Ubah rincian evaluasi kinerja karyawan terpilih.</p>
                    </div>
                    <div class="bg-white/20 p-2.5 rounded-xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                </div>

                <div class="p-8">
                    <!-- Static Employee & Period Header -->
                    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between bg-slate-50 border border-slate-100 rounded-xl p-4 space-y-2 md:space-y-0 text-sm">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block">Karyawan</span>
                            <span class="font-bold text-slate-800">{{ $performanceReview->employee->name }} (NIK: {{ $performanceReview->employee->employee_code }})</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block">Periode Evaluasi</span>
                            <span class="font-bold text-kerjaku-primary">
                                {{ \Carbon\Carbon::parse($performanceReview->period . '-01')->translatedFormat('F Y') }}
                            </span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('performance-reviews.update', $performanceReview) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Score 0-100 -->
                        <div>
                            <label for="kpi_score" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Skor KPI (0.0 - 100.0)</label>
                            <div class="flex items-center space-x-4">
                                <input type="range" id="score_range" min="0" max="100" step="0.5" value="{{ old('kpi_score', $performanceReview->kpi_score) }}" 
                                       class="w-full accent-kerjaku-primary transition">
                                <input type="number" name="kpi_score" id="kpi_score" min="0" max="100" step="0.1" 
                                       value="{{ old('kpi_score', $performanceReview->kpi_score) }}" 
                                       required
                                       class="w-24 bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 text-center text-slate-800 font-bold shadow-sm transition">
                            </div>
                        </div>

                        <!-- Notes / Feedback -->
                        <div>
                            <label for="notes" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Catatan Evaluasi / Feedback</label>
                            <textarea name="notes" id="notes" rows="6" 
                                      placeholder="Tuliskan umpan balik evaluasi kinerja..." 
                                      class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 text-slate-700 font-semibold shadow-sm transition">{{ old('notes', $performanceReview->notes) }}</textarea>
                            <p class="mt-1 text-[10px] text-slate-400 font-semibold">Feedback yang membangun sangat bermanfaat untuk pertumbuhan karyawan.</p>
                        </div>

                        <!-- Action buttons -->
                        <div class="pt-4 border-t border-slate-100 flex justify-end space-x-3">
                            <a href="{{ route('performance-reviews.index') }}" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl text-sm transition">
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-2.5 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold rounded-xl text-sm shadow-sm transition transform hover:scale-[1.01]">
                                Perbarui Penilaian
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
