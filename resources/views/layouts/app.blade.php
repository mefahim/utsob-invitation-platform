<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'UTSOB') }} — @yield('title', $title ?? 'Celebrate with Elegance')</title>

    <!-- Google Fonts: Dual-Script Typography (Bengali & English) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-utsob-cream text-utsob-noir font-body antialiased min-h-screen flex flex-col selection:bg-utsob-gold selection:text-utsob-garnet-dark">

    <!-- Accessible Skip to Content Link -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-utsob-garnet focus:text-utsob-gold focus:rounded-xl focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-utsob-gold">
        {{ __('Skip to main content') }}
    </a>

    <!-- Header Navigation -->
    <header role="banner" class="w-full border-b border-utsob-gold/20 bg-utsob-cream/95 backdrop-blur sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group" aria-label="UTSOB Home">
                <span class="w-10 h-10 rounded-full bg-utsob-garnet text-utsob-gold flex items-center justify-center font-display font-bold text-xl shadow-md border border-utsob-gold/30 group-hover:scale-105 transition-transform" aria-hidden="true">
                    উ
                </span>
                <div class="flex flex-col">
                    <span class="font-display font-bold text-2xl tracking-wide text-utsob-garnet leading-tight">
                        UTSOB <span class="text-sm font-normal text-utsob-gold font-serif">উৎসব</span>
                    </span>
                    <span class="text-[10px] tracking-widest uppercase text-utsob-noir/60 font-medium">Digital Celebration Studio</span>
                </div>
            </a>

            <nav aria-label="{{ __('Main navigation') }}" class="flex items-center gap-3 sm:gap-5">
                <a href="{{ route('templates.index') }}" class="text-xs sm:text-sm font-medium text-utsob-noir/80 hover:text-utsob-garnet transition-colors">
                    {{ __('Templates') }}
                </a>

                <!-- Language Toggle Switcher -->
                <div role="group" aria-label="{{ __('Language switcher') }}" class="inline-flex items-center rounded-full bg-utsob-gold/20 p-0.5 border border-utsob-gold/40 text-[11px] font-semibold shadow-inner">
                    <a href="{{ route('lang.switch', 'en') }}"
                       aria-label="Switch to English"
                       class="px-2 py-0.5 rounded-full transition {{ app()->getLocale() === 'en' ? 'bg-utsob-garnet text-utsob-gold shadow-sm' : 'text-utsob-noir/70 hover:text-utsob-garnet' }}">
                        EN
                    </a>
                    <a href="{{ route('lang.switch', 'bn') }}"
                       aria-label="বাংলা ভাষায় পরিবর্তন করুন"
                       class="px-2 py-0.5 rounded-full transition {{ app()->getLocale() === 'bn' ? 'bg-utsob-garnet text-utsob-gold shadow-sm' : 'text-utsob-noir/70 hover:text-utsob-garnet' }}">
                        বাংলা
                    </a>
                </div>

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-xs sm:text-sm font-medium text-utsob-garnet hover:text-utsob-garnet-dark font-semibold">
                            Admin Portal
                        </a>
                    @endif

                    @if(auth()->user()->isApproved())
                        <a href="{{ route('dashboard') }}" class="text-xs sm:text-sm font-medium text-utsob-noir/80 hover:text-utsob-garnet transition-colors">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('approval.pending') }}" class="text-xs px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 border border-amber-300">
                            Status: {{ ucfirst(auth()->user()->approval_status) }}
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-xs sm:text-sm text-utsob-noir/60 hover:text-red-700 transition-colors">
                            Log Out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-xs sm:text-sm font-medium text-utsob-noir/80 hover:text-utsob-garnet transition-colors">
                        Log In
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 text-xs sm:text-sm font-medium rounded-full bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark border border-utsob-gold/40 shadow-sm transition-all hover:shadow-md">
                        Apply for Access
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Main Content Slot -->
    <main id="main-content" role="main" tabindex="-1" class="flex-grow focus:outline-none">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <!-- Footer -->
    <footer role="contentinfo" class="w-full border-t border-utsob-gold/20 bg-utsob-garnet-dark text-utsob-cream/80 py-12">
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
