<section class="space-y-4">
    <header class="pb-3 border-b-2 border-forest-950">
        <h2 class="text-base font-extrabold uppercase tracking-wider text-forest-950">
            {{ __('Hapus Akun') }}
        </h2>
        <p class="mt-1 text-xs text-ink/80">
            {{ __('Setelah akun dihapus, seluruh data dan sumber daya terkait akan dihapus secara permanen.') }}
        </p>
    </header>

    <x-danger-button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">{{ __('Delete Account') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 bg-white border-2 border-forest-950">
            @csrf
            @method('delete')

            <h2 class="text-base font-extrabold uppercase tracking-wider text-forest-950">
                {{ __('Yakin ingin menghapus akun Anda?') }}
            </h2>

            <p class="mt-2 text-xs text-ink/80 leading-relaxed">
                {{ __('Masukkan password Anda untuk mengonfirmasi bahwa Anda ingin menghapus akun ini secara permanen.') }}
            </p>

            <div class="mt-4">
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />
                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="{{ __('Password') }}" />
                <x-input-error :messages="$errors->userDeletion->get('password')" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button>
                    {{ __('Delete Account') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>