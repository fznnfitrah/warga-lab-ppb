{{-- resources/views/auth/confirm-password.blade.php --}}
<x-guest-layout>
    <div class="mb-4 pb-3 border-b-2 border-forest-950">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-forest-700">Keamanan</p>
        <h1 class="text-xl font-extrabold uppercase tracking-tight text-forest-950">Konfirmasi Password</h1>
    </div>

    <p class="mb-4 text-xs font-medium text-ink/80 leading-relaxed">
        {{ __('Ini adalah area aman aplikasi. Silakan konfirmasi password Anda sebelum melanjutkan.') }}
    </p>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="pt-2 flex justify-end">
            <x-primary-button>
                {{ __('Confirm') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>