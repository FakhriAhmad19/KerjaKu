<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'KerjaKu') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Outfit', sans-serif;
            }
            @keyframes bell-shake {
                0%, 100% { transform: rotate(0); }
                15% { transform: rotate(10deg); }
                30% { transform: rotate(-10deg); }
                45% { transform: rotate(5deg); }
                60% { transform: rotate(-5deg); }
                75% { transform: rotate(2deg); }
                85% { transform: rotate(-2deg); }
            }
            .animate-bell-shake {
                animation: bell-shake 0.6s ease-in-out;
            }
        </style>
    </head>
    <body class="bg-kerjaku-bg text-kerjaku-dark antialiased">
        <div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: false }">
            
            <!-- Sidebar Navigation -->
            @include('layouts.sidebar')

            <!-- Content Area -->
            <div class="flex-1 flex flex-col overflow-y-auto">
                <!-- Top Header -->
                <header class="bg-white border-b border-kerjaku-neutral/50 h-16 flex items-center justify-between px-8 shrink-0">
                    <div class="flex items-center space-x-4">
                        <!-- Mobile Hamburger Button -->
                        <button @click="sidebarOpen = !sidebarOpen" class="text-slate-500 hover:text-slate-800 focus:outline-none lg:hidden">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>
                        
                        <!-- Header Context -->
                        @isset($header)
                            <div class="font-bold text-slate-800 hidden md:block">
                                {{ $header }}
                            </div>
                        @endisset
                    </div>

                    <!-- User Profile Dropdown & Notification Bell -->
                    <div class="flex items-center space-x-4">
                        <!-- Notification Bell Dropdown -->
                        <div x-data="notificationDropdown()" x-init="init()" class="relative">
                            <button @click="open = !open" 
                                    class="relative p-2 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-xl focus:outline-none transition ease-in-out duration-150"
                                    :class="{ 'animate-bell-shake': shaking }">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                </svg>
                                <!-- Badge -->
                                <template x-if="unreadCount > 0">
                                    <span class="absolute top-1.5 right-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white shadow-sm" x-text="unreadCount"></span>
                                </template>
                            </button>

                            <!-- Dropdown Panel -->
                            <div x-show="open" 
                                 @click.away="open = false"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-80 bg-white border border-slate-150 rounded-2xl shadow-xl overflow-hidden z-50 focus:outline-none"
                                 style="display: none;">
                                
                                <!-- Header -->
                                <div class="px-4 py-3 bg-slate-50 border-b border-slate-100 flex justify-between items-center">
                                    <span class="font-bold text-slate-800 text-sm">Notifikasi</span>
                                    <button x-show="unreadCount > 0" 
                                            @click="markAllAsRead()" 
                                            class="text-xs font-bold text-kerjaku-primary hover:underline focus:outline-none">
                                        Tandai dibaca
                                    </button>
                                </div>

                                <!-- Notification List -->
                                <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                                    <!-- Empty State -->
                                    <template x-if="notifications.length === 0">
                                        <div class="px-4 py-8 text-center text-slate-400">
                                            <svg class="w-8 h-8 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                            </svg>
                                            <p class="text-xs font-semibold">Tidak ada notifikasi baru</p>
                                        </div>
                                    </template>

                                    <!-- Items -->
                                    <template x-for="item in notifications" :key="item.id">
                                        <a href="#" 
                                           @click.prevent="markSingleAsRead(item.id, item.url)"
                                           class="block px-4 py-3 hover:bg-slate-50 transition duration-150 text-left border-l-4"
                                           :class="item.priority === 'high' ? 'border-rose-500 bg-rose-50/10' : 'border-transparent'">
                                            <div class="flex items-start space-x-3">
                                                <!-- Category Badge -->
                                                <div class="p-1.5 rounded-lg text-white mt-0.5 shrink-0" 
                                                     :class="{
                                                         'bg-indigo-500': item.category === 'leave',
                                                         'bg-amber-500': item.category === 'overtime',
                                                         'bg-rose-500': item.category === 'attendance',
                                                         'bg-emerald-500': item.category === 'performance',
                                                         'bg-slate-500': item.category === 'system'
                                                     }">
                                                    <!-- Icons based on category -->
                                                    <template x-if="item.category === 'leave'">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                    </template>
                                                    <template x-if="item.category === 'overtime'">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    </template>
                                                    <template x-if="item.category === 'attendance'">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                    </template>
                                                    <template x-if="item.category === 'performance'">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                                                    </template>
                                                    <template x-if="item.category === 'system'">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    </template>
                                                </div>

                                                <!-- Text Data -->
                                                <div class="flex-1 min-w-0">
                                                    <div class="flex justify-between items-start">
                                                        <p class="text-xs font-bold text-slate-800 truncate" x-text="item.title"></p>
                                                        <!-- High Priority Dot -->
                                                        <template x-if="item.priority === 'high'">
                                                            <span class="h-2 w-2 rounded-full bg-rose-500 shrink-0 ml-1 mt-1.5" title="Prioritas Tinggi"></span>
                                                        </template>
                                                    </div>
                                                    <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-2" x-text="item.message"></p>
                                                    <span class="text-[9px] font-semibold text-slate-400 block mt-1" x-text="item.created_at"></span>
                                                </div>
                                            </div>
                                        </a>
                                    </template>
                                </div>

                                <!-- Footer -->
                                <a href="{{ route('notifications.index') }}" class="block text-center py-2.5 bg-slate-50 border-t border-slate-100 text-xs font-bold text-slate-600 hover:text-slate-800 transition duration-150">
                                    Lihat Semua Notifikasi
                                </a>
                            </div>
                        </div>

                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-semibold rounded-xl text-slate-600 bg-slate-50 hover:bg-slate-100 hover:text-slate-800 focus:outline-none transition ease-in-out duration-150">
                                    <div class="w-8 h-8 rounded-full bg-kerjaku-primary text-white flex items-center justify-center font-bold text-sm mr-2 shadow-sm overflow-hidden shrink-0">
                                        @if(Auth::user()->avatar)
                                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
                                        @else
                                            {{ substr(Auth::user()->name, 0, 1) }}
                                        @endif
                                    </div>
                                    <div>{{ Auth::user()->name }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 11-1.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Profile Saya') }}
                                </x-dropdown-link>

                                <!-- Authentication -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault();
                                                        this.closest('form').submit();">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
        <script>
            function notificationDropdown() {
                return {
                    open: false,
                    notifications: [],
                    unreadCount: 0,
                    shaking: false,
                    init() {
                        this.fetchNotifications();
                        // Polling setiap 30 detik
                        setInterval(() => {
                            this.fetchNotifications();
                        }, 30000);
                    },
                    fetchNotifications() {
                        fetch('{{ route("notifications.unread") }}')
                            .then(res => res.json())
                            .then(data => {
                                if (data.success) {
                                    if (data.unread_count > this.unreadCount) {
                                        this.triggerShake();
                                    }
                                    this.notifications = data.notifications;
                                    this.unreadCount = data.unread_count;
                                }
                            })
                            .catch(err => console.error("Error fetching notifications:", err));
                    },
                    triggerShake() {
                        this.shaking = true;
                        setTimeout(() => {
                            this.shaking = false;
                        }, 600);
                    },
                    markAllAsRead() {
                        fetch('{{ route("notifications.read-all") }}', {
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
                                this.notifications = [];
                                this.unreadCount = 0;
                            }
                        })
                        .catch(err => console.error("Error marking notifications as read:", err));
                    },
                    markSingleAsRead(id, url) {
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
                                this.fetchNotifications();
                                window.location.href = url;
                            }
                        })
                        .catch(err => {
                            console.error("Error marking notification as read:", err);
                            window.location.href = url;
                        });
                    }
                };
            }
        </script>
    </body>
</html>
