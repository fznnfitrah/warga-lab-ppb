<section>
    <header class="pb-3 border-b-2 border-forest-950">
        <h2 class="text-base font-extrabold uppercase tracking-wider text-forest-950">
            {{ __('Informasi Profil') }}
        </h2>
        <p class="mt-1 text-xs text-ink/80">
            {{ __('Perbarui nama dan alamat email akun Anda.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="mt-2 p-3 bg-sunbadge border-2 border-forest-950 text-xs">
                <p class="font-bold text-forest-950">
                    {{ __('Alamat email Anda belum terverifikasi.') }}
                    <button form="send-verification" class="underline font-extrabold ml-1 hover:text-forest-800">
                        {{ __('Klik di sini untuk mengirim ulang email verifikasi.') }}
                    </button>
                </p>

                @if (session('status') === 'verification-link-sent')
                <p class="mt-1.5 font-extrabold text-forest-900">
                    {{ __('Tautan verifikasi baru telah dikirim ke alamat email Anda.') }}
                </p>
                @endif
            </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
            <p
                x-data="{ show: true }"
                x-show="show"
                x-transition
                x-init="setTimeout(() => show = false, 2000)"
                class="text-xs font-extrabold uppercase tracking-wider text-forest-800">{{ __('Tersimpan.') }}</p>
            @endif
        </div>
    </form>
</section>