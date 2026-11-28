<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-wider text-limecard">Manajemen Rekrutmen</p>
            <h2 class="font-extrabold text-xl uppercase tracking-tight leading-tight">
                {{ __('Periode & Kuota') }}
            </h2>
        </div>
    </x-slot>

    <div class="space-y-6">
        <x-flash-status />
        <x-form-errors />

        @include('periods.partials.form')

        <div class="space-y-5">
            @forelse ($periods as $period)
            <section class="brutal-card p-6 space-y-4">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-4 border-b-2 border-forest-950">
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h3 class="text-lg font-extrabold uppercase text-forest-950">{{ $period->name }}</h3>
                            <x-status-badge :status="$period->status" />
                        </div>
                        <p class="mt-1 text-xs font-semibold text-ink/75">
                            {{ $period->semester ?: '-' }} {{ $period->academic_year ? '• ' . $period->academic_year : '' }}
                            @if ($period->registration_start || $period->registration_end)
                            • {{ $period->registration_start ?? '?' }} s/d {{ $period->registration_end ?? '?' }}
                            @endif
                        </p>
                        @if ($period->notes)
                        <p class="mt-1 text-xs text-ink/80">{{ $period->notes }}</p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <div class="px-3 py-1.5 bg-forest-50 border-2 border-forest-950 text-xs font-extrabold uppercase">
                            Total Disetujui: <span class="text-forest-800">{{ $period->total_approved_quota }}</span>
                        </div>

                        <form method="POST" action="{{ route('periods.status', $period) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="brutal-input text-xs py-1.5" aria-label="Status Periode">
                                @foreach (['draft' => 'Draft', 'open' => 'Dibuka', 'closed' => 'Ditutup'] as $val => $lbl)
                                <option value="{{ $val }}" @selected($period->status === $val || (is_object($period->status) && $period->status->value === $val))>{{ $lbl }}</option>
                                @endforeach
                            </select>
                            <x-secondary-button type="submit" class="py-1.5">{{ __('Ubah Status') }}</x-secondary-button>
                        </form>
                    </div>
                </div>

                <div class="space-y-2.5">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-forest-800">Daftar Kuota</h4>
                    @forelse ($period->quotas as $quota)
                    @include('periods.partials.quota-item', ['quota' => $quota])
                    @empty
                    <x-empty-state message="Belum ada kuota pada periode ini." />
                    @endforelse
                </div>

                <form method="POST" action="{{ route('quotas.store', $period) }}" class="pt-3 border-t-2 border-dashed border-forest-950/40 grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end">
                    @csrf
                    <div class="sm:col-span-3">
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-forest-950 mb-1">Label Kuota Baru</label>
                        <input type="text" name="label" placeholder="Contoh: Asisten Praktikum" class="brutal-input w-full text-xs py-1.5" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-forest-950 mb-1">Target</label>
                        <input type="number" min="0" name="target_count" value="0" class="brutal-input w-full text-xs py-1.5" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-forest-950 mb-1">Disetujui</label>
                        <input type="number" min="0" name="approved_count" value="0" class="brutal-input w-full text-xs py-1.5" required>
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-forest-950 mb-1">Catatan</label>
                        <input type="text" name="notes" class="brutal-input w-full text-xs py-1.5">
                    </div>
                    <div class="sm:col-span-2 flex justify-end">
                        <x-primary-button class="w-full justify-center py-1.5">{{ __('Tambah Kuota') }}</x-primary-button>
                    </div>
                </form>
            </section>
            @empty
            <x-empty-state message="Belum ada periode pendaftaran." />
            @endforelse
        </div>
    </div>
</x-app-layout>