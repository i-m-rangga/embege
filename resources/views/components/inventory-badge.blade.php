{{-- Inventory Badge — Status badge inventaris --}}
{{-- Usage: <x-inventory-badge status="active" /> --}}
@props(['status'])

@php
$styles = match($status) {
    'active'       => 'bg-leaf/10 text-leaf',
    'backordered'  => 'bg-amber-100 text-amber-700',
    'discontinued' => 'bg-tomato/10 text-tomato',
    default        => 'bg-muted text-muted-foreground',
};
$icons = match($status) {
    'active'       => '✅',
    'backordered'  => '⚠️',
    'discontinued' => '❌',
    default        => '❔',
};
$labels = match($status) {
    'active'       => 'Aktif',
    'backordered'  => 'Backorder',
    'discontinued' => 'Dihentikan',
    default        => $status,
};
@endphp

<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $styles }}">
    <span class="text-xs">{{ $icons }}</span>
    {{ $labels }}
</span>
