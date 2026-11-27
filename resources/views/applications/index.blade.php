<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Pendaftaran &amp; Seleksi Administrasi
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <x-flash-status />
            <x-form-errors />

            @if (auth()->user()->isCandidate())
                @include('applications.partials.application-form')
                @include('applications.partials.my-applications')
            @elseif (auth()->user()->isStaff())
                @include('applications.partials.admin-table')
            @endif
        </div>
    </div>
</x-app-layout>
