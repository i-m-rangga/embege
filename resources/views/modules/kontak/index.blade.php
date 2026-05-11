<x-app-layout>

    <section class="py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <x-section-heading
                tag="h1"
                eyebrow="Kontak & Kemitraan"
                title="Hubungi Kami"
                subtitle="Tertarik bermitra atau punya pertanyaan? Tim kami siap membantu."
            />

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

                {{-- Info Kontak (kiri) --}}
                <div class="lg:col-span-2 space-y-6">
                    <div class="rounded-2xl border border-border bg-card p-6 shadow-soft space-y-6">
                        <h2 class="text-lg font-bold text-foreground">Informasi Kontak</h2>

                        <div class="flex items-start gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-lg">✉️</span>
                            <div>
                                <p class="text-sm font-semibold text-foreground">Email</p>
                                <a href="mailto:halo@mbg.id" class="text-sm text-primary hover:underline">halo@mbg.id</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-lg">📞</span>
                            <div>
                                <p class="text-sm font-semibold text-foreground">Telepon</p>
                                <a href="tel:+622112345678" class="text-sm text-primary hover:underline">(021) 1234-5678</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-lg">📍</span>
                            <div>
                                <p class="text-sm font-semibold text-foreground">Alamat</p>
                                <p class="text-sm text-muted-foreground">Jl. Gizi Sehat No. 1,<br>Jakarta Pusat 10110</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-border bg-gradient-card p-6 shadow-soft">
                        <h3 class="text-sm font-bold text-foreground mb-2">Jam Operasional</h3>
                        <p class="text-sm text-muted-foreground">Senin — Jumat: 08.00 — 17.00 WIB</p>
                        <p class="text-sm text-muted-foreground">Sabtu — Minggu: Tutup</p>
                    </div>
                </div>

                {{-- Form Kontak (kanan) --}}
                <div class="lg:col-span-3">
                    <div class="rounded-2xl border border-border bg-card p-6 lg:p-8 shadow-soft">
                        <h2 class="text-lg font-bold text-foreground mb-6">Kirim Pesan</h2>

                        {{-- Flash sukses --}}
                        @if(session('success'))
                            <div class="rounded-xl bg-leaf/10 border border-leaf/20 p-4 mb-6 flex items-center gap-3">
                                <span class="text-lg">✅</span>
                                <p class="text-sm font-medium text-leaf">{{ session('success') }}</p>
                            </div>
                        @endif

                        <form action="/kontak" method="POST" class="space-y-5" id="contact-form">
                            @csrf

                            {{-- Nama --}}
                            <div>
                                <label for="name" class="block text-sm font-medium text-foreground mb-1.5">Nama <span class="text-tomato">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                       class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                       placeholder="Nama lengkap Anda">
                                @error('name') <p class="mt-1 text-xs text-tomato">{{ $message }}</p> @enderror
                            </div>

                            {{-- Email --}}
                            <div>
                                <label for="email" class="block text-sm font-medium text-foreground mb-1.5">Email <span class="text-tomato">*</span></label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                       class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                       placeholder="email@contoh.com">
                                @error('email') <p class="mt-1 text-xs text-tomato">{{ $message }}</p> @enderror
                            </div>

                            {{-- Organisasi --}}
                            <div>
                                <label for="organization" class="block text-sm font-medium text-foreground mb-1.5">Organisasi</label>
                                <input type="text" name="organization" id="organization" value="{{ old('organization') }}"
                                       class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition"
                                       placeholder="Nama organisasi (opsional)">
                            </div>

                            {{-- Jenis Kemitraan --}}
                            <div>
                                <label for="type" class="block text-sm font-medium text-foreground mb-1.5">Jenis Kemitraan</label>
                                <select name="type" id="type"
                                        class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm text-foreground focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition">
                                    <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>Lainnya</option>
                                    <option value="school" {{ old('type') == 'school' ? 'selected' : '' }}>Sekolah</option>
                                    <option value="supplier" {{ old('type') == 'supplier' ? 'selected' : '' }}>Supplier / Petani</option>
                                </select>
                            </div>

                            {{-- Pesan --}}
                            <div>
                                <label for="message" class="block text-sm font-medium text-foreground mb-1.5">Pesan <span class="text-tomato">*</span></label>
                                <textarea name="message" id="message" rows="4" required
                                          class="w-full rounded-xl border border-border bg-background px-4 py-2.5 text-sm text-foreground placeholder:text-muted-foreground focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition resize-none"
                                          placeholder="Tulis pesan Anda (minimal 10 karakter)...">{{ old('message') }}</textarea>
                                @error('message') <p class="mt-1 text-xs text-tomato">{{ $message }}</p> @enderror
                            </div>

                            {{-- Submit --}}
                            <button type="submit"
                                    class="w-full flex items-center justify-center gap-2 rounded-xl bg-gradient-hero px-6 py-3 text-sm font-semibold text-white shadow-soft hover:shadow-elevated transition-all duration-200"
                                    id="contact-submit">
                                📤 Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

</x-app-layout>
