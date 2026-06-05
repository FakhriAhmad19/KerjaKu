<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Pengaturan Sistem') }}
        </h2>
    </x-slot>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-6 p-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-2xl flex items-center space-x-3 shadow-sm">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 bg-rose-100 border border-rose-200 text-rose-800 rounded-2xl flex items-center space-x-3 shadow-sm">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral overflow-hidden">
                <div class="bg-gradient-to-r from-kerjaku-primary to-kerjaku-secondary/60 px-8 py-6 text-white flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold">Konfigurasi Geofence & Lembur</h3>
                        <p class="text-sm text-white/95 font-medium">Ubah koordinat radius absensi GPS serta tarif upah lembur karyawan</p>
                    </div>
                    <div class="bg-white/20 p-2.5 rounded-xl text-white shadow-sm">
                        <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                </div>

                <div class="p-8">
                    <form method="POST" action="{{ route('settings.update') }}" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        @csrf

                        <!-- Left Column: Fields -->
                        <div class="space-y-6">
                            <h4 class="text-md font-bold text-slate-800 border-b border-slate-100 pb-2.5 mb-4">📍 Pengaturan Geofence Kantor</h4>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <!-- Latitude -->
                                <div>
                                    <label for="office_latitude" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Latitude</label>
                                    <div class="relative rounded-xl shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        </div>
                                        <input type="text" name="office_latitude" id="office_latitude" value="{{ old('office_latitude', $settings['office_latitude']) }}" class="w-full pl-10 pr-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150 text-sm font-semibold text-slate-700 bg-slate-50/30" required placeholder="Contoh: -6.200000">
                                    </div>
                                    @error('office_latitude')
                                        <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Longitude -->
                                <div>
                                    <label for="office_longitude" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Longitude</label>
                                    <div class="relative rounded-xl shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                                        </div>
                                        <input type="text" name="office_longitude" id="office_longitude" value="{{ old('office_longitude', $settings['office_longitude']) }}" class="w-full pl-10 pr-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150 text-sm font-semibold text-slate-700 bg-slate-50/30" required placeholder="Contoh: 106.816666">
                                    </div>
                                    @error('office_longitude')
                                        <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Radius -->
                            <div>
                                <label for="office_radius" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Radius Aman Geofence (Meter)</label>
                                <div class="relative rounded-xl shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                                    </div>
                                    <input type="number" name="office_radius" id="office_radius" value="{{ old('office_radius', $settings['office_radius']) }}" class="w-full pl-10 pr-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150 text-sm font-semibold text-slate-700 bg-slate-50/30" required placeholder="Contoh: 100">
                                </div>
                                <span class="text-slate-400 text-[11px] mt-1.5 block font-medium leading-relaxed">Jarak maksimal (dalam meter) karyawan diperbolehkan melakukan absensi dari titik koordinat kantor.</span>
                                @error('office_radius')
                                    <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="pt-4 border-t border-slate-100">
                                <button type="button" id="btn-detect-location" class="inline-flex items-center px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs shadow-sm transition duration-150 group">
                                    <svg class="w-4 h-4 mr-2 text-slate-600 group-hover:scale-110 transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    Gunakan Lokasi Saya Saat Ini
                                </button>
                            </div>

                            <h4 class="text-md font-bold text-slate-800 border-b border-slate-100 pb-2.5 mb-4 pt-4">💵 Pengaturan Finansial & Lembur</h4>
                            
                            <!-- Overtime Rate -->
                            <div>
                                <label for="overtime_rate" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Upah Lembur per Jam (IDR)</label>
                                <div class="relative rounded-xl shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500 font-bold text-xs font-mono">
                                        Rp
                                    </div>
                                    <input type="number" name="overtime_rate" id="overtime_rate" value="{{ old('overtime_rate', $settings['overtime_rate']) }}" class="w-full pl-10 pr-4 py-3 rounded-xl border border-kerjaku-neutral focus:border-kerjaku-primary focus:ring focus:ring-kerjaku-secondary focus:ring-opacity-50 transition duration-150 text-sm font-semibold text-slate-700 bg-slate-50/30" required placeholder="Contoh: 25000">
                                </div>
                                <span class="text-slate-400 text-[11px] mt-1.5 block font-medium leading-relaxed">Biaya per jam kerja lembur yang disetujui untuk ditambahkan otomatis ke dalam payroll bulanan.</span>
                                @error('overtime_rate')
                                    <span class="text-rose-500 text-xs mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-6 border-t border-kerjaku-neutral">
                                <button type="submit" class="px-6 py-3.5 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold rounded-xl text-sm shadow-md transition duration-150 transform hover:scale-[1.02]">
                                    Simpan Perubahan Setelan
                                </button>
                            </div>
                        </div>

                        <!-- Right Column: Leaflet Map Preview -->
                        <div class="flex flex-col space-y-4">
                            <div>
                                <h4 class="text-md font-bold text-slate-800 mb-1">🗺️ Peta Lokasi Geofence</h4>
                                <p class="text-xs text-slate-400 font-medium">Seret penanda PIN merah pada peta atau ketuk lokasi manapun untuk memperbarui koordinat secara instan.</p>
                            </div>
                            
                            <!-- Map Wrapper -->
                            <div class="relative rounded-2xl overflow-hidden border border-kerjaku-neutral shadow-md">
                                <!-- Floating Info Panel (Glassmorphism overlay on map) -->
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md border border-slate-200/50 rounded-2xl p-4 shadow-lg z-[1000] text-xs font-semibold text-slate-800 space-y-2 pointer-events-none select-none">
                                    <div class="flex items-center space-x-1.5 text-emerald-600">
                                        <span class="relative flex h-2 w-2">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                        </span>
                                        <span class="font-bold tracking-wide uppercase text-[10px]">Geofence Aktif</span>
                                    </div>
                                    <div class="border-t border-slate-100 pt-2 space-y-1 text-slate-500 font-mono">
                                        <div>Lat: <span id="display-lat" class="text-slate-800 font-bold">-</span></div>
                                        <div>Lng: <span id="display-lng" class="text-slate-800 font-bold">-</span></div>
                                        <div>Rad: <span id="display-radius" class="text-slate-800 font-bold">-</span>m</div>
                                    </div>
                                </div>

                                <!-- Map Container -->
                                <div id="map" class="h-[460px] w-full z-10"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Get inputs
            const latInput = document.getElementById('office_latitude');
            const lngInput = document.getElementById('office_longitude');
            const radiusInput = document.getElementById('office_radius');
            const detectBtn = document.getElementById('btn-detect-location');

            // Parse initial values
            let lat = parseFloat(latInput.value) || -6.200000;
            let lng = parseFloat(lngInput.value) || 106.816666;
            let radius = parseFloat(radiusInput.value) || 100;

            // Update initial display values
            document.getElementById('display-lat').textContent = lat.toFixed(6);
            document.getElementById('display-lng').textContent = lng.toFixed(6);
            document.getElementById('display-radius').textContent = radius;

            // Initialize Map
            const map = L.map('map').setView([lat, lng], 15);

            // Add OpenStreetMap Tile Layer
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // Add Marker (draggable)
            const marker = L.marker([lat, lng], {
                draggable: true
            }).addTo(map);

            // Add Geofence Circle
            const circle = L.circle([lat, lng], {
                color: '#89A8B2', // _primary
                fillColor: '#B3C8CF', // _secondary
                fillOpacity: 0.25,
                radius: radius
            }).addTo(map);

            // Helper function to update coordinates in inputs and map
            function updateGeofence(newLat, newLng, newRadius) {
                latInput.value = newLat.toFixed(6);
                lngInput.value = newLng.toFixed(6);
                
                marker.setLatLng([newLat, newLng]);
                circle.setLatLng([newLat, newLng]);
                if (newRadius !== undefined) {
                    circle.setRadius(newRadius);
                }

                // Update floating display
                document.getElementById('display-lat').textContent = newLat.toFixed(6);
                document.getElementById('display-lng').textContent = newLng.toFixed(6);
                if (newRadius !== undefined) {
                    document.getElementById('display-radius').textContent = newRadius;
                }
            }

            // Sync marker drag
            marker.on('dragend', function (e) {
                const position = marker.getLatLng();
                updateGeofence(position.lat, position.lng, parseFloat(radiusInput.value));
            });

            // Map click listener to relocate pin
            map.on('click', function (e) {
                updateGeofence(e.latlng.lat, e.latlng.lng, parseFloat(radiusInput.value));
            });

            // Update map when manual input changes
            function syncInputsToMap() {
                const manualLat = parseFloat(latInput.value);
                const manualLng = parseFloat(lngInput.value);
                const manualRadius = parseFloat(radiusInput.value) || 0;

                if (!isNaN(manualLat) && !isNaN(manualLng)) {
                    marker.setLatLng([manualLat, manualLng]);
                    circle.setLatLng([manualLat, manualLng]);
                    map.panTo([manualLat, manualLng]);
                    
                    document.getElementById('display-lat').textContent = manualLat.toFixed(6);
                    document.getElementById('display-lng').textContent = manualLng.toFixed(6);
                }
                if (!isNaN(manualRadius)) {
                    circle.setRadius(manualRadius);
                    document.getElementById('display-radius').textContent = manualRadius;
                }
            }

            latInput.addEventListener('input', syncInputsToMap);
            lngInput.addEventListener('input', syncInputsToMap);
            radiusInput.addEventListener('input', syncInputsToMap);

            // Geolocation feature: Get current location
            detectBtn.addEventListener('click', function () {
                if (navigator.geolocation) {
                    detectBtn.disabled = true;
                    detectBtn.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-slate-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Mendeteksi Lokasi...
                    `;

                    navigator.geolocation.getCurrentPosition(
                        function (position) {
                            const curLat = position.coords.latitude;
                            const curLng = position.coords.longitude;
                            
                            updateGeofence(curLat, curLng, parseFloat(radiusInput.value));
                            map.setView([curLat, curLng], 17);

                            detectBtn.disabled = false;
                            detectBtn.innerHTML = `
                                <svg class="w-4 h-4 mr-2 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Gunakan Lokasi Saya Saat Ini
                            `;
                        },
                        function (error) {
                            alert('Gagal mendeteksi lokasi: ' + error.message);
                            detectBtn.disabled = false;
                            detectBtn.innerHTML = `
                                <svg class="w-4 h-4 mr-2 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Gunakan Lokasi Saya Saat Ini
                            `;
                        },
                        {
                            enableHighAccuracy: true,
                            timeout: 10000,
                            maximumAge: 0
                        }
                    );
                } else {
                    alert('Browser Anda tidak mendukung deteksi lokasi (Geolocation).');
                }
            });
        });
    </script>
</x-app-layout>
