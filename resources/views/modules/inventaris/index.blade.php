<x-app-layout>

    <section class="py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <x-section-heading
                tag="h1"
                eyebrow="Inventaris"
                title="Stok Bahan Baku"
                subtitle="Monitoring stok bahan baku dapur program Makan Bergizi Gratis."
            />

            {{-- Stat Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                <div class="rounded-2xl border border-border bg-card p-5 shadow-soft flex items-center gap-4">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary/10 text-xl">📦</span>
                    <div>
                        <p class="text-sm text-muted-foreground">Total SKU</p>
                        <p class="text-2xl font-bold text-foreground">{{ $stats['total_sku'] }}</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-border p-5 shadow-soft flex items-center gap-4
                    {{ $stats['needs_reorder'] > 0 ? 'bg-amber-50 border-amber-200' : 'bg-card' }}">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $stats['needs_reorder'] > 0 ? 'bg-amber-100' : 'bg-leaf/10' }} text-xl">
                        {{ $stats['needs_reorder'] > 0 ? '⚠️' : '✅' }}
                    </span>
                    <div>
                        <p class="text-sm text-muted-foreground">Perlu Reorder</p>
                        <p class="text-2xl font-bold {{ $stats['needs_reorder'] > 0 ? 'text-amber-700' : 'text-leaf' }}">{{ $stats['needs_reorder'] }}</p>
                    </div>
                </div>
            </div>

            {{-- Search --}}
            <div x-data="{ search: '' }" class="space-y-6">
                <div class="relative max-w-md">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground">🔍</span>
                    <input type="text" x-model.debounce.300ms="search" placeholder="Cari nama atau supplier..."
                           class="w-full rounded-xl border border-border bg-card pl-10 pr-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition">
                </div>

                {{-- Table --}}
                <div class="rounded-2xl border border-border bg-card shadow-soft overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-border bg-muted/50">
                                    <th class="px-4 py-3 text-left font-semibold text-foreground">SKU</th>
                                    <th class="px-4 py-3 text-left font-semibold text-foreground">Nama</th>
                                    <th class="px-4 py-3 text-left font-semibold text-foreground">Kategori</th>
                                    <th class="px-4 py-3 text-left font-semibold text-foreground">Supplier</th>
                                    <th class="px-4 py-3 text-right font-semibold text-foreground">Stok</th>
                                    <th class="px-4 py-3 text-right font-semibold text-foreground">Harga</th>
                                    <th class="px-4 py-3 text-center font-semibold text-foreground">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($items as $item)
                                    <tr class="border-b border-border/50 hover:bg-muted/30 transition-colors
                                        {{ $item->isLowStock() ? 'bg-tomato/5' : '' }}"
                                        x-show="search === '' ||
                                            '{{ strtolower($item->name) }}'.includes(search.toLowerCase()) ||
                                            '{{ strtolower($item->supplier) }}'.includes(search.toLowerCase())">
                                        <td class="px-4 py-3 font-mono text-xs text-muted-foreground">{{ $item->sku }}</td>
                                        <td class="px-4 py-3 font-medium text-foreground">{{ $item->name }}</td>
                                        <td class="px-4 py-3 text-muted-foreground">{{ $item->category }}</td>
                                        <td class="px-4 py-3 text-muted-foreground">{{ $item->supplier }}</td>
                                        <td class="px-4 py-3 text-right font-semibold {{ $item->isLowStock() ? 'text-tomato' : 'text-foreground' }}">
                                            {{ number_format($item->stock) }}
                                            @if($item->isLowStock())
                                                <span class="text-xs text-tomato/70">(min {{ $item->reorder_point }})</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-right text-muted-foreground">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-center"><x-inventory-badge :status="$item->status" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>

</x-app-layout>
