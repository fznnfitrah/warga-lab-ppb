<div class="brutal-card p-6">
    <h3 class="text-base font-extrabold uppercase tracking-wider text-forest-950 pb-3 border-b-2 border-forest-950">
        Tambah Periode Pendaftaran
    </h3>

    <form method="POST" action="{{ route('periods.store') }}" class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
        @csrf

        <div class="md:col-span-2">
            <x-input-label for="period_name" :value="__('Nama Periode')" />
            <x-text-input id="period_name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="period_status" :value="__('Status Periode')" />
            <select id="period_status" name="status" class="brutal-input mt-1 block w-full text-sm" required>
                @foreach (['draft' => 'Draft', 'open' => 'Dibuka', 'closed' => 'Ditutup'] as $val =>$lbl)
                    <option value="{{ $val }}" @selected(old('status', 'draft') === $val)>{{$lbl }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('status')" />
        </div>

        <div>
            <x-input-label for="semester" :value="__('Semester')" />
            <x-text-input id="semester" name="semester" type="text" class="mt-1 block w-full" :value="old('semester')" placeholder="Ganjil / Genap" />
            <x-input-error :messages="$errors->get('semester')" />
        </div>

        <div>
            <x-input-label for="academic_year" :value="__('Tahun Akademik')" />
            <x-text-input id="academic_year" name="academic_year" type="text" class="mt-1 block w-full" :value="old('academic_year')" placeholder="2026/2027" />
            <x-input-error :messages="$errors->get('academic_year')" />
        </div>

        <div>
            <x-input-label for="registration_start" :value="__('Mulai Pendaftaran')" />
            <x-text-input id="registration_start" name="registration_start" type="date" class="mt-1 block w-full" :value="old('registration_start')" />
            <x-input-error :messages="$errors->get('registration_start')" />
        </div>

        <div>
            <x-input-label for="registration_end" :value="__('Akhir Pendaftaran')" />
            <x-text-input id="registration_end" name="registration_end" type="date" class="mt-1 block w-full" :value="old('registration_end')" />
            <x-input-error :messages="$errors->get('registration_end')" />
        </div>

        <div class="md:col-span-2">
            <x-input-label for="period_notes" :value="__('Catatan')" />
            <x-text-input id="period_notes" name="notes" type="text" class="mt-1 block w-full" :value="old('notes')" />
            <x-input-error :messages="$errors->get('notes')" />
        </div>

        <div class="md:col-span-3 pt-2 flex justify-end">
            <x-primary-button>{{ __('Simpan Periode') }}</x-primary-button>
        </div>
    </form>
</div>