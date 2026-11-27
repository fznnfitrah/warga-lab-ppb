<div class="bg-white p-6 shadow-sm sm:rounded-lg">
    <h2 class="text-lg font-semibold text-gray-900">Status Tes &amp; Hasil Seleksi Saya</h2>

    <div class="mt-4 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                <tr>
                    <th class="px-3 py-2">Periode</th>
                    <th class="px-3 py-2">Status Admin</th>
                    <th class="px-3 py-2">Kehadiran</th>
                    <th class="px-3 py-2">Nilai Akhir</th>
                    <th class="px-3 py-2">Hasil Seleksi</th>
                    <th class="px-3 py-2">Konfirmasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($myApplications as $application)
                    @php($assessment = $application->assessment)
                    <tr>
                        <td class="px-3 py-3">{{ $application->period->name }}</td>
                        <td class="px-3 py-3"><x-status-badge :status="$application->admin_status" /></td>
                        <td class="px-3 py-3">
                            {{ $assessment?->attended_all_tests ? 'Hadir Lengkap' : 'Belum Tercatat' }}
                        </td>
                        <td class="px-3 py-3">{{ $assessment?->final_score ?? '-' }}</td>
                        <td class="px-3 py-3">
                            @if ($assessment)
                                <x-status-badge :status="$assessment->final_status" />
                                <span class="mt-1 block text-xs text-gray-500">
                                    {{ $assessment->final_status->label() }}
                                </span>
                            @else
                                <span class="text-xs text-gray-500">Belum dinilai</span>
                            @endif
                        </td>
                        <td class="px-3 py-3">
                            @if ($assessment && $assessment->final_status === \App\Enums\AssessmentStatus::Accepted && $application->admin_status->isPassed())
                                <form method="POST" action="{{ route('assessments.confirm', $assessment) }}"
                                      class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    <select name="acceptance_confirmation"
                                            class="rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @foreach (\App\Enums\AcceptanceConfirmation::options() as $value => $label)
                                            @continue($value === \App\Enums\AcceptanceConfirmation::Pending->value)
                                            <option value="{{ $value }}"
                                                @selected($assessment->acceptance_confirmation->value === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-secondary-button type="submit">Kirim</x-secondary-button>
                                </form>
                                @if ($assessment->confirmed_at)
                                    <span class="mt-1 block text-xs text-gray-500">
                                        Diperbarui: {{ $assessment->confirmed_at->format('d/m/Y H:i') }}
                                    </span>
                                @endif
                            @elseif ($assessment && $assessment->final_status === \App\Enums\AssessmentStatus::Accepted)
                                <span class="text-xs text-gray-500">Menunggu verifikasi administrasi.</span>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-3 py-4">
                            <x-empty-state message="Belum ada data pendaftaran." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
