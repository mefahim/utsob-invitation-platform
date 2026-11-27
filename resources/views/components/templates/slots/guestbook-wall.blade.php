<div class="utsob-slot utsob-slot-guestbook py-10 px-4 max-w-xl mx-auto space-y-6 text-left"
     x-data="{
        authorName: '',
        messageText: '',
        hpVal: '',
        submitting: false,
        showSuccess: false,
        errorMessage: '',
        wishes: [],

        init() {
            const slug = window.utsobEventSlug || (window.location.pathname.split('/')[2] || 'celebration');
            fetch(`/e/${slug}/guestbook`)
                .then(r => r.json())
                .then(data => {
                    if (data.entries && data.entries.length > 0) {
                        this.wishes = data.entries;
                    }
                })
                .catch(() => {});
        },

        async submitWish() {
            this.errorMessage = '';
            if (!this.authorName.trim()) {
                this.errorMessage = '{{ __('Please enter your name.') }}';
                return;
            }
            if (!this.messageText.trim()) {
                this.errorMessage = '{{ __('Please write a message or blessing.') }}';
                return;
            }

            this.submitting = true;
            const slug = window.utsobEventSlug || (window.location.pathname.split('/')[2] || 'celebration');

            try {
                const res = await fetch(`/e/${slug}/guestbook`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        author_name: this.authorName,
                        message: this.messageText,
                        hp_guest_val: this.hpVal
                    })
                });

                const data = await res.json();
                this.submitting = false;

                if (res.ok && data.success) {
                    this.wishes.unshift(data.entry);
                    this.authorName = '';
                    this.messageText = '';
                    this.showSuccess = true;
                    setTimeout(() => { this.showSuccess = false; }, 4000);
                } else {
                    this.errorMessage = data.message || '{{ __('Failed to submit wish.') }}';
                }
            } catch (err) {
                this.submitting = false;
                this.errorMessage = '{{ __('Network error. Please try again.') }}';
            }
        }
     }">

    <!-- Section Title -->
    <div class="text-center space-y-1">
        <span class="text-[10px] uppercase font-bold tracking-widest text-[var(--utsob-color-secondary,#D4AF37)] block">
            {{ app()->getLocale() === 'bn' ? 'অতিথি মন্তব্য ও শুভকামনা' : 'Warm Wishes & Blessings' }}
        </span>
        <h2 class="text-2xl sm:text-3xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)]">
            {{ $data['heading'] ?? (app()->getLocale() === 'bn' ? 'ডিজিটাল শুভকামনা দেয়াল' : 'Celebration Guestbook') }}
        </h2>
        <p class="text-xs text-[var(--utsob-color-text-muted,#6B7280)] font-serif">
            {{ app()->getLocale() === 'bn' ? 'আমন্ত্রিত প্রিয়জনদের আশীর্বাদ ও মিষ্টি স্মৃতি' : 'Leave a heartfelt blessing for the hosts to cherish forever.' }}
        </p>
    </div>

    <!-- Submit A Message Box -->
    <div class="bg-white/95 backdrop-blur p-6 rounded-3xl border border-[var(--utsob-color-secondary,#D4AF37)]/40 shadow-md space-y-3">
        <h3 class="text-xs font-bold text-stone-800 uppercase tracking-wider">
            ✍️ {{ __('Sign the Celebration Guestbook') }}
        </h3>

        <!-- Honeypot -->
        <input type="text" x-model="hpVal" name="hp_guest_val" class="hidden" style="display:none;" tabindex="-1" autocomplete="off">

        <div x-show="errorMessage" x-cloak class="p-2.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs">
            <span x-text="errorMessage"></span>
        </div>

        <div x-show="showSuccess" x-cloak class="p-2.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs font-medium">
            ✓ {{ __('Thank you! Your wish has been posted to the celebration wall.') }}
        </div>

        <div class="space-y-2">
            <input type="text"
                   x-model="authorName"
                   placeholder="{{ __('Your Name / Family Name') }} *"
                   class="w-full px-3.5 py-2 text-xs rounded-xl border border-stone-300 focus:ring-2 focus:ring-[var(--utsob-color-secondary,#D4AF37)] focus:border-transparent">

            <textarea x-model="messageText"
                      rows="3"
                      placeholder="{{ __('Write your warm blessing, favorite memory, or heartfelt congratulations...') }} *"
                      class="w-full px-3.5 py-2 text-xs rounded-xl border border-stone-300 focus:ring-2 focus:ring-[var(--utsob-color-secondary,#D4AF37)] focus:border-transparent"></textarea>
        </div>

        <div class="flex justify-end pt-1">
            <button type="button"
                    @click="submitWish()"
                    :disabled="submitting"
                    class="px-5 py-2 rounded-xl text-xs font-bold text-[var(--utsob-color-secondary,#D4AF37)] bg-[var(--utsob-color-primary,#4A1521)] hover:opacity-90 transition shadow flex items-center gap-1.5">
                <template x-if="submitting">
                    <span class="animate-spin w-3 h-3 border-2 border-current border-t-transparent rounded-full"></span>
                </template>
                <span>{{ __('Post Blessing') }} →</span>
            </button>
        </div>
    </div>

    <!-- Wall Stream (Rendered dynamic wishes or fallback initial wishes) -->
    <div class="space-y-3 pt-2">
        <template x-for="wish in wishes" :key="wish.id">
            <div class="bg-white/80 backdrop-blur p-5 rounded-2xl border border-[var(--utsob-color-secondary,#D4AF37)]/30 shadow-sm space-y-2 transition hover:shadow-md">
                <p class="text-xs font-serif italic text-stone-700 leading-relaxed" x-text="'“' + wish.message + '”'"></p>
                <div class="pt-2 border-t border-stone-100 flex items-center justify-between text-[11px]">
                    <strong class="text-[var(--utsob-color-primary,#4A1521)]" x-text="wish.author"></strong>
                    <span class="text-stone-400 font-mono text-[10px]" x-text="wish.date"></span>
                </div>
            </div>
        </template>

        <!-- Initial Fallback Wishes if database is fresh -->
        <template x-if="wishes.length === 0">
            <div class="text-center py-6 text-stone-400 text-xs font-serif italic">
                {{ __('Be the first guest to leave a blessing on the celebration wall!') }}
            </div>
        </template>
    </div>
</div>
