<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $event->title }} | UTSOB উৎসব</title>
    <meta name="description" content="{{ $metaDescription }}">

    <!-- OpenGraph Social Metadata (WhatsApp, Facebook, LinkedIn, iMessage) -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="UTSOB উৎসব">
    <meta property="og:title" content="{{ $event->title }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:image" content="{{ $ogImageUrl }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $event->title }} Celebration Invitation">
    <meta property="og:url" content="{{ $publicUrl }}">

    <!-- Twitter Card Metadata -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $event->title }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImageUrl }}">

    <!-- Dual-Script Typography: Bengali & English Luxury Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@400;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        {!! $cssVariables !!}
    </style>
</head>
<body class="bg-utsob-cream text-utsob-noir font-body antialiased min-h-screen flex flex-col selection:bg-utsob-gold selection:text-utsob-garnet-dark">
    <!-- Accessible Skip to Content Link -->
    <a href="#utsobInvitationRoot" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:px-4 focus:py-2 focus:bg-utsob-garnet focus:text-utsob-gold focus:rounded-xl focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-utsob-gold">
        {{ __('Skip to invitation content') }}
    </a>

    <script>window.utsobEventSlug = "{{ $event->slug }}";</script>

    @if(!empty($audioUrl) && ($template->slug ?? '') !== 'birthday-1')
        <!-- Floating Ambient Audio Player Widget -->
        <aside aria-label="Audio controls" class="fixed top-20 right-4 sm:right-6 z-40" x-data="utsobAudioWidget()" x-cloak>
            <button type="button"
                    @click="togglePlay()"
                    class="flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/90 backdrop-blur border border-utsob-gold/50 text-xs font-semibold text-utsob-garnet shadow-lg hover:bg-white hover:scale-105 active:scale-95 transition-all">
                <span class="flex items-end gap-0.5 h-4" :class="isPlaying ? 'text-emerald-600' : 'text-stone-400'">
                    <span class="inline-block w-1 bg-current rounded-full" :class="isPlaying ? 'h-3 animate-pulse' : 'h-2'"></span>
                    <span class="inline-block w-1 bg-current rounded-full" :class="isPlaying ? 'h-4 animate-pulse' : 'h-3'"></span>
                    <span class="inline-block w-1 bg-current rounded-full" :class="isPlaying ? 'h-2 animate-pulse' : 'h-1'"></span>
                </span>
                <span x-text="isPlaying ? '{{ __('Music On') }}' : '{{ __('Play Music') }}'"></span>
            </button>
        </aside>
    @endif

    <!-- Host Draft Preview Notice Banner -->
    @if($isDraftPreview)
        <aside class="sticky top-0 z-50 bg-amber-500 text-stone-950 px-4 py-2.5 text-xs font-semibold flex items-center justify-between shadow-md border-b border-amber-600/30">
            <div class="flex items-center gap-2 max-w-4xl mx-auto w-full justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-red-600 animate-ping"></span>
                    <span>✦ <strong>{{ __('Draft Preview Mode') }}</strong> — {{ __('Only you can view this page. It is not publicly accessible until published.') }}</span>
                </div>
                <a href="{{ route('studio.edit', $event->slug) }}" class="px-3 py-1 bg-stone-950 text-amber-400 rounded-lg hover:bg-stone-800 transition text-[11px] font-bold shrink-0">
                    {{ __('Open in Studio to Publish') }} →
                </a>
            </div>
        </aside>
    @endif

    <!-- Main Invitation Microsite Canvas -->
    <main id="main-content" role="main" tabindex="-1" class="flex-grow w-full relative focus:outline-none">
        <div id="utsobInvitationRoot" class="w-full">
            {!! $renderedHtml !!}
        </div>
    </main>

    <!-- Floating Share & Guest Tools (Alpine.js) -->
    <div x-data="utsobPublicShare()" x-cloak class="relative">
        <!-- Floating Share Button -->
        <aside aria-label="Share options" class="fixed bottom-6 right-6 z-40">
            <button type="button"
                    @click="shareModalOpen = true"
                    class="flex items-center gap-2 px-4 py-3 rounded-full bg-utsob-garnet hover:bg-utsob-garnet-dark text-utsob-gold font-semibold text-xs shadow-2xl border border-utsob-gold/40 hover:scale-105 active:scale-95 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                </svg>
                <span>{{ __('Share Invitation') }}</span>
            </button>
        </aside>

        <!-- Guest Share Hub Modal -->
        <div x-show="shareModalOpen"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur"
             @keydown.escape.window="shareModalOpen = false">
            <div class="w-full max-w-md bg-white rounded-3xl overflow-hidden shadow-2xl border border-utsob-gold/30 p-6 space-y-5"
                 @click.outside="shareModalOpen = false">
                
                <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-full bg-utsob-garnet text-utsob-gold flex items-center justify-center font-bold text-sm">উ</span>
                        <h3 class="font-display font-bold text-base text-utsob-noir">
                            {{ __('Share this Celebration') }}
                        </h3>
                    </div>
                    <button type="button" @click="shareModalOpen = false" class="text-stone-400 hover:text-stone-600 font-bold text-sm">✕</button>
                </div>

                <!-- Event Details Brief -->
                <div class="text-center space-y-1">
                    <h4 class="font-display font-bold text-lg text-utsob-garnet">{{ $event->title }}</h4>
                    <p class="text-xs text-stone-500 font-serif">{{ __('Invite friends, family, and loved ones to celebrate together.') }}</p>
                </div>

                <!-- Quick Action Buttons -->
                <div class="space-y-3">
                    <!-- WhatsApp One-Tap Share -->
                    <a href="{{ $whatsappUrl }}" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs flex items-center justify-center gap-2 shadow-sm transition">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                        </svg>
                        <span>{{ __('Share on WhatsApp') }}</span>
                    </a>

                    <!-- Copy Link Input -->
                    <div class="flex items-center gap-2">
                        <input type="text" 
                               readonly 
                               value="{{ $publicUrl }}" 
                               class="flex-1 px-3 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-700 font-mono select-all">
                        <button type="button"
                                @click="copyLink('{{ $publicUrl }}')"
                                class="px-4 py-2 rounded-xl text-xs font-semibold bg-stone-900 hover:bg-stone-800 text-white shadow-sm transition">
                            <span x-text="copied ? '✓ Copied' : '{{ __('Copy') }}'"></span>
                        </button>
                    </div>
                </div>

                <!-- QR Code Display -->
                <div class="text-center pt-2 border-t border-stone-100 space-y-2">
                    <span class="text-[11px] font-semibold text-stone-500 uppercase tracking-wider block">
                        {{ __('Scan with Mobile Camera') }}
                    </span>
                    <div class="inline-block p-2 bg-stone-50 rounded-2xl border border-stone-200 shadow-inner">
                        <img src="{{ $qrDataUri }}" alt="QR Code" class="w-36 h-36 mx-auto">
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(($template->slug ?? '') !== 'birthday-1')
    <!-- Branded Platform Footer -->
    <footer class="w-full border-t border-utsob-gold/20 bg-utsob-garnet-dark text-utsob-cream/80 py-8">
        <div class="max-w-4xl mx-auto px-4 text-center space-y-2">
            <div class="flex items-center justify-center gap-2 text-utsob-gold font-display text-sm font-semibold">
                <span class="w-6 h-6 rounded-full bg-utsob-garnet text-utsob-gold flex items-center justify-center font-bold text-xs border border-utsob-gold/40">উ</span>
                <span>UTSOB • উৎসব</span>
            </div>
            <p class="text-xs text-utsob-cream/60">
                {{ __('Crafted with UTSOB — The Free Digital Celebration Studio.') }}
            </p>
        </div>
    </footer>
    @endif

    @livewireScripts
    <script>
        @if(!empty($audioUrl))
            document.addEventListener('DOMContentLoaded', () => {
                if (window.UtsobAudioManager) {
                    window.utsobAudio = new UtsobAudioManager(@json($audioUrl));
                }
            });

            function utsobAudioWidget() {
                return {
                    isPlaying: false,
                    isMuted: false,
                    init() {
                        window.addEventListener('utsob:audio-state', (e) => {
                            this.isPlaying = e.detail.isPlaying;
                            this.isMuted = e.detail.isMuted;
                        });
                    },
                    togglePlay() {
                        if (window.utsobAudio) {
                            window.utsobAudio.togglePlay();
                        }
                    }
                };
            }
        @endif

        function utsobPublicShare() {
            return {
                shareModalOpen: false,
                copied: false,
                copyLink(url) {
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(url).then(() => {
                            this.copied = true;
                            setTimeout(() => { this.copied = false; }, 2500);
                        });
                    } else {
                        const tempInput = document.createElement('input');
                        tempInput.value = url;
                        document.body.appendChild(tempInput);
                        tempInput.select();
                        document.execCommand('copy');
                        document.body.removeChild(tempInput);
                        this.copied = true;
                        setTimeout(() => { this.copied = false; }, 2500);
                    }
                }
            };
        }
    </script>
</body>
</html>
