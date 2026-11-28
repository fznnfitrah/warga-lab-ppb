<div class="brutal-card p-6">
    <h3 class="text-base font-extrabold uppercase tracking-wider text-forest-950 pb-3 border-b-2 border-forest-950">
        Tambah Kelas Mengajar
    </h3>

    <form method="POST" action="{{ route('classes.store') }}" class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
        @csrf

        <div>
            <x-input-label for="class_period_id" :value="__('Periode')" />
            <select id="class_period_id" name="recruitment_period_id" class="brutal-input mt-1 block w-full text-sm" required>
                <option value="">-- Pilih Periode --</option>
                @foreach ($periods as $period)
                <option value="{{ $period->id }}" @selected(old('recruitment_period_id')==$period->id)>{{ $period->name }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('recruitment_period_id')" />
        </div>

        <div>
            <x-input-label for="course_name" :value="__('Mata Kuliah / Praktikum')" />
            <x-text-input id="course_name" name="course_name" type="text" class="mt-1 block w-full" :value="old('course_name')" required />
            <x-input-error :messages="$errors->get('course_name')" />
        </div>

        <div>
            <x-input-label for="class_code" :value="__('Kode Kelas')" />
            <x-text-input id="class_code" name="class_code" type="text" class="mt-1 block w-full" :value="old('class_code')" placeholder="IF-A / TI-01" required />
            <x-input-error :messages="$errors->get('class_code')" />
        </div>

        <div>
            <x-input-label for="day_of_week" :value="__('Hari')" />
            <select id="day_of_week" name="day_of_week" class="brutal-input mt-1 block w-full text-sm" required>
                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $day)
                <option value="{{ $day }}" @selected(old('day_of_week')===$day)>{{ $day }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('day_of_week')" />
        </div>

        <div>
            <x-input-label for="start_time" :value="__('Jam Mulai (H:i)')" />
            <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-full" :value="old('start_time')" required />
            <x-input-error :messages="$errors->get('start_time')" />
        </div>

        <div>
            <x-input-label for="end_time" :value="__('Jam Selesai (H:i)')" />
            <x-text-input id="end_time" name="end_time" type="time" class="mt-1 block w-full" :value="old('end_time')" required />
            <x-input-error :messages="$errors->get('end_time')" />
        </div>

        <div>
            <x-input-label for="class_room" :value="__('Ruangan / Lab')" />
            <x-text-input id="class_room" name="room" type="text" class="mt-1 block w-full" :value="old('room')" />
            <x-input-error :messages="$errors->get('room')" />
        </div>

        <div>
            <x-input-label for="assistant_quota" :value="__('Kuota Asisten')" />
            <x-text-input id="assistant_quota" name="assistant_quota" type="number" min="1" class="mt-1 block w-full" :value="old('assistant_quota', 1)" required />
            <x-input-error :messages="$errors->get('assistant_quota')" />
        </div>

        <div>
            <x-input-label for="class_notes" :value="__('Catatan')" />
            <x-text-input id="class_notes" name="notes" type="text" class="mt-1 block w-full" :value="old('notes')" />
            <x-input-error :messages="$errors->get('notes')" />
        </div>

        <div class="md:col-span-3 flex justify-end">
            <x-primary-button>{{ __('Tambah Kelas') }}</x-primary-button>
        </div>
    </form>
</div>