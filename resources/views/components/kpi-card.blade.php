{{-- KPI Card — Dashboard & Beranda stats --}}
{{-- Usage: <x-kpi-card icon="🏫" label="Sekolah" :value="15234" /> --}}
@props(['icon', 'label', 'value', 'color' => 'primary'])

<div class="rounded-2xl border border-border bg-card p-6 shadow-soft hover:shadow-elevated transition-shadow duration-200">
    <div class="flex items-center gap-4">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-{{ $color }}/10 text-2xl">
            {{ $icon }}
        </div>
        <div class="min-w-0">
            <p class="text-sm font-medium text-muted-foreground truncate">{{ $label }}</p>
            <p class="text-2xl font-bold tracking-tight text-foreground">
                {{ is_numeric($value) ? number_format((float)$value, 0, ',', '.') : $value }}
            </p>
        </div>
    </div>
</div>
