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
            <p class="text-xs font-extrabold uppercase tracking-wider text-limecard">Tahap 02</p>
            <h2 class="font-extrabold text-xl uppercase tracking-tight leading-tight">
                {{ __('Jadwal Tes & Penilaian Seleksi') }}
            </h2>
        </div>
    </x-slot>

    <div class="space-y-6">
        <x-flash-status />
        <x-form-errors />

        @if ($isStaff)
        @include('selection.partials.schedule-form')
        @endif

        @include('selection.partials.schedule-list')

        @if ($isCandidate)
        @include('selection.partials.my-result')
        @elseif ($isStaff)
        <div class="brutal-card p-6 space-y-4">
            <h3 class="text-base font-extrabold uppercase tracking-wider text-forest-950 pb-3 border-b-2 border-forest-950">
                Penilaian Akhir Peserta (Lolos Administrasi)
            </h3>

            @if ($eligibleApplications->isEmpty())
            <x-empty-state message="Belum ada peserta yang lolos seleksi administrasi untuk dinilai." />
            @else
            <div class="space-y-4">
                @foreach ($eligibleApplications as $app)
                <div class="border-2 border-forest-950 p-4 bg-white space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-extrabold text-sm text-forest-950">{{ $app->user?->name ?? '-' }}</span>
                            <span class="text-xs text-ink/75">• NIM {{ $app->nim }} • {{ $app->period?->name ?? '-' }}</span>
                        </div>
                        <x-status-badge :status="$app->assessment?->final_status ?? 'pending'" />
                    </div>

                    @include('selection.partials.assessment-form', [
                    'application' => $app,
                    'assessment' => $app->assessment,
                    ])
                </div>
                @endforeach
            </div>
            @endif
        </div>
        @endif
    </div>
</x-app-layout>