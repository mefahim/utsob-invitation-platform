@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden pt-12 pb-20 sm:pt-16 sm:pb-28 bg-gradient-to-b from-utsob-cream via-white to-utsob-cream/40">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Hero Content -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-utsob-garnet/10 text-utsob-garnet border border-utsob-gold/30 text-xs font-semibold shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-utsob-gold animate-ping"></span>
                    <span>{{ __('Free Forever') }}</span>
                    <span>•</span>
                    <span class="font-serif">{{ __('Celebrate with Elegance') }}</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-display font-bold text-utsob-garnet leading-[1.15] tracking-tight">
                    {{ __('Life’s Greatest Moments Deserve More Than a Text Message') }}
                </h1>

                <p class="text-base sm:text-lg text-utsob-noir/70 font-serif leading-relaxed max-w-xl mx-auto lg:mx-0">
                    {{ __('Zero fees, zero pop-up advertisements, zero intrusive paywalls. High craft invitation stationery for life\'s most cherished occasions.') }}
                </p>

                <!-- Dual CTAs -->
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                    <a href="{{ route('templates.index') }}"
                       class="w-full sm:w-auto px-7 py-3.5 rounded-2xl text-sm font-semibold tracking-wide text-utsob-gold bg-utsob-garnet hover:bg-utsob-garnet-dark border border-utsob-gold/40 shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5 text-center">
                        {{ __('Explore Templates') }} →
                    </a>

                    @guest
                        <a href="{{ route('register') }}"
                           class="w-full sm:w-auto px-7 py-3.5 rounded-2xl text-sm font-semibold tracking-wide text-utsob-garnet bg-white hover:bg-utsob-cream border border-utsob-gold/50 shadow-md transition-all text-center">
                            {{ __('Apply for Access') }}
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}"
                           class="w-full sm:w-auto px-7 py-3.5 rounded-2xl text-sm font-semibold tracking-wide text-utsob-garnet bg-white hover:bg-utsob-cream border border-utsob-gold/50 shadow-md transition-all text-center">
                            {{ __('Dashboard') }}
                        </a>
                    @endguest
                </div>

                <!-- Trust Metrics -->
                <div class="pt-6 border-t border-utsob-gold/20 flex items-center justify-center lg:justify-start gap-8 text-xs text-utsob-noir/70">
                    <div>
                        <strong class="font-bold text-utsob-garnet text-sm block">100% Free</strong>
                        Zero commercial ads
                    </div>
                    <div>
                        <strong class="font-bold text-utsob-garnet text-sm block">Dual-Script</strong>
                        বাংলা + English
                    </div>
                    <div>
                        <strong class="font-bold text-utsob-garnet text-sm block">Curated Gate</strong>
                        Spam-free community
                    </div>
                </div>
            </div>

            <!-- Right Hero 3D Floating Mockup -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="relative w-72 sm:w-80 rounded-[42px] p-3 bg-gradient-to-b from-utsob-noir via-stone-800 to-utsob-noir shadow-2xl border-4 border-utsob-gold/40 transform rotate-1 hover:rotate-0 transition-transform duration-500">
                    <!-- Dynamic Island Notch -->
                    <div class="absolute top-5 left-1/2 -translate-x-1/2 w-24 h-5 bg-black rounded-full z-20 flex items-center justify-between px-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-stone-900 border border-stone-800"></span>
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    </div>

                    <!-- Inner Simulated Screen -->
                    <div class="bg-utsob-cream rounded-[34px] overflow-hidden pt-8 pb-6 px-4 text-center border border-utsob-gold/20 relative shadow-inner">
                        <div class="py-4 space-y-3">
                            <span class="inline-block p-2 rounded-full bg-utsob-garnet text-utsob-gold text-xs font-bold border border-utsob-gold/50">
                                ✉️
                            </span>
                            <div class="text-[10px] uppercase font-bold tracking-widest text-utsob-gold">
                                Formal Invitation
                            </div>
                            <h3 class="font-display font-bold text-xl text-utsob-garnet leading-tight">
                                Tania & Farhan
                            </h3>
                            <p class="text-xs font-serif text-utsob-noir/70">
                                Celebrate our Royal Wedding
                            </p>
                            <div class="text-[11px] font-medium text-utsob-garnet/90 bg-white/60 py-1.5 px-3 rounded-lg border border-utsob-gold/30 mx-4">
                                Dec 18, 2026 • 7:00 PM BST
                            </div>
                            <p class="text-[10px] text-utsob-noir/60 px-4">
                                Radisson Blu Water Garden, Dhaka
                            </p>
                            <div class="pt-2">
                                <a href="{{ route('templates.preview', 'royal-heritage-wedding') }}"
                                   class="inline-block text-[11px] font-semibold text-utsob-garnet underline hover:text-utsob-gold transition">
                                    {{ __('Live Preview') }} →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Category Pills Navigation -->
