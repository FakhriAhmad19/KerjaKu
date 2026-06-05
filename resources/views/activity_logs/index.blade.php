<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Log Aktivitas') }}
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

            <!-- Filter Section -->
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral p-6 mb-6">
                <form method="GET" action="{{ route('activity-logs.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label for="search" class="block text-xs font-bold uppercase text-slate-600 mb-2">Cari Aktivitas / User / IP</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari..." class="w-full rounded-xl border-kerjaku-neutral focus:border-kerjaku-primary focus:ring-kerjaku-primary text-sm text-slate-700">
                    </div>
                    <div>
                        <label for="start_date" class="block text-xs font-bold uppercase text-slate-600 mb-2">Tanggal Mulai</label>
                        <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="w-full rounded-xl border-kerjaku-neutral focus:border-kerjaku-primary focus:ring-kerjaku-primary text-sm text-slate-700">
                    </div>
                    <div>
                        <label for="end_date" class="block text-xs font-bold uppercase text-slate-600 mb-2">Tanggal Selesai</label>
                        <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="w-full rounded-xl border-kerjaku-neutral focus:border-kerjaku-primary focus:ring-kerjaku-primary text-sm text-slate-700">
                    </div>
                    <div class="flex space-x-2">
                        <button type="submit" class="flex-1 py-2 px-4 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold text-sm rounded-xl transition shadow-sm">
                            Filter
                        </button>
                        <a href="{{ route('activity-logs.index') }}" class="py-2 px-4 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-sm rounded-xl transition text-center shadow-sm">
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
                                    <th scope="col" class="px-6 py-4 font-bold">No</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Waktu</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Pengguna</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Aktivitas</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Keterangan</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Alamat IP</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Perangkat (User Agent)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kerjaku-neutral">
                                @forelse ($logs as $index => $log)
                                    <tr class="hover:bg-kerjaku-bg/20 transition duration-150">
                                        <td class="px-6 py-4 font-medium text-slate-900">{{ $logs->firstItem() + $index }}</td>
                                        <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                            {{ $log->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i:s') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($log->user)
                                                <div class="font-bold text-slate-800">{{ $log->user->name }}</div>
                                                <span class="text-[9px] font-extrabold uppercase px-2 py-0.5 rounded bg-kerjaku-secondary/30 text-slate-600 tracking-wider">
                                                    {{ str_replace('_', ' ', $log->user->role) }}
                                                </span>
                                            @else
                                                <span class="text-slate-400 italic">Sistem/Guest</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="font-semibold text-slate-900">{{ $log->activity }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">
                                            {{ $log->description ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-slate-600 font-mono text-xs">
                                            {{ $log->ip_address ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-slate-500 text-xs max-w-xs truncate" title="{{ $log->user_agent }}">
                                            {{ Str::limit($log->user_agent, 50) ?? '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                            Belum ada log aktivitas yang tercatat.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    <div class="mt-6 flex justify-between items-center">
                        <div>
                            {{ $logs->links() }}
                        </div>
                        <a href="{{ route('activity-logs.export', request()->all()) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-sm transform hover:scale-105">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Ekspor CSV
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
