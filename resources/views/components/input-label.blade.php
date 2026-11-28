{{-- resources/views/components/input-label.blade.php --}}
@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-bold text-xs uppercase tracking-wider text-forest-950 mb-1.5']) }}>
    {{ $value ?? $slot }}
</label>