<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — UTSOB (উৎসব)</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-utsob-cream text-utsob-noir antialiased font-sans flex flex-col justify-between">
    <!-- Header -->
    <header class="py-6 px-4 sm:px-8 flex items-center justify-between border-b border-utsob-gold/20">
        <a href="{{ route('home') }}" class="flex items-center gap-2 group">
            <span class="w-9 h-9 rounded-full bg-utsob-garnet text-utsob-gold flex items-center justify-center font-display font-bold text-lg shadow-sm border border-utsob-gold/30">
                উ
            </span>
            <span class="font-display font-bold text-xl tracking-tight text-utsob-garnet group-hover:text-utsob-gold transition-colors">
                UTSOB <span class="text-xs font-serif text-utsob-gold">উৎসব</span>
            </span>
        </a>
        <a href="{{ route('home') }}" class="text-xs font-semibold text-utsob-garnet hover:underline">
            Home / হোম
        </a>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center p-6" role="main">
        <div class="max-w-md w-full text-center space-y-6">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-3xl bg-utsob-garnet/5 text-utsob-garnet border border-utsob-gold/30 text-3xl font-mono font-bold shadow-sm">
                @yield('code')
            </div>

            <div class="space-y-2">
                <h1 class="text-2xl sm:text-3xl font-display font-bold text-utsob-garnet">
                    @yield('heading')
                </h1>
                <p class="text-sm font-serif text-utsob-noir/70">
                    @yield('subheading')
                </p>
                <p class="text-xs text-utsob-noir/60 max-w-sm mx-auto">
                    @yield('message')
                </p>
            </div>

            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3">
                @yield('actions')
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-4 text-center text-xs text-utsob-noir/50 border-t border-utsob-gold/20 font-serif">
        UTSOB — The Free Digital Celebration Studio • উদযাপন হোক নির্মল আনন্দে
    </footer>
</body>
</html>
