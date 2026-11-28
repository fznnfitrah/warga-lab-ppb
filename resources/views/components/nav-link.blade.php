{{-- resources/views/components/nav-link.blade.php --}}
@props(['active' => false])

@php
$classes = ($active ?? false)
? 'inline-flex items-center px-3 py-1.5 bg-limecard text-forest-950 border-2 border-forest-950 shadow-brutal-sm text-xs font-extrabold uppercase tracking-wider leading-5 focus:outline-none transition'
: 'inline-flex items-center px-3 py-1.5 text-xs font-bold uppercase tracking-wider leading-5 text-forest-100 hover:bg-forest-800 hover:text-white border-2 border-transparent hover:border-white/40 focus:outline-none transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>