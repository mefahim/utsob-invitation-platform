<div class="utsob-slot utsob-slot-map py-10 px-4 max-w-lg mx-auto text-center space-y-5"
     x-data="{
        venueName: '{{ $data['venue_name'] ?? $data['venue'] ?? 'Grand Ballroom, Dhaka' }}',
        address: '{{ $data['address'] ?? 'Dhaka, Bangladesh' }}',
        get mapUrl() {
            return 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(this.venueName + ' ' + this.address);
        },
        get googleCalendarUrl() {
            const slug = window.utsobEventSlug || (window.location.pathname.split('/')[2] || 'celebration');
            return `/e/${slug}/calendar/google`;
        },
        get icsUrl() {
            const slug = window.utsobEventSlug || (window.location.pathname.split('/')[2] || 'celebration');
            return `/e/${slug}/calendar.ics`;
        }
     }">

    <div class="space-y-1">
        <span class="text-[10px] uppercase font-bold tracking-widest text-[var(--utsob-color-secondary,#D4AF37)] block">
            {{ app()->getLocale() === 'bn' ? 'ভেন্যু ও ক্যালেন্ডার' : 'Venue & Directions' }}
        </span>
        <h3 class="text-xl sm:text-2xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)]" x-text="venueName">
            {{ $data['venue_name'] ?? 'Grand Ballroom, Dhaka' }}
        </h3>
        <p class="text-xs text-[var(--utsob-color-text-muted,#6B7280)] font-serif" x-text="address">
            {{ $data['address'] ?? 'Dhaka, Bangladesh' }}
        </p>
    </div>

    <!-- Interactive Navigation & Calendar Card -->
    <div class="p-6 bg-white/95 backdrop-blur rounded-3xl border-2 border-[var(--utsob-color-secondary,#D4AF37)]/40 shadow-lg space-y-4">
        
        <!-- Maps Navigator Button -->
        <a :href="mapUrl" 
           target="_blank" 
           rel="noopener noreferrer"
           class="w-full py-3.5 px-4 rounded-2xl bg-[var(--utsob-color-primary,#4A1521)] text-[var(--utsob-color-secondary,#D4AF37)] font-bold text-xs flex items-center justify-center gap-2 shadow-md hover:opacity-95 transition border border-[var(--utsob-color-secondary,#D4AF37)]/30">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
            </svg>
            <span>{{ __('Open in Google / Apple Maps') }} ↗</span>
        </a>

        <!-- Calendar Sync Row -->
        <div class="pt-3 border-t border-stone-100 space-y-2 text-left">
            <span class="text-[10px] font-bold text-stone-500 uppercase tracking-wider block text-center">
                📅 {{ __('Sync with Your Personal Calendar') }}
            </span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <a :href="googleCalendarUrl"
                   target="_blank"
                   class="py-2.5 px-3 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold flex items-center justify-center gap-1.5 transition">
                    <span>Google Calendar</span>
                    <span>↗</span>
                </a>
                <a :href="icsUrl"
                   download
                   class="py-2.5 px-3 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold flex items-center justify-center gap-1.5 transition">
                    <span>Apple / Outlook (.ics)</span>
                    <span>⬇</span>
                </a>
            </div>
        </div>
    </div>
</div>
