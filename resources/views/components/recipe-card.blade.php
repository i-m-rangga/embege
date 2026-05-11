{{-- Recipe Card — Card resep dapur --}}
{{-- Usage: <x-recipe-card :recipe="$recipe" /> --}}
@props(['recipe'])

<div class="rounded-2xl border border-border bg-card p-6 shadow-soft hover:shadow-elevated transition-shadow duration-200" id="recipe-card-{{ $recipe->id }}">
    {{-- Header --}}
    <div class="flex items-start gap-4 mb-4">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-2xl">
            👨‍🍳
        </div>
        <div class="min-w-0 flex-1">
            <h3 class="text-lg font-bold text-foreground mb-1">{{ $recipe->name }}</h3>
            <div class="flex items-center gap-4 text-sm text-muted-foreground">
                <span class="inline-flex items-center gap-1">
                    ⏱️ {{ $recipe->time_minutes }} menit
                </span>
                <span class="inline-flex items-center gap-1">
                    👥 {{ $recipe->servings }} porsi
                </span>
            </div>
        </div>
    </div>

    {{-- Bahan --}}
    @if($recipe->ingredients && $recipe->ingredients->count() > 0)
        <div class="mb-4">
            <h4 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground mb-2">Bahan</h4>
            <div class="flex flex-wrap gap-1.5">
                @foreach($recipe->ingredients->take(6) as $ingredient)
                    <span class="inline-flex rounded-full bg-muted px-2.5 py-1 text-xs font-medium text-muted-foreground">
                        {{ $ingredient->name }}
                    </span>
                @endforeach
                @if($recipe->ingredients->count() > 6)
                    <span class="inline-flex rounded-full bg-primary/10 px-2.5 py-1 text-xs font-medium text-primary">
                        +{{ $recipe->ingredients->count() - 6 }} lagi
                    </span>
                @endif
            </div>
        </div>
    @endif

    {{-- Langkah --}}
    @if($recipe->steps && $recipe->steps->count() > 0)
        <div>
            <h4 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground mb-2">Langkah</h4>
            <ol class="space-y-2">
                @foreach($recipe->steps->take(3) as $step)
                    <li class="flex items-start gap-2.5">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary text-white text-xs font-bold mt-0.5">
                            {{ $step->order }}
                        </span>
                        <span class="text-sm text-muted-foreground leading-relaxed">
                            {{ Str::limit($step->instruction, 80) }}
                        </span>
                    </li>
                @endforeach
                @if($recipe->steps->count() > 3)
                    <li class="pl-8">
                        <a href="/resep/{{ $recipe->id }}" class="text-sm font-medium text-primary hover:underline">
                            Lihat semua {{ $recipe->steps->count() }} langkah →
                        </a>
                    </li>
                @endif
            </ol>
        </div>
    @endif
</div>
