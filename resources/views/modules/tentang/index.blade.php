<x-app-layout>

    {{-- Hero Tentang --}}
    <section class="py-16 lg:py-20 bg-gradient-warm">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-1.5 text-xs font-semibold text-primary uppercase tracking-wider mb-4">
                🏛️ Tentang Program
            </span>
            <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-foreground mb-4">
                Makan Bergizi <span class="bg-gradient-hero bg-clip-text text-transparent">Gratis</span>
            </h1>
            <p class="text-lg text-muted-foreground max-w-2xl mx-auto leading-relaxed">
                Program nasional yang menjamin akses gizi seimbang bagi jutaan siswa Indonesia.
                Dari pengadaan bahan baku hingga penyajian di meja makan sekolah — semuanya terstandar.
            </p>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="rounded-2xl border border-border bg-card p-8 shadow-soft">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 text-2xl mb-4">🎯</div>
                    <h2 class="text-2xl font-bold text-foreground mb-3">Misi</h2>
                    <ul class="space-y-2 text-muted-foreground">
                        <li class="flex items-start gap-2"><span class="text-primary mt-1">•</span> Menyediakan makanan bergizi seimbang untuk seluruh siswa Indonesia</li>
                        <li class="flex items-start gap-2"><span class="text-primary mt-1">•</span> Mendukung pertumbuhan dan perkembangan optimal anak usia sekolah</li>
                        <li class="flex items-start gap-2"><span class="text-primary mt-1">•</span> Mendorong ekonomi lokal melalui pengadaan bahan baku dari petani dan peternak Indonesia</li>
                        <li class="flex items-start gap-2"><span class="text-primary mt-1">•</span> Menerapkan standar keamanan pangan tertinggi di seluruh rantai pasokan</li>
                    </ul>
                </div>
                <div class="rounded-2xl border border-border bg-card p-8 shadow-soft">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-leaf/10 text-2xl mb-4">👁️</div>
                    <h2 class="text-2xl font-bold text-foreground mb-3">Visi</h2>
                    <p class="text-muted-foreground leading-relaxed">
                        Mewujudkan generasi Indonesia yang sehat, cerdas, dan produktif melalui akses pangan bergizi yang merata.
                        Setiap anak Indonesia berhak mendapatkan makanan bergizi tanpa terkecuali — dari Sabang sampai Merauke.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Kebijakan & Standar Gizi --}}
    <section id="kebijakan" class="py-12 lg:py-16 bg-background">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading eyebrow="Kebijakan" title="Standar Gizi & Keamanan" subtitle="Tiga pilar kebijakan yang menjamin kualitas setiap porsi." />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <x-info-card icon="📊" title="Standar AKG" color="primary">
                    Setiap menu memenuhi minimal 30% Angka Kecukupan Gizi (AKG) harian anak usia 6-15 tahun.
                    Komposisi makronutrien divalidasi oleh tim ahli gizi.
                </x-info-card>
                <x-info-card icon="🧼" title="Higiene Dapur" color="leaf">
                    Seluruh dapur mitra wajib memiliki sertifikasi higiene dan sanitasi. Inspeksi rutin dilakukan
                    setiap bulan oleh tim audit independen.
                </x-info-card>
                <x-info-card icon="❄️" title="Rantai Dingin" color="tomato">
                    Bahan baku protein hewani dikelola dalam rantai dingin (cold chain) dari supplier hingga dapur.
                    Suhu dipantau secara real-time untuk menjamin kesegaran.
                </x-info-card>
            </div>
        </div>
    </section>

    {{-- Mitra & Supplier --}}
    <section id="mitra" class="py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading eyebrow="Mitra" title="Mitra & Supplier" subtitle="Jaringan mitra yang mendukung program MBG di seluruh Indonesia." />

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach(['PT Padi Nusantara', 'CV Ternak Sehat', 'Koperasi Nelayan Jaya', 'UD Tempe Murni', 'Tani Segar Group', 'Kebun Buah Sejahtera', 'PT Sinar Mas', 'PT Garam Nasional', 'PT Bogasari', 'PT ABC President', 'CV Rempah Nusantara', 'Koperasi Sayur Makmur'] as $mitra)
                    <div class="rounded-2xl border border-border bg-card p-5 shadow-soft text-center hover:shadow-elevated transition-shadow">
                        <span class="text-2xl block mb-2">🤝</span>
                        <p class="text-sm font-semibold text-foreground">{{ $mitra }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Keberlanjutan --}}
    <section id="keberlanjutan" class="py-12 lg:py-16 bg-background">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-section-heading eyebrow="Keberlanjutan" title="Komitmen Berkelanjutan" subtitle="Tiga inisiatif keberlanjutan yang menjadi inti program MBG." />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <x-info-card icon="🌾" title="Sumber Lokal" color="primary">
                    Minimal 80% bahan baku bersumber dari produsen lokal dalam radius 100 km dari dapur mitra.
                    Mendukung perekonomian petani dan peternak Indonesia.
                </x-info-card>
                <x-info-card icon="♻️" title="Kemasan Ramah Lingkungan" color="leaf">
                    Kemasan makanan menggunakan material biodegradable dan food-grade.
                    Target zero single-use plastic pada tahun 2027.
                </x-info-card>
                <x-info-card icon="🍂" title="Pengelolaan Sisa Makanan" color="sun">
                    Sisa makanan dikelola menjadi kompos untuk program pertanian sekolah.
                    Monitoring food waste rate per dapur mitra secara berkala.
                </x-info-card>
            </div>
        </div>
    </section>

</x-app-layout>
