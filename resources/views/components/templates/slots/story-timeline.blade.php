<div class="utsob-slot utsob-slot-timeline py-8 px-4 max-w-lg mx-auto space-y-6">
    <div class="text-center space-y-1">
        <span class="text-[10px] uppercase font-bold tracking-widest text-[var(--utsob-color-secondary,#D4AF37)] block">
            {{ app()->getLocale() === 'bn' ? 'আমাদের গল্প' : 'Our Story' }}
        </span>
        <h2 class="text-2xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)]">
            {{ $data['heading'] ?? 'Moments Along the Journey' }}
        </h2>
    </div>

    @php
        $milestones = $data['milestones'] ?? [
            [
                'year' => '2021',
                'title' => 'First Met at Dhaka University Campus',
                'description' => 'A rainy afternoon conversation by the historic Curzon Hall garden.'
            ],
            [
                'year' => '2024',
                'title' => 'The Starlit Proposal',
                'description' => 'Overlooking the tea gardens of Sreemangal under the evening sky.'
            ],
            [
                'year' => '2026',
                'title' => 'The Royal Celebration',
                'description' => 'Beginning our forever with our cherished families and friends.'
            ]
        ];
    @endphp

    <div class="relative pl-6 border-l-2 border-[var(--utsob-color-secondary,#D4AF37)]/40 space-y-6">
        @foreach($milestones as $milestone)
            <div class="relative group">
                <div class="absolute -left-[31px] top-1 w-4 h-4 rounded-full bg-[var(--utsob-color-primary,#4A1521)] border-2 border-[var(--utsob-color-secondary,#D4AF37)]"></div>
                <span class="text-[11px] font-bold text-[var(--utsob-color-secondary,#D4AF37)] block">{{ $milestone['year'] }}</span>
                <h4 class="text-sm font-semibold text-[var(--utsob-color-primary,#4A1521)]">{{ $milestone['title'] }}</h4>
                <p class="text-xs text-stone-600 mt-0.5">{{ $milestone['description'] }}</p>
            </div>
        @endforeach
    </div>
</div>
