<x-app-layout>

    <section class="py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <nav class="mb-8 text-sm text-muted-foreground">
                <a href="/" class="hover:text-primary transition-colors">Beranda</a>
                <span class="mx-2">›</span>
                <a href="/resep" class="hover:text-primary transition-colors">Resep Dapur</a>
                <span class="mx-2">›</span>
                <span class="text-foreground font-medium">{{ $recipe->name }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Main Content --}}
                <div class="lg:col-span-2 space-y-6">
                    {{-- Header --}}
                    <div class="rounded-2xl border border-border bg-card p-8 shadow-soft">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-3xl">👨‍🍳</div>
                            <div>
                                <h1 class="text-3xl font-bold text-foreground">{{ $recipe->name }}</h1>
                                <div class="flex items-center gap-4 mt-1 text-sm text-muted-foreground">
                                    <span>⏱️ {{ $recipe->time_minutes }} menit</span>
                                    <span>👥 {{ $recipe->servings }} porsi</span>
                                </div>
                            </div>
                        </div>
                        @if($recipe->description)
                            <p class="text-muted-foreground leading-relaxed">{{ $recipe->description }}</p>
                        @endif
                    </div>

                    {{-- Langkah Memasak --}}
                    <div class="rounded-2xl border border-border bg-card p-8 shadow-soft">
                        <h2 class="text-xl font-bold text-foreground mb-6">Langkah Memasak</h2>
                        <ol class="space-y-4">
                            @foreach($recipe->steps as $step)
                                <li class="flex items-start gap-4">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary text-white text-sm font-bold">
                                        {{ $step->order }}
                                    </span>
                                    <p class="text-muted-foreground leading-relaxed pt-1">{{ $step->instruction }}</p>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="space-y-6">
                    {{-- Bahan-bahan --}}
                    <div class="rounded-2xl border border-border bg-card p-6 shadow-soft">
                        <h2 class="text-lg font-bold text-foreground mb-4">Bahan-bahan</h2>
                        <p class="text-xs text-muted-foreground mb-4">Untuk {{ $recipe->servings }} porsi</p>
                        <ul class="space-y-2">
                            @foreach($recipe->ingredients as $ing)
                                <li class="flex items-center gap-2 text-sm text-muted-foreground">
                                    <span class="flex h-2 w-2 rounded-full bg-primary shrink-0"></span>
                                    {{ $ing->name }}
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Konversi Porsi (Alpine.js) --}}
                    <div class="rounded-2xl border border-border bg-card p-6 shadow-soft"
                         x-data="{ multiplier: 1, baseServings: {{ $recipe->servings }} }">
                        <h2 class="text-lg font-bold text-foreground mb-4">Konversi Porsi</h2>
                        <div class="flex items-center gap-3 mb-3">
                            <button @click="multiplier = Math.max(0.5, multiplier - 0.5)"
                                    class="flex h-8 w-8 items-center justify-center rounded-lg border border-border hover:bg-muted text-sm font-bold transition">−</button>
                            <span class="text-lg font-bold text-primary" x-text="Math.round(baseServings * multiplier)"></span>
                            <span class="text-sm text-muted-foreground">porsi</span>
                            <button @click="multiplier = Math.min(5, multiplier + 0.5)"
                                    class="flex h-8 w-8 items-center justify-center rounded-lg border border-border hover:bg-muted text-sm font-bold transition">+</button>
                        </div>
                        <p class="text-xs text-muted-foreground">
                            Faktor: <span x-text="multiplier" class="font-semibold text-primary"></span>x dari resep asli
                        </p>
                    </div>

                    <a href="/resep" class="flex items-center justify-center gap-2 rounded-xl border-2 border-border px-5 py-3 text-sm font-semibold text-muted-foreground hover:border-primary hover:text-primary transition-colors">
                        ← Kembali ke Resep
                    </a>
                </div>
            </div>

        </div>
    </section>

</x-app-layout>
