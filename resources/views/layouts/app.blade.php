<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'UTSOB') }} — {{ $title ?? 'Celebrate with Elegance' }}</title>

    <!-- Google Fonts: Dual-Script Typography (Bengali & English) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-utsob-cream text-utsob-noir font-body antialiased min-h-screen flex flex-col selection:bg-utsob-gold selection:text-utsob-garnet-dark">

    <!-- Header Navigation -->
    <header class="w-full border-b border-utsob-gold/20 bg-utsob-cream/95 backdrop-blur sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <span class="w-10 h-10 rounded-full bg-utsob-garnet text-utsob-gold flex items-center justify-center font-display font-bold text-xl shadow-md border border-utsob-gold/30 group-hover:scale-105 transition-transform">
                    উ
                </span>
                <div class="flex flex-col">
                    <span class="font-display font-bold text-2xl tracking-wide text-utsob-garnet leading-tight">
                        UTSOB <span class="text-sm font-normal text-utsob-gold font-serif">উৎসব</span>
                    </span>
                    <span class="text-[10px] tracking-widest uppercase text-utsob-noir/60 font-medium">Digital Celebration Studio</span>
                </div>
            </a>

            <nav class="flex items-center gap-4 sm:gap-6">
                <a href="#features" class="text-sm font-medium text-utsob-noir/80 hover:text-utsob-garnet transition-colors hidden sm:inline-block">Features</a>
                <a href="#architecture" class="text-sm font-medium text-utsob-noir/80 hover:text-utsob-garnet transition-colors hidden sm:inline-block">Architecture</a>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-utsob-emerald/10 text-utsob-emerald border border-utsob-emerald/20">
                    <span class="w-2 h-2 rounded-full bg-utsob-emerald animate-pulse"></span>
                    100% Free Platform
                </span>
            </nav>
        </div>
    </header>

    <!-- Main Content Slot -->
    <main class="flex-grow">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-utsob-gold/20 bg-utsob-garnet-dark text-utsob-cream/80 py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col items-center gap-4">
            <div class="flex items-center gap-2 text-utsob-gold font-display text-xl font-semibold">
                <span>UTSOB</span>
                <span>•</span>
                <span>উৎসব</span>
            </div>
            <p class="text-sm max-w-md text-utsob-cream/70">
                An original, mobile-first web platform for designing and publishing high-craft interactive digital invitations and milestone celebrations.
            </p>
            <div class="text-xs text-utsob-cream/50 pt-4 border-t border-utsob-gold/10 w-full max-w-md">
                &copy; {{ date('Y') }} UTSOB. All rights reserved. Crafted for life's most cherished celebrations.
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
