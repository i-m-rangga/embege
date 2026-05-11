<x-app-layout>

    <section class="py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <x-section-heading
                tag="h1"
                eyebrow="Resep Dapur"
                title="Resep Standar MBG"
                subtitle="Kumpulan resep dapur standar untuk dapur mitra. Semua resep diskalakan untuk 50 porsi."
            />

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @forelse($recipes as $recipe)
                    <a href="/resep/{{ $recipe->id }}" class="block">
                        <x-recipe-card :recipe="$recipe" />
                    </a>
                @empty
                    <div class="col-span-full text-center py-12 text-muted-foreground">
                        <span class="text-4xl block mb-2">📖</span>
                        <p>Belum ada resep tersedia.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

</x-app-layout>