<section class="py-8 bg-white border-y border-utsob-gold/20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xs uppercase font-bold tracking-wider text-utsob-noir/60">
                {{ __('Browse by Occasion') }}
            </h2>
            <a href="{{ route('templates.index') }}" class="text-xs font-semibold text-utsob-garnet hover:underline">
                View all (10) →
            </a>
        </div>

        <div class="flex items-center gap-2.5 overflow-x-auto pb-2 scrollbar-none">
            @foreach($categories as $cat)
                <a href="{{ route('templates.category', $cat->slug) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap bg-utsob-cream hover:bg-utsob-gold/20 text-utsob-noir border border-utsob-gold/30 hover:border-utsob-gold/60 transition shadow-sm">
                    <span>✦</span>
                    <span>{{ $cat->name }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Interactive Mini-Customizer Studio Showcase -->
<section class="py-16 bg-gradient-to-b from-white to-utsob-cream/30">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs uppercase font-bold tracking-widest text-utsob-gold block mb-1">
                {{ __('Interactive Mini Customizer') }}
            </span>
            <h2 class="text-3xl font-display font-bold text-utsob-garnet">
                Experience Real-Time Craft
            </h2>
            <p class="text-sm text-utsob-noir/70 font-serif mt-2">
                {{ __('Type your celebration details below to see how UTSOB instantly elevates your stationery.') }}
            </p>
        </div>

        <div x-data="{
            title: 'Tania & Farhan’s Royal Wedding',
            honorees: 'Tania Sultana & Farhan Ahmed',
            date: 'Friday, December 18, 2026',
            venue: 'Radisson Blu Water Garden, Dhaka',
            unfolded: false
        }" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Interactive Inputs Form -->
            <div class="lg:col-span-5 bg-white p-6 sm:p-8 rounded-2xl shadow-md border border-utsob-gold/30 space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-utsob-garnet pb-2 border-b border-gray-100">
                    Live Input Controls
                </h3>

                <div>
                    <label class="block text-xs font-semibold text-utsob-noir/80 mb-1">{{ __('Event Title') }}</label>
                    <input type="text" x-model="title"
                           class="w-full px-3 py-2 text-xs rounded-lg border border-utsob-gold/40 focus:ring-1 focus:ring-utsob-garnet bg-utsob-cream/30">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-utsob-noir/80 mb-1">{{ __('Honorees') }}</label>
                    <input type="text" x-model="honorees"
                           class="w-full px-3 py-2 text-xs rounded-lg border border-utsob-gold/40 focus:ring-1 focus:ring-utsob-garnet bg-utsob-cream/30">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-utsob-noir/80 mb-1">{{ __('Event Date') }}</label>
                    <input type="text" x-model="date"
                           class="w-full px-3 py-2 text-xs rounded-lg border border-utsob-gold/40 focus:ring-1 focus:ring-utsob-garnet bg-utsob-cream/30">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-utsob-noir/80 mb-1">{{ __('Venue') }}</label>
                    <input type="text" x-model="venue"
                           class="w-full px-3 py-2 text-xs rounded-lg border border-utsob-gold/40 focus:ring-1 focus:ring-utsob-garnet bg-utsob-cream/30">
                </div>

                <div class="pt-2">
                    <button type="button" @click="unfolded = !unfolded"
                            class="w-full py-2.5 px-4 rounded-xl text-xs font-semibold text-utsob-gold bg-utsob-garnet hover:bg-utsob-garnet-dark transition border border-utsob-gold/40 shadow">
                        <span x-text="unfolded ? 'Fold Envelope' : 'Simulate Envelope Reveal ✉️'"></span>
                    </button>
                </div>
            </div>

            <!-- Live Synchronized Stationery Preview Card -->
            <div class="lg:col-span-7 flex justify-center">
                <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border-2 border-utsob-gold/40 p-8 sm:p-10 relative overflow-hidden text-center transition-all">
                    <!-- Ornamental Gold Border Frame -->
                    <div class="absolute inset-2 border border-utsob-gold/30 rounded-xl pointer-events-none"></div>
                    <div class="absolute inset-3 border border-utsob-gold/15 rounded-lg pointer-events-none"></div>

                    <!-- Wax Seal Graphic Button -->
                    <div class="mb-4">
                        <button type="button" @click="unfolded = !unfolded"
                                class="w-12 h-12 rounded-full bg-utsob-garnet text-utsob-gold mx-auto flex items-center justify-center font-display font-bold text-lg shadow-md border-2 border-utsob-gold/60 transform hover:scale-110 transition">
                            উ
                        </button>
                        <span class="text-[10px] text-utsob-gold uppercase font-bold tracking-widest mt-1 block">
                            UTSOB CRAFT
                        </span>
                    </div>

                    <div class="space-y-4 py-2">
                        <h2 class="text-2xl sm:text-3xl font-display font-bold text-utsob-garnet leading-tight" x-text="title"></h2>
                        <div class="w-16 h-0.5 bg-utsob-gold mx-auto"></div>
                        <p class="text-sm font-semibold text-stone-700 tracking-wide font-serif" x-text="honorees"></p>
                        <p class="text-xs text-utsob-noir/70" x-text="date"></p>
                        <p class="text-xs text-stone-500 italic" x-text="venue"></p>
                    </div>

                    <!-- Envelope Reveal Simulation Toast -->
                    <div x-show="unfolded" x-transition class="mt-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">
                        ✨ Envelope seal broken! Interactive RSVP and sub-event itinerary revealed.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Value Propositions Grid -->
