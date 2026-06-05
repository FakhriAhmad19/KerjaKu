<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 leading-tight">
            {{ __('Kiosk QR Code Presensi') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-kerjaku-bg min-h-screen flex items-center justify-center font-sans antialiased text-kerjaku-dark">
        <div class="max-w-md w-full mx-auto px-6">
            <!-- Glassmorphism Container Card -->
            <div class="bg-white border border-kerjaku-neutral rounded-3xl shadow-xl overflow-hidden p-8 text-center transition-all duration-300">
                
                <!-- Brand logo & Title -->
                <div class="flex items-center justify-center space-x-2 mb-6">
                    <div class="bg-kerjaku-primary/10 text-kerjaku-dark p-2.5 rounded-2xl border border-kerjaku-primary/20">
                        <svg class="w-7 h-7 text-kerjaku-primary animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                        </svg>
                    </div>
                    <div class="text-left">
                        <h1 class="text-xl font-extrabold text-kerjaku-dark tracking-wide">KerjaKu Kiosk</h1>
                        <p class="text-xs text-slate-550 font-semibold tracking-wider uppercase">Absensi QR Code Dinamis</p>
                    </div>
                </div>

                <!-- Instruction Info -->
                <div class="mb-8">
                    <p class="text-sm text-slate-600 leading-relaxed">Pindai QR Code di bawah menggunakan fitur **Pindai QR Code** pada dashboard aplikasi KerjaKu Anda untuk melakukan absensi.</p>
                </div>

                <!-- QR Display Container -->
                <div class="relative bg-kerjaku-neutral/30 border border-kerjaku-neutral p-8 rounded-3xl inline-flex items-center justify-center shadow-inner mb-8 transform transition duration-300 hover:scale-105">
                    <div id="qrcode" class="p-4 bg-white rounded-2xl border border-kerjaku-neutral/50 shadow-md flex items-center justify-center">
                        <!-- QR Code JS will inject the canvas here -->
                    </div>
                    
                    <!-- Expired Backdrop Overlay -->
                    <div id="qr-overlay" class="absolute inset-0 bg-kerjaku-dark/95 backdrop-blur-sm rounded-3xl flex flex-col items-center justify-center hidden">
                        <svg class="w-12 h-12 text-rose-500 mb-2 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-sm font-bold text-white">Token Kedaluwarsa</p>
                        <p class="text-xs text-slate-300 mt-1">Memperbarui...</p>
                    </div>
                </div>

                <!-- Dynamic Status and Timer Container -->
                <div class="flex items-center justify-between bg-kerjaku-neutral/15 rounded-2xl p-4 border border-kerjaku-neutral/40">
                    <div class="text-left">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-kerjaku-primary/10 text-kerjaku-dark border border-kerjaku-primary/20 mb-1" id="status-badge">
                            <span class="w-1.5 h-1.5 bg-kerjaku-primary rounded-full mr-2 animate-ping"></span>
                            Token Aktif
                        </span>
                        <div class="text-xs font-mono text-slate-500 select-all truncate max-w-[200px]" id="token-display">KERJAKU-QR-LOADING...</div>
                    </div>

                    <!-- Countdown Timer -->
                    <div class="relative flex items-center justify-center">
                        <svg class="w-12 h-12 transform -rotate-90">
                            <circle cx="24" cy="24" r="20" stroke="#E5E1DA" stroke-width="4" fill="transparent" />
                            <circle id="countdown-circle" cx="24" cy="24" r="20" stroke="#89A8B2" stroke-width="4" fill="transparent" 
                                    stroke-dasharray="126" stroke-dashoffset="0" class="transition-all duration-1000 ease-linear" />
                        </svg>
                        <div class="absolute text-xs font-mono font-bold text-kerjaku-dark" id="countdown-text">30</div>
                    </div>
                </div>

                <!-- Footer Copyright Info -->
                <div class="mt-8 text-xs text-slate-400 font-medium">
                    &copy; 2026 KerjaKu. Keamanan terenkripsi.
                </div>
            </div>
        </div>
    </div>

    <!-- QR Code Generator Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const qrContainer = document.getElementById('qrcode');
            const tokenDisplay = document.getElementById('token-display');
            const countdownText = document.getElementById('countdown-text');
            const countdownCircle = document.getElementById('countdown-circle');
            const statusBadge = document.getElementById('status-badge');
            const qrOverlay = document.getElementById('qr-overlay');

            let qrcode = null;
            let currentToken = '';
            let secondsLeft = 30;
            let countdownInterval = null;
            const dashArray = 126;

            // Fetch initial token and initialize QR Code
            fetchNewToken();

            function initQrCode(text) {
                if (!qrcode) {
                    qrcode = new QRCode(qrContainer, {
                        text: text,
                        width: 200,
                        height: 200,
                        colorDark : "#3E4E54",
                        colorLight : "#ffffff",
                        correctLevel : QRCode.CorrectLevel.M
                    });
                } else {
                    qrcode.clear();
                    qrcode.makeCode(text);
                }
            }

            function fetchNewToken() {
                clearInterval(countdownInterval);
                qrOverlay.classList.remove('hidden');
                
                fetch('{{ route("attendance.qr-token") }}')
                    .then(response => response.json())
                    .then(data => {
                        currentToken = data.token;
                        secondsLeft = data.expires_in || 30;
                        
                        tokenDisplay.textContent = currentToken;
                        initQrCode(currentToken);
                        
                        qrOverlay.classList.add('hidden');
                        startTimer(secondsLeft);
                    })
                    .catch(err => {
                        console.error('Failed to fetch QR token', err);
                        tokenDisplay.textContent = 'ERROR-FAILED-TO-CONNECT';
                        
                        // Retry after 5 seconds
                        setTimeout(fetchNewToken, 5000);
                    });
            }

            function startTimer(duration) {
                secondsLeft = duration;
                updateVisuals();

                countdownInterval = setInterval(() => {
                    secondsLeft--;
                    
                    if (secondsLeft <= 0) {
                        clearInterval(countdownInterval);
                        fetchNewToken();
                    } else {
                        updateVisuals();
                    }
                }, 1000);
            }

            function updateVisuals() {
                countdownText.textContent = secondsLeft;
                
                // Animate circular progress indicator
                const offset = dashArray - (dashArray * secondsLeft) / 30;
                countdownCircle.style.strokeDashoffset = offset;

                // Adjust status color based on time remaining
                if (secondsLeft <= 5) {
                    countdownCircle.style.stroke = '#ef4444'; // Red
                    statusBadge.className = "inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200 mb-1";
                    statusBadge.innerHTML = `<span class="w-1.5 h-1.5 bg-rose-500 rounded-full mr-2 animate-ping"></span>Memutar...`;
                } else {
                    countdownCircle.style.stroke = '#89A8B2'; // Brand Primary
                    statusBadge.className = "inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-kerjaku-primary/10 text-kerjaku-dark border border-kerjaku-primary/20 mb-1";
                    statusBadge.innerHTML = `<span class="w-1.5 h-1.5 bg-kerjaku-primary rounded-full mr-2 animate-ping"></span>Token Aktif`;
                }
            }
        });
    </script>
</x-app-layout>
