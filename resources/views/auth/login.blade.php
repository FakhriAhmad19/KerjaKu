<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800 mb-1">Selamat Datang</h2>
        <p class="text-sm text-slate-500">Silakan masuk untuk melanjutkan ke dasbor KerjaKu.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Error Alert -->
    @if ($errors->any())
        <div class="mb-5 p-4 bg-rose-100 border border-rose-200 text-rose-800 rounded-xl flex items-start shadow-sm animate-shake">
            <svg class="w-5 h-5 mr-3 shrink-0 text-rose-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            <div>
                <span class="text-sm font-bold block">Gagal Masuk</span>
                <ul class="list-none text-xs mt-1 text-rose-700 font-medium space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold uppercase text-slate-600 mb-2">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@perusahaan.com"
                class="w-full rounded-xl border-kerjaku-neutral focus:border-kerjaku-primary focus:ring-kerjaku-primary text-sm text-slate-700 placeholder-slate-400">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-2">
                <label for="password" class="block text-xs font-bold uppercase text-slate-600">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-kerjaku-primary hover:text-opacity-80 transition" href="{{ route('password.request') }}">
                        Lupa Kata Sandi?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••"
                class="w-full rounded-xl border-kerjaku-neutral focus:border-kerjaku-primary focus:ring-kerjaku-primary text-sm text-slate-700 placeholder-slate-400">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" name="remember" 
                class="rounded border-kerjaku-neutral text-kerjaku-primary focus:ring-kerjaku-primary shadow-sm">
            <label for="remember_me" class="ms-2 text-sm text-slate-600">Ingat Saya</label>
        </div>

        <div>
            <button type="submit" class="w-full py-2.5 px-4 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold text-sm rounded-xl transition shadow-sm transform hover:scale-[1.01]">
                Masuk ke Akun
            </button>
        </div>
    </form>

    <div class="mt-6 pt-6 border-t border-kerjaku-neutral/50 text-center">
        <p class="text-sm text-slate-500">
            Belum memiliki akun? 
            <a href="{{ route('register') }}" class="font-bold text-kerjaku-primary hover:text-opacity-80 transition">
                Daftar Sekarang
            </a>
        </p>
    </div>
</x-guest-layout>