<section class="py-16 bg-white border-t border-utsob-gold/20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h2 class="text-3xl font-display font-bold text-utsob-garnet">
                Why Creators Choose UTSOB
            </h2>
            <p class="text-sm text-utsob-noir/70 font-serif mt-2">
                A dignified, ad-free celebration experience built specifically for cultural and personal milestones.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="p-6 rounded-2xl bg-utsob-cream/40 border border-utsob-gold/20 hover:border-utsob-gold/50 transition">
                <span class="text-2xl mb-3 block">💎</span>
                <h3 class="text-base font-semibold text-utsob-garnet mb-1">{{ __('100% Free & Ad-Free') }}</h3>
                <p class="text-xs text-utsob-noir/70 leading-relaxed">
                    {{ __('Zero fees, zero pop-up advertisements, zero intrusive paywalls. High craft invitation stationery for life\'s most cherished occasions.') }}
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-utsob-cream/40 border border-utsob-gold/20 hover:border-utsob-gold/50 transition">
                <span class="text-2xl mb-3 block">🇧🇩</span>
                <h3 class="text-base font-semibold text-utsob-garnet mb-1">{{ __('Dual-Language Bengali & English') }}</h3>
                <p class="text-xs text-utsob-noir/70 leading-relaxed">
                    {{ __('First-class typesetting in both Bengali and English scripts. Honor cultural heritage without broken glyphs or awkward alignment.') }}
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-utsob-cream/40 border border-utsob-gold/20 hover:border-utsob-gold/50 transition">
                <span class="text-2xl mb-3 block">🛡️</span>
                <h3 class="text-base font-semibold text-utsob-garnet mb-1">{{ __('Safe Admin-Approved Community') }}</h3>
                <p class="text-xs text-utsob-noir/70 leading-relaxed">
                    {{ __('Curated creator community reviewed by human administrators to safeguard every guest from spam and preserve platform dignity.') }}
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-utsob-cream/40 border border-utsob-gold/20 hover:border-utsob-gold/50 transition">
                <span class="text-2xl mb-3 block">💬</span>
                <h3 class="text-base font-semibold text-utsob-garnet mb-1">{{ __('Instant WhatsApp Sharing') }}</h3>
                <p class="text-xs text-utsob-noir/70 leading-relaxed">
                    {{ __('Direct distribution across WhatsApp, Messenger, and SMS with high-resolution OpenGraph cards and tactile envelope reveals.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Templates Showcase -->
<section class="py-16 bg-utsob-cream/30 border-t border-utsob-gold/20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-10">
            <div>
                <span class="text-xs uppercase font-bold tracking-widest text-utsob-gold block mb-1">
                    Signature Collection
                </span>
                <h2 class="text-3xl font-display font-bold text-utsob-garnet">
                    Curated Templates
                </h2>
            </div>
            <a href="{{ route('templates.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-utsob-garnet hover:text-utsob-gold transition">
                <span>View Complete Collection</span>
                <span>→</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredTemplates as $template)
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-utsob-gold/30 hover:border-utsob-gold transition-all duration-300 flex flex-col justify-between">
                    <!-- Template Top Card Banner -->
                    <div class="h-44 p-6 relative flex flex-col justify-between overflow-hidden"
                         style="background: {{ $template->default_theme['primary_color'] ?? '#4A1521' }}; color: {{ $template->default_theme['paper_color'] ?? '#FFF' }};">
                        <div class="flex items-center justify-between z-10">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/30 backdrop-blur text-white border border-white/20">
                                {{ $template->category?->name ?? 'Celebration' }}
                            </span>
                            <span class="text-[10px] px-2 py-0.5 rounded bg-utsob-gold/30 text-utsob-gold font-bold">
                                বাংলা + EN
                            </span>
                        </div>

                        <div class="z-10 text-center py-2">
                            <h4 class="font-display font-bold text-xl leading-tight" style="color: {{ $template->default_theme['accent_color'] ?? '#D4AF37' }}">
                                {{ $template->name }}
                            </h4>
                        </div>

                        <div class="z-10 flex items-center justify-between text-[10px] opacity-80">
                            <span>v{{ $template->version }}</span>
                            <span>Interactive WebP + Audio</span>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="p-5 flex-grow flex flex-col justify-between space-y-4">
                        <p class="text-xs text-utsob-noir/70 leading-relaxed">
                            {{ $template->description }}
                        </p>

                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                            <a href="{{ route('templates.preview', $template->slug) }}"
                               class="w-full py-2 rounded-xl text-center text-xs font-semibold text-utsob-garnet bg-utsob-gold/20 hover:bg-utsob-gold/40 border border-utsob-gold/50 transition">
                                {{ __('Live Preview') }} (iPhone 15) 📱
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
