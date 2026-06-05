<section class="space-y-6">
    <header class="border-b border-slate-100 pb-4">
        <h2 class="text-lg font-bold text-slate-800 flex items-center">
            <svg class="w-5 h-5 mr-2 text-kerjaku-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            {{ __('Informasi Kredensial Profil') }}
        </h2>

        <p class="mt-1 text-xs font-semibold text-slate-400">
            {{ __('Perbarui data nama lengkap dan alamat email utama Anda.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- Profile Photo (Avatar) Upload -->
        <div x-data="{
            imageUrl: '{{ $user->avatar ? asset('storage/' . $user->avatar) : '' }}',
            hasAvatar: {{ $user->avatar ? 'true' : 'false' }},
            isRemoved: false,
            fileChosen(event) {
                const file = event.target.files[0];
                if (file) {
                    this.imageUrl = URL.createObjectURL(file);
                    this.hasAvatar = true;
                    this.isRemoved = false;
                }
            },
            removeAvatar() {
                this.imageUrl = '';
                this.hasAvatar = false;
                this.isRemoved = true;
                this.$refs.avatarInput.value = '';
            }
        }" class="space-y-4 pb-6 border-b border-slate-100">
            <x-input-label :value="__('Foto Profil')" class="text-sm font-semibold text-slate-700 mb-1.5" />
            
            <div class="flex items-center space-x-6">
                <!-- Avatar Preview -->
                <div class="relative w-24 h-24 rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm flex items-center justify-center bg-gradient-to-br from-slate-50 to-slate-100 shrink-0">
                    <template x-if="imageUrl">
                        <img :src="imageUrl" alt="{{ $user->name }}" class="w-full h-full object-cover">
                    </template>
                    <template x-if="!imageUrl">
                        <span class="text-3xl font-black text-slate-400 select-none uppercase">
                            {{ substr($user->name, 0, 2) }}
                        </span>
                    </template>
                </div>

                <!-- Control Buttons -->
                <div class="space-y-2">
                    <div class="flex items-center space-x-2">
                        <!-- Choose New File -->
                        <button type="button" @click="$refs.avatarInput.click()" class="inline-flex items-center px-4 py-2 bg-white border border-slate-200 rounded-xl font-bold text-xs text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-kerjaku-primary transition ease-in-out duration-150 shadow-sm">
                            <svg class="w-4 h-4 mr-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            Pilih Foto Baru
                        </button>
                        
                        <!-- Remove Photo -->
                        <button type="button" x-show="hasAvatar" @click="removeAvatar()" class="inline-flex items-center px-4 py-2 bg-rose-50 border border-rose-100 rounded-xl font-bold text-xs text-rose-700 hover:bg-rose-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-500 transition ease-in-out duration-150 shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Hapus Foto
                        </button>
                    </div>
                    
                    <p class="text-[10px] font-semibold text-slate-400">
                        Format: JPG, JPEG, PNG, GIF, WEBP. Maksimal 2MB.
                    </p>
                </div>
            </div>

            <!-- Hidden File Input -->
            <input type="file" id="avatar" name="avatar" class="hidden" x-ref="avatarInput" accept="image/*" @change="fileChosen">
            
            <!-- Remove Avatar Flag -->
            <input type="hidden" name="remove_avatar" :value="isRemoved ? 1 : 0">

            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-sm font-semibold text-slate-700 mb-1.5" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Alamat Email')" class="text-sm font-semibold text-slate-700 mb-1.5" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 p-3 bg-amber-50 border border-amber-200 rounded-xl text-amber-800">
                    <p class="text-xs font-semibold flex items-center">
                        <svg class="w-4 h-4 mr-2 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        {{ __('Alamat email Anda belum terverifikasi.') }}
                        
                        <button form="send-verification" class="underline ml-2 hover:text-amber-950 transition">
                            {{ __('Klik di sini untuk mengirim ulang email verifikasi.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-xs font-bold text-emerald-600">
                            {{ __('Tautan verifikasi baru telah dikirimkan ke email Anda.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-slate-100">
            <x-primary-button>{{ __('Simpan Profil') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-xs font-bold text-emerald-600 flex items-center bg-emerald-50 px-3.5 py-1.5 rounded-lg border border-emerald-100"
                >
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    <span>{{ __('Berhasil disimpan.') }}</span>
                </div>
            @endif
        </div>
    </form>
</section>
