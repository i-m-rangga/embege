{{-- Navbar MBG Insights Hub --}}
{{-- Sticky + backdrop-blur + mobile hamburger (Alpine.js) --}}
<nav x-data="{ mobileOpen: false, infoOpen: false }"
     class="sticky top-0 z-50 border-b border-border/50 bg-background/80 backdrop-blur-xl">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

            {{-- Logo --}}
            <a href="/" class="flex items-center gap-2.5 group" id="nav-logo">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-hero text-white text-lg shadow-soft">
                    🌱
                </span>
                <span class="text-lg font-bold tracking-tight text-foreground group-hover:text-primary transition-colors">
                    Makan Bergizi Gratis
                </span>
            </a>

            {{-- Desktop Nav --}}
            <div class="hidden lg:flex items-center gap-1">
                <a href="/"
                   class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->is('/') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}"
                   id="nav-beranda">
                    Beranda
                </a>
                <a href="/menu"
                   class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->is('menu*') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}"
                   id="nav-menu">
                    Menu & Gizi
                </a>
                <a href="/resep"
                   class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->is('resep*') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}"
                   id="nav-resep">
                    Resep Dapur
                </a>
                <a href="/inventaris"
                   class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->is('inventaris*') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}"
                   id="nav-inventaris">
                    Inventaris
                </a>
                <a href="/dashboard"
                   class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->is('dashboard*') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}"
                   id="nav-dashboard">
                    Dashboard
                </a>
                <a href="/chat"
                   class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->is('chat*') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}"
                   id="nav-chat">
                    ✨ Chat AI
                </a>
                <a href="/kontak"
                   class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->is('kontak*') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:text-foreground hover:bg-muted' }}"
                   id="nav-kontak">
                    Kontak
                </a>

                {{-- Dropdown Info Program --}}
                <div class="relative" @click.outside="infoOpen = false">
                    <button @click="infoOpen = !infoOpen"
                            class="flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-medium text-muted-foreground hover:text-foreground hover:bg-muted transition-colors"
                            id="nav-info-program">
                        Info Program
                        <svg class="h-4 w-4 transition-transform" :class="infoOpen && 'rotate-180'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                        </svg>
                    </button>
                    <div x-show="infoOpen"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute right-0 mt-2 w-56 rounded-xl border border-border bg-card p-2 shadow-elevated"
                         x-cloak>
                        <a href="/tentang" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm text-muted-foreground hover:text-foreground hover:bg-muted transition-colors" id="nav-tentang">
                            <span class="text-base">📋</span> Tentang MBG
                        </a>
                        <a href="/tentang#kebijakan" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm text-muted-foreground hover:text-foreground hover:bg-muted transition-colors" id="nav-kebijakan">
                            <span class="text-base">📏</span> Kebijakan & Standar
                        </a>
                        <a href="/tentang#mitra" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm text-muted-foreground hover:text-foreground hover:bg-muted transition-colors" id="nav-mitra">
                            <span class="text-base">🤝</span> Mitra & Supplier
                        </a>
                        <a href="/tentang#keberlanjutan" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm text-muted-foreground hover:text-foreground hover:bg-muted transition-colors" id="nav-keberlanjutan">
                            <span class="text-base">♻️</span> Keberlanjutan
                        </a>
                    </div>
                </div>
            </div>

            {{-- CTA + Hamburger --}}
            <div class="flex items-center gap-3">
                {{-- CTA Desktop --}}
                <a href="/kontak"
                   class="hidden lg:inline-flex items-center gap-2 rounded-xl bg-gradient-hero px-5 py-2.5 text-sm font-semibold text-white shadow-soft hover:shadow-elevated transition-all duration-200"
                   id="nav-cta-mitra">
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
                    </svg>
                    Jadi Mitra
                </a>

                {{-- Hamburger Mobile --}}
                <button @click="mobileOpen = !mobileOpen"
                        class="lg:hidden flex h-10 w-10 items-center justify-center rounded-xl border border-border hover:bg-muted transition-colors"
                        id="nav-hamburger"
                        aria-label="Toggle Menu">
                    <svg x-show="!mobileOpen" class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="mobileOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="lg:hidden border-t border-border/50 bg-background/95 backdrop-blur-xl"
         x-cloak>
        <div class="mx-auto max-w-7xl px-4 py-4 space-y-1">
            <a href="/" class="block rounded-lg px-4 py-2.5 text-sm font-medium {{ request()->is('/') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted' }}">
                🏠 Beranda
            </a>
            <a href="/menu" class="block rounded-lg px-4 py-2.5 text-sm font-medium {{ request()->is('menu*') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted' }}">
                🍽️ Menu & Gizi
            </a>
            <a href="/resep" class="block rounded-lg px-4 py-2.5 text-sm font-medium {{ request()->is('resep*') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted' }}">
                👨‍🍳 Resep Dapur
            </a>
            <a href="/inventaris" class="block rounded-lg px-4 py-2.5 text-sm font-medium {{ request()->is('inventaris*') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted' }}">
                📦 Inventaris
            </a>
            <a href="/dashboard" class="block rounded-lg px-4 py-2.5 text-sm font-medium {{ request()->is('dashboard*') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted' }}">
                📊 Dashboard
            </a>
            <a href="/chat" class="block rounded-lg px-4 py-2.5 text-sm font-medium {{ request()->is('chat*') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted' }}">
                ✨ Chat AI
            </a>
            <a href="/kontak" class="block rounded-lg px-4 py-2.5 text-sm font-medium {{ request()->is('kontak*') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted' }}">
                ✉️ Kontak
            </a>

            <div class="border-t border-border/50 pt-2 mt-2">
                <p class="px-4 py-1 text-xs font-semibold uppercase tracking-wider text-muted-foreground/60">Info Program</p>
                <a href="/tentang" class="block rounded-lg px-4 py-2.5 text-sm text-muted-foreground hover:bg-muted">📋 Tentang MBG</a>
                <a href="/tentang#kebijakan" class="block rounded-lg px-4 py-2.5 text-sm text-muted-foreground hover:bg-muted">📏 Kebijakan & Standar</a>
                <a href="/tentang#mitra" class="block rounded-lg px-4 py-2.5 text-sm text-muted-foreground hover:bg-muted">🤝 Mitra & Supplier</a>
                <a href="/tentang#keberlanjutan" class="block rounded-lg px-4 py-2.5 text-sm text-muted-foreground hover:bg-muted">♻️ Keberlanjutan</a>
            </div>

            <div class="pt-2">
                <a href="/kontak" class="flex items-center justify-center gap-2 rounded-xl bg-gradient-hero px-5 py-3 text-sm font-semibold text-white shadow-soft">
                    🤝 Jadi Mitra
                </a>
            </div>
        </div>
    </div>
</nav>