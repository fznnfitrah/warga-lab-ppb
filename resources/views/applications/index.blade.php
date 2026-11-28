@php
$user = auth()->user();
$isStaff = $user && method_exists($user, 'isStaff')
? $user->isStaff()
: ($user && in_array($user->role, ['koordinator', 'panitia'], true));
$isCandidate = $user && method_exists($user, 'isCandidate')
? $user->isCandidate()
: ($user && $user->role === 'calon_asisten');
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-wider text-limecard">Tahap 01</p>
            <h2 class="font-extrabold text-xl uppercase tracking-tight leading-tight">
                {{ __('Pendaftaran & Seleksi Administrasi') }}
            </h2>
        </div>
    </x-slot>

    <div class="space-y-6">
        <x-flash-status />
        <x-form-errors />

        @if ($isCandidate)
        @include('applications.partials.application-form')
        @include('applications.partials.my-applications')
        @elseif ($isStaff)
        @include('applications.partials.admin-table')
        @endif
    </div>
</x-app-layout>