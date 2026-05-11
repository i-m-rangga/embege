<x-app-layout>

    <section class="py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <nav class="mb-8 text-sm text-muted-foreground">
                <a href="/" class="hover:text-primary transition-colors">Beranda</a>
                <span class="mx-2">›</span>
                <a href="/menu" class="hover:text-primary transition-colors">Menu & Gizi</a>
                <span class="mx-2">›</span>
                <span class="text-foreground font-medium">{{ $item->name }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Main --}}
                <div class="lg:col-span-2 space-y-6">
                    <div class="rounded-2xl border border-border bg-card p-8 shadow-soft">
                        <div class="flex items-center gap-4 mb-6">
                            <span class="text-6xl">{{ $item->emoji ?? '🍽️' }}</span>
                            <div>
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold mb-2
                                    {{ $item->category === 'Menu Utama' ? 'bg-primary/10 text-primary' : 'bg-leaf/10 text-leaf' }}">
                                    {{ $item->category }}
                                </span>
                                <h1 class="text-3xl md:text-4xl font-bold text-foreground">{{ $item->name }}</h1>
                            </div>
                        </div>

                        <p class="text-muted-foreground leading-relaxed text-base">
                            {{ $item->description }}
                        </p>
                    </div>
                </div>

                {{-- Sidebar: Nutrisi --}}
                <div class="space-y-6">
                    <div class="rounded-2xl border border-border bg-card p-6 shadow-soft">
                        <h2 class="text-lg font-bold text-foreground mb-4">Informasi Nutrisi</h2>
                        <p class="text-xs text-muted-foreground mb-4">Per porsi penyajian</p>

                        <div class="space-y-4">
                            <div class="flex items-center justify-between py-3 border-b border-border">
                                <span class="flex items-center gap-2 text-sm text-muted-foreground">🔥 Kalori</span>
                                <span class="text-lg font-bold text-tomato">{{ $item->calories }} kkal</span>
                            </div>
                            <div class="flex items-center justify-between py-3 border-b border-border">
                                <span class="flex items-center gap-2 text-sm text-muted-foreground">🥩 Protein</span>
                                <span class="text-lg font-bold text-primary">{{ $item->protein }}g</span>
                            </div>
                            <div class="flex items-center justify-between py-3 border-b border-border">
                                <span class="flex items-center gap-2 text-sm text-muted-foreground">🧈 Lemak</span>
                                <span class="text-lg font-bold text-sun-foreground">{{ $item->fat }}g</span>
                            </div>
                            <div class="flex items-center justify-between py-3 border-b border-border">
                                <span class="flex items-center gap-2 text-sm text-muted-foreground">🌾 Karbohidrat</span>
                                <span class="text-lg font-bold text-foreground">{{ $item->carbs }}g</span>
                            </div>
                            <div class="flex items-center justify-between py-3">
                                <span class="flex items-center gap-2 text-sm text-muted-foreground">🍃 Serat</span>
                                <span class="text-lg font-bold text-leaf">{{ $item->fiber }}g</span>
                            </div>
                        </div>
                    </div>

                    <a href="/menu" class="flex items-center justify-center gap-2 rounded-xl border-2 border-border px-5 py-3 text-sm font-semibold text-muted-foreground hover:border-primary hover:text-primary transition-colors">
                        ← Kembali ke Menu
                    </a>
                </div>
            </div>

        </div>
    </section>

</x-app-layout>
