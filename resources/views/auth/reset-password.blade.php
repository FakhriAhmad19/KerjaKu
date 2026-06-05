<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800 mb-1">Reset Kata Sandi</h2>
        <p class="text-sm text-slate-500">
            Silakan masukkan alamat email Anda dan buat kata sandi baru untuk akun Anda.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold uppercase text-slate-600 mb-2">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" placeholder="nama@perusahaan.com"
                class="w-full rounded-xl border-kerjaku-neutral focus:border-kerjaku-primary focus:ring-kerjaku-primary text-sm text-slate-700 placeholder-slate-400">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold uppercase text-slate-600 mb-2">Kata Sandi Baru</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••"
                class="w-full rounded-xl border-kerjaku-neutral focus:border-kerjaku-primary focus:ring-kerjaku-primary text-sm text-slate-700 placeholder-slate-400">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-bold uppercase text-slate-600 mb-2">Konfirmasi Kata Sandi Baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••"
                class="w-full rounded-xl border-kerjaku-neutral focus:border-kerjaku-primary focus:ring-kerjaku-primary text-sm text-slate-700 placeholder-slate-400">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <div>
            <button type="submit" class="w-full py-2.5 px-4 bg-kerjaku-primary hover:bg-opacity-95 text-white font-bold text-sm rounded-xl transition shadow-sm transform hover:scale-[1.01]">
                Atur Ulang Kata Sandi
            </button>
        </div>
    </form>
</x-guest-layout>
