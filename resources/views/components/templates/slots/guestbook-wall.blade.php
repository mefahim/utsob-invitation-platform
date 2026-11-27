<div class="utsob-slot utsob-slot-guestbook py-8 px-4 max-w-xl mx-auto space-y-6">
    <div class="text-center space-y-1">
        <span class="text-[10px] uppercase font-bold tracking-widest text-[var(--utsob-color-secondary,#D4AF37)] block">
            {{ app()->getLocale() === 'bn' ? 'অতিথি মন্তব্য ও শুভকামনা' : 'Warm Wishes' }}
        </span>
        <h2 class="text-2xl sm:text-3xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)]">
            {{ $data['heading'] ?? (app()->getLocale() === 'bn' ? 'শুভকামনা দেয়াল' : 'Celebration Guestbook') }}
        </h2>
    </div>

    @php
        $wishes = $data['wishes'] ?? [
            [
                'author' => 'Dr. Kamal & Mrs. Nargis',
                'relation' => 'Family Friends',
                'message' => 'May your journey together be blessed with endless happiness, mutual grace, and unwavering devotion. Congratulations!',
                'date' => 'Yesterday',
            ],
            [
                'author' => 'Naveed & Samira',
                'relation' => 'Cousins',
                'message' => 'So thrilled to celebrate this grand day with both of you. Wishing Tania and Farhan a lifetime of adventures!',
                'date' => '2 days ago',
            ]
        ];
    @endphp

    <div class="space-y-4">
        @foreach($wishes as $wish)
            <div class="bg-white/80 p-5 rounded-2xl border border-[var(--utsob-color-secondary,#D4AF37)]/30 shadow-sm space-y-2">
                <p class="text-xs font-serif italic text-stone-700 leading-relaxed">
                    "{{ $wish['message'] }}"
                </p>
                <div class="pt-2 border-t border-gray-100 flex items-center justify-between text-[11px]">
                    <strong class="text-[var(--utsob-color-primary,#4A1521)]">{{ $wish['author'] }}</strong>
                    <span class="text-[var(--utsob-color-text-muted,#6B7280)]">{{ $wish['relation'] ?? '' }} • {{ $wish['date'] }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>
