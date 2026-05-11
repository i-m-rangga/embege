<x-app-layout>

    <section class="py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <x-section-heading
                tag="h1"
                eyebrow="Dashboard"
                title="Dampak Program MBG"
                subtitle="Monitoring real-time dampak program Makan Bergizi Gratis."
            />

            {{-- KPI Cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-10">
                <x-kpi-card icon="🏫" label="Sekolah Aktif" :value="$kpi['schools']" color="primary" />
                <x-kpi-card icon="👨‍🎓" label="Siswa Harian" :value="$kpi['students']" color="leaf" />
                <x-kpi-card icon="📦" label="Total Stok Bahan" :value="$kpi['stock']" color="sun" />
                <x-kpi-card icon="🔥" label="Rata-rata Kalori" :value="$kpi['avg_cal'] . ' kkal'" color="tomato" />
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Weekly Chart --}}
                <div class="lg:col-span-2 rounded-2xl border border-border bg-card p-6 shadow-soft">
                    <h2 class="text-lg font-bold text-foreground mb-6">Porsi Tersaji — 7 Hari Terakhir</h2>

                    @php
                        $maxPortions = max(1, max($weekly));
                        $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
                    @endphp

                    <div class="flex items-end justify-between gap-2 h-48">
                        @foreach($weekly as $i => $portions)
                            <div class="flex-1 flex flex-col items-center justify-end h-full gap-2">
                                <span class="text-xs font-semibold text-primary">
                                    {{ $portions > 0 ? number_format($portions / 1000000, 1) . 'jt' : '0' }}
                                </span>
                                <div class="w-full rounded-t-lg bg-gradient-hero transition-all duration-500"
                                     style="height: {{ ($portions / $maxPortions) * 100 }}%; min-height: 4px;">
                                </div>
                                <span class="text-xs text-muted-foreground font-medium">{{ $days[$i] ?? '' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Category Distribution --}}
                <div class="rounded-2xl border border-border bg-card p-6 shadow-soft">
                    <h2 class="text-lg font-bold text-foreground mb-6">Distribusi Kategori</h2>

                    @php
                        $colors = ['bg-primary', 'bg-leaf', 'bg-sun', 'bg-tomato', 'bg-primary/60'];
                    @endphp

                    <div class="space-y-4">
                        @foreach($distribution as $category => $percentage)
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-sm font-medium text-foreground">{{ $category }}</span>
                                    <span class="text-sm font-bold text-muted-foreground">{{ $percentage }}%</span>
                                </div>
                                <div class="h-2.5 rounded-full bg-muted overflow-hidden">
                                    <div class="h-full rounded-full {{ $colors[$loop->index % count($colors)] }} transition-all duration-500"
                                         style="width: {{ $percentage }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>

</x-app-layout>
