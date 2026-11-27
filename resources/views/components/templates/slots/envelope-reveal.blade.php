<div class="utsob-slot utsob-slot-envelope py-10 px-4 max-w-xl mx-auto text-center"
     x-data="{
        opened: false,
        waxCracked: false,
        audioPlaying: false,
        openEnvelope() {
            if (this.opened) return;
            this.waxCracked = true;
            if (window.utsobAudio) {
                window.utsobAudio.unlockAndPlay();
            }
            setTimeout(() => {
                this.opened = true;
            }, 500);
        }
     }">

    <!-- 3D Origami Envelope Container -->
    <div x-show="!opened" 
         x-transition:leave="transition ease-in-out duration-700 transform"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 -translate-y-8"
         class="relative mx-auto w-full max-w-md select-none"
         style="perspective: 1200px;">

        <!-- Envelope Body Pocket -->
        <div class="relative w-full h-80 rounded-2xl shadow-2xl overflow-hidden border-2 border-[var(--utsob-color-secondary,#D4AF37)]/60 cursor-pointer group"
             style="background: linear-gradient(145deg, var(--utsob-color-primary, #4A1521) 0%, #1e070e 100%);"
             @click="openEnvelope()">
            
            <!-- Diagonal Origami Side Folds -->
            <div class="absolute inset-0 pointer-events-none">
                <!-- Left Fold -->
                <div class="absolute top-0 bottom-0 left-0 w-1/2 bg-black/15 border-r border-white/10"
                     style="clip-path: polygon(0 0, 100% 50%, 0 100%);"></div>
                <!-- Right Fold -->
                <div class="absolute top-0 bottom-0 right-0 w-1/2 bg-black/25 border-l border-white/10"
                     style="clip-path: polygon(100% 0, 0 50%, 100% 100%);"></div>
                <!-- Bottom Fold -->
                <div class="absolute bottom-0 left-0 right-0 h-1/2 bg-black/20 border-t border-[var(--utsob-color-secondary,#D4AF37)]/20"
                     style="clip-path: polygon(0 100%, 50% 0, 100% 100%);"></div>
            </div>

            <!-- Top Flap (3D Rotating Flap) -->
            <div class="absolute top-0 left-0 right-0 h-44 z-20 transition-transform duration-700"
                 :class="{ '-rotate-x-180': waxCracked }"
                 style="transform-origin: top; clip-path: polygon(0 0, 100% 0, 50% 100%); background: linear-gradient(180deg, var(--utsob-color-primary, #4A1521) 0%, #2f0b14 100%); border-bottom: 2px solid rgba(212, 175, 55, 0.4);">
            </div>

            <!-- Center Wax Seal & Interaction Trigger -->
            <div class="absolute top-36 left-1/2 -translate-x-1/2 -translate-y-1/2 z-30 flex flex-col items-center">
                <button type="button"
                        @click.stop="openEnvelope()"
                        class="relative w-20 h-20 rounded-full flex items-center justify-center font-display font-bold text-3xl shadow-2xl transition duration-500 transform group-hover:scale-105 active:scale-95"
                        :class="waxCracked ? 'scale-125 opacity-0 rotate-12 duration-300' : ''"
                        style="background: radial-gradient(circle, #E2B258 0%, #B8860B 60%, #8B6508 100%); color: var(--utsob-color-primary, #4A1521); box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.6), inset 0 2px 4px rgba(255, 255, 255, 0.5), inset 0 -2px 4px rgba(0, 0, 0, 0.4); border: 3px solid rgba(255, 255, 255, 0.8);">
                    
                    <!-- Wax Crest Rim & Ring -->
                    <span class="absolute inset-1 rounded-full border border-yellow-900/30"></span>
                    <span class="relative z-10">{{ $data['wax_monogram'] ?? 'উ' }}</span>
                </button>

                <!-- Pulsing Instruction Text -->
                <div class="mt-4 text-center space-y-1" :class="waxCracked ? 'opacity-0' : ''">
                    <span class="text-[11px] uppercase font-bold tracking-widest text-[var(--utsob-color-secondary,#D4AF37)] block animate-pulse drop-shadow-md">
                        {{ $data['hint_text'] ?? (app()->getLocale() === 'bn' ? 'সিলমোহর ভেঙে আমন্ত্রণপত্র উন্মোচন করুন' : 'Tap to Break Seal & Unfold') }}
                    </span>
                    <span class="text-[10px] text-white/70 block font-serif">
                        {{ $data['message'] ?? (app()->getLocale() === 'bn' ? 'আপনার উপস্থিতির অপেক্ষায় একটি বিশেষ আমন্ত্রণ' : 'A milestone celebration awaits your presence') }}
                    </span>
                </div>
            </div>

            <!-- Subtle Gold Dust Watermark -->
            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 text-[10px] tracking-widest uppercase text-white/40 font-mono">
                UTSOB • উৎসব
            </div>
        </div>

        <!-- Accessible Skip Link -->
        <div class="mt-3 text-center">
            <button type="button" 
                    @click="openEnvelope()" 
                    class="text-[11px] text-[var(--utsob-color-secondary,#D4AF37)] hover:underline font-serif">
                {{ app()->getLocale() === 'bn' ? 'আমন্ত্রণপত্র দেখুন →' : 'Skip to Invitation Details →' }}
            </button>
        </div>
    </div>

    <!-- Celebration Revealed Banner (Appears after unfolding) -->
    <div x-show="opened" 
         x-transition:enter="transition ease-out duration-1000 transform"
         x-transition:enter-start="opacity-0 translate-y-6 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         class="py-3 px-6 rounded-full inline-flex items-center gap-2 bg-[var(--utsob-color-secondary,#D4AF37)]/15 border border-[var(--utsob-color-secondary,#D4AF37)]/40 shadow-sm text-xs font-serif text-[var(--utsob-color-primary,#4A1521)]">
        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
        <span>✦ {{ $data['opened_banner'] ?? (app()->getLocale() === 'bn' ? 'উৎসবের সিলমোহর উন্মোচিত • আমন্ত্রণ প্রকাশিত' : 'Celebratory Seal Broken • Invitation Unfolded') }} ✦</span>
    </div>
</div>
