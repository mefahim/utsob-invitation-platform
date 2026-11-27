<div class="utsob-slot utsob-slot-rsvp py-8 px-4 max-w-lg mx-auto text-center"
     x-data="{
        attending: 'yes',
        headcount: 2,
        submitted: false
     }">
    <div class="bg-white/90 p-6 sm:p-8 rounded-2xl border-2 border-[var(--utsob-color-secondary,#D4AF37)]/40 shadow-lg space-y-5">
        <div>
            <span class="text-[10px] uppercase font-bold tracking-widest text-[var(--utsob-color-secondary,#D4AF37)] block">
                {{ app()->getLocale() === 'bn' ? 'উপস্থিতি নিশ্চিতকরণ' : 'Kindly Respond' }}
            </span>
            <h2 class="text-2xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)] mt-1">
                {{ $data['heading'] ?? (app()->getLocale() === 'bn' ? 'আপনার উপস্থিতি জানান' : 'RSVP for the Celebration') }}
            </h2>
            <p class="text-xs text-[var(--utsob-color-text-muted,#6B7280)] font-serif mt-1">
                {{ $data['subheading'] ?? (app()->getLocale() === 'bn' ? 'অনুগ্রহ করে পূর্বেই আপনার উপস্থিতি নিশ্চিত করুন' : 'Please respond by December 1, 2026 to assist our hosts') }}
            </p>
        </div>

        <div x-show="!submitted" class="space-y-4 text-left">
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Will you be attending?</label>
                <div class="grid grid-cols-2 gap-3">
                    <button type="button" @click="attending = 'yes'"
                            :class="attending === 'yes' ? 'bg-[var(--utsob-color-primary,#4A1521)] text-white border-transparent' : 'bg-white text-stone-700 border-gray-300'"
                            class="py-2.5 px-4 rounded-xl text-xs font-semibold border transition text-center shadow-sm">
                        ✓ Joyfully Accepts
                    </button>
                    <button type="button" @click="attending = 'no'"
                            :class="attending === 'no' ? 'bg-stone-800 text-white border-transparent' : 'bg-white text-stone-700 border-gray-300'"
                            class="py-2.5 px-4 rounded-xl text-xs font-semibold border transition text-center shadow-sm">
                        ✕ Regretfully Declines
                    </button>
                </div>
            </div>

            <div x-show="attending === 'yes'">
                <label class="block text-xs font-semibold text-stone-700 mb-1">Total Attending Guests</label>
                <select x-model="headcount"
                        class="w-full px-3 py-2 text-xs rounded-lg border border-gray-300 focus:ring-1 focus:ring-[var(--utsob-color-primary,#4A1521)] bg-white">
                    <option value="1">1 Guest</option>
                    <option value="2">2 Guests</option>
                    <option value="3">3 Guests</option>
                    <option value="4">4 Guests (Family)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Guest Name / Full Name</label>
                <input type="text" placeholder="e.g. Asif & Shaila"
                       class="w-full px-3 py-2 text-xs rounded-lg border border-gray-300 focus:ring-1 focus:ring-[var(--utsob-color-primary,#4A1521)] bg-white">
            </div>

            <button type="button" @click="submitted = true"
                    class="w-full py-3 rounded-xl text-xs font-semibold uppercase tracking-wider text-[var(--utsob-color-secondary,#D4AF37)] bg-[var(--utsob-color-primary,#4A1521)] hover:opacity-90 transition shadow">
                Submit Confirmation
            </button>
        </div>

        <div x-show="submitted" x-transition class="p-6 bg-emerald-50 rounded-xl border border-emerald-200 text-center space-y-2">
            <span class="text-2xl block">🎉</span>
            <h4 class="text-sm font-bold text-emerald-800">Thank you! Your RSVP has been recorded.</h4>
            <p class="text-xs text-emerald-700">The hosts have received your response and look forward to celebrating together.</p>
        </div>
    </div>
</div>
