<div class="utsob-slot utsob-slot-itinerary py-8 px-4 max-w-xl mx-auto space-y-6">
    <div class="text-center space-y-1">
        <span class="text-[10px] uppercase font-bold tracking-widest text-[var(--utsob-color-secondary,#D4AF37)] block">
            {{ app()->getLocale() === 'bn' ? 'অনুষ্ঠানসূচি' : 'Celebration Schedule' }}
        </span>
        <h2 class="text-2xl sm:text-3xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)]">
            {{ $data['heading'] ?? (app()->getLocale() === 'bn' ? 'উৎসবের বিস্তারিত সময়সূচি' : 'Order of Events & Rituals') }}
        </h2>
    </div>

    @php
        $events = $data['events'] ?? [
            [
                'title_en' => 'Gaye Holud (Turmeric Ceremony)',
                'title_bn' => 'গায়ে হলুদ উৎসব',
                'date' => 'Thursday, Dec 17, 2026',
                'time' => '6:30 PM',
                'venue' => 'Banani Club Green Lawn, Dhaka',
                'dress_code' => 'Traditional Mustard Yellow & Floral',
            ],
            [
                'title_en' => 'Shubho Bibaho (The Wedding Nuptials)',
                'title_bn' => 'শুভ বিবাহ অনুষ্ঠান',
                'date' => 'Friday, Dec 18, 2026',
                'time' => '7:00 PM',
                'venue' => 'Grand Ballroom, Radisson Blu Dhaka',
                'dress_code' => 'Royal Heritage Garnet & Gold',
            ],
            [
                'title_en' => 'Walima & Grand Reception',
                'title_bn' => 'বৌভাত ও সংবর্ধনা',
                'date' => 'Sunday, Dec 20, 2026',
                'time' => '7:30 PM',
                'venue' => 'InterContinental Grand Ballroom, Dhaka',
                'dress_code' => 'Formal Evening Tuxedo & Pastel Silk',
            ]
        ];
    @endphp

    <div class="space-y-4">
        @foreach($events as $event)
            <div class="bg-white/80 p-5 rounded-2xl border border-[var(--utsob-color-secondary,#D4AF37)]/30 shadow-sm space-y-2 hover:border-[var(--utsob-color-secondary,#D4AF37)] transition">
                <div class="flex items-start justify-between gap-3">
                    <h3 class="text-base font-display font-bold text-[var(--utsob-color-primary,#4A1521)]">
                        {{ app()->getLocale() === 'bn' ? ($event['title_bn'] ?? $event['title_en'] ?? '') : ($event['title_en'] ?? $event['title_bn'] ?? '') }}
                    </h3>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-[var(--utsob-color-secondary,#D4AF37)]/20 text-[var(--utsob-color-primary,#4A1521)] whitespace-nowrap">
                        {{ $event['time'] ?? '' }}
                    </span>
                </div>

                <div class="text-xs text-[var(--utsob-color-text-main,#1A1A24)] space-y-1">
                    @if(!empty($event['date']))
                        <div class="font-medium text-stone-700">📅 {{ $event['date'] }}</div>
                    @endif
                    @if(!empty($event['venue']))
                        <div class="text-stone-600">📍 {{ $event['venue'] }}</div>
                    @endif
                    @if(!empty($event['dress_code']))
                        <div class="text-[11px] text-[var(--utsob-color-secondary,#D4AF37)] font-serif italic pt-1">
                            👗 Attire: {{ $event['dress_code'] }}
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
