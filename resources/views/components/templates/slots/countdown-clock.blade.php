<div class="utsob-slot utsob-slot-countdown py-8 px-4 text-center max-w-lg mx-auto"
     x-data="{
        targetDate: new Date('{{ $data['target_date'] ?? '2026-12-18T19:00:00' }}').getTime(),
        days: 0,
        hours: 0,
        minutes: 0,
        seconds: 0,
        isExpired: false,
        updateTimer() {
            const now = new Date().getTime();
            const distance = this.targetDate - now;
            if (distance <= 0) {
                this.isExpired = true;
                this.days = 0;
                this.hours = 0;
                this.minutes = 0;
                this.seconds = 0;
            } else {
                this.isExpired = false;
                this.days = Math.floor(distance / (1000 * 60 * 60 * 24));
                this.hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                this.minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                this.seconds = Math.floor((distance % (1000 * 60)) / 1000);
            }
        }
     }"
     x-init="updateTimer(); setInterval(() => updateTimer(), 1000)">

    <span class="text-[10px] uppercase font-bold tracking-widest text-[var(--utsob-color-secondary,#D4AF37)] block mb-3">
        {{ $data['label'] ?? $data['heading'] ?? (app()->getLocale() === 'bn' ? 'শুভ মুহূর্তের কাউন্টডাউন' : 'Countdown to the Auspicious Moment') }}
    </span>

    <div class="flex items-center justify-center gap-2 sm:gap-4 max-w-sm mx-auto">
        <!-- Days -->
        <div class="flex-1 bg-white/90 backdrop-blur p-3 sm:p-4 rounded-2xl border border-[var(--utsob-color-secondary,#D4AF37)]/40 shadow-sm min-w-[60px]">
            <span class="text-2xl sm:text-3xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)] block" x-text="days">0</span>
            <span class="text-[9px] uppercase font-bold text-[var(--utsob-color-text-muted,#6B7280)] block">
                {{ app()->getLocale() === 'bn' ? 'দিন' : 'Days' }}
            </span>
        </div>

        <span class="text-stone-400 font-bold">:</span>

        <!-- Hours -->
        <div class="flex-1 bg-white/90 backdrop-blur p-3 sm:p-4 rounded-2xl border border-[var(--utsob-color-secondary,#D4AF37)]/40 shadow-sm min-w-[60px]">
            <span class="text-2xl sm:text-3xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)] block" x-text="hours">0</span>
            <span class="text-[9px] uppercase font-bold text-[var(--utsob-color-text-muted,#6B7280)] block">
                {{ app()->getLocale() === 'bn' ? 'ঘণ্টা' : 'Hours' }}
            </span>
        </div>

        <span class="text-stone-400 font-bold">:</span>

        <!-- Minutes -->
        <div class="flex-1 bg-white/90 backdrop-blur p-3 sm:p-4 rounded-2xl border border-[var(--utsob-color-secondary,#D4AF37)]/40 shadow-sm min-w-[60px]">
            <span class="text-2xl sm:text-3xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)] block" x-text="minutes">0</span>
            <span class="text-[9px] uppercase font-bold text-[var(--utsob-color-text-muted,#6B7280)] block">
                {{ app()->getLocale() === 'bn' ? 'মিনিট' : 'Mins' }}
            </span>
        </div>

        <span class="text-stone-400 font-bold">:</span>

        <!-- Seconds -->
        <div class="flex-1 bg-white/90 backdrop-blur p-3 sm:p-4 rounded-2xl border border-[var(--utsob-color-secondary,#D4AF37)]/40 shadow-sm min-w-[60px]">
            <span class="text-2xl sm:text-3xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)] block" x-text="seconds">0</span>
            <span class="text-[9px] uppercase font-bold text-[var(--utsob-color-text-muted,#6B7280)] block">
                {{ app()->getLocale() === 'bn' ? 'সেকেন্ড' : 'Secs' }}
            </span>
        </div>
    </div>
</div>
