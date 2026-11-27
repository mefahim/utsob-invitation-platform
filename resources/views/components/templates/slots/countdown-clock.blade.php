<div class="utsob-slot utsob-slot-countdown py-8 text-center"
     x-data="{
        targetDate: new Date('{{ $data['target_date'] ?? '2026-12-18T19:00:00' }}').getTime(),
        days: 0,
        hours: 0,
        minutes: 0,
        seconds: 0,
        updateTimer() {
            const now = new Date().getTime();
            const distance = this.targetDate - now;
            if (distance > 0) {
                this.days = Math.floor(distance / (1000 * 60 * 60 * 24));
                this.hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                this.minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                this.seconds = Math.floor((distance % (1000 * 60)) / 1000);
            }
        }
     }"
     x-init="updateTimer(); setInterval(() => updateTimer(), 1000)">

    <span class="text-[10px] uppercase font-bold tracking-widest text-[var(--utsob-color-secondary,#D4AF37)] block mb-3">
        {{ $data['heading'] ?? 'Countdown to the Auspicious Moment' }}
    </span>

    <div class="flex items-center justify-center gap-3 sm:gap-4 max-w-sm mx-auto">
        <div class="bg-white/80 p-3 sm:p-4 rounded-xl border border-[var(--utsob-color-secondary,#D4AF37)]/40 shadow-sm min-w-[64px]">
            <span class="text-2xl sm:text-3xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)] block" x-text="days">0</span>
            <span class="text-[9px] uppercase font-bold text-[var(--utsob-color-text-muted,#6B7280)]">Days</span>
        </div>
        <div class="bg-white/80 p-3 sm:p-4 rounded-xl border border-[var(--utsob-color-secondary,#D4AF37)]/40 shadow-sm min-w-[64px]">
            <span class="text-2xl sm:text-3xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)] block" x-text="hours">0</span>
            <span class="text-[9px] uppercase font-bold text-[var(--utsob-color-text-muted,#6B7280)]">Hours</span>
        </div>
        <div class="bg-white/80 p-3 sm:p-4 rounded-xl border border-[var(--utsob-color-secondary,#D4AF37)]/40 shadow-sm min-w-[64px]">
            <span class="text-2xl sm:text-3xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)] block" x-text="minutes">0</span>
            <span class="text-[9px] uppercase font-bold text-[var(--utsob-color-text-muted,#6B7280)]">Mins</span>
        </div>
        <div class="bg-white/80 p-3 sm:p-4 rounded-xl border border-[var(--utsob-color-secondary,#D4AF37)]/40 shadow-sm min-w-[64px]">
            <span class="text-2xl sm:text-3xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)] block" x-text="seconds">0</span>
            <span class="text-[9px] uppercase font-bold text-[var(--utsob-color-text-muted,#6B7280)]">Secs</span>
        </div>
    </div>
</div>
