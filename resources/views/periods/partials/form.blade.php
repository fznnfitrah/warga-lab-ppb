<div class="bg-white p-6 shadow-sm sm:rounded-lg">
    <h2 class="text-lg font-semibold text-gray-900">Buat Periode Baru</h2>

    <form method="POST" action="{{ route('periods.store') }}" class="mt-4 space-y-4">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="period_name" value="Nama Periode" />
                <x-text-input id="period_name" name="name" type="text" class="mt-1 block w-full"
                              :value="old('name')" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="period_status" value="Status" />
                <select id="period_status" name="status" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach (\App\Enums\RecruitmentPeriodStatus::options() as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', 'draft') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('status')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="semester" value="Semester" />
                <x-text-input id="semester" name="semester" type="text" class="mt-1 block w-full"
                              :value="old('semester')" placeholder="Genap" />
                <x-input-error :messages="$errors->get('semester')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="academic_year" value="Tahun Ajaran" />
                <x-text-input id="academic_year" name="academic_year" type="text" class="mt-1 block w-full"
                              :value="old('academic_year')" placeholder="2026/2027" />
                <x-input-error :messages="$errors->get('academic_year')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="registration_start" value="Mulai Pendaftaran" />
                <x-text-input id="registration_start" name="registration_start" type="date" class="mt-1 block w-full"
                              :value="old('registration_start')" />
                <x-input-error :messages="$errors->get('registration_start')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="registration_end" value="Selesai Pendaftaran" />
                <x-text-input id="registration_end" name="registration_end" type="date" class="mt-1 block w-full"
                              :value="old('registration_end')" />
                <x-input-error :messages="$errors->get('registration_end')" class="mt-2" />
            </div>
        </div>

        <div>
            <x-input-label for="period_notes" value="Catatan" />
            <x-text-input id="period_notes" name="notes" type="text" class="mt-1 block w-full" :value="old('notes')" />
            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
        </div>

        <x-primary-button>Simpan Periode</x-primary-button>
    </form>
</div>
