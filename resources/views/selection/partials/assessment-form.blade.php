@props(['application', 'assessment' => null])

<form method="POST" action="{{ route('assessments.save', $application) }}" class="p-3 bg-forest-50 border-2 border-forest-950 space-y-2.5">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
        <div>
            <label class="block text-[10px] font-extrabold uppercase tracking-wider text-forest-950">Teknis</label>
            <input type="number" step="0.01" min="0" max="100" name="technical_score" value="{{ old('technical_score.' . $application->id, $assessment?->technical_score) }}" class="brutal-input w-full text-xs py-1 mt-0.5">
        </div>
        <div>
            <label class="block text-[10px] font-extrabold uppercase tracking-wider text-forest-950">Mengajar</label>
            <input type="number" step="0.01" min="0" max="100" name="teaching_score" value="{{ old('teaching_score.' . $application->id, $assessment?->teaching_score) }}" class="brutal-input w-full text-xs py-1 mt-0.5">
        </div>
        <div>
            <label class="block text-[10px] font-extrabold uppercase tracking-wider text-forest-950">Wawancara</label>
            <input type="number" step="0.01" min="0" max="100" name="interview_score" value="{{ old('interview_score.' . $application->id, $assessment?->interview_score) }}" class="brutal-input w-full text-xs py-1 mt-0.5">
        </div>
        <div>
            <label class="block text-[10px] font-extrabold uppercase tracking-wider text-forest-950">Nilai Akhir</label>
            <input type="number" step="0.01" min="0" max="100" name="final_score" value="{{ old('final_score.' . $application->id, $assessment?->final_score) }}" class="brutal-input w-full text-xs py-1 mt-0.5">
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
        <input type="hidden" name="attended_all_tests" value="0">
        <label class="inline-flex items-center gap-1.5 text-xs font-bold">
            <input type="checkbox" name="attended_all_tests" value="1" @checked(old('attended_all_tests.' . $application->id, $assessment?->attended_all_tests ?? false)) class="border-2 border-forest-950 text-forest-800 focus:ring-0">
            <span>Hadir semua tes</span>
        </label>

        <div class="flex items-center gap-2">
            <select name="final_status" class="brutal-input text-xs py-1" required>
                @foreach (['pending' => 'Belum Diputuskan', 'accepted' => 'Diterima', 'rejected' => 'Ditolak'] as $val => $lbl)
                @php
                $currentFinal = $assessment?->final_status;
                $currentVal = is_object($currentFinal) ? $currentFinal->value : ($currentFinal ?? 'pending');
                @endphp
                <option value="{{ $val }}" @selected($currentVal===$val)>{{ $lbl }}</option>
                @endforeach
            </select>
            <x-primary-button class="px-3 py-1 text-[11px]">{{ __('Simpan Nilai') }}</x-primary-button>
        </div>
    </div>

    <div>
        <input type="text" name="evaluator_notes" value="{{ old('evaluator_notes.' . $application->id, $assessment?->evaluator_notes) }}" placeholder="Catatan penilai..." class="brutal-input w-full text-xs py-1">
    </div>
</form>