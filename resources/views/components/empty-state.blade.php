@props(['message' => 'Belum ada data.'])

<p {{ $attributes->merge(['class' => 'text-sm text-gray-500']) }}>
    {{ $message }}
</p>
