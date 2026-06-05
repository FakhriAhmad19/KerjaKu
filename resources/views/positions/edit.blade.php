<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Edit Jabatan') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral overflow-hidden">
                <div class="p-8">
                    <form method="POST" action="{{ route('positions.update', $position) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Nama Jabatan -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Nama Jabatan</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $position->name) }}" class="w-full px-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150" required placeholder="Masukkan nama jabatan">
                            @error('name')
                                <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Gaji Pokok -->
                        <div>
                            <label for="basic_salary" class="block text-sm font-semibold text-slate-700 mb-2">Gaji Pokok (Rupiah)</label>
                            <div class="relative rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-slate-400 sm:text-sm">Rp</span>
                                </div>
                                <input type="number" name="basic_salary" id="basic_salary" min="0" step="1000" value="{{ old('basic_salary', $position->basic_salary) }}" class="w-full pl-10 pr-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150" required placeholder="0">
                            </div>
                            @error('basic_salary')
                                <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tunjangan -->
                        <div>
                            <label for="allowance" class="block text-sm font-semibold text-slate-700 mb-2">Tunjangan Jabatan (Rupiah)</label>
                            <div class="relative rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-slate-400 sm:text-sm">Rp</span>
                                </div>
                                <input type="number" name="allowance" id="allowance" min="0" step="1000" value="{{ old('allowance', $position->allowance) }}" class="w-full pl-10 pr-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150" required placeholder="0">
                            </div>
                            @error('allowance')
                                <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-end space-x-3 pt-4 border-t border-kerjaku-neutral">
                            <a href="{{ route('positions.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-sm transition duration-150">
                                Batal
                            </a>
                            <button type="submit" class="px-5 py-2.5 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold rounded-xl text-sm shadow-sm transition duration-150 transform hover:scale-105">
                                Perbarui
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
