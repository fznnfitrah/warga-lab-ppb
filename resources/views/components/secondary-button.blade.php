{{-- resources/views/components/secondary-button.blade.php --}}
<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-white border-2 border-forest-950 shadow-brutal-sm font-extrabold text-xs text-forest-950 uppercase tracking-wider hover:bg-forest-50 active:translate-x-[1px] active:translate-y-[1px] active:shadow-none focus:outline-none transition']) }}>
    {{ $slot }}
</button>