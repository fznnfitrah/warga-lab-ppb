<li class="rounded-md border border-gray-200 p-3">
    <form method="POST" action="{{ route('quotas.update', $quota) }}" class="flex flex-wrap items-end gap-2">
        @csrf
        @method('PATCH')

        <div class="min-w-48 flex-1">
            <x-input-label :for="'quota-label-'.$quota->id" value="Label" />
            <x-text-input :id="'quota-label-'.$quota->id" name="label" type="text" class="mt-1 block w-full"
                          :value="$quota->label" required />
        </div>

        <div>
            <x-input-label :for="'quota-target-'.$quota->id" value="Target" />
            <x-text-input :id="'quota-target-'.$quota->id" name="target_count" type="number" min="0"
                          class="mt-1 block w-24" :value="$quota->target_count" />
        </div>

        <div>
            <x-input-label :for="'quota-approved-'.$quota->id" value="Disetujui" />
            <x-text-input :id="'quota-approved-'.$quota->id" name="approved_count" type="number" min="0"
                          class="mt-1 block w-24" :value="$quota->approved_count" />
        </div>

        <div class="min-w-40 flex-1">
            <x-input-label :for="'quota-notes-'.$quota->id" value="Catatan" />
            <x-text-input :id="'quota-notes-'.$quota->id" name="notes" type="text" class="mt-1 block w-full"
                          :value="$quota->notes" />
        </div>

        <x-secondary-button type="submit">Update Kuota</x-secondary-button>
    </form>
</li>
