<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Kelola Karyawan') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            


            
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-xl flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-rose-100 border border-rose-200 text-rose-800 rounded-xl flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral overflow-hidden">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-500">
                             <thead class="text-xs text-slate-700 uppercase bg-slate-50/50 border-b border-kerjaku-neutral">
                                <tr>
                                    <th scope="col" class="px-6 py-4 font-bold">NIK</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Nama Karyawan</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Email</th>
                                                                <th scope="col" class="px-6 py-4 font-bold">Departemen</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Jabatan</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Shift Default</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Role Sistem</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Status</th>
                                    <th scope="col" class="px-6 py-4 font-bold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kerjaku-neutral">
                                @forelse ($employees as $emp)
                                    <tr class="hover:bg-kerjaku-bg/20 transition duration-150">
                                        <td class="px-6 py-4 font-mono font-bold text-slate-700">{{ $emp->employee_code }}</td>
                                        <td class="px-6 py-4 font-bold text-slate-900">{{ $emp->name }}</td>
                                        <td class="px-6 py-4 text-slate-600">{{ $emp->user->email }}</td>
                                        <td class="px-6 py-4 font-medium text-slate-700">{{ $emp->department ? $emp->department->name : '-' }}</td>
                                        <td class="px-6 py-4 font-medium text-slate-700">{{ $emp->position ? $emp->position->name : '-' }}</td>
                                        <td class="px-6 py-4 font-semibold text-slate-600">{{ $emp->shift ? $emp->shift->name : '-' }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 rounded text-xs font-bold uppercase 
                                                @if($emp->user->role === 'admin_hrd') bg-blue-100 text-blue-800
                                                @elseif($emp->user->role === 'manager') bg-purple-100 text-purple-800
                                                @elseif($emp->user->role === 'direktur') bg-amber-100 text-amber-800
                                                @else bg-slate-100 text-slate-800
                                                @endif">
                                                {{ str_replace('_', ' ', $emp->user->role) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $emp->status_aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                                {{ $emp->status_aktif ? 'Aktif' : 'Non-Aktif' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center space-x-2">
                                                <a href="{{ route('employees.edit', $emp) }}" class="inline-flex items-center px-2.5 py-1.5 bg-amber-50 text-amber-700 hover:bg-amber-500 hover:text-white border border-amber-200/60 text-xs font-bold rounded-lg transition shadow-sm space-x-1">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                    <span>Edit</span>
                                                </a>
                                                <form action="{{ route('employees.destroy', $emp) }}" method="POST" class="inline-block" onsubmit="return confirm('Menghapus karyawan ini juga akan menghapus akun login sistemnya. Apakah Anda yakin?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center px-2.5 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-500 hover:text-white border border-rose-200/60 text-xs font-bold rounded-lg transition shadow-sm space-x-1">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                        <span>Hapus</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-10 text-center text-slate-400">
                                            Belum ada data karyawan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 flex justify-between items-center">
                        <div>
                            {{ $employees->links() }}
                        </div>
                        <a href="{{ route('employees.create') }}" class="inline-flex items-center px-4 py-2 bg-kerjaku-primary border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-wider hover:bg-opacity-95 shadow-sm transition ease-in-out duration-150 transform hover:scale-105">
                            + Tambah Karyawan
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
