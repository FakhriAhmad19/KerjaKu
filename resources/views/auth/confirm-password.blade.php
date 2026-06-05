<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800 mb-1">Konfirmasi Kata Sandi</h2>
        <p class="text-sm text-slate-500">
            Ini adalah area keamanan terproteksi. Silakan konfirmasi kata sandi Anda sebelum melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold uppercase text-slate-600 mb-2">Kata Sandi Anda</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••"
                class="w-full rounded-xl border-kerjaku-neutral focus:border-kerjaku-primary focus:ring-kerjaku-primary text-sm text-slate-700 placeholder-slate-400">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div>
            <button type="submit" class="w-full py-2.5 px-4 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold text-sm rounded-xl transition shadow-sm transform hover:scale-[1.01]">
                Konfirmasi Sandi
            </button>
        </div>
    </form>
</x-guest-layout>
