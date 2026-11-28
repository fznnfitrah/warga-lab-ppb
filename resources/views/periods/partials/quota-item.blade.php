@props(['quota'])

<form method="POST" action="{{ route('quotas.update', $quota) }}" class="p-3 bg-forest-50 border-2 border-forest-950 grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end">
    @csrf
    @method('PATCH')

    <div class="sm:col-span-3">
        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-forest-950 mb-1">Label Kuota</label>
        <input type="text" name="label" value="{{ old('label.' . $quota->id, $quota->label) }}" class="brutal-input w-full text-xs py-1.5" required>
    </div>

    <div class="sm:col-span-2">
        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-forest-950 mb-1">Target</label>
        <input type="number" min="0" name="target_count" value="{{ old('target_count.' . $quota->id, $quota->target_count) }}" class="brutal-input w-full text-xs py-1.5" required>
    </div>

    <div class="sm:col-span-2">
        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-forest-950 mb-1">Disetujui</label>
        <input type="number" min="0" name="approved_count" value="{{ old('approved_count.' . $quota->id, $quota->approved_count) }}" class="brutal-input w-full text-xs py-1.5" required>
    </div>

    <div class="sm:col-span-3">
        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-forest-950 mb-1">Catatan</label>
        <input type="text" name="notes" value="{{ old('notes.' . $quota->id, $quota->notes) }}" class="brutal-input w-full text-xs py-1.5">
    </div>

    <div class="sm:col-span-2 flex justify-end">
        <x-secondary-button type="submit" class="w-full justify-center py-1.5">{{ __('Update') }}</x-secondary-button>
    </div>
</form>