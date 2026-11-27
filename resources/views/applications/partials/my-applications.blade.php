<div class="bg-white p-6 shadow-sm sm:rounded-lg">
    <h2 class="text-lg font-semibold text-gray-900">Riwayat Pendaftaran Saya</h2>

    <div class="mt-4 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                <tr>
                    <th class="px-3 py-2">Periode</th>
                    <th class="px-3 py-2">NIM / Angkatan</th>
                    <th class="px-3 py-2">Status Administrasi</th>
                    <th class="px-3 py-2">Catatan</th>
                    <th class="px-3 py-2">Hardcopy</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($myApplications as $application)
                    <tr>
                        <td class="px-3 py-3">{{ $application->period->name }}</td>
                        <td class="px-3 py-3">{{ $application->nim }} ({{ $application->angkatan }})</td>
                        <td class="px-3 py-3">
                            <x-status-badge :status="$application->admin_status" />
                        </td>
                        <td class="px-3 py-3">{{ $application->admin_notes ?? '-' }}</td>
                        <td class="px-3 py-3">
                            @if ($application->admin_status->isPassed())
                                {{ $application->hardcopy_submitted ? 'Sudah diserahkan' : 'Belum diserahkan' }}
                                @if ($application->hardcopy_submitted_at)
                                    <span class="block text-xs text-gray-500">
                                        {{ $application->hardcopy_submitted_at->format('d/m/Y H:i') }}
                                    </span>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-3 py-4">
                            <x-empty-state message="Belum ada pendaftaran." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
