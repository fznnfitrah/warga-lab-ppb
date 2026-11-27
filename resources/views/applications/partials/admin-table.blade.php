<div class="bg-white p-6 shadow-sm sm:rounded-lg">
    <h2 class="text-lg font-semibold text-gray-900">Daftar Pendaftar &amp; Verifikasi Administrasi</h2>

    <div class="mt-4 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                <tr>
                    <th class="px-3 py-2">Peserta</th>
                    <th class="px-3 py-2">NIM / Angkatan</th>
                    <th class="px-3 py-2">Periode</th>
                    <th class="px-3 py-2">Berkas</th>
                    <th class="px-3 py-2">Verifikasi</th>
                    <th class="px-3 py-2">Hardcopy</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($applications as $application)
                    <tr>
                        <td class="px-3 py-3">
                            <div class="font-medium text-gray-900">{{ $application->user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $application->user->email }}</div>
                        </td>
                        <td class="px-3 py-3">{{ $application->nim }} / {{ $application->angkatan }}</td>
                        <td class="px-3 py-3">{{ $application->period->name }}</td>
                        <td class="px-3 py-3">
                            @if ($application->portfolio_or_link)
                                <a href="{{ $application->portfolio_or_link }}" target="_blank" rel="noopener"
                                   class="text-indigo-600 hover:text-indigo-800">Lihat</a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-3 py-3">
                            <form method="POST" action="{{ route('applications.verify-admin', $application) }}"
                                  class="space-y-2">
                                @csrf
                                @method('PATCH')
                                <select name="admin_status"
                                        class="block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @foreach (\App\Enums\AdminStatus::options() as $value => $label)
                                        <option value="{{ $value }}" @selected($application->admin_status->value === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="text" name="admin_notes" value="{{ $application->admin_notes }}"
                                       placeholder="Catatan verifikasi"
                                       class="block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <x-secondary-button type="submit">Simpan</x-secondary-button>
                            </form>
                        </td>
                        <td class="px-3 py-3">
                            @if ($application->admin_status->isPassed())
                                <form method="POST" action="{{ route('applications.hardcopy', $application) }}"
                                      class="space-y-2">
                                    @csrf
                                    @method('PATCH')
                                    <label class="flex items-center gap-2 text-sm">
                                        <input type="checkbox" name="hardcopy_submitted" value="1"
                                               @checked($application->hardcopy_submitted)
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                        Sudah diserahkan
                                    </label>
                                    <x-secondary-button type="submit">Update</x-secondary-button>
                                </form>
                            @else
                                <span class="text-xs text-gray-500">Hanya untuk peserta lolos administrasi</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-3 py-4">
                            <x-empty-state message="Belum ada pendaftar." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
