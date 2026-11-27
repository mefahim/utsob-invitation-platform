<div class="utsob-slot utsob-slot-envelope text-center py-6"
     x-data="{
        opened: false,
        audioPlaying: false,
        openEnvelope() {
            this.opened = true;
            if (window.utsobAudio) {
                window.utsobAudio.unlockAndPlay();
                this.audioPlaying = true;
            }
        }
     }">
    <div x-show="!opened" class="w-full max-w-sm mx-auto bg-gradient-to-br from-[var(--utsob-color-primary,#4A1521)] to-stone-900 rounded-2xl p-8 shadow-2xl border-2 border-[var(--utsob-color-secondary,#D4AF37)]/50 relative cursor-pointer transform hover:scale-[1.02] transition"
         @click="openEnvelope()">
        <!-- Flap Geometry -->
        <div class="absolute top-0 left-0 right-0 h-16 bg-white/10 border-b border-[var(--utsob-color-secondary,#D4AF37)]/30"
             style="clip-path: polygon(0 0, 100% 0, 50% 100%);"></div>

        <!-- Wax Seal Button -->
        <div class="my-6 relative z-10 flex flex-col items-center">
            <button type="button"
                    class="w-16 h-16 rounded-full bg-gradient-to-br from-amber-600 via-[var(--utsob-color-secondary,#D4AF37)] to-yellow-600 flex items-center justify-center font-display font-bold text-2xl text-[var(--utsob-color-primary,#4A1521)] shadow-2xl border-2 border-white transform hover:scale-110 transition duration-300">
                উ
            </button>
            <span class="text-[10px] uppercase font-bold tracking-widest text-[var(--utsob-color-secondary,#D4AF37)] mt-3 block animate-pulse">
                {{ $data['seal_label'] ?? 'Tap to Break Seal & Unfold' }}
            </span>
        </div>

        <p class="text-xs font-serif text-white/80">
            {{ $data['envelope_text'] ?? 'An exclusive celebratory invitation awaits your presence' }}
        </p>
    </div>

    <div x-show="opened" x-transition:enter="transition ease-out duration-700 transform"
         x-transition:enter-start="opacity-0 translate-y-6"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="py-2 text-xs font-serif text-stone-500 italic">
        ✦ {{ $data['opened_banner'] ?? 'Envelope Seal Broken • Celebration Revealed' }} ✦
    </div>
</div>
