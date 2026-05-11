{{-- Info Card — Card info pada halaman Tentang --}}
{{-- Usage: <x-info-card icon="🍎" title="Gizi Seimbang" color="leaf">Deskripsi...</x-info-card> --}}
@props(['icon', 'title', 'color' => 'primary'])

<div class="rounded-2xl border border-border bg-card p-6 shadow-soft hover:shadow-elevated transition-shadow duration-200">
    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-{{ $color }}/10 text-2xl mb-4">
        {{ $icon }}
    </div>
    <h3 class="text-lg font-bold text-foreground mb-2">{{ $title }}</h3>
    <p class="text-sm text-muted-foreground leading-relaxed">
        {{ $slot }}
    </p>
</div>
