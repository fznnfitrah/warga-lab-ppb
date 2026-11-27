<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Plotting &amp; Pemilihan Kelas Mengajar
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <x-flash-status />
            <x-form-errors />

            @if (auth()->user()->isStaff())
                @include('classes.partials.class-form')
            @elseif (auth()->user()->isCandidate())
                @include('classes.partials.my-assignments')
            @endif

            @forelse ($periods as $period)
                @include('classes.partials.class-table', ['period' => $period])
            @empty
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <x-empty-state message="Belum ada periode rekrutmen." />
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
