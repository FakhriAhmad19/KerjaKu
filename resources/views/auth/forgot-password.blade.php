<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800 mb-1">Lupa Kata Sandi?</h2>
        <p class="text-sm text-slate-500">
            Masukkan alamat email Anda di bawah ini dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold uppercase text-slate-600 mb-2">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@perusahaan.com"
                class="w-full rounded-xl border-kerjaku-neutral focus:border-kerjaku-primary focus:ring-kerjaku-primary text-sm text-slate-700 placeholder-slate-400">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div>
            <button type="submit" class="w-full py-2.5 px-4 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold text-sm rounded-xl transition shadow-sm transform hover:scale-[1.01]">
                Kirim Tautan Reset Sandi
            </button>
        </div>
    </form>

    <div class="mt-6 pt-6 border-t border-kerjaku-neutral/50 text-center">
        <p class="text-sm text-slate-500">
            Kembali ke 
            <a href="{{ route('login') }}" class="font-bold text-kerjaku-primary hover:text-opacity-80 transition">
                Halaman Masuk
            </a>
        </p>
    </div>
</x-guest-layout>
