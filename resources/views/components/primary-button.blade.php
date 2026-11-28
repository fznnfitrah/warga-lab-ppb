{{-- resources/views/components/primary-button.blade.php --}}
<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-forest-800 border-2 border-forest-950 shadow-brutal-sm font-extrabold text-xs text-white uppercase tracking-wider hover:bg-forest-700 active:translate-x-[1px] active:translate-y-[1px] active:shadow-none focus:outline-none transition']) }}>
    {{ $slot }}
</button>