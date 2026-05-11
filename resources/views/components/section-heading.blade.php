{{-- Section Heading — Judul section konsisten --}}
{{-- Usage: <x-section-heading eyebrow="Program" title="Menu Hari Ini" subtitle="Pilihan menu bergizi..." /> --}}
@props(['tag' => 'h2', 'eyebrow' => null, 'title', 'subtitle' => null])

<div class="text-center mb-10 lg:mb-14">
    @if($eyebrow)
        <span class="inline-flex items-center rounded-full bg-primary/10 px-4 py-1.5 text-xs font-semibold text-primary uppercase tracking-wider mb-4">
            {{ $eyebrow }}
        </span>
    @endif

    <{{ $tag }} class="{{ $tag === 'h1' ? 'text-4xl md:text-5xl' : 'text-3xl md:text-4xl' }} font-bold tracking-tight text-foreground">
        {{ $title }}
    </{{ $tag }}>

    @if($subtitle)
        <p class="mt-4 text-base md:text-lg text-muted-foreground max-w-2xl mx-auto leading-relaxed">
            {{ $subtitle }}
        </p>
    @endif
</div>
