{{-- resources/views/components/text-input.blade.php --}}
@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'brutal-input rounded-none']) }}>