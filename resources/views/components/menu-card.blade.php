{{-- Menu Card — Card menu dengan nutrisi pills --}}
{{-- Usage: <x-menu-card :item="$menuItem" /> --}}
@props(['item'])

<div class="rounded-2xl border border-border bg-card p-6 shadow-soft hover:shadow-elevated transition-shadow duration-200 flex flex-col" id="menu-card-{{ $item->id }}">
    {{-- Header --}}
    <div class="flex items-start justify-between mb-3">
        <span class="text-4xl">{{ $item->emoji ?? '🍽️' }}</span>
        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold
            {{ $item->category === 'Menu Utama' ? 'bg-primary/10 text-primary' : 'bg-leaf/10 text-leaf' }}">
            {{ $item->category }}
        </span>
    </div>

    {{-- Name & Description --}}
    <h3 class="text-lg font-bold text-foreground mb-1.5">{{ $item->name }}</h3>
    <p class="text-sm text-muted-foreground leading-relaxed mb-4 flex-1">
        {{ Str::limit($item->description, 100) }}
    </p>

    {{-- Nutrisi Pills --}}
    <div class="flex flex-wrap gap-2">
        <span class="inline-flex items-center gap-1 rounded-full bg-tomato/10 px-2.5 py-1 text-xs font-medium text-tomato">
            🔥 {{ $item->calories }} kkal
        </span>
        <span class="inline-flex items-center gap-1 rounded-full bg-primary/10 px-2.5 py-1 text-xs font-medium text-primary">
            🥩 {{ $item->protein }}g protein
        </span>
        <span class="inline-flex items-center gap-1 rounded-full bg-sun/10 px-2.5 py-1 text-xs font-medium text-sun-foreground">
            🌾 {{ $item->carbs }}g karbo
        </span>
        <span class="inline-flex items-center gap-1 rounded-full bg-leaf/10 px-2.5 py-1 text-xs font-medium text-leaf">
            🍃 {{ $item->fiber }}g serat
        </span>
    </div>
</div>
