<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Ajukan Lembur (Overtime)') }}
            </h2>
            <a href="{{ route('overtime-requests.index') }}" class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-xl shadow-sm transition">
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
                        <h3 class="text-lg font-bold">Formulir Pengajuan Lembur</h3>
                        <p class="text-sm text-white/95 mt-0.5">Silakan isi detail permohonan lembur kerja Anda.</p>
                    </div>
                    <div class="bg-white/20 p-2.5 rounded-xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                </div>

                <div class="p-8">
                    <!-- Employee Brief Info -->
                    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between bg-slate-50 border border-slate-100 rounded-xl p-4 space-y-2 md:space-y-0 text-sm">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block">Nama Pemohon</span>
                            <span class="font-bold text-slate-800">{{ $employee->name }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block">NIK</span>
                            <span class="font-semibold text-slate-700">{{ $employee->employee_code }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block">Departemen & Jabatan</span>
                            <span class="font-semibold text-slate-700">
                                {{ $employee->department ? $employee->department->name : '-' }} / 
                                {{ $employee->position ? $employee->position->name : '-' }}
                            </span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('overtime-requests.store') }}" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Date -->
                            <div>
                                <label for="date" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tanggal Lembur</label>
                                <input type="date" name="date" id="date" 
                                       value="{{ old('date', date('Y-m-d')) }}" 
                                       required
                                       class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 text-slate-700 font-semibold shadow-sm transition">
                            </div>

                            <!-- Duration Hours -->
                            <div>
                                <label for="duration_hours" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Durasi Lembur (Jam)</label>
                                <div class="flex space-x-3 items-center">
                                    <input type="range" name="duration_range" id="duration_range" 
                                           min="0.5" max="8.0" step="0.5" value="{{ old('duration_hours', '2.0') }}"
                                           class="w-full accent-kerjaku-primary">
                                    <input type="number" name="duration_hours" id="duration_hours" 
                                           min="0.5" max="8.0" step="0.5" value="{{ old('duration_hours', '2.0') }}"
                                           required
                                           class="w-20 bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 text-center text-slate-800 font-extrabold shadow-sm transition">
                                </div>
                                <p class="mt-1 text-[10px] text-slate-400 font-semibold">Min: 0.5 jam, Max: 8 jam (kelipatan 0.5 jam).</p>
                            </div>
                        </div>

                        <!-- Reason -->
                        <div>
                            <label for="reason" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Alasan Pengajuan Lembur</label>
                            <textarea name="reason" id="reason" required rows="5" 
                                      placeholder="Tuliskan alasan pengajuan lembur Anda secara mendetail (misal: Menyelesaikan modul HRIS, migrasi database produksi, atau membantu support event)..." 
                                      class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 text-slate-700 font-semibold shadow-sm transition">{{ old('reason') }}</textarea>
                            <p class="mt-1 text-[10px] text-slate-400 font-semibold">Harap memberikan deskripsi tugas lembur yang jelas demi mempermudah persetujuan.</p>
                        </div>

                        <!-- Action buttons -->
                        <div class="pt-4 border-t border-slate-100 flex justify-end space-x-3">
                            <a href="{{ route('overtime-requests.index') }}" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl text-sm transition">
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-2.5 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold rounded-xl text-sm shadow-sm transition transform hover:scale-[1.01]">
                                Kirim Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
    
    <!-- Synchronize range and number input -->
    <script>
        const rangeInput = document.getElementById('duration_range');
        const numberInput = document.getElementById('duration_hours');

        rangeInput.addEventListener('input', function() {
            numberInput.value = this.value;
        });

        numberInput.addEventListener('change', function() {
            let val = parseFloat(this.value);
            if (isNaN(val)) val = 2.0;
            if (val < 0.5) val = 0.5;
            if (val > 8.0) val = 8.0;
            
            // Round to nearest 0.5
            val = Math.round(val * 2) / 2;
            
            this.value = val.toFixed(1);
            rangeInput.value = val;
        });
    </script>
</x-app-layout>
