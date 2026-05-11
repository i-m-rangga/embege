{{-- Footer MBG Insights Hub — 4 kolom --}}
<footer class="border-t border-border bg-card mt-auto">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">

            {{-- Kolom 1: Branding --}}
            <div class="space-y-4">
                <a href="/" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-hero text-white text-lg shadow-soft">
                        🌱
                    </span>
                    <span class="text-lg font-bold tracking-tight text-foreground">MBG</span>
                </a>
                <p class="text-sm text-muted-foreground leading-relaxed">
                    Platform informasi dan manajemen operasional program Makan Bergizi Gratis —
                    menjamin akses gizi seimbang bagi siswa Indonesia.
                </p>
                <div class="flex gap-3 pt-1">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary text-sm">🍎</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-leaf/10 text-leaf text-sm">🌿</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-sun/10 text-sun text-sm">☀️</span>
                </div>
            </div>

            {{-- Kolom 2: Program --}}
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider text-foreground mb-4">Program</h4>
                <ul class="space-y-3">
                    <li>
                        <a href="/menu" class="text-sm text-muted-foreground hover:text-primary transition-colors">
                            Menu & Gizi
                        </a>
                    </li>
                    <li>
                        <a href="/resep" class="text-sm text-muted-foreground hover:text-primary transition-colors">
                            Resep Dapur
                        </a>
                    </li>
                    <li>
                        <a href="/inventaris" class="text-sm text-muted-foreground hover:text-primary transition-colors">
                            Inventaris
                        </a>
                    </li>
                    <li>
                        <a href="/dashboard" class="text-sm text-muted-foreground hover:text-primary transition-colors">
                            Dashboard
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Kolom 3: Informasi --}}
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider text-foreground mb-4">Informasi</h4>
                <ul class="space-y-3">
                    <li>
                        <a href="/tentang" class="text-sm text-muted-foreground hover:text-primary transition-colors">
                            Tentang MBG
                        </a>
                    </li>
                    <li>
                        <a href="/tentang#kebijakan" class="text-sm text-muted-foreground hover:text-primary transition-colors">
                            Kebijakan & Standar
                        </a>
                    </li>
                    <li>
                        <a href="/tentang#mitra" class="text-sm text-muted-foreground hover:text-primary transition-colors">
                            Mitra & Supplier
                        </a>
                    </li>
                    <li>
                        <a href="/kontak" class="text-sm text-muted-foreground hover:text-primary transition-colors">
                            Kontak & Kemitraan
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Kolom 4: Kontak --}}
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-wider text-foreground mb-4">Kontak</h4>
                <ul class="space-y-3">
                    <li class="flex items-start gap-2.5">
                        <span class="text-sm mt-0.5">📍</span>
                        <span class="text-sm text-muted-foreground">
                            Jl. Gizi Sehat No. 1,<br>Jakarta Pusat 10110
                        </span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="text-sm">✉️</span>
                        <a href="mailto:halo@mbg.id" class="text-sm text-muted-foreground hover:text-primary transition-colors">
                            halo@mbg.id
                        </a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <span class="text-sm">📞</span>
                        <a href="tel:+622112345678" class="text-sm text-muted-foreground hover:text-primary transition-colors">
                            (021) 1234-5678
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        {{-- Bottom bar --}}
        <div class="mt-10 pt-8 border-t border-border">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-xs text-muted-foreground">
                    © {{ date('Y') }} MBG Insights Hub. Program Makan Bergizi Gratis — Kementerian Pendidikan Republik Indonesia.
                </p>
                <p class="text-xs text-muted-foreground">
                    Dibuat dengan ❤️ untuk anak Indonesia
                </p>
            </div>
        </div>
    </div>
</footer>