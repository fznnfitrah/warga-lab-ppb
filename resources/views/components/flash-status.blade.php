{{-- resources/views/components/flash-status.blade.php --}}
@if (session('status'))
<div {{ $attributes->merge(['class' => 'mb-6 px-4 py-3 bg-mintbadge text-forest-950 border-2 border-forest-950 shadow-brutal-sm font-bold text-sm']) }} role="status">
    {{ session('status') }}
</div>
@endif