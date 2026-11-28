<x-guest-layout>
    <div class="mb-5 pb-3 border-b-2 border-forest-950">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-forest-700">Akses Akun</p>
        <h1 class="text-xl font-extrabold uppercase tracking-tight text-forest-950">Masuk ke WargaLab</h1>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" class="border-2 border-forest-950 text-forest-800 focus:ring-0" name="remember">
                <span class="text-xs font-bold text-forest-950">{{ __('Ingat saya') }}</span>
            </label>

            @if (Route::has('password.request'))
            <a class="text-xs font-extrabold underline text-forest-800 hover:text-forest-950" href="{{ route('password.request') }}">
                {{ __('Lupa password?') }}
            </a>
            @endif
        </div>

        <div class="pt-3 border-t-2 border-forest-950 flex items-center justify-between gap-3">
            @if (Route::has('register'))
            <a class="text-xs font-extrabold uppercase tracking-wider underline text-forest-800 hover:text-forest-950" href="{{ route('register') }}">
                {{ __('Buat Akun') }}
            </a>
            @endif

            <x-primary-button>
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>