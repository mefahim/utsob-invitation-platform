@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
     x-data="{
        envelopeOpen: false,
        isPlaying: false,
        deviceMode: 'mobile',
        toggleAudio() {
            this.isPlaying = !this.isPlaying;
        }
     }">

    <!-- Top Navigation Bar for Preview -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-utsob-gold/30">
        <div class="flex items-center gap-3">
            <a href="{{ route('templates.index') }}"
               class="p-2 rounded-xl bg-white border border-utsob-gold/30 text-utsob-garnet hover:bg-utsob-cream transition text-xs font-semibold flex items-center gap-1 shadow-sm">
                ← <span>Back to Catalog</span>
            </a>
            <div>
                <h1 class="text-xl sm:text-2xl font-display font-bold text-utsob-garnet leading-tight">
                    {{ $template->name }}
                </h1>
                <span class="text-xs text-utsob-noir/60 font-serif">
                    Category: <strong class="text-utsob-garnet">{{ $template->category?->name }}</strong> • Interactive iPhone 15 Sandbox
                </span>
            </div>
        </div>

        <div class="flex items-center gap-3">
            @guest
                <a href="{{ route('register') }}"
                   class="px-5 py-2.5 rounded-xl text-xs font-semibold text-utsob-gold bg-utsob-garnet hover:bg-utsob-garnet-dark border border-utsob-gold/40 shadow transition">
                    {{ __('Personalize This Design') }} →
                </a>
            @else
                <a href="{{ route('studio.create', ['template' => $template->slug]) }}"
                   class="px-5 py-2.5 rounded-xl text-xs font-semibold text-utsob-gold bg-utsob-garnet hover:bg-utsob-garnet-dark border border-utsob-gold/40 shadow transition">
                    {{ __('Personalize This Design') }} →
                </a>
            @endguest
        </div>
    </div>

    <!-- Main Sandbox Workspace -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 pt-6 items-start">

        <!-- Left Controls & Palette Details -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Template Specs Card -->
            <div class="bg-white p-6 rounded-2xl border border-utsob-gold/30 shadow-sm space-y-4">
                <h3 class="text-xs uppercase font-bold tracking-wider text-utsob-garnet pb-2 border-b border-gray-100">
                    Template Theme Tokens
                </h3>

                <!-- Color Swatches -->
                <div>
                    <label class="block text-[11px] font-semibold text-utsob-noir/70 mb-2">Curated Palette</label>
                    <div class="grid grid-cols-4 gap-2 text-center text-[10px]">
                        <div>
                            <div class="w-10 h-10 mx-auto rounded-lg shadow-inner border border-black/10"
                                 style="background-color: {{ $theme['primary_color'] ?? '#4A1521' }};"></div>
                            <span class="mt-1 block font-mono text-[9px] text-gray-500">Primary</span>
                        </div>
                        <div>
                            <div class="w-10 h-10 mx-auto rounded-lg shadow-inner border border-black/10"
                                 style="background-color: {{ $theme['accent_color'] ?? '#D4AF37' }};"></div>
                            <span class="mt-1 block font-mono text-[9px] text-gray-500">Accent</span>
                        </div>
                        <div>
                            <div class="w-10 h-10 mx-auto rounded-lg shadow-inner border border-black/10"
                                 style="background-color: {{ $theme['paper_color'] ?? '#FFFDF9' }};"></div>
                            <span class="mt-1 block font-mono text-[9px] text-gray-500">Paper</span>
                        </div>
                        <div>
                            <div class="w-10 h-10 mx-auto rounded-lg shadow-inner border border-black/10"
                                 style="background-color: {{ $theme['text_color'] ?? '#1A1A24' }};"></div>
                            <span class="mt-1 block font-mono text-[9px] text-gray-500">Text</span>
                        </div>
                    </div>
                </div>

                <!-- Interactive Envelope Gesture Button -->
                <div class="pt-2">
                    <label class="block text-[11px] font-semibold text-utsob-noir/70 mb-1.5">Tactile Reveal Action</label>
                    <button type="button" @click="envelopeOpen = !envelopeOpen"
                            class="w-full py-2.5 px-4 rounded-xl text-xs font-semibold text-utsob-garnet bg-utsob-gold/20 hover:bg-utsob-gold/30 border border-utsob-gold/50 transition flex items-center justify-center gap-2 shadow-sm">
                        <span x-text="envelopeOpen ? 'Close Envelope ✉️' : 'Tap Wax Seal to Unfold Envelope 📜'"></span>
                    </button>
                </div>

                <!-- Ambient Audio Player Simulation -->
                <div class="pt-2">
                    <label class="block text-[11px] font-semibold text-utsob-noir/70 mb-1.5">Ambient Audio Autoplay Preview</label>
                    <button type="button" @click="toggleAudio()"
                            class="w-full py-2.5 px-4 rounded-xl text-xs font-semibold text-white bg-stone-800 hover:bg-stone-900 transition flex items-center justify-between shadow">
                        <div class="flex items-center gap-2">
                            <span x-text="isPlaying ? '⏸' : '▶️'"></span>
                            <span class="truncate max-w-[170px]" x-text="'{{ $event['audio_title'] ?? 'Celebration Melody' }}'"></span>
                        </div>
                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-white/20" x-text="isPlaying ? 'Playing' : 'Paused'"></span>
                    </button>
                </div>
            </div>

            <!-- Features Included in Template -->
            <div class="bg-utsob-cream/50 p-5 rounded-2xl border border-utsob-gold/20 space-y-2 text-xs text-utsob-noir/80">
                <strong class="font-semibold text-utsob-garnet block">Included Component Slots:</strong>
                <ul class="space-y-1 pl-4 list-disc text-[11px] text-utsob-noir/70">
                    <li>Tactile 3D Envelope Reveal with Wax Seal Stamp</li>
                    <li>Dual-Script Typography Engine (Bangla + English)</li>
                    <li>Mobile Web Audio Autoplay Gesture Integration</li>
                    <li>Interactive RSVP Form & Headcount Deduplication</li>
                    <li>Celebration Countdown Clock</li>
                </ul>
            </div>
        </div>

        <!-- Right Realistic iPhone 15 Device Frame -->
        <div class="lg:col-span-8 flex justify-center py-2">
            <!-- Simulated iPhone 15 Chassis -->
            <div class="relative w-[340px] sm:w-[380px] rounded-[52px] p-3.5 bg-gradient-to-b from-stone-900 via-stone-800 to-stone-900 shadow-2xl border-4 border-stone-600/60 ring-1 ring-utsob-gold/30">

                <!-- Dynamic Island Notch -->
                <div class="absolute top-6 left-1/2 -translate-x-1/2 w-28 h-6 bg-black rounded-full z-30 flex items-center justify-between px-3 shadow-md">
                    <span class="w-3 h-3 rounded-full bg-stone-900 border border-stone-800"></span>
                    <div class="flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-500" :class="isPlaying ? 'animate-pulse' : ''"></span>
                    </div>
                </div>

                <!-- Screen Glass -->
                <div class="w-full h-[660px] rounded-[42px] overflow-y-auto overflow-x-hidden relative shadow-inner scrollbar-none transition-colors"
                     style="background-color: {{ $theme['paper_color'] ?? '#FFFDF9' }}; color: {{ $theme['text_color'] ?? '#1A1A24' }};">

                    <!-- Mobile Status Bar -->
                    <div class="pt-2 px-8 flex items-center justify-between text-[11px] font-semibold opacity-70 z-20 relative">
                        <span>9:41</span>
                        <div class="flex items-center gap-1.5 text-[10px]">
                            <span>5G</span>
                            <span>100%</span>
                        </div>
                    </div>

                    @if($template->slug === 'birthday-1')
                        <div class="w-full h-full">
                            @include('templates.birthday_1', ['data' => $event, 'theme' => $theme, 'isEmbed' => true])
                        </div>
                    @else
                    <!-- Envelope Front View (Before Unfolding) -->
                    <div x-show="!envelopeOpen" x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="min-h-[580px] flex flex-col items-center justify-center p-6 text-center space-y-6">

                        <!-- Envelope Backing Pocket -->
                        <div class="w-full max-w-[280px] bg-gradient-to-br from-utsob-garnet to-utsob-garnet-dark rounded-2xl p-8 text-utsob-cream shadow-2xl border-2 border-utsob-gold/40 relative cursor-pointer group"
                             @click="envelopeOpen = true">
                            <!-- Flap Triangle Overlay -->
                            <div class="absolute top-0 left-0 right-0 h-16 bg-utsob-garnet/40 border-b border-utsob-gold/30"
                                 style="clip-path: polygon(0 0, 100% 0, 50% 100%);"></div>

                            <!-- Center Wax Seal Button -->
                            <div class="my-6 relative z-10 flex flex-col items-center">
                                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-amber-600 via-utsob-gold to-yellow-600 flex items-center justify-center font-display font-bold text-2xl text-utsob-garnet shadow-2xl border-2 border-white transform group-hover:scale-110 transition duration-300">
                                    উ
                                </div>
                                <span class="text-[10px] uppercase font-bold tracking-widest text-utsob-gold mt-2 block animate-pulse">
                                    Tap to Open Seal
                                </span>
                            </div>

                            <div class="text-center pt-2">
                                <p class="text-[11px] font-serif text-utsob-cream/80">
                                    A Special Celebration Invitation For You
                                </p>
                            </div>
                        </div>

                        <p class="text-[11px] text-gray-500 italic max-w-[240px]">
                            Tap the wax seal above to simulate recipient invitation opening.
                        </p>
                    </div>

                    <!-- Unfolded Invitation Canvas (After Unfolding) -->
                    <div x-show="envelopeOpen" x-transition:enter="transition ease-out duration-500 transform"
                         x-transition:enter-start="opacity-0 translate-y-8"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="p-6 space-y-6 text-center">

                        <!-- Re-fold Top Pill -->
                        <div class="pt-2">
                            <button type="button" @click="envelopeOpen = false"
                                    class="text-[10px] uppercase font-bold tracking-wider px-3 py-1 rounded-full bg-stone-200/70 hover:bg-stone-300 text-stone-700 transition">
                                ↑ Fold Envelope
                            </button>
                        </div>

                        <!-- Formal Stationery Frame -->
                        <div class="border border-utsob-gold/40 rounded-2xl p-6 sm:p-8 bg-white/70 backdrop-blur shadow-sm space-y-4">
                            <span class="inline-block text-xl text-utsob-gold">✦ ✦ ✦</span>

                            <div class="space-y-1">
                                <span class="text-[10px] uppercase tracking-widest font-bold block" style="color: {{ $theme['accent_color'] ?? '#D4AF37' }};">
                                    {{ $template->category?->name ?? 'Celebration Invitation' }}
                                </span>
                                <h2 class="text-2xl font-display font-bold leading-tight" style="color: {{ $theme['primary_color'] ?? '#4A1521' }};">
                                    {{ $event['title'] ?? $template->name }}
                                </h2>
                                @if(!empty($event['title_bn']))
                                    <p class="text-xs font-serif opacity-80" style="color: {{ $theme['primary_color'] ?? '#4A1521' }};">
                                        {{ $event['title_bn'] }}
                                    </p>
                                @endif
                            </div>

                            <div class="w-12 h-0.5 mx-auto" style="background-color: {{ $theme['accent_color'] ?? '#D4AF37' }};"></div>

                            <p class="text-sm font-serif italic text-stone-600">
                                "{{ $event['quote'] ?? 'A celebration of life, love, and cherished togetherness.' }}"
                            </p>

                            <!-- Date & Venue Block -->
                            <div class="py-3 px-4 rounded-xl border border-black/5 bg-black/[0.02] space-y-1 text-xs">
                                <div class="font-bold" style="color: {{ $theme['primary_color'] ?? '#4A1521' }};">
                                    📅 {{ $event['date'] ?? 'Upcoming Celebration' }}
                                </div>
                                <div class="text-[11px] opacity-75">
                                    ⏰ {{ $event['time'] ?? '7:00 PM BST' }}
                                </div>
                                <div class="text-[11px] opacity-75 pt-1">
                                    📍 {{ $event['venue'] ?? 'Venue TBA' }}
                                </div>
                            </div>

                            <!-- Simulated Interactive RSVP Card -->
                            <div class="pt-2 border-t border-black/5 space-y-2">
                                <span class="text-[10px] uppercase tracking-wider font-bold opacity-60">Interactive RSVP</span>
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" class="px-4 py-2 rounded-lg text-xs font-semibold text-white bg-emerald-700 shadow-sm">
                                        ✓ Will Attend
                                    </button>
                                    <button type="button" class="px-3 py-2 rounded-lg text-xs font-semibold text-stone-600 bg-stone-100">
                                        Declined
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Footer inside Phone -->
                        <div class="text-[10px] opacity-50 pb-8">
                            Crafted with UTSOB • Free Celebration Studio
                        </div>
                    </div>
                    @endif

                    <!-- Bottom iOS Home Swipe Bar -->
                    <div class="sticky bottom-2 left-1/2 -translate-x-1/2 w-32 h-1 bg-stone-400 rounded-full mx-auto"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
