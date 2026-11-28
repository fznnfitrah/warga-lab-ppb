{{-- resources/views/components/responsive-nav-link.blade.php --}}
@props(['active' => false])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 bg-limecard text-forest-950 border-2 border-forest-950 text-start text-xs font-extrabold uppercase tracking-wider focus:outline-none transition'
            : 'block w-full ps-3 pe-4 py-2 text-start text-xs font-bold uppercase tracking-wider text-forest-100 hover:text-white hover:bg-forest-800 border-2 border-transparent focus:outline-none transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>