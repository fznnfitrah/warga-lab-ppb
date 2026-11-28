<div class="brutal-card p-6">
    <h3 class="text-base font-extrabold uppercase tracking-wider text-forest-950 pb-3 border-b-2 border-forest-950">
        Form Pendaftaran Asisten
    </h3>

    @if ($openPeriods->isEmpty())
    <div class="mt-4">
        <x-empty-state message="Saat ini belum ada periode pendaftaran yang dibuka." />
    </div>
    @else
    <form method="POST" action="{{ route('applications.store') }}" class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf

        <div class="md:col-span-2">
            <x-input-label for="recruitment_period_id" :value="__('Periode Pendaftaran')" />
            <select id="recruitment_period_id" name="recruitment_period_id" class="brutal-input mt-1 block w-full text-sm" required>
                <option value="">-- Pilih Periode --</option>
                @foreach ($openPeriods as $period)
                <option value="{{ $period->id }}" @selected(old('recruitment_period_id')==$period->id)>
                    {{ $period->name }} {{ $period->academic_year ? '(' . $period->academic_year . ')' : '' }}
                </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('recruitment_period_id')" />
        </div>

        <div>
            <x-input-label for="nim" :value="__('NIM')" />
            <x-text-input id="nim" name="nim" type="text" class="mt-1 block w-full" :value="old('nim')" required />
            <x-input-error :messages="$errors->get('nim')" />
        </div>

        <div>
            <x-input-label for="angkatan" :value="__('Angkatan')" />
            <x-text-input id="angkatan" name="angkatan" type="number" min="2000" max="2100" class="mt-1 block w-full" :value="old('angkatan')" required />
            <x-input-error :messages="$errors->get('angkatan')" />
        </div>

        <div>
            <x-input-label for="phone" :value="__('No. HP / WhatsApp')" />
            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone')" />
            <x-input-error :messages="$errors->get('phone')" />
        </div>

        <div>
            <x-input-label for="portfolio_or_link" :value="__('Link Portofolio / GitHub (URL)')" />
            <x-text-input id="portfolio_or_link" name="portfolio_or_link" type="url" class="mt-1 block w-full" :value="old('portfolio_or_link')" placeholder="https://..." />
            <x-input-error :messages="$errors->get('portfolio_or_link')" />
        </div>

        <div class="md:col-span-2">
            <x-input-label for="motivation" :value="__('Motivasi')" />
            <textarea id="motivation" name="motivation" rows="3" class="brutal-input mt-1 block w-full text-sm">{{ old('motivation') }}</textarea>
            <x-input-error :messages="$errors->get('motivation')" />
        </div>

        <div class="md:col-span-2 flex justify-end pt-1">
            <x-primary-button>{{ __('Kirim Pendaftaran') }}</x-primary-button>
        </div>
    </form>
    @endif
</div>