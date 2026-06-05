<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                {{ __('Notifikasi Saya') }}
            </h2>
            
            @if($notifications->where('read_at', null)->count() > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-sm transform hover:scale-105">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-12 bg-kerjaku-bg min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-xl flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-semibold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Notifications Container -->
            <div class="bg-white rounded-2xl shadow-sm border border-kerjaku-neutral overflow-hidden">
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse ($notifications as $notification)
                            @php
                                $data = $notification->data;
                                $category = $data['category'] ?? 'system';
                                $priority = $data['priority'] ?? 'normal';
                                $isUnread = is_null($notification->read_at);
                                
                                // Set visual border and background colors
                                $borderClass = 'border-slate-200';
                                $bgClass = $isUnread ? 'bg-slate-50/50' : 'bg-white';
                                $categoryBg = 'bg-slate-500';
                                
                                switch ($category) {
                                    case 'leave':
                                        $categoryBg = 'bg-indigo-500';
                                        break;
                                    case 'overtime':
                                        $categoryBg = 'bg-amber-500';
                                        break;
                                    case 'attendance':
                                        $categoryBg = 'bg-rose-500';
                                        break;
                                    case 'performance':
                                        $categoryBg = 'bg-emerald-500';
                                        break;
                                }
                            @endphp
                            
                            <div class="relative overflow-hidden rounded-xl border {{ $borderClass }} {{ $bgClass }} transition duration-200 hover:shadow-sm">
                                <!-- Colored left strip for Category -->
                                <div class="absolute left-0 top-0 bottom-0 w-1.5 {{ $categoryBg }}"></div>
                                
                                <div class="p-4 pl-6 flex items-start justify-between">
                                    <div class="flex items-start space-x-4 flex-1 min-w-0">
                                        <!-- Category Icon -->
                                        <div class="p-2.5 rounded-xl text-white shrink-0 {{ $categoryBg }} shadow-sm">
                                            @if($category === 'leave')
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            @elseif($category === 'overtime')
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            @elseif($category === 'attendance')
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            @elseif($category === 'performance')
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                                            @else
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            @endif
                                        </div>
                                        
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center space-x-2">
                                                <h4 class="font-bold text-base text-slate-800 truncate">
                                                    {{ $data['title'] ?? 'Pemberitahuan Sistem' }}
                                                </h4>
                                                @if($isUnread)
                                                    <span class="inline-block h-2 w-2 rounded-full bg-rose-500 shrink-0" title="Belum Dibaca"></span>
                                                @endif
                                                @if($priority === 'high')
                                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase bg-rose-100 text-rose-600 tracking-wider">Prioritas Tinggi</span>
                                                @endif
                                            </div>
                                            
                                            <p class="text-sm text-slate-600 font-medium mt-1">
                                                {{ $data['message'] ?? '' }}
                                            </p>
                                            
                                            <div class="flex items-center space-x-4 mt-2">
                                                <span class="text-xs text-slate-400 font-semibold flex items-center">
                                                    <svg class="w-4 h-4 mr-1 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    {{ $notification->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB ({{ $notification->created_at->timezone('Asia/Jakarta')->diffForHumans() }})
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center space-x-2 shrink-0 ml-4">
                                        <!-- Action Link button -->
                                        @if(isset($data['url']) && $data['url'] !== '#')
                                            <a href="#" 
                                               onclick="event.preventDefault(); readAndNavigate('{{ $notification->id }}', '{{ $data['url'] }}')"
                                               class="inline-flex items-center px-2.5 py-1.5 bg-slate-50 text-slate-700 hover:bg-slate-500 hover:text-white border border-slate-200/60 text-xs font-bold rounded-lg transition shadow-sm space-x-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                <span>Buka Detail</span>
                                            </a>
                                        @endif
                                        
                                        @if($isUnread)
                                            <button type="button" 
                                                    onclick="markReadDirectly('{{ $notification->id }}', this)"
                                                    class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-50 rounded-xl focus:outline-none transition"
                                                    title="Tandai sudah dibaca">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-16 text-slate-400">
                                <div class="bg-slate-50 inline-flex p-4 rounded-2xl border border-slate-100 mb-4 text-slate-300">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                    </svg>
                                </div>
                                <h3 class="font-bold text-slate-800 text-lg">Kotak Masuk Bersih</h3>
                                <p class="text-xs text-slate-400 max-w-xs mx-auto mt-1">Anda tidak memiliki pemberitahuan atau notifikasi baru saat ini.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($notifications->hasPages())
                        <div class="mt-6">
                            {{ $notifications->links() }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <!-- JS Helper functions for marking notifications as read -->
    <script>
        function markReadDirectly(id, buttonEl) {
            fetch(`/api/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Find the card element and update its styling
                    const card = buttonEl.closest('.relative');
                    if (card) {
                        card.classList.remove('bg-slate-50/50');
                        card.classList.add('bg-white');
                        // Hide unread indicator dot
                        const dot = card.querySelector('.bg-rose-500');
                        if (dot) dot.remove();
                    }
                    buttonEl.remove();
                    
                    // Update header bell counter if notificationDropdown exists
                    if (window.notificationDropdown) {
                        // Polling updates it automatically or refresh dropdown
                        const headerBell = document.querySelector('[x-data^="notificationDropdown"]');
                        if (headerBell) {
                            const AlpineData = Alpine.$data(headerBell);
                            if (AlpineData && typeof AlpineData.fetchNotifications === 'function') {
                                AlpineData.fetchNotifications();
                            }
                        }
                    }
                }
            })
            .catch(err => console.error("Error marking notification read:", err));
        }

        function readAndNavigate(id, url) {
            fetch(`/api/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                window.location.href = url;
            })
            .catch(err => {
                console.error("Error reading notification:", err);
                window.location.href = url;
            });
        }
    </script>
</x-app-layout>
