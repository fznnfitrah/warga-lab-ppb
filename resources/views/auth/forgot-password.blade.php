<x-guest-layout>
    <div class="mb-4 pb-3 border-b-2 border-forest-950">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-forest-700">Pemulihan Akun</p>
        <h1 class="text-xl font-extrabold uppercase tracking-tight text-forest-950">Lupa Password</h1>
    </div>

    <p class="mb-4 text-xs font-medium text-ink/80 leading-relaxed">
        {{ __('Masukkan alamat email Anda dan kami akan mengirimkan tautan untuk mengatur ulang password.') }}
    </p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="pt-2 flex justify-end">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>