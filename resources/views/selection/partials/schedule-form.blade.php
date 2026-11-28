<div class="brutal-card p-6">
    <h3 class="text-base font-extrabold uppercase tracking-wider text-forest-950 pb-3 border-b-2 border-forest-950">
        Tambah Jadwal Tes
    </h3>

    <form method="POST" action="{{ route('test-schedules.store') }}" class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf

        <div>
            <x-input-label for="schedule_period_id" :value="__('Periode')" />
            <select id="schedule_period_id" name="recruitment_period_id" class="brutal-input mt-1 block w-full text-sm" required>
                <option value="">-- Pilih Periode --</option>
                @foreach ($periods as $period)
                <option value="{{ $period->id }}" @selected(old('recruitment_period_id')==$period->id)>{{ $period->name }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('recruitment_period_id')" />
        </div>

        <div>
            <x-input-label for="schedule_title" :value="__('Judul Tes')" />
            <x-text-input id="schedule_title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" required />
            <x-input-error :messages="$errors->get('title')" />
        </div>

        <div>
            <x-input-label for="scheduled_at" :value="__('Waktu Pelaksanaan')" />
            <x-text-input id="scheduled_at" name="scheduled_at" type="datetime-local" class="mt-1 block w-full" :value="old('scheduled_at')" required />
            <x-input-error :messages="$errors->get('scheduled_at')" />
        </div>

        <div>
            <x-input-label for="schedule_location" :value="__('Lokasi / Ruangan')" />
            <x-text-input id="schedule_location" name="location" type="text" class="mt-1 block w-full" :value="old('location')" />
            <x-input-error :messages="$errors->get('location')" />
        </div>

        <div class="md:col-span-2">
            <x-input-label for="schedule_instructions" :value="__('Instruksi Tes')" />
            <textarea id="schedule_instructions" name="instructions" rows="2" class="brutal-input mt-1 block w-full text-sm">{{ old('instructions') }}</textarea>
            <x-input-error :messages="$errors->get('instructions')" />
        </div>

        <div class="md:col-span-2 flex justify-end">
            <x-primary-button>{{ __('Simpan Jadwal') }}</x-primary-button>
        </div>
    </form>
</div>