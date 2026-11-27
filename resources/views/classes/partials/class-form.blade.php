<div class="bg-white p-6 shadow-sm sm:rounded-lg">
    <h2 class="text-lg font-semibold text-gray-900">Tambah Kelas Mengajar</h2>

    <form method="POST" action="{{ route('classes.store') }}" class="mt-4 space-y-4">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="class_period" value="Periode" />
                <select id="class_period" name="recruitment_period_id" required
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
                <x-input-label for="course_name" value="Mata Kuliah / Praktikum" />
                <x-text-input id="course_name" name="course_name" type="text" class="mt-1 block w-full"
                              :value="old('course_name')" required />
                <x-input-error :messages="$errors->get('course_name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="class_code" value="Kode Kelas" />
                <x-text-input id="class_code" name="class_code" type="text" class="mt-1 block w-full"
                              :value="old('class_code')" placeholder="IF-2A" required />
                <x-input-error :messages="$errors->get('class_code')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="day_of_week" value="Hari" />
                <select id="day_of_week" name="day_of_week" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach (\App\Enums\DayOfWeek::options() as $value => $label)
                        <option value="{{ $value }}" @selected(old('day_of_week') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('day_of_week')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="start_time" value="Jam Mulai" />
                <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-full"
                              :value="old('start_time')" required />
                <x-input-error :messages="$errors->get('start_time')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="end_time" value="Jam Selesai" />
                <x-text-input id="end_time" name="end_time" type="time" class="mt-1 block w-full"
                              :value="old('end_time')" required />
                <x-input-error :messages="$errors->get('end_time')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="room" value="Ruang" />
                <x-text-input id="room" name="room" type="text" class="mt-1 block w-full" :value="old('room')" />
                <x-input-error :messages="$errors->get('room')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="assistant_quota" value="Kuota Asisten" />
                <x-text-input id="assistant_quota" name="assistant_quota" type="number" min="1"
                              class="mt-1 block w-full" :value="old('assistant_quota', 2)" required />
                <x-input-error :messages="$errors->get('assistant_quota')" class="mt-2" />
            </div>
        </div>

        <div>
            <x-input-label for="class_notes" value="Catatan" />
            <x-text-input id="class_notes" name="notes" type="text" class="mt-1 block w-full" :value="old('notes')" />
            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
        </div>

        <x-primary-button>Simpan Kelas</x-primary-button>
    </form>
</div>
