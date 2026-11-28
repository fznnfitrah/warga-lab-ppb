<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-wider text-limecard">Pengaturan Akun</p>
            <h2 class="font-extrabold text-xl uppercase tracking-tight leading-tight">
                {{ __('Profile') }}
            </h2>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="brutal-card p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="brutal-card p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="brutal-card p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>