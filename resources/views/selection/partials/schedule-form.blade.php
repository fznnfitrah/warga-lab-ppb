<div class="bg-white p-6 shadow-sm sm:rounded-lg">
    <h2 class="text-lg font-semibold text-gray-900">Tambah Jadwal Tes</h2>

    <form method="POST" action="{{ route('test-schedules.store') }}" class="mt-4 space-y-4">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="schedule_period" value="Periode" />
                <select id="schedule_period" name="recruitment_period_id" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach ($periods as $period)
                        <option value="{{ $period->id }}" @selected(old('recruitment_period_id') == $period->id)>
                            {{ $period->name }}
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('recruitment_period_id')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="schedule_title" value="Nama Tes" />
                <x-text-input id="schedule_title" name="title" type="text" class="mt-1 block w-full"
                              :value="old('title')" placeholder="Microteaching" required />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="scheduled_at" value="Waktu" />
                <x-text-input id="scheduled_at" name="scheduled_at" type="datetime-local" class="mt-1 block w-full"
                              :value="old('scheduled_at')" required />
                <x-input-error :messages="$errors->get('scheduled_at')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="location" value="Lokasi" />
                <x-text-input id="location" name="location" type="text" class="mt-1 block w-full"
                              :value="old('location')" placeholder="Lab 1 / tautan meeting" />
                <x-input-error :messages="$errors->get('location')" class="mt-2" />
            </div>
        </div>

        <div>
            <x-input-label for="instructions" value="Ketentuan / Catatan" />
            <textarea id="instructions" name="instructions" rows="2"
                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('instructions') }}</textarea>
            <x-input-error :messages="$errors->get('instructions')" class="mt-2" />
        </div>

        <x-primary-button>Simpan Jadwal</x-primary-button>
    </form>
</div>
