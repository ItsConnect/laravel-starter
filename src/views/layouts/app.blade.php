{{--
    Laravel Starter — ITS Connect
    Base Layout

    HTML5 layout with dark theme, SEO meta tags, Google Fonts,
    Vite asset bundling, and Alpine.js integration.
--}}
<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Meta Tags --}}
    <title>@yield('title', config('seo.defaults.title'))</title>
    <meta name="description" content="@yield('description', config('seo.defaults.description'))">
    <meta name="keywords" content="@yield('keywords', config('seo.defaults.keywords'))">
    <meta name="author" content="{{ config('app.name') }}">
    <meta name="robots" content="index, follow">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', config('seo.defaults.title'))">
    <meta property="og:description" content="@yield('description', config('seo.defaults.description'))">
    <meta property="og:image" content="@yield('og_image', config('seo.og.default_image'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:site_name" content="{{ config('app.name') }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', config('seo.defaults.title'))">
    <meta name="twitter:description" content="@yield('description', config('seo.defaults.description'))">
    <meta name="twitter:image" content="@yield('og_image', config('seo.og.default_image'))">

    {{-- Canonical URL --}}
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- AOS — Animate On Scroll --}}
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Google Analytics (replace with your GA4 ID) --}}
    @production
    {{-- <script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){ dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'G-XXXXXXXXXX');
    </script> --}}
    @endproduction

    {{-- Additional head content --}}
    @stack('head')
</head>
<body
    class="min-h-screen bg-dark text-text-body font-sans antialiased"
    x-data="{ mobileMenuOpen: false }"
>
    {{-- Skip to content (accessibility) --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-accent focus:text-dark focus:rounded-lg focus:font-semibold">
        Pular para o conteudo
    </a>

    {{-- Navigation --}}
    @include('components.navbar')

    {{-- Main Content --}}
    <main id="main-content">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footer')

    {{-- AOS Initialization --}}
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50,
        });
    </script>

    {{-- Additional scripts --}}
    @stack('scripts')
</body>
</html>
