<div class="bg-white p-6 shadow-sm sm:rounded-lg">
    <h2 class="text-lg font-semibold text-gray-900">Form Pendaftaran</h2>

    @if ($openPeriods->isEmpty())
        <x-empty-state class="mt-4" message="Belum ada periode rekrutmen yang dibuka saat ini." />
    @else
        <form method="POST" action="{{ route('applications.store') }}" class="mt-4 space-y-4">
            @csrf

            <div>
                <x-input-label for="recruitment_period_id" value="Periode Rekrutmen" />
                <select id="recruitment_period_id" name="recruitment_period_id" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @foreach ($openPeriods as $period)
                        <option value="{{ $period->id }}" @selected(old('recruitment_period_id') == $period->id)>
                            {{ $period->name }} ({{ $period->semester }} {{ $period->academic_year }})
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('recruitment_period_id')" class="mt-2" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="nim" value="NIM" />
                    <x-text-input id="nim" name="nim" type="text" class="mt-1 block w-full"
                                  :value="old('nim', auth()->user()->nim)" required />
                    <x-input-error :messages="$errors->get('nim')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="angkatan" value="Angkatan" />
                    <x-text-input id="angkatan" name="angkatan" type="number" min="2000" max="2100"
                                  class="mt-1 block w-full" :value="old('angkatan', auth()->user()->angkatan)" required />
                    <x-input-error :messages="$errors->get('angkatan')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="phone" value="No. HP / WhatsApp" />
                    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone')" />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="portfolio_or_link" value="Link Portofolio / Berkas Digital" />
                    <x-text-input id="portfolio_or_link" name="portfolio_or_link" type="url" class="mt-1 block w-full"
                                  :value="old('portfolio_or_link')" placeholder="https://..." />
                    <x-input-error :messages="$errors->get('portfolio_or_link')" class="mt-2" />
                </div>
            </div>

            <div>
                <x-input-label for="motivation" value="Motivasi Singkat" />
                <textarea id="motivation" name="motivation" rows="4"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('motivation') }}</textarea>
                <x-input-error :messages="$errors->get('motivation')" class="mt-2" />
            </div>

            <x-primary-button>Kirim Pendaftaran</x-primary-button>
        </form>
    @endif
</div>
