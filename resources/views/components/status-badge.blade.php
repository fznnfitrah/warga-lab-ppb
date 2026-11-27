@props(['status'])

@php
    $value = $status instanceof \BackedEnum ? $status->value : (string) $status;
    $classes = match ($value) {
        'open', 'passed', 'accepted', 'confirmed', 'selected' => 'bg-green-100 text-green-800',
        'failed', 'rejected', 'declined', 'cancelled', 'closed' => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-700',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase {$classes}"]) }}>
    {{ $value }}
</span>
