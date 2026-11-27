<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Periode Rekrutmen &amp; Kuota
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <x-flash-status />
            <x-form-errors />

            @include('periods.partials.form')

            @forelse ($periods as $period)
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $period->name }}</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                {{ $period->semester }} {{ $period->academic_year }} |
                                {{ optional($period->registration_start)->format('Y-m-d') ?? '-' }}
                                s/d
                                {{ optional($period->registration_end)->format('Y-m-d') ?? '-' }}
                            </p>
                            <p class="mt-1 text-sm text-gray-600">
                                Total kuota disetujui:
                                <strong>{{ $period->total_approved_quota }}</strong>
                            </p>
                        </div>
                        <x-status-badge :status="$period->status" />
                    </div>

                    <form method="POST" action="{{ route('periods.status', $period) }}"
                          class="mt-4 flex flex-wrap items-end gap-2">
                        @csrf
                        @method('PATCH')
                        <div>
                            <x-input-label :for="'period-status-'.$period->id" value="Ubah Status" />
                            <select :id="'period-status-'.$period->id" name="status"
                                    class="mt-1 block rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach (\App\Enums\RecruitmentPeriodStatus::options() as $value => $label)
                                    <option value="{{ $value }}" @selected($period->status->value === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <x-secondary-button type="submit">Simpan Status</x-secondary-button>
                    </form>

                    <h4 class="mt-6 text-sm font-semibold uppercase text-gray-500">Daftar Kuota</h4>
                    <ul class="mt-3 space-y-2">
                        @forelse ($period->quotas as $quota)
                            @include('periods.partials.quota-item', ['quota' => $quota])
                        @empty
                            <li>
                                <x-empty-state message="Belum ada data kuota." />
                            </li>
                        @endforelse
                    </ul>

                    <form method="POST" action="{{ route('quotas.store', $period) }}"
                          class="mt-4 flex flex-wrap items-end gap-2 border-t border-gray-100 pt-4">
                        @csrf
                        <div class="min-w-48 flex-1">
                            <x-input-label :for="'new-quota-label-'.$period->id" value="Label Kuota" />
                            <x-text-input :id="'new-quota-label-'.$period->id" name="label" type="text"
                                          class="mt-1 block w-full" placeholder="Praktikum / mata kuliah" required />
                        </div>
                        <div>
                            <x-input-label :for="'new-quota-target-'.$period->id" value="Target" />
                            <x-text-input :id="'new-quota-target-'.$period->id" name="target_count" type="number"
                                          min="0" value="0" class="mt-1 block w-24" />
                        </div>
                        <div>
                            <x-input-label :for="'new-quota-approved-'.$period->id" value="Disetujui" />
                            <x-text-input :id="'new-quota-approved-'.$period->id" name="approved_count" type="number"
                                          min="0" value="0" class="mt-1 block w-24" />
                        </div>
                        <div class="min-w-40 flex-1">
                            <x-input-label :for="'new-quota-notes-'.$period->id" value="Catatan" />
                            <x-text-input :id="'new-quota-notes-'.$period->id" name="notes" type="text"
                                          class="mt-1 block w-full" />
                        </div>
                        <x-primary-button type="submit">Tambah Kuota</x-primary-button>
                    </form>
                </div>
            @empty
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <x-empty-state message="Belum ada periode rekrutmen." />
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
