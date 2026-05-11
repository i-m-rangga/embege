<x-app-layout>

    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-gradient-warm">
        {{-- Decorative blur orbs --}}
        <div class="absolute -top-24 -left-24 h-96 w-96 rounded-full bg-primary/10 blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-leaf/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                {{-- Text --}}
                <div class="space-y-6">
                    <span class="inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-1.5 text-xs font-semibold text-primary uppercase tracking-wider">
                        🏛️ Program Nasional Gizi Anak
                    </span>

                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold tracking-tight text-foreground leading-tight">
                        Setiap Anak Berhak
                        <span class="bg-gradient-hero bg-clip-text text-transparent">Makan Bergizi</span>
                    </h1>

                    <p class="text-lg text-muted-foreground leading-relaxed max-w-lg">
                        Program Makan Bergizi Gratis menjamin akses gizi seimbang bagi jutaan siswa Indonesia.
                        Transparan, terstandar, dan berkelanjutan.
                    </p>

                    <div class="flex flex-wrap gap-3">
                        <x-cta-button href="/menu" variant="primary" id="hero-cta-menu">
                            🍽️ Lihat Menu Hari Ini
                        </x-cta-button>
                        <x-cta-button href="/dashboard" variant="outline" id="hero-cta-dashboard">
                            📊 Dampak Program
                        </x-cta-button>
                    </div>
                </div>

                {{-- Hero Visual --}}
                <div class="relative">
                    {{-- Floating card left-bottom --}}
                    <div class="absolute -bottom-4 -left-4 z-10 rounded-2xl border border-border bg-card/90 backdrop-blur-sm p-4 shadow-elevated hidden md:flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-hero text-white text-lg">🍽️</span>
                        <div>
                            <p class="text-xs text-muted-foreground">Total Porsi Tersaji</p>
                            <p class="text-lg font-bold text-foreground">{{ number_format($stats['meals_served'], 0, ',', '.') }}+</p>
                        </div>
                    </div>

                    {{-- Floating badge right-top --}}
                    <div class="absolute -top-2 -right-2 z-10 rounded-2xl border border-border bg-card/90 backdrop-blur-sm px-4 py-3 shadow-elevated hidden md:block">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">✅</span>
                            <div>
                                <p class="text-xs font-semibold text-primary">Gizi Seimbang</p>
                                <p class="text-xs text-muted-foreground">4 Sehat 5 Sempurna</p>
                            </div>
                        </div>
                    </div>

                    {{-- Hero image placeholder --}}
                    <div class="aspect-[4/3] rounded-2xl bg-gradient-card border border-border shadow-elevated overflow-hidden flex items-center justify-center">
                        <div class="text-center p-8">
                            <span class="text-8xl block mb-4">🥗</span>
                            <p class="text-lg font-semibold text-foreground">Menu Bergizi Seimbang</p>
                            <p class="text-sm text-muted-foreground">Setiap hari, untuk setiap anak</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats Bar — 4 KPI --}}
    <section class="py-12 lg:py-16 bg-background">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
                <x-kpi-card icon="🏫" label="Sekolah" :value="$stats['schools']" color="primary" />
                <x-kpi-card icon="👨‍🎓" label="Siswa / Hari" :value="$stats['students_per_day']" color="leaf" />
                <x-kpi-card icon="🤝" label="Mitra Dapur" :value="$stats['partners']" color="sun" />
                <x-kpi-card icon="🍽️" label="Porsi Tersaji" :value="$stats['meals_served']" color="tomato" />
            </div>
        </div>
    </section>

    {{-- Tiga Pilar --}}
    <section class="py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading
                eyebrow="Prinsip Kami"
                title="Tiga Pilar Program MBG"
                subtitle="Setiap porsi yang kami sajikan didasari oleh tiga prinsip utama."
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <x-info-card icon="🍎" title="Gizi Seimbang" color="leaf">
                    Menu dirancang oleh ahli gizi sesuai standar Angka Kecukupan Gizi (AKG) untuk anak usia sekolah.
                    Setiap porsi memenuhi kebutuhan kalori, protein, lemak, karbohidrat, dan serat harian.
                </x-info-card>

                <x-info-card icon="🌱" title="Sumber Lokal" color="primary">
                    Bahan baku utama bersumber dari petani dan peternak lokal Indonesia.
                    Mendukung ekonomi daerah sekaligus menjamin kesegaran bahan makanan.
                </x-info-card>

                <x-info-card icon="🛡️" title="Aman & Higienis" color="tomato">
                    Seluruh proses dari pengadaan hingga penyajian mengikuti standar keamanan pangan ketat.
                    Dapur mitra wajib sertifikasi higiene dan inspeksi rutin.
                </x-info-card>
            </div>
        </div>
    </section>

    {{-- Cuplikan Menu --}}
    <section class="py-12 lg:py-16 bg-background">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading
                eyebrow="Menu Hari Ini"
                title="Pilihan Menu Bergizi"
                subtitle="Contoh menu yang disajikan setiap hari di sekolah-sekolah mitra."
            />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @foreach($menuPreview as $item)
                    <x-menu-card :item="$item" />
                @endforeach
            </div>

            <div class="text-center">
                <x-cta-button href="/menu" variant="outline" id="beranda-all-menu">
                    Semua Menu →
                </x-cta-button>
            </div>
        </div>
    </section>

    {{-- CTA Mitra --}}
    <section class="py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl bg-gradient-hero p-8 lg:p-12 text-center text-white shadow-elevated">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Bergabung Bersama Kami</h2>
                <p class="text-lg text-white/80 mb-8 max-w-2xl mx-auto">
                    Jadilah bagian dari gerakan gizi seimbang untuk anak Indonesia.
                    Buka peluang kemitraan untuk sekolah, supplier, dan petani lokal.
                </p>
                <a href="/kontak"
                   class="inline-flex items-center gap-2 rounded-xl bg-white px-8 py-4 text-sm font-bold text-primary shadow-soft hover:shadow-elevated transition-all"
                   id="beranda-cta-mitra">
                    🤝 Jadi Mitra Sekarang
                </a>
            </div>
        </div>
    </section>

</x-app-layout>
