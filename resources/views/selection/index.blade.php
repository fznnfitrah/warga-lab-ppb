<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Jadwal Tes, Penilaian &amp; Hasil Akhir
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <x-flash-status />
            <x-form-errors />

            @if (auth()->user()->isStaff())
                @include('selection.partials.schedule-form')
            @endif

            @include('selection.partials.schedule-list')

            @if (auth()->user()->isCandidate())
                @include('selection.partials.my-result')
            @elseif (auth()->user()->isStaff())
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <h2 class="text-lg font-semibold text-gray-900">Penilaian &amp; Hasil Akhir (Lolos Administrasi)</h2>

                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                                <tr>
                                    <th class="px-3 py-2">Peserta</th>
                                    <th class="px-3 py-2">Periode</th>
                                    <th class="px-3 py-2">Hardcopy</th>
                                    <th class="px-3 py-2">Penilaian</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($eligibleApplications as $application)
                                    @php($assessment = $application->assessment)
                                    <tr>
                                        <td class="px-3 py-3">
                                            <div class="font-medium text-gray-900">{{ $application->user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $application->nim }}</div>
                                        </td>
                                        <td class="px-3 py-3">{{ $application->period->name }}</td>
                                        <td class="px-3 py-3">{{ $application->hardcopy_submitted ? 'Sudah' : 'Belum' }}</td>
                                        <td class="px-3 py-3">
                                            @include('selection.partials.assessment-form', ['application' => $application, 'assessment' => $assessment])
                                            @if ($assessment)
                                                <div class="mt-2 text-xs text-gray-500">
                                                    Konfirmasi peserta:
                                                    <strong>{{ $assessment->acceptance_confirmation->label() }}</strong>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-3 py-4">
                                            <x-empty-state message="Belum ada peserta yang lolos administrasi." />
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
