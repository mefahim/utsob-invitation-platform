<div class="utsob-slot utsob-slot-gallery py-8 px-4 max-w-xl mx-auto space-y-4 text-center">
    <span class="text-[10px] uppercase font-bold tracking-widest text-[var(--utsob-color-secondary,#D4AF37)] block">
        {{ app()->getLocale() === 'bn' ? 'স্মৃতি অ্যালবাম' : 'Cherished Moments' }}
    </span>
    <h3 class="text-xl sm:text-2xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)]">
        {{ $data['heading'] ?? 'Celebration Gallery' }}
    </h3>

    @php
        $photos = $data['photos'] ?? [
            ['title' => 'Engagement Ring Moment', 'color' => '#4A1521'],
            ['title' => 'Tea Garden Walk', 'color' => '#0E3B2F'],
            ['title' => 'Pre-Wedding Festivity', 'color' => '#D4AF37'],
        ];
    @endphp

    <div class="grid grid-cols-3 gap-3">
        @foreach($photos as $photo)
            @if(!empty($photo['url']))
                <div class="h-28 sm:h-36 rounded-xl border border-[var(--utsob-color-secondary,#D4AF37)]/30 shadow-sm overflow-hidden bg-stone-100 group relative">
                    <img src="{{ $photo['url'] }}" alt="{{ $photo['title'] ?? 'Gallery Photo' }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>
            @else
                <div class="h-28 sm:h-36 rounded-xl border border-[var(--utsob-color-secondary,#D4AF37)]/30 flex items-center justify-center text-center p-2 text-white text-[11px] font-semibold shadow-sm overflow-hidden"
                     style="background: {{ $photo['color'] ?? '#4A1521' }};">
                    <span class="opacity-90">{{ $photo['title'] ?? '' }}</span>
                </div>
            @endif
        @endforeach
    </div>
</div>
