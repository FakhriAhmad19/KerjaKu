<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Kirim Pengumuman Baru') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Alert Messages -->
            @if(session('error'))
                <div class="mb-6 p-4 bg-rose-100 border border-rose-200 text-rose-800 rounded-xl flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Main Form Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral overflow-hidden">
                <div class="p-8 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-slate-800">Draft & Siarkan Pesan</h3>
                        <p class="text-xs text-slate-500 mt-1">Kirimkan informasi penting, pengingat, atau berita internal ke target karyawan. Pesan akan terkirim langsung ke panel notifikasi penerima.</p>
                    </div>

                    <form method="POST" action="{{ route('announcements.store') }}" class="space-y-6" x-data="{ targetType: '{{ old('target', 'all') }}' }">
                        @csrf

                        <!-- Judul Pengumuman -->
                        <div>
                            <label for="title" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Judul Pengumuman</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" required autofocus
                                   placeholder="Contoh: Pemberitahuan Hari Libur Nasional / Rilis Fitur Baru..."
                                   class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 px-3 text-slate-700 font-semibold shadow-sm transition">
                            @error('title')
                                <span class="text-rose-600 text-xs mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Kategori & Kebutuhan Prioritas -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="category" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kategori Notifikasi</label>
                                <select name="category" id="category" required
                                        class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 px-3 text-slate-700 font-semibold shadow-sm transition">
                                    <option value="info" {{ old('category') === 'info' ? 'selected' : '' }}>Info Utama (Info)</option>
                                    <option value="penting" {{ old('category') === 'penting' ? 'selected' : '' }}>Penting (Peringatan)</option>
                                    <option value="urgent" {{ old('category') === 'urgent' ? 'selected' : '' }}>Sangat Penting (Urgent & Alert)</option>
                                </select>
                                @error('category')
                                    <span class="text-rose-600 text-xs mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Target Penerima -->
                            <div>
                                <label for="target" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Target Penerima</label>
                                <select name="target" id="target" required x-model="targetType"
                                        class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 px-3 text-slate-700 font-semibold shadow-sm transition">
                                    @if(Auth::user()->isAdminHrd())
                                        <option value="all">Semua Karyawan Aktif</option>
                                        <option value="department">Karyawan Departemen Tertentu</option>
                                        <option value="employee">Karyawan Spesifik (Individu)</option>
                                    @else
                                        <!-- Manager hanya boleh siaran di divisinya sendiri -->
                                        <option value="department">Departemen Saya</option>
                                        <option value="employee">Karyawan Spesifik (Individu Divisi Saya)</option>
                                    @endif
                                </select>
                                @error('target')
                                    <span class="text-rose-600 text-xs mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Departemen Dropdown (x-show="targetType === 'department'") -->
                        <div x-show="targetType === 'department'" x-transition class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                            <label for="department_id" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pilih Departemen Target</label>
                            @if(Auth::user()->isAdminHrd())
                                <select name="department_id" id="department_id"
                                        class="w-full bg-white border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 px-3 text-slate-700 font-semibold shadow-sm transition">
                                    <option value="">-- Pilih Departemen --</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                    @endforeach
                                </select>
                            @else
                                <!-- Manager locked to own department -->
                                @php $dept = $departments->first(); @endphp
                                @if($dept)
                                    <input type="hidden" name="department_id" value="{{ $dept->id }}">
                                    <div class="w-full bg-slate-100 border border-slate-200 rounded-xl text-sm py-2.5 px-3 text-slate-500 font-semibold">
                                        {{ $dept->name }} (Departemen Anda)
                                    </div>
                                @else
                                    <div class="text-rose-600 text-xs font-semibold">Anda belum terdaftar dalam departemen apa pun.</div>
                                @endif
                            @endif
                            @error('department_id')
                                <span class="text-rose-600 text-xs mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Karyawan Dropdown (x-show="targetType === 'employee'") -->
                        <div x-show="targetType === 'employee'" x-transition class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                            <label for="employee_id" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pilih Karyawan Target</label>
                            <select name="employee_id" id="employee_id"
                                    class="w-full bg-white border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 px-3 text-slate-700 font-semibold shadow-sm transition">
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->name }} (NIK: {{ $emp->employee_code }} - {{ $emp->department ? $emp->department->name : '-' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('employee_id')
                                <span class="text-rose-600 text-xs mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Isi Pengumuman -->
                        <div>
                            <label for="message" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Isi Pengumuman / Pesan</label>
                            <textarea name="message" id="message" rows="6" required
                                      placeholder="Tulis detail pengumuman di sini..."
                                      class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 px-3 text-slate-700 font-semibold shadow-sm transition whitespace-pre-wrap leading-relaxed">{{ old('message') }}</textarea>
                            @error('message')
                                <span class="text-rose-600 text-xs mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Submit & Cancel Buttons -->
                        <div class="flex justify-end items-center space-x-3 pt-4 border-t border-slate-100">
                            <a href="{{ route('notifications.index') }}" class="py-2.5 px-5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl text-xs uppercase tracking-wider shadow-sm transition flex justify-center items-center">
                                Batal
                            </a>
                            <button type="submit" class="py-2.5 px-6 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold rounded-xl text-xs uppercase tracking-wider shadow-sm transition transform hover:scale-[1.02] flex justify-center items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                <span>Kirim & Siarkan</span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
