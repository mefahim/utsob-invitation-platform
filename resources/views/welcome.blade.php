@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden pt-16 pb-24 lg:pt-28 lg:pb-32">
    <!-- Decorative Ambient Glows -->
    <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-utsob-gold/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/3 right-10 w-80 h-80 bg-utsob-garnet/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <!-- Status Pill -->
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-utsob-gold/15 border border-utsob-gold/30 text-utsob-garnet text-xs sm:text-sm font-semibold mb-8 shadow-sm">
            <span class="w-2.5 h-2.5 rounded-full bg-utsob-garnet"></span>
            Phase A Foundation &amp; Environment Active
        </div>

        <!-- Main Headline -->
        <h1 class="font-display text-4xl sm:text-6xl lg:text-7xl font-bold text-utsob-garnet tracking-tight leading-[1.15] max-w-4xl mx-auto mb-6">
            Celebrate Life’s Grand Moments with <span class="italic text-gold-gradient font-serif">Original Elegance</span>
        </h1>

        <!-- Bilingual Tagline -->
        <p class="font-bengali-sans text-xl sm:text-2xl text-utsob-noir/80 max-w-2xl mx-auto mb-4 font-normal">
            উৎসব হোক আন্তরিক, ডিজিটাল নিমন্ত্রণ হোক নিখুঁত ও নান্দনিক।
        </p>
        <p class="text-base sm:text-lg text-utsob-noir/60 max-w-2xl mx-auto mb-10 leading-relaxed font-body">
            A 100% free, mobile-first celebration studio featuring schema-driven interactive invitations, tactile origami unboxing, and native bilingual typography.
        </p>

        <!-- System Baseline Specs Card -->
        <div class="max-w-3xl mx-auto bg-white/80 backdrop-blur border border-utsob-gold/30 rounded-2xl shadow-xl p-6 sm:p-8 mb-16 text-left">
            <h2 class="font-display text-lg font-bold text-utsob-garnet mb-4 flex items-center justify-between border-b border-utsob-gold/20 pb-3">
                <span>Phase A Verified System Baseline</span>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded bg-utsob-emerald/15 text-utsob-emerald">Healthy &amp; Operational</span>
            </h2>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                <div class="p-3 bg-utsob-cream rounded-xl border border-utsob-gold/15">
                    <span class="text-xs text-utsob-noir/60 block">Framework Core</span>
                    <span class="font-semibold text-utsob-garnet font-display text-base">Laravel {{ app()->version() }}</span>
                </div>
                <div class="p-3 bg-utsob-cream rounded-xl border border-utsob-gold/15">
                    <span class="text-xs text-utsob-noir/60 block">PHP Runtime</span>
                    <span class="font-semibold text-utsob-garnet font-display text-base">PHP {{ phpversion() }}</span>
                </div>
                <div class="p-3 bg-utsob-cream rounded-xl border border-utsob-gold/15">
                    <span class="text-xs text-utsob-noir/60 block">Session Store</span>
                    <span class="font-semibold text-utsob-garnet font-display text-base">{{ ucfirst(config('session.driver')) }}</span>
                </div>
                <div class="p-3 bg-utsob-cream rounded-xl border border-utsob-gold/15">
                    <span class="text-xs text-utsob-noir/60 block">Database Driver</span>
                    <span class="font-semibold text-utsob-garnet font-display text-base">{{ strtoupper(config('database.default')) }}</span>
                </div>
            </div>
        </div>

        <!-- Four Architecture Pillars -->
        <div id="features" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 text-left max-w-5xl mx-auto">
            <div class="bg-white/70 p-6 rounded-2xl border border-utsob-gold/20 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-10 h-10 rounded-xl bg-utsob-garnet/10 text-utsob-garnet flex items-center justify-center font-bold text-lg mb-4 font-display">
                    ১
                </div>
                <h3 class="font-display font-bold text-lg text-utsob-garnet mb-2">100% Free Platform</h3>
                <p class="text-xs text-utsob-noir/70 leading-relaxed">
                    Zero fees, zero paid passes, zero virtual coin friction. Built exclusively as a community gift for weddings and milestone celebrations.
                </p>
            </div>

            <div class="bg-white/70 p-6 rounded-2xl border border-utsob-gold/20 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-10 h-10 rounded-xl bg-utsob-emerald/10 text-utsob-emerald flex items-center justify-center font-bold text-lg mb-4 font-display">
                    ২
                </div>
                <h3 class="font-display font-bold text-lg text-utsob-garnet mb-2">Admin Approval Gate</h3>
                <p class="text-xs text-utsob-noir/70 leading-relaxed">
                    User registration requires administrative approval and signed email verification, preventing spam and platform abuse.
                </p>
            </div>

            <div class="bg-white/70 p-6 rounded-2xl border border-utsob-gold/20 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-10 h-10 rounded-xl bg-utsob-gold/20 text-utsob-garnet flex items-center justify-center font-bold text-lg mb-4 font-display">
                    ৩
                </div>
                <h3 class="font-display font-bold text-lg text-utsob-garnet mb-2">Envelope Reveal Audio</h3>
                <p class="text-xs text-utsob-noir/70 leading-relaxed">
                    Tactile 3D envelope wax-seal tap gesture safely unlocks the HTML5 Web Audio context across iOS Safari and Android Chrome.
                </p>
            </div>

            <div class="bg-white/70 p-6 rounded-2xl border border-utsob-gold/20 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-10 h-10 rounded-xl bg-utsob-terracotta/10 text-utsob-terracotta flex items-center justify-center font-bold text-lg mb-4 font-display">
                    ৪
                </div>
                <h3 class="font-display font-bold text-lg text-utsob-garnet mb-2">Zero-Daemon Engine</h3>
                <p class="text-xs text-utsob-noir/70 leading-relaxed">
                    Engineered to run with high speed and zero downtime on Hostinger Shared Web Hosting via MariaDB and Hostinger Cron scheduling.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
