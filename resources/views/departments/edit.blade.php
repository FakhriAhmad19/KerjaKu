<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Edit Departemen') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral overflow-hidden">
                <div class="p-8">
                    <form method="POST" action="{{ route('departments.update', $department) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Nama Departemen -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Nama Departemen</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $department->name) }}" class="w-full px-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150" required placeholder="Masukkan nama departemen">
                            @error('name')
                                <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi</label>
                            <textarea name="description" id="description" rows="4" class="w-full px-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150" placeholder="Deskripsikan fungsi departemen ini...">{{ old('description', $department->description) }}</textarea>
                            @error('description')
                                <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-end space-x-3 pt-4 border-t border-kerjaku-neutral">
                            <a href="{{ route('departments.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-sm transition duration-150">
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
