{{-- CTA Button — Tombol CTA (variant: primary/outline) --}}
{{-- Usage: <x-cta-button href="/menu" variant="primary">Lihat Menu</x-cta-button> --}}
@props(['href' => '#', 'variant' => 'primary', 'id' => null])

@php
$classes = match($variant) {
    'primary' => 'bg-gradient-hero text-white shadow-soft hover:shadow-elevated',
    'outline' => 'border-2 border-primary text-primary hover:bg-primary/5',
    default   => 'bg-gradient-hero text-white shadow-soft hover:shadow-elevated',
};
@endphp

<a href="{{ $href }}"
   @if($id) id="{{ $id }}" @endif
   class="inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold transition-all duration-200 {{ $classes }}">
    {{ $slot }}
</a>
