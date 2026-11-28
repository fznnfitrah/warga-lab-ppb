{{-- resources/views/components/form-errors.blade.php --}}
@if ($errors->any())
<div {{ $attributes->merge(['class' => 'mb-6 px-4 py-3 bg-coralbadge text-forest-950 border-2 border-forest-950 shadow-brutal-sm text-sm']) }} role="alert">
    <p class="font-extrabold uppercase tracking-wider text-xs mb-1">Periksa kembali isian berikut:</p>
    <ul class="list-disc list-inside space-y-0.5 font-medium">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif