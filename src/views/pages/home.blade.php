{{--
    Laravel Starter — ITS Connect
    Home Page Example

    Demonstrates the dark theme with hero section, services grid,
    stats counter, and CTA — all with AOS scroll animations.
--}}
@extends('layouts.app')

@section('title', 'Inicio — ' . config('app.name'))
@section('description', 'Solucoes em tecnologia, hospedagem e desenvolvimento web com infraestrutura moderna e suporte dedicado.')

@section('content')

    {{-- ═══════════════════════════════════════════
         Hero Section
         ═══════════════════════════════════════════ --}}
    <section id="inicio" class="relative min-h-screen flex items-center justify-center overflow-hidden">
        {{-- Background gradient overlay --}}
        <div class="absolute inset-0 bg-gradient-to-b from-primary/10 via-dark to-dark"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--color-primary)_0%,_transparent_50%)] opacity-20"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 text-center">
            {{-- Badge --}}
            <div data-aos="fade-down" data-aos-delay="100">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 bg-dark-light border border-border rounded-full text-xs font-medium text-text-muted mb-8">
                    <span class="w-2 h-2 bg-accent rounded-full animate-pulse"></span>
                    Tecnologia & Inovacao
                </span>
            </div>

            {{-- Heading --}}
            <h1 class="section-title text-4xl sm:text-5xl lg:text-7xl mb-6" data-aos="fade-up" data-aos-delay="200">
                Solucoes digitais que
                <span class="gradient-text">impulsionam</span>
                seu negocio
            </h1>

            {{-- Subtitle --}}
            <p class="section-subtitle text-lg sm:text-xl max-w-2xl mx-auto mb-10" data-aos="fade-up" data-aos-delay="300">
                Infraestrutura moderna, hospedagem de alta performance
                e suporte tecnico dedicado para sua presenca online.
            </p>

            {{-- CTA Buttons --}}
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4" data-aos="fade-up" data-aos-delay="400">
                <a href="#contato" class="btn-primary text-base px-8 py-4">
                    Comecar Agora
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
                <a href="#servicos" class="btn-secondary text-base px-8 py-4">
                    Conhecer Servicos
                </a>
            </div>
        </div>

        {{-- Scroll indicator --}}
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
            <svg class="w-6 h-6 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════
         Services Section
         ═══════════════════════════════════════════ --}}
    <section id="servicos" class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Section header --}}
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="section-title mb-4">Nossos Servicos</h2>
                <p class="section-subtitle">
                    Tudo o que voce precisa para estabelecer e manter
                    sua presenca digital com excelencia.
                </p>
            </div>

            {{-- Services grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">

                {{-- Service Card 1 --}}
                <div class="card group" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center mb-5 group-hover:bg-accent/20 transition-colors">
                        <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
                        </svg>
                    </div>
                    <h3 class="text-text-primary font-semibold text-lg mb-2">Hospedagem Cloud</h3>
                    <p class="text-text-muted text-sm leading-relaxed">
                        Infraestrutura em nuvem com SSD NVMe, alta disponibilidade
                        e backups automaticos para seu site.
                    </p>
                </div>

                {{-- Service Card 2 --}}
                <div class="card group" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center mb-5 group-hover:bg-accent/20 transition-colors">
                        <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                        </svg>
                    </div>
                    <h3 class="text-text-primary font-semibold text-lg mb-2">Desenvolvimento Web</h3>
                    <p class="text-text-muted text-sm leading-relaxed">
                        Sites institucionais, e-commerces e sistemas personalizados
                        com tecnologias modernas.
                    </p>
                </div>

                {{-- Service Card 3 --}}
                <div class="card group" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center mb-5 group-hover:bg-accent/20 transition-colors">
                        <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-text-primary font-semibold text-lg mb-2">Seguranca & SSL</h3>
                    <p class="text-text-muted text-sm leading-relaxed">
                        Certificados SSL gratuitos, firewall, monitoramento 24/7
                        e protecao contra ameacas.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════
         Stats Section
         ═══════════════════════════════════════════ --}}
    <section class="py-24 bg-dark-light border-y border-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">

                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-3xl lg:text-4xl font-bold gradient-text mb-2"
                         x-data="{ count: 0 }"
                         x-intersect.once="let interval = setInterval(() => { if(count >= 99) { count = 99; clearInterval(interval); } else { count++ } }, 20)">
                        <span x-text="count">0</span>%
                    </div>
                    <p class="text-text-muted text-sm">Uptime Garantido</p>
                </div>

                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-3xl lg:text-4xl font-bold gradient-text mb-2"
                         x-data="{ count: 0 }"
                         x-intersect.once="let interval = setInterval(() => { if(count >= 500) { count = 500; clearInterval(interval); } else { count += 5 } }, 20)">
                        +<span x-text="count">0</span>
                    </div>
                    <p class="text-text-muted text-sm">Sites Hospedados</p>
                </div>

                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-3xl lg:text-4xl font-bold gradient-text mb-2"
                         x-data="{ count: 0 }"
                         x-intersect.once="let interval = setInterval(() => { if(count >= 24) { count = 24; clearInterval(interval); } else { count++ } }, 60)">
                        <span x-text="count">0</span>/7
                    </div>
                    <p class="text-text-muted text-sm">Suporte Tecnico</p>
                </div>

                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="text-3xl lg:text-4xl font-bold gradient-text mb-2"
                         x-data="{ count: 0 }"
                         x-intersect.once="let interval = setInterval(() => { if(count >= 10) { count = 10; clearInterval(interval); } else { count++ } }, 100)">
                        <span x-text="count">0</span> Gbps
                    </div>
                    <p class="text-text-muted text-sm">Largura de Banda</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════
         CTA Section
         ═══════════════════════════════════════════ --}}
    <section id="contato" class="py-24 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative bg-dark-light border border-border rounded-2xl p-8 lg:p-16 text-center overflow-hidden" data-aos="fade-up">
                {{-- Background decoration --}}
                <div class="absolute inset-0 bg-gradient-to-r from-primary/5 via-transparent to-accent/5"></div>
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-accent/5 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-primary/5 rounded-full blur-3xl"></div>

                <div class="relative">
                    <h2 class="section-title mb-4">
                        Pronto para
                        <span class="gradient-text">comecar?</span>
                    </h2>
                    <p class="section-subtitle mb-10">
                        Entre em contato e descubra como podemos ajudar
                        sua empresa a crescer no ambiente digital.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="mailto:contato@itsconnect.com.br" class="btn-primary text-base px-8 py-4">
                            Entrar em Contato
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </a>
                        <a href="https://itsconnect.com.br" target="_blank" rel="noopener" class="btn-secondary text-base px-8 py-4">
                            Visitar Site
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
