<div class="utsob-slot utsob-slot-map py-8 px-4 max-w-lg mx-auto text-center space-y-4">
    <span class="text-[10px] uppercase font-bold tracking-widest text-[var(--utsob-color-secondary,#D4AF37)] block">
        {{ app()->getLocale() === 'bn' ? 'ভেন্যু অবস্থান' : 'Celebration Venue' }}
    </span>
    <h3 class="text-xl sm:text-2xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)]">
        {{ $data['venue_name'] ?? 'Grand Ballroom, Radisson Blu Dhaka Water Garden' }}
    </h3>
    <p class="text-xs text-[var(--utsob-color-text-muted,#6B7280)]">
        {{ $data['address'] ?? 'Airport Road, Cantonment, Dhaka 1206, Bangladesh' }}
    </p>

    <!-- Simulated Map Card -->
    <div class="h-44 w-full rounded-2xl bg-stone-100 border border-[var(--utsob-color-secondary,#D4AF37)]/40 relative overflow-hidden flex items-center justify-center shadow-inner">
        <div class="text-center space-y-2 p-4">
            <span class="text-3xl block">📍</span>
            <div class="text-xs font-semibold text-stone-700">Interactive Location Navigator</div>
            <a href="{{ $data['map_url'] ?? 'https://maps.google.com' }}" target="_blank"
               class="inline-block text-[11px] font-bold text-[var(--utsob-color-primary,#4A1521)] underline hover:text-[var(--utsob-color-secondary,#D4AF37)]">
                Open in Google Maps ↗
            </a>
        </div>
    </div>
</div>
