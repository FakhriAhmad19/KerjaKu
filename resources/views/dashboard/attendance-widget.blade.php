@if($shift)
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
@endif
<div class="bg-white border border-kerjaku-neutral rounded-2xl shadow-sm overflow-hidden transition-all duration-300 hover:shadow-md">
    <div class="bg-gradient-to-r from-kerjaku-primary to-kerjaku-secondary/60 px-6 py-4 text-white flex justify-between items-center">
        <div>
            <h3 class="font-bold text-base">Presensi Kerja</h3>
            <p class="text-xs text-white/90" id="current-date-display">
                {{ \Carbon\Carbon::today()->translatedFormat('l, d F Y') }}
            </p>
        </div>
        <div class="bg-white/20 p-2 rounded-xl text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
    </div>
    
    <div class="p-6">
        @if(!$shift)
            <div class="text-center py-4">
                <div class="text-rose-500 mb-2">
                    <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <p class="text-sm font-semibold text-slate-800">Shift Kerja Belum Diatur</p>
                <p class="text-xs text-slate-400 mt-1">Harap hubungi HRD untuk menetapkan shift default Anda sebelum dapat melakukan presensi.</p>
            </div>
        @else
            <!-- Shift Info -->
            <div class="mb-5 flex justify-between items-center bg-slate-50 border border-slate-100 rounded-xl p-4">
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block">Shift Default</span>
                    <span class="text-sm font-bold text-slate-800">{{ $shift->name }}</span>
                </div>
                <div class="text-right">
                    <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider block">Jam Kerja</span>
                    <span class="text-sm font-semibold text-slate-700">
                        {{ date('H:i', strtotime($shift->start_time)) }} - {{ date('H:i', strtotime($shift->end_time)) }} WIB
                    </span>
                </div>
            </div>

            <!-- Error or Success Alert (Client-side) -->
            <div id="attendance-alert" class="hidden mb-4 p-4 rounded-xl text-xs font-semibold flex items-center shadow-sm">
                <!-- Icon and message dynamically updated by JS -->
                <svg id="attendance-alert-icon" class="w-4 h-4 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"></svg>
                <span id="attendance-alert-message"></span>
            </div>

            <!-- Attendance Action Area -->
            <div class="space-y-4">
                <!-- Loading State -->
                <div id="attendance-loading" class="hidden text-center py-4">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-kerjaku-primary border-t-transparent"></div>
                    <p class="text-xs text-slate-500 mt-2 font-medium" id="loading-text">Sedang memproses...</p>
                </div>

                <!-- 1. NOT CHECKED IN -->
                <div id="attendance-step-not-checked-in" class="{{ $attendance ? 'hidden' : '' }}">
                    <!-- Tabs Selection -->
                    <div class="flex border-b border-slate-100 mb-4 bg-slate-50 p-1.5 rounded-xl">
                        <button type="button" id="tab-gps-btn" onclick="switchTab('gps')" class="flex-1 py-2 text-xs font-bold rounded-lg transition duration-200 bg-white text-slate-800 shadow-sm">
                            📍 Verifikasi GPS
                        </button>
                        <button type="button" id="tab-qr-btn" onclick="switchTab('qr')" class="flex-1 py-2 text-xs font-bold rounded-lg transition duration-200 text-slate-500 hover:text-slate-700">
                            📷 Pindai QR Code
                        </button>
                    </div>

                    <!-- GPS Verification Panel -->
                    <div id="panel-gps">
                        <!-- Geofencing Map Visualizer -->
                        <div id="checkin-map" class="w-full h-48 bg-slate-100 rounded-xl mb-4 border border-slate-200 overflow-hidden relative z-10 shadow-inner"></div>
                        <p class="text-xs text-slate-400 text-center mb-4">Pastikan GPS perangkat Anda aktif sebelum melakukan Check In.</p>
                        <button type="button" onclick="performCheckIn()" class="w-full py-3 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold rounded-xl text-sm shadow-sm transition transform hover:scale-[1.01] flex justify-center items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                            <span>Check In via GPS</span>
                        </button>
                    </div>

                    <!-- QR Code Scanning Panel -->
                    <div id="panel-qr" class="hidden">
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 mb-4 text-center">
                            <p class="text-xs text-slate-500 font-semibold mb-3">Pilih Kamera & Klik Mulai Pemindaian</p>
                            
                            <!-- Camera Select Dropdown -->
                            <div class="flex items-center space-x-2 mb-3">
                                <select id="camera-select" class="flex-1 bg-white border border-slate-200 rounded-xl text-xs font-semibold px-3 py-2 text-slate-700 focus:outline-none focus:border-kerjaku-primary">
                                    <option value="">Mencari kamera...</option>
                                </select>
                                <button type="button" id="start-qr-btn" onclick="toggleQrScanner()" class="bg-kerjaku-primary text-white text-xs font-bold px-4 py-2 rounded-xl hover:bg-opacity-90 transition">
                                    Mulai Kamera
                                </button>
                            </div>

                            <!-- Reader Container -->
                            <div id="qr-reader" class="w-full bg-black rounded-xl overflow-hidden shadow-inner hidden aspect-video relative">
                                <!-- Preview frame rendered here -->
                            </div>
                            <div id="qr-placeholder" class="w-full aspect-video bg-slate-100 rounded-xl border-2 border-dashed border-slate-200 flex flex-col items-center justify-center text-slate-400">
                                <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                <span class="text-xs font-bold">Kamera Mati</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 1.5. SELFIE CAPTURE PANEL (FOR CHECK IN & CHECK OUT) -->
                <div id="attendance-step-selfie" class="hidden">
                    <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 mb-4 text-center">
                        <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-1" id="selfie-title">Ambil Foto Selfie Masuk</h4>
                        <p class="text-[10px] text-slate-400 font-medium mb-3">Posisikan wajah Anda di tengah kamera dan klik tombol di bawah.</p>
                        
                        <!-- Webcam streaming preview -->
                        <div class="relative w-full aspect-video bg-black rounded-xl overflow-hidden shadow-inner mb-3">
                            <video id="webcam-video" autoplay playsinline class="w-full h-full object-cover scale-x-[-1]"></video>
                            <canvas id="webcam-canvas" class="hidden"></canvas>
                        </div>
                        
                        <div class="flex space-x-2">
                            <button type="button" onclick="cancelSelfieStep()" class="flex-1 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl text-xs uppercase tracking-wider transition">
                                Batal
                            </button>
                            <button type="button" onclick="captureAndSubmitSelfie()" class="flex-1 py-2 bg-kerjaku-primary hover:bg-opacity-90 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition flex justify-center items-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span>Ambil Foto</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 2. CHECKED IN, NOT CHECKED OUT -->
                <div id="attendance-step-checked-in" class="{{ $attendance && !$attendance->check_out ? '' : 'hidden' }}">
                    <div class="bg-emerald-50/50 border border-emerald-100 rounded-xl p-4 mb-4 text-center">
                        <span class="text-xs text-emerald-800 font-bold block mb-1">Status: Checked In</span>
                        <div class="text-slate-800 text-sm">
                            Masuk pukul <strong class="text-slate-900 font-extrabold text-base" id="time-in-display">{{ $attendance ? date('H:i', strtotime($attendance->check_in)) : '' }}</strong>
                            (<span id="status-display" class="font-bold {{ $attendance && $attendance->status === 'telat' ? 'text-rose-600' : 'text-emerald-600' }}">{{ $attendance ? ($attendance->status === 'telat' ? 'Terlambat' : 'Hadir Tepat Waktu') : '' }}</span>)
                        </div>
                    </div>
                    
                    <button type="button" onclick="performCheckOut()" class="w-full py-3 bg-rose-500 hover:bg-rose-600 text-white font-bold rounded-xl text-sm shadow-sm transition transform hover:scale-[1.01] flex justify-center items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span>Check Out Pulang</span>
                    </button>
                </div>

                <!-- 3. FINISHED (CHECKED OUT) -->
                <div id="attendance-step-completed" class="{{ $attendance && $attendance->check_out ? '' : 'hidden' }}">
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-center">
                        <div class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-2">Presensi Hari Ini Selesai</div>
                        <div class="grid grid-cols-2 divide-x divide-slate-200">
                            <div>
                                <span class="text-[10px] text-slate-400 block uppercase font-bold">Check In</span>
                                <span class="text-sm font-bold text-slate-800" id="completed-in">{{ $attendance ? date('H:i', strtotime($attendance->check_in)) : '-' }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 block uppercase font-bold">Check Out</span>
                                <span class="text-sm font-bold text-slate-800" id="completed-out">{{ $attendance && $attendance->check_out ? date('H:i', strtotime($attendance->check_out)) : '-' }}</span>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-center space-x-2 text-emerald-600 text-xs font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Terimakasih, selamat beristirahat!</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Attendance JavaScript Geolocation Logic -->
    @if($shift)
        <script>
            const officeLat = {{ config('attendance.office_latitude', -6.200000) }};
            const officeLng = {{ config('attendance.office_longitude', 106.816666) }};
            const officeRadius = {{ config('attendance.office_radius', 100) }};
            let checkinMap = null;
            let userMarker = null;
            let officeMarker = null;
            let geofenceCircle = null;

            // HTML5 QR Code Scanner variables
            let html5QrScanner = null;
            let scannerActive = false;
            let currentTab = 'gps';

            // Selfie variables
            let selfieActionType = 'checkin';
            let cachedLat = null;
            let cachedLng = null;
            let cachedQrToken = null;
            let webcamStream = null;

            function startSelfieStep(type, lat, lng, qrToken) {
                selfieActionType = type;
                cachedLat = lat;
                cachedLng = lng;
                cachedQrToken = qrToken;
                
                document.getElementById('selfie-title').textContent = type === 'checkin' ? 'Ambil Foto Selfie Masuk' : 'Ambil Foto Selfie Pulang';
                document.getElementById('attendance-step-not-checked-in').classList.add('hidden');
                document.getElementById('attendance-step-checked-in').classList.add('hidden');
                document.getElementById('attendance-step-selfie').classList.remove('hidden');
                
                const video = document.getElementById('webcam-video');
                
                navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user' },
                    audio: false
                })
                .then(stream => {
                    webcamStream = stream;
                    video.srcObject = stream;
                    video.play();
                })
                .catch(err => {
                    console.error("Gagal mengakses kamera", err);
                    showAlert('error', 'Kamera perangkat Anda tidak dapat diakses atau diblokir. Harap izinkan akses kamera untuk melakukan absensi.');
                    cancelSelfieStep();
                });
            }

            function cancelSelfieStep() {
                stopWebcam();
                document.getElementById('attendance-step-selfie').classList.add('hidden');
                if (selfieActionType === 'checkin') {
                    document.getElementById('attendance-step-not-checked-in').classList.remove('hidden');
                } else {
                    document.getElementById('attendance-step-checked-in').classList.remove('hidden');
                }
            }

            function stopWebcam() {
                if (webcamStream) {
                    webcamStream.getTracks().forEach(track => track.stop());
                    webcamStream = null;
                }
                const video = document.getElementById('webcam-video');
                if (video) {
                    video.srcObject = null;
                }
            }

            function captureAndSubmitSelfie() {
                const video = document.getElementById('webcam-video');
                const canvas = document.getElementById('webcam-canvas');
                const ctx = canvas.getContext('2d');
                
                if (!video || !canvas) return;
                
                canvas.width = video.videoWidth || 640;
                canvas.height = video.videoHeight || 480;
                
                ctx.translate(canvas.width, 0);
                ctx.scale(-1, 1);
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                ctx.setTransform(1, 0, 0, 1, 0, 0);
                
                const selfieBase64 = canvas.toDataURL('image/jpeg', 0.85);
                
                stopWebcam();
                document.getElementById('attendance-step-selfie').classList.add('hidden');
                
                if (selfieActionType === 'checkin') {
                    submitCheckInWithSelfie(selfieBase64);
                } else {
                    submitCheckOutWithSelfie(selfieBase64);
                }
            }

            function calculateDistanceClient(lat1, lon1, lat2, lon2) {
                const R = 6371e3; // Earth radius in meters
                const phi1 = lat1 * Math.PI/180;
                const phi2 = lat2 * Math.PI/180;
                const deltaPhi = (lat2-lat1) * Math.PI/180;
                const deltaLambda = (lon2-lon1) * Math.PI/180;

                const a = Math.sin(deltaPhi/2) * Math.sin(deltaPhi/2) +
                          Math.cos(phi1) * Math.cos(phi2) *
                          Math.sin(deltaLambda/2) * Math.sin(deltaLambda/2);
                const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));

                return R * c; // in meters
            }

            function initCheckinMap() {
                if (!navigator.geolocation) {
                    return;
                }

                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        
                        const mapContainer = document.getElementById('checkin-map');
                        if (!mapContainer) return;
                        
                        const dist = calculateDistanceClient(lat, lng, officeLat, officeLng);
                        
                        // Initialize Leaflet map
                        checkinMap = L.map('checkin-map').setView([officeLat, officeLng], 16);
                        
                        // Add OSM tiles
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19,
                            attribution: '© OpenStreetMap'
                        }).addTo(checkinMap);

                        // Add Office marker
                        officeMarker = L.marker([officeLat, officeLng]).addTo(checkinMap);
                        officeMarker.bindPopup("<b>Kantor Utama KerjaKu</b>").openPopup();

                        // Add Geofence Circle
                        const isInsideGeofence = dist <= officeRadius;
                        const circleColor = isInsideGeofence ? '#10B981' : '#EF4444'; // Emerald if inside, Rose if outside
                        geofenceCircle = L.circle([officeLat, officeLng], {
                            color: circleColor,
                            fillColor: circleColor,
                            fillOpacity: 0.15,
                            radius: officeRadius
                        }).addTo(checkinMap);

                        // Add User marker
                        userMarker = L.marker([lat, lng], {
                            icon: L.divIcon({
                                className: 'custom-div-icon',
                                html: "<div style='background-color:#EF4444;width:12px;height:12px;border-radius:50%;border:2px solid white;box-shadow:0 0 4px rgba(0,0,0,0.5);'></div>",
                                iconSize: [12, 12],
                                iconAnchor: [6, 6]
                            })
                        }).addTo(checkinMap);
                        userMarker.bindPopup(`<b>Lokasi Anda</b><br>Jarak: ${Math.round(dist)}m dari kantor`).openPopup();

                        if (dist > officeRadius) {
                            const group = new L.featureGroup([officeMarker, userMarker]);
                            checkinMap.fitBounds(group.getBounds().pad(0.1));
                        }
                    },
                    (error) => {
                        console.warn("Geolocation error:", error);
                        const mapContainer = document.getElementById('checkin-map');
                        if (!mapContainer) return;
                        
                        checkinMap = L.map('checkin-map').setView([officeLat, officeLng], 16);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '© OpenStreetMap'
                        }).addTo(checkinMap);

                        officeMarker = L.marker([officeLat, officeLng]).addTo(checkinMap);
                        geofenceCircle = L.circle([officeLat, officeLng], {
                            color: '#89A8B2',
                            fillColor: '#89A8B2',
                            fillOpacity: 0.15,
                            radius: officeRadius
                        }).addTo(checkinMap);
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 5000,
                        maximumAge: 0
                    }
                );
            }

            document.addEventListener('DOMContentLoaded', () => {
                if (document.getElementById('checkin-map')) {
                    initCheckinMap();
                }
            });

            function showAlert(type, message) {
                const alertEl = document.getElementById('attendance-alert');
                const msgEl = document.getElementById('attendance-alert-message');
                const iconEl = document.getElementById('attendance-alert-icon');
                
                alertEl.className = 'mb-4 p-4 rounded-xl text-xs font-semibold flex items-center shadow-sm ';
                
                if (type === 'success') {
                    alertEl.classList.add('bg-emerald-100', 'border', 'border-emerald-200', 'text-emerald-800');
                    iconEl.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>';
                } else {
                    alertEl.classList.add('bg-rose-100', 'border', 'border-rose-200', 'text-rose-800');
                    iconEl.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>';
                }
                
                msgEl.textContent = message;
                alertEl.classList.remove('hidden');
            }

            function hideAlert() {
                document.getElementById('attendance-alert').classList.add('hidden');
            }

            function setLoader(show, text = 'Sedang memproses...') {
                const loadingEl = document.getElementById('attendance-loading');
                const textEl = document.getElementById('loading-text');
                
                textEl.textContent = text;
                if (show) {
                    stopQrScanner();
                    loadingEl.classList.remove('hidden');
                    document.getElementById('attendance-step-not-checked-in').classList.add('hidden');
                    document.getElementById('attendance-step-checked-in').classList.add('hidden');
                } else {
                    loadingEl.classList.add('hidden');
                }
            }

            // Tab switching logic
            function switchTab(tab) {
                if (currentTab === tab) return;
                currentTab = tab;
                hideAlert();
                
                const gpsBtn = document.getElementById('tab-gps-btn');
                const qrBtn = document.getElementById('tab-qr-btn');
                const gpsPanel = document.getElementById('panel-gps');
                const qrPanel = document.getElementById('panel-qr');
                
                if (tab === 'gps') {
                    gpsBtn.className = 'flex-1 py-2 text-xs font-bold rounded-lg transition duration-200 bg-white text-slate-800 shadow-sm';
                    qrBtn.className = 'flex-1 py-2 text-xs font-bold rounded-lg transition duration-200 text-slate-500 hover:text-slate-700';
                    gpsPanel.classList.remove('hidden');
                    qrPanel.classList.add('hidden');
                    
                    stopQrScanner();
                    
                    if (checkinMap) {
                        setTimeout(() => checkinMap.invalidateSize(), 100);
                    }
                } else {
                    qrBtn.className = 'flex-1 py-2 text-xs font-bold rounded-lg transition duration-200 bg-white text-slate-800 shadow-sm';
                    gpsBtn.className = 'flex-1 py-2 text-xs font-bold rounded-lg transition duration-200 text-slate-500 hover:text-slate-700';
                    qrPanel.classList.remove('hidden');
                    gpsPanel.classList.add('hidden');
                    
                    enumerateCameras();
                }
            }

            function enumerateCameras() {
                Html5Qrcode.getCameras().then(cameras => {
                    const selectEl = document.getElementById('camera-select');
                    selectEl.innerHTML = '';
                    
                    if (cameras && cameras.length > 0) {
                        cameras.forEach((camera, index) => {
                            const option = document.createElement('option');
                            option.value = camera.id;
                            option.textContent = camera.label || `Kamera ${index + 1}`;
                            selectEl.appendChild(option);
                        });
                    } else {
                        const option = document.createElement('option');
                        option.value = '';
                        option.textContent = 'Kamera tidak ditemukan';
                        selectEl.appendChild(option);
                    }
                }).catch(err => {
                    console.error("Gagal mendapatkan daftar kamera", err);
                    const selectEl = document.getElementById('camera-select');
                    selectEl.innerHTML = '<option value="">Akses kamera ditolak / error</option>';
                });
            }

            function toggleQrScanner() {
                if (scannerActive) {
                    stopQrScanner();
                } else {
                    startQrScanner();
                }
            }

            function startQrScanner() {
                const cameraId = document.getElementById('camera-select').value;
                if (!cameraId) {
                    showAlert('error', 'Kamera belum dipilih atau tidak tersedia.');
                    return;
                }

                hideAlert();
                const readerEl = document.getElementById('qr-reader');
                const placeholderEl = document.getElementById('qr-placeholder');
                const toggleBtn = document.getElementById('start-qr-btn');

                readerEl.classList.remove('hidden');
                placeholderEl.classList.add('hidden');
                toggleBtn.textContent = 'Hentikan Kamera';
                toggleBtn.className = 'bg-rose-500 text-white text-xs font-bold px-4 py-2 rounded-xl hover:bg-opacity-90 transition';

                html5QrScanner = new Html5Qrcode("qr-reader");
                scannerActive = true;

                html5QrScanner.start(
                    cameraId,
                    {
                        fps: 10,
                        qrbox: { width: 250, height: 250 }
                    },
                    (decodedText, decodedResult) => {
                        stopQrScanner();
                        performQrCheckIn(decodedText);
                    },
                    (errorMessage) => {
                        // Silent logic
                    }
                ).catch(err => {
                    console.error("Gagal menjalankan QR Scanner", err);
                    showAlert('error', 'Gagal membuka kamera: ' + err);
                    stopQrScanner();
                });
            }

            function stopQrScanner() {
                if (!scannerActive) return;

                const readerEl = document.getElementById('qr-reader');
                const placeholderEl = document.getElementById('qr-placeholder');
                const toggleBtn = document.getElementById('start-qr-btn');

                readerEl.classList.add('hidden');
                placeholderEl.classList.remove('hidden');
                toggleBtn.textContent = 'Mulai Kamera';
                toggleBtn.className = 'bg-kerjaku-primary text-white text-xs font-bold px-4 py-2 rounded-xl hover:bg-opacity-90 transition';

                if (html5QrScanner) {
                    html5QrScanner.stop().then(() => {
                        html5QrScanner = null;
                    }).catch(err => {
                        console.error("Gagal menghentikan kamera", err);
                    });
                }
                scannerActive = false;
            }

            function performQrCheckIn(qrToken) {
                hideAlert();
                
                if (navigator.geolocation) {
                    setLoader(true, 'Mendeteksi lokasi GPS...');
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            setLoader(false);
                            startSelfieStep('checkin', position.coords.latitude, position.coords.longitude, qrToken);
                        },
                        (error) => {
                            setLoader(false);
                            startSelfieStep('checkin', null, null, qrToken);
                        },
                        { timeout: 3000 }
                    );
                } else {
                    startSelfieStep('checkin', null, null, qrToken);
                }
            }

            function submitCheckInWithSelfie(selfieBase64) {
                setLoader(true, 'Mengirim data Check In...');
                fetch('{{ route("attendance.check-in") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        qr_token: cachedQrToken,
                        latitude: cachedLat,
                        longitude: cachedLng,
                        selfie: selfieBase64
                    })
                })
                .then(response => response.json().then(data => ({ status: response.status, body: data })))
                .then(({ status, body }) => {
                    setLoader(false);
                    if (status === 200 && body.success) {
                        showAlert('success', body.message);
                        
                        document.getElementById('time-in-display').textContent = body.data.check_in;
                        document.getElementById('status-display').textContent = body.data.status === 'telat' ? 'Terlambat' : 'Hadir Tepat Waktu';
                        if (body.data.status === 'telat') {
                            document.getElementById('status-display').className = 'font-bold text-rose-600';
                        } else {
                            document.getElementById('status-display').className = 'font-bold text-emerald-600';
                        }
                        
                        document.getElementById('attendance-step-not-checked-in').classList.add('hidden');
                        document.getElementById('attendance-step-checked-in').classList.remove('hidden');
                    } else {
                        showAlert('error', body.message || 'Gagal melakukan check-in.');
                        document.getElementById('attendance-step-not-checked-in').classList.remove('hidden');
                    }
                })
                .catch(err => {
                    setLoader(false);
                    showAlert('error', 'Terjadi kesalahan jaringan.');
                    document.getElementById('attendance-step-not-checked-in').classList.remove('hidden');
                });
            }

            function performCheckIn() {
                hideAlert();
                
                if (!navigator.geolocation) {
                    showAlert('error', 'Browser Anda tidak mendukung deteksi lokasi (Geolocation).');
                    return;
                }

                setLoader(true, 'Mendeteksi lokasi GPS perangkat Anda...');

                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        setLoader(false);
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        startSelfieStep('checkin', lat, lng, null);
                    },
                    (error) => {
                        setLoader(false);
                        document.getElementById('attendance-step-not-checked-in').classList.remove('hidden');
                        switch(error.code) {
                            case error.PERMISSION_DENIED:
                                showAlert('error', 'Akses lokasi ditolak. Silakan izinkan lokasi di browser Anda untuk melakukan absensi.');
                                break;
                            case error.POSITION_UNAVAILABLE:
                                showAlert('error', 'Informasi lokasi tidak tersedia.');
                                break;
                            case error.TIMEOUT:
                                showAlert('error', 'Deteksi lokasi timeout.');
                                break;
                            default:
                                showAlert('error', 'Terjadi kesalahan pada modul lokasi.');
                        }
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
                );
            }

            function performCheckOut() {
                hideAlert();
                startSelfieStep('checkout', null, null, null);
            }

            function submitCheckOutWithSelfie(selfieBase64) {
                setLoader(true, 'Mengirim data Check Out...');
                fetch('{{ route("attendance.check-out") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        selfie: selfieBase64
                    })
                })
                .then(response => response.json().then(data => ({ status: response.status, body: data })))
                .then(({ status, body }) => {
                    setLoader(false);
                    if (status === 200 && body.success) {
                        showAlert('success', body.message);
                        
                        document.getElementById('completed-in').textContent = document.getElementById('time-in-display').textContent;
                        document.getElementById('completed-out').textContent = body.data.check_out;
                        
                        document.getElementById('attendance-step-completed').classList.remove('hidden');
                    } else {
                        showAlert('error', body.message || 'Gagal melakukan check-out.');
                        document.getElementById('attendance-step-checked-in').classList.remove('hidden');
                    }
                })
                .catch(err => {
                    setLoader(false);
                    showAlert('error', 'Terjadi kesalahan jaringan.');
                    document.getElementById('attendance-step-checked-in').classList.remove('hidden');
                });
            }
        </script>
    @endif
</div>
