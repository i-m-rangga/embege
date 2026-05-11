<x-app-layout>

    <section class="py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <x-section-heading
                tag="h1"
                eyebrow="Menu & Gizi"
                title="Daftar Menu Bergizi"
                subtitle="Semua menu dirancang oleh ahli gizi sesuai standar AKG untuk anak usia sekolah."
            />

            {{-- Filter & Search (Alpine.js) --}}
            <div x-data="{
                    category: 'Semua',
                    search: '',
                    get filteredItems() { return true; }
                }"
                 class="space-y-8">

                {{-- Filter Buttons --}}
                <div class="flex flex-wrap items-center justify-center gap-3">
                    @foreach(['Semua', 'Menu Utama', 'Pelengkap'] as $cat)
                        <button @click="category = '{{ $cat }}'"
                                :class="category === '{{ $cat }}'
                                    ? 'bg-gradient-hero text-white shadow-soft'
                                    : 'bg-card border border-border text-muted-foreground hover:bg-muted'"
                                class="rounded-full px-5 py-2 text-sm font-semibold transition-all duration-200">
                            {{ $cat }}
                        </button>
                    @endforeach

                    {{-- Search --}}
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground text-sm">🔍</span>
                        <input type="text"
                               x-model.debounce.300ms="search"
                               placeholder="Cari menu..."
                               class="rounded-full border border-border bg-card pl-9 pr-4 py-2 text-sm text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none w-48 transition">
                    </div>
                </div>

                {{-- Menu Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($stats['total'] > 0 ? \App\Modules\Menu\Models\MenuItem::active()->orderByDesc('created_at')->get() : [] as $item)
                        <div x-show="(category === 'Semua' || '{{ $item->category }}' === category) &&
                                     (search === '' || '{{ strtolower($item->name) }}'.includes(search.toLowerCase()))"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100">
                            <a href="/menu/{{ $item->id }}" class="block">
                                <x-menu-card :item="$item" />
                            </a>
                        </div>
                    @endforeach
                </div>

                {{-- Empty state --}}
                <div x-show="document.querySelectorAll('[x-show]:not([style*=none])').length === 0"
                     class="text-center py-12 text-muted-foreground hidden">
                    <span class="text-4xl block mb-2">🔍</span>
                    <p>Tidak ada menu yang sesuai filter.</p>
                </div>
            </div>

        </div>
    </section>

</x-app-layout>
