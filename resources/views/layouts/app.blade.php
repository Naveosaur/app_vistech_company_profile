<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $settings['site_name'] ?? $globalSettings['site_name'] ?? 'Visio Techno' }} — {{ $settings['tagline'] ?? $globalSettings['tagline'] ?? 'Innovating Your Digital Future' }}</title>
    <meta name="description" content="{{ $settings['meta_description'] ?? $globalSettings['meta_description'] ?? '' }}">
    <meta property="og:title" content="{{ $settings['site_name'] ?? 'Visio Techno' }}">
    <meta property="og:description" content="{{ $settings['meta_description'] ?? $globalSettings['meta_description'] ?? '' }}">
    <meta property="og:type" content="website">

    {{-- 1. Tailwind CDN config MUST precede the CDN script --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-indigo': '#2E2D8F',
                        'brand-cyan':   '#00AEEF',
                        'dark-bg':      '#0D0D1A',
                        'surface-dark': '#1A1A2E',
                        'light-bg':     '#F5F5F7',
                    },
                    fontFamily: {
                        heading: ['"Exo 2"', 'sans-serif'],
                        body:    ['"DM Sans"', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 3s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%':      { transform: 'translateY(-8px)' },
                        }
                    }
                }
            }
        };
    </script>

    {{-- 2. Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- 3. AOS CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">

    {{-- 4. Swiper CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    {{-- 5. Splitting CSS --}}
    <link rel="stylesheet" href="https://unpkg.com/splitting/dist/splitting.css">
    <link rel="stylesheet" href="https://unpkg.com/splitting/dist/splitting-cells.css">

    {{-- 6. Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('head')
</head>
<body class="bg-dark-bg text-white font-body antialiased overflow-x-hidden">

    @yield('content')

    {{-- ===== JS: CRITICAL LOAD ORDER ===== --}}

    {{-- 1. Three.js (no deps) --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

    {{-- 2. GSAP core --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

    {{-- 3. ScrollTrigger — MUST come after GSAP core --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    {{-- 4. Lenis smooth scroll --}}
    <script src="https://cdn.jsdelivr.net/npm/@studio-freight/lenis@1.0.42/dist/lenis.min.js"></script>

    {{-- 5. Splitting.js — must run before GSAP uses .char classes --}}
    <script src="https://unpkg.com/splitting/dist/splitting.min.js"></script>

    {{-- 6. AOS --}}
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    {{-- 7. Swiper --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    {{-- 8. CountUp.js --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.8.0/countUp.umd.js"></script>

    {{-- 9. Typed.js --}}
    <script src="https://cdn.jsdelivr.net/npm/typed.js@2.1.0/dist/typed.umd.js"></script>

    {{-- ===== GLOBAL INITIALIZATION ===== --}}
    <script>
        // Register GSAP plugin
        gsap.registerPlugin(ScrollTrigger);

        // Lenis smooth scroll
        const lenis = new Lenis({ lerp: 0.08, smoothWheel: true });

        // Wire Lenis into GSAP ticker
        gsap.ticker.add((time) => lenis.raf(time * 1000));
        gsap.ticker.lagSmoothing(0);
        lenis.on('scroll', ScrollTrigger.update);

        // ScrollerProxy required so ScrollTrigger reads Lenis virtual scroll position
        ScrollTrigger.scrollerProxy(document.body, {
            scrollTop(value) {
                if (arguments.length) {
                    lenis.scrollTo(value, { immediate: true });
                }
                return lenis.scroll;
            },
            getBoundingClientRect() {
                return { top: 0, left: 0, width: window.innerWidth, height: window.innerHeight };
            },
            pinType: document.body.style.transform ? 'transform' : 'fixed'
        });
        ScrollTrigger.addEventListener('refresh', () => lenis.resize());
        ScrollTrigger.refresh();

        // AOS
        AOS.init({
            once:     true,
            duration: 700,
            easing:   'ease-out-cubic',
            offset:   80,
        });
    </script>

    {{-- Splitting must run BEFORE section scripts so .char exists when GSAP animates --}}
    <script>Splitting();</script>

    @stack('scripts')
</body>
</html>
