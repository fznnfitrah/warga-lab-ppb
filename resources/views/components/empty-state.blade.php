{{-- resources/views/components/empty-state.blade.php --}}
@props(['message' => 'Belum ada data.'])

<div {{ $attributes->merge(['class' => 'px-4 py-8 text-center bg-forest-50 border-2 border-dashed border-forest-950 text-sm font-semibold text-forest-950/80']) }}>
    {{ $message }}
</div>