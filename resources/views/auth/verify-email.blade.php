{{-- resources/views/auth/verify-email.blade.php --}}
<x-guest-layout>
    <div class="mb-4 pb-3 border-b-2 border-forest-950">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-forest-700">Verifikasi</p>
        <h1 class="text-xl font-extrabold uppercase tracking-tight text-forest-950">Verifikasi Email</h1>
    </div>

    <p class="mb-4 text-xs font-medium text-ink/80 leading-relaxed">
        {{ __('Terima kasih telah mendaftar! Silakan verifikasi alamat email Anda dengan mengeklik tautan yang baru saja kami kirimkan.') }}
    </p>

    @if (session('status') == 'verification-link-sent')
    <div class="mb-4 px-3 py-2.5 bg-mintbadge text-forest-950 border-2 border-forest-950 shadow-brutal-sm font-bold text-xs">
        {{ __('Tautan verifikasi baru telah dikirim ke alamat email yang Anda daftarkan.') }}
    </div>
    @endif

    <div class="mt-4 pt-3 border-t-2 border-forest-950 flex items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-secondary-button type="submit">
                {{ __('Log Out') }}
            </x-secondary-button>
        </form>
    </div>
</x-guest-layout>