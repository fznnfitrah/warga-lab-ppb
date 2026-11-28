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
            <p class="text-xs font-extrabold uppercase tracking-wider text-limecard">Tahap 03</p>
            <h2 class="font-extrabold text-xl uppercase tracking-tight leading-tight">
                {{ __('Plotting Kelas Mengajar') }}
            </h2>
        </div>
    </x-slot>

    <div class="space-y-6">
        <x-flash-status />
        <x-form-errors />

        @if ($isStaff)
        @include('classes.partials.class-form')
        @endif

        @if ($isCandidate)
        @include('classes.partials.my-assignments', ['myAssignments' => $myAssignments ?? collect()])
        @endif

        @forelse ($periods as $period)
        @include('classes.partials.class-table', [
        'period' => $period,
        'confirmedApplications' => $confirmedApplications ?? collect(),
        'myAssignments' => $myAssignments ?? collect(),
        ])
        @empty
        <x-empty-state message="Belum ada periode dengan daftar kelas mengajar." />
        @endforelse
    </div>
</x-app-layout>