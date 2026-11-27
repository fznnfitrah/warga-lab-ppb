<form method="POST" action="{{ route('assessments.save', $application) }}" class="space-y-2">
    @csrf
    @method('PUT')

    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="attended_all_tests" value="1"
               @checked($assessment?->attended_all_tests)
               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
        Hadir seluruh tes
    </label>

    <div class="flex flex-wrap items-end gap-2">
        <div>
            <x-input-label :for="'technical-'.$application->id" value="Teknis" />
            <x-text-input :id="'technical-'.$application->id" name="technical_score" type="number" step="0.01"
                          min="0" max="100" class="mt-1 block w-24" :value="$assessment?->technical_score" />
        </div>
        <div>
            <x-input-label :for="'teaching-'.$application->id" value="Mengajar" />
            <x-text-input :id="'teaching-'.$application->id" name="teaching_score" type="number" step="0.01"
                          min="0" max="100" class="mt-1 block w-24" :value="$assessment?->teaching_score" />
        </div>
        <div>
            <x-input-label :for="'interview-'.$application->id" value="Wawancara" />
            <x-text-input :id="'interview-'.$application->id" name="interview_score" type="number" step="0.01"
                          min="0" max="100" class="mt-1 block w-24" :value="$assessment?->interview_score" />
        </div>
        <div>
            <x-input-label :for="'final-'.$application->id" value="Nilai Akhir" />
            <x-text-input :id="'final-'.$application->id" name="final_score" type="number" step="0.01"
                          min="0" max="100" class="mt-1 block w-24" :value="$assessment?->final_score"
                          placeholder="Otomatis" />
        </div>
        <div>
            <x-input-label :for="'status-'.$application->id" value="Hasil" />
            <select :id="'status-'.$application->id" name="final_status"
                    class="mt-1 block rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @foreach (\App\Enums\AssessmentStatus::options() as $value => $label)
                    <option value="{{ $value }}"
                        @selected(($assessment?->final_status?->value ?? 'pending') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <x-text-input name="evaluator_notes" type="text" class="block w-full"
                  :value="$assessment?->evaluator_notes" placeholder="Catatan evaluator" />

    <x-secondary-button type="submit">Simpan Penilaian</x-secondary-button>
</form>
