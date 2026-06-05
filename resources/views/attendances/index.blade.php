<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            @if(Auth::user()->isAdminHrd())
                {{ __('Rekapitulasi Kehadiran Karyawan') }}
            @elseif(Auth::user()->isManager())
                {{ __('Laporan Kehadiran Tim') }}
            @else
                {{ __('Histori Kehadiran Saya') }}
            @endif
        </h2>
    </x-slot>

    <!-- Leaflet Map CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Filters Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral p-6">
                <form method="GET" action="{{ route('attendances.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <!-- Search Input (Only for Admin/Manager) -->
                    @if(!Auth::user()->isKaryawan())
                        <div class="md:col-span-1">
                            <label for="search" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Cari Karyawan</label>
                            <div class="relative">
                                <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                       placeholder="Nama / NIK..." 
                                       class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2.5 pl-3 pr-10 text-slate-700 font-semibold shadow-sm transition">
                                @if(request('search'))
                                    <a href="{{ route('attendances.index', request()->except('search')) }}" class="absolute right-3 top-3 text-slate-400 hover:text-slate-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Date Start -->
                    <div>
                        <label for="date_start" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tanggal Mulai</label>
                        <input type="date" name="date_start" id="date_start" value="{{ request('date_start') }}" 
                               class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2 text-slate-700 font-semibold shadow-sm transition">
                    </div>

                    <!-- Date End -->
                    <div>
                        <label for="date_end" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tanggal Selesai</label>
                        <input type="date" name="date_end" id="date_end" value="{{ request('date_end') }}" 
                               class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2 text-slate-700 font-semibold shadow-sm transition">
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Status Kehadiran</label>
                        <select name="status" id="status" 
                                class="w-full bg-slate-50 border-slate-200 focus:border-kerjaku-primary focus:ring-kerjaku-primary rounded-xl text-sm py-2 text-slate-700 font-semibold shadow-sm transition">
                            <option value="">Semua Status</option>
                            <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="telat" {{ request('status') === 'telat' ? 'selected' : '' }}>Terlambat</option>
                            <option value="izin" {{ request('status') === 'izin' ? 'selected' : '' }}>Izin</option>
                            <option value="alpha" {{ request('status') === 'alpha' ? 'selected' : '' }}>Mangkir (Alpha)</option>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="flex space-x-2 {{ Auth::user()->isKaryawan() ? 'md:col-span-1' : '' }}">
                        <button type="submit" class="flex-1 py-2 px-4 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold rounded-xl text-sm shadow-sm transition transform hover:scale-[1.02] flex justify-center items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <span>Filter</span>
                        </button>
                        <a href="{{ route('attendances.index') }}" class="py-2 px-4 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl text-sm shadow-sm transition flex justify-center items-center">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Attendance Logs Table Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral overflow-hidden">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-500">
                            <thead class="text-xs text-slate-700 uppercase bg-slate-50/50 border-b border-kerjaku-neutral">
                                <tr>
                                    <th scope="col" class="px-6 py-4 font-bold">Tanggal</th>
                                    @if(!Auth::user()->isKaryawan())
                                        <th scope="col" class="px-6 py-4 font-bold">Karyawan</th>
                                        <th scope="col" class="px-6 py-4 font-bold">Divisi</th>
                                    @endif
                                    <th scope="col" class="px-6 py-4 font-bold">Shift</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Jam Masuk</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Jam Pulang</th>
                                    <th scope="col" class="px-6 py-4 font-bold">Status</th>
                                    <th scope="col" class="px-6 py-4 font-bold text-center">Foto Selfie</th>
                                    <th scope="col" class="px-6 py-4 font-bold text-center">Lokasi GPS</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kerjaku-neutral">
                                @forelse ($attendances as $attendance)
                                    <tr class="hover:bg-kerjaku-bg/20 transition duration-150">
                                        <!-- Tanggal -->
                                        <td class="px-6 py-4 font-semibold text-slate-800">
                                            {{ \Carbon\Carbon::parse($attendance->date)->translatedFormat('d M Y') }}
                                        </td>
                                        
                                        <!-- Karyawan & Divisi (Admin/Manager only) -->
                                        @if(!Auth::user()->isKaryawan())
                                            <td class="px-6 py-4">
                                                <div class="font-bold text-slate-800">{{ $attendance->employee->name }}</div>
                                                <div class="text-xs text-slate-400 font-medium">NIK: {{ $attendance->employee->employee_code }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="font-semibold text-slate-700 text-xs uppercase tracking-wider">
                                                    {{ $attendance->employee->department ? $attendance->employee->department->name : '-' }}
                                                </div>
                                                <div class="text-[10px] text-slate-400 font-medium">
                                                    {{ $attendance->employee->position ? $attendance->employee->position->name : '-' }}
                                                </div>
                                            </td>
                                        @endif

                                        <!-- Shift -->
                                        <td class="px-6 py-4">
                                            @if($attendance->shift)
                                                <div class="font-bold text-slate-700 text-xs">{{ $attendance->shift->name }}</div>
                                                <div class="text-[10px] text-slate-400 font-medium">
                                                    {{ date('H:i', strtotime($attendance->shift->start_time)) }} - {{ date('H:i', strtotime($attendance->shift->end_time)) }}
                                                </div>
                                            @else
                                                <span class="text-xs text-slate-400 font-semibold">N/A</span>
                                            @endif
                                        </td>

                                        <!-- Jam Masuk -->
                                        <td class="px-6 py-4 font-bold text-slate-800">
                                            {{ $attendance->check_in ? date('H:i', strtotime($attendance->check_in)) . ' WIB' : '-' }}
                                        </td>

                                        <!-- Jam Pulang -->
                                        <td class="px-6 py-4 font-bold text-slate-800">
                                            {{ $attendance->check_out ? date('H:i', strtotime($attendance->check_out)) . ' WIB' : '-' }}
                                        </td>

                                        <!-- Status -->
                                        <td class="px-6 py-4">
                                            @if($attendance->status === 'hadir')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                                    Hadir
                                                </span>
                                            @elseif($attendance->status === 'telat')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                                    Terlambat
                                                </span>
                                            @elseif($attendance->status === 'izin')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                    Izin
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600">
                                                    Mangkir (Alpha)
                                                </span>
                                            @endif
                                        </td>

                                        <!-- Foto Selfie (Check In / Check Out) -->
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center space-x-2">
                                                @if($attendance->selfie_in)
                                                    <button type="button" 
                                                            onclick="showSelfieModal('{{ asset('storage/' . $attendance->selfie_in) }}', 'Selfie Masuk - {{ $attendance->employee->name }}')"
                                                            class="relative group shrink-0 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 rounded-full">
                                                        <img src="{{ asset('storage/' . $attendance->selfie_in) }}" 
                                                             alt="Selfie Masuk" 
                                                             class="w-8 h-8 rounded-full object-cover border-2 border-emerald-500 hover:scale-110 transition duration-150 shadow-sm">
                                                        <span class="absolute bottom-0 right-0 block h-2.5 w-2.5 rounded-full bg-emerald-500 ring-1 ring-white"></span>
                                                    </button>
                                                @else
                                                    <span class="text-[10px] text-slate-400 font-semibold italic">No Checkin</span>
                                                @endif

                                                @if($attendance->selfie_out)
                                                    <button type="button" 
                                                            onclick="showSelfieModal('{{ asset('storage/' . $attendance->selfie_out) }}', 'Selfie Pulang - {{ $attendance->employee->name }}')"
                                                            class="relative group shrink-0 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 rounded-full">
                                                        <img src="{{ asset('storage/' . $attendance->selfie_out) }}" 
                                                             alt="Selfie Pulang" 
                                                             class="w-8 h-8 rounded-full object-cover border-2 border-rose-500 hover:scale-110 transition duration-150 shadow-sm">
                                                        <span class="absolute bottom-0 right-0 block h-2.5 w-2.5 rounded-full bg-rose-500 ring-1 ring-white"></span>
                                                    </button>
                                                @elseif($attendance->check_in && !$attendance->check_out)
                                                    <span class="text-[10px] text-slate-400 font-semibold italic text-[9px] uppercase tracking-wider bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded-md font-bold">Belum Pulang</span>
                                                @else
                                                    <span class="text-[10px] text-slate-400 font-semibold italic">No Checkout</span>
                                                @endif
                                            </div>
                                        </td>

                                        <!-- Lokasi GPS Map Trigger -->
                                        <td class="px-6 py-4 text-center">
                                            @if($attendance->gps_latitude && $attendance->gps_longitude)
                                                <button type="button" 
                                                        onclick="showMap(
                                                            {{ $attendance->gps_latitude }}, 
                                                            {{ $attendance->gps_longitude }}, 
                                                            '{{ addslashes($attendance->employee->name) }}', 
                                                            '{{ \Carbon\Carbon::parse($attendance->date)->translatedFormat('d F Y') }}', 
                                                            '{{ date('H:i', strtotime($attendance->check_in)) }}'
                                                        )"
                                                        class="inline-flex items-center px-2.5 py-1.5 bg-kerjaku-primary/10 text-kerjaku-dark hover:bg-kerjaku-primary hover:text-white border border-kerjaku-primary/25 text-xs font-bold rounded-lg transition shadow-sm space-x-1">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                    <span>Lihat Peta</span>
                                                </button>
                                            @else
                                                <span class="text-xs text-slate-400 font-semibold italic">Tidak ada koordinat</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ Auth::user()->isKaryawan() ? 6 : 8 }}" class="px-6 py-12 text-center text-slate-400">
                                            <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            Belum ada log catatan kehadiran yang cocok.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination & Export -->
                    <div class="mt-6 flex justify-between items-center">
                        <div>
                            {{ $attendances->links() }}
                        </div>
                        @if(Auth::user()->isAdminHrd() || Auth::user()->isDirektur())
                            <div class="flex space-x-2">
                                <a href="{{ route('attendances.report-pdf', request()->all()) }}" class="inline-flex items-center px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-sm transform hover:scale-105">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                    Laporan PDF
                                </a>
                                <a href="{{ route('attendances.export', request()->all()) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-sm transform hover:scale-105">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Ekspor CSV
                                </a>
                            </div>
                        @elseif(!Auth::user()->isKaryawan())
                            <a href="{{ route('attendances.export', request()->all()) }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-sm transform hover:scale-105">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Ekspor CSV
                            </a>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Leaflet Map Modal Component -->
    <div id="leaflet-map-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all duration-300">
        <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-100 flex flex-col max-h-[90vh]">
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex justify-between items-center shrink-0">
                <div>
                    <h3 class="font-bold text-slate-800 text-base" id="modal-title-employee">Nama Karyawan</h3>
                    <p class="text-xs text-slate-400 font-semibold mt-0.5" id="modal-meta-info">Tanggal & Waktu Absensi</p>
                </div>
                <button type="button" onclick="closeMapModal()" class="text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <!-- Modal Body (Map Container) -->
            <div class="p-6 overflow-y-auto">
                <div id="map-viewport" class="w-full h-80 md:h-[400px] bg-slate-100 rounded-xl overflow-hidden border border-slate-200"></div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end shrink-0">
                <button type="button" onclick="closeMapModal()" class="px-5 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold rounded-xl text-sm transition">
                    Tutup Peta
                </button>
            </div>
        </div>
    </div>

    <!-- Selfie Lightbox Modal Component -->
    <div id="selfie-lightbox-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all duration-300">
        <div class="relative w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-100 flex flex-col">
            <!-- Header -->
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex justify-between items-center shrink-0">
                <h3 class="font-bold text-slate-800 text-base" id="selfie-modal-title">Foto Selfie</h3>
                <button type="button" onclick="closeSelfieModal()" class="text-slate-400 hover:text-slate-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <!-- Body -->
            <div class="p-6 flex justify-center items-center bg-slate-950">
                <img id="selfie-modal-img" src="" alt="Selfie Fullsize" class="max-w-full max-h-[60vh] object-contain rounded-xl shadow-lg">
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end shrink-0">
                <button type="button" onclick="closeSelfieModal()" class="px-5 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold rounded-xl text-sm transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Leaflet Map JavaScript -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        let mapInstance = null;

        function showMap(lat, lng, name, date, time) {
            if (typeof L === 'undefined') {
                alert('Leaflet.js sedang dimuat, harap tunggu sebentar...');
                return;
            }
            
            // Set values in modal header/meta
            document.getElementById('modal-title-employee').textContent = name;
            document.getElementById('modal-meta-info').textContent = `Check In: ${date} pada ${time} WIB`;
            
            // Show modal
            const modal = document.getElementById('leaflet-map-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            // Check if map already exists
            if (mapInstance !== null) {
                mapInstance.remove();
            }
            
            // Create map instance
            mapInstance = L.map('map-viewport').setView([lat, lng], 16);
            
            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap contributors'
            }).addTo(mapInstance);
            
            // Create marker with popup
            let marker = L.marker([lat, lng]).addTo(mapInstance);
            marker.bindPopup(`<b>${name}</b><br>Check In: ${time} WIB<br>Koordinat: ${lat}, ${lng}`).openPopup();
            
            // Invalidate size to ensure it renders correctly inside modal
            setTimeout(() => {
                mapInstance.invalidateSize();
            }, 200);
        }

        function closeMapModal() {
            const modal = document.getElementById('leaflet-map-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Close modal when clicking outside map area
        document.getElementById('leaflet-map-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeMapModal();
            }
        });

        // Selfie Lightbox Modal JS
        function showSelfieModal(url, title) {
            document.getElementById('selfie-modal-img').src = url;
            document.getElementById('selfie-modal-title').textContent = title;
            
            const modal = document.getElementById('selfie-lightbox-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeSelfieModal() {
            const modal = document.getElementById('selfie-lightbox-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.getElementById('selfie-modal-img').src = '';
        }

        document.getElementById('selfie-lightbox-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeSelfieModal();
            }
        });
    </script>
</x-app-layout>
