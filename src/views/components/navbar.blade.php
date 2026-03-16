{{--
    Laravel Starter — ITS Connect
    Responsive Navbar Component

    Fixed-top navigation with backdrop blur, responsive mobile
    menu powered by Alpine.js, and accent CTA button.
--}}
<nav
    class="fixed top-0 left-0 right-0 z-50 bg-dark/80 backdrop-blur-xl border-b border-border"
    x-data="{ scrolled: false }"
    x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 20)"
    :class="{ 'shadow-lg shadow-black/20': scrolled }"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                {{-- Replace with your logo image --}}
                <div class="w-8 h-8 bg-accent rounded-lg flex items-center justify-center font-bold text-dark text-sm transition-transform group-hover:scale-110">
                    ITS
                </div>
                <span class="text-text-primary font-semibold text-lg hidden sm:block">
                    {{ config('app.name', 'ITS Connect') }}
                </span>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden lg:flex items-center gap-8">
                <a href="#inicio" class="text-text-body hover:text-accent transition-colors text-sm font-medium">
                    Inicio
                </a>
                <a href="#servicos" class="text-text-body hover:text-accent transition-colors text-sm font-medium">
                    Servicos
                </a>
                <a href="#sobre" class="text-text-body hover:text-accent transition-colors text-sm font-medium">
                    Sobre
                </a>
                <a href="#contato" class="text-text-body hover:text-accent transition-colors text-sm font-medium">
                    Contato
                </a>
            </div>

            {{-- Desktop CTA --}}
            <div class="hidden lg:flex items-center gap-4">
                <a href="#contato" class="btn-primary text-sm">
                    Fale Conosco
                </a>
            </div>

            {{-- Mobile Hamburger Button --}}
            <button
                class="lg:hidden relative w-10 h-10 flex items-center justify-center text-text-body hover:text-accent transition-colors"
                @click="mobileMenuOpen = !mobileMenuOpen"
                :aria-expanded="mobileMenuOpen"
                aria-label="Menu de navegacao"
            >
                {{-- Hamburger icon --}}
                <svg
                    x-show="!mobileMenuOpen"
                    class="w-6 h-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>

                {{-- Close icon --}}
                <svg
                    x-show="mobileMenuOpen"
                    x-cloak
                    class="w-6 h-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div
        x-show="mobileMenuOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        x-cloak
        class="lg:hidden border-t border-border bg-dark-light/95 backdrop-blur-xl"
    >
        <div class="px-4 py-4 space-y-1">
            <a
                href="#inicio"
                class="block px-4 py-3 text-text-body hover:text-accent hover:bg-dark-elevated rounded-lg transition-colors"
                @click="mobileMenuOpen = false"
            >
                Inicio
            </a>
            <a
                href="#servicos"
                class="block px-4 py-3 text-text-body hover:text-accent hover:bg-dark-elevated rounded-lg transition-colors"
                @click="mobileMenuOpen = false"
            >
                Servicos
            </a>
            <a
                href="#sobre"
                class="block px-4 py-3 text-text-body hover:text-accent hover:bg-dark-elevated rounded-lg transition-colors"
                @click="mobileMenuOpen = false"
            >
                Sobre
            </a>
            <a
                href="#contato"
                class="block px-4 py-3 text-text-body hover:text-accent hover:bg-dark-elevated rounded-lg transition-colors"
                @click="mobileMenuOpen = false"
            >
                Contato
            </a>

            {{-- Mobile CTA --}}
            <div class="pt-2 px-4">
                <a href="#contato" class="btn-primary w-full text-center text-sm" @click="mobileMenuOpen = false">
                    Fale Conosco
                </a>
            </div>
        </div>
    </div>
</nav>
