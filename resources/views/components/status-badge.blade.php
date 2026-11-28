@props(['status'])

@php
$rawValue = $status instanceof \BackedEnum ? $status->value : (string) $status;

$label = match (true) {
$status instanceof \BackedEnum && method_exists($status, 'label') => $status->label(),
default => match ($rawValue) {
'draft' => 'Draft',
'open' => 'Dibuka',
'closed' => 'Ditutup',
'pending' => 'Menunggu',
'passed' => 'Lolos Administrasi',
'failed' => 'Tidak Lolos Administrasi',
'accepted' => 'Diterima',
'rejected' => 'Ditolak',
'confirmed' => 'Bersedia',
'declined' => 'Mengundurkan Diri',
'selected' => 'Dipilih',
'cancelled' => 'Dibatalkan',
default => str_replace('_', ' ', ucfirst($rawValue)),
},
};

$badgeClass = match ($rawValue) {
'open', 'passed', 'accepted', 'confirmed', 'selected' => 'bg-mintbadge text-forest-950 border-forest-950',
'failed', 'rejected', 'declined', 'cancelled', 'closed' => 'bg-coralbadge text-forest-950 border-forest-950',
default => 'bg-sunbadge text-forest-950 border-forest-950',
};
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 text-xs font-extrabold uppercase tracking-wider border-2 shadow-brutal-sm {$badgeClass}"]) }}>
    {{ $label }}
</span>