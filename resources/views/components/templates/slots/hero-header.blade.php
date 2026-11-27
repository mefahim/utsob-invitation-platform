<div class="utsob-slot utsob-slot-hero text-center py-8 px-4 sm:px-8 space-y-4">
    <!-- Ornamental Top Crest -->
    <div class="flex items-center justify-center gap-2 text-[var(--utsob-color-secondary,#D4AF37)]">
        <span class="text-sm">✦</span>
        <span class="w-12 h-px bg-[var(--utsob-color-secondary,#D4AF37)]/50"></span>
        <span class="text-lg">❖</span>
        <span class="w-12 h-px bg-[var(--utsob-color-secondary,#D4AF37)]/50"></span>
        <span class="text-sm">✦</span>
    </div>

    <!-- Subtitle / Tagline -->
    @if(!empty($data['subtitle']) || !empty($data['subtitle_bn']))
        <div class="text-[11px] uppercase font-bold tracking-widest text-[var(--utsob-color-secondary,#D4AF37)]">
            {{ app()->getLocale() === 'bn' ? ($data['subtitle_bn'] ?? $data['subtitle'] ?? '') : ($data['subtitle'] ?? '') }}
        </div>
    @endif

    <!-- Main Title -->
    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)] leading-tight">
        {{ app()->getLocale() === 'bn' ? ($data['title_bn'] ?? $data['title'] ?? '') : ($data['title'] ?? '') }}
    </h1>

    <!-- Honorees Names -->
    @if(!empty($data['honorees']))
        <p class="text-base sm:text-lg font-serif font-semibold text-[var(--utsob-color-text-main,#1A1A24)]">
            {{ $data['honorees'] }}
        </p>
    @endif

    <!-- Ornamental Arch Divider -->
    <div class="w-20 h-0.5 mx-auto bg-[var(--utsob-color-secondary,#D4AF37)] my-3"></div>

    <!-- Date, Time & Venue Bar -->
    <div class="max-w-md mx-auto py-3 px-6 rounded-xl border border-[var(--utsob-color-secondary,#D4AF37)]/30 bg-white/60 backdrop-blur shadow-sm space-y-1 text-xs">
        @if(!empty($data['date']))
            <div class="font-bold text-[var(--utsob-color-primary,#4A1521)]">
                📅 {{ $data['date'] }}
            </div>
        @endif
        @if(!empty($data['time']))
            <div class="text-[11px] text-[var(--utsob-color-text-muted,#6B7280)]">
                ⏰ {{ $data['time'] }}
            </div>
        @endif
        @if(!empty($data['venue']))
            <div class="text-[11px] font-medium text-[var(--utsob-color-text-main,#1A1A24)] pt-1">
                📍 {{ $data['venue'] }}
            </div>
        @endif
    </div>

    <!-- Quote / Blessings Message -->
    @if(!empty($data['quote']))
        <p class="text-xs sm:text-sm font-serif italic text-[var(--utsob-color-text-muted,#6B7280)] max-w-lg mx-auto pt-2">
            "{{ $data['quote'] }}"
        </p>
    @endif
</div>
