<div class="utsob-slot utsob-slot-rsvp py-10 px-4 max-w-xl mx-auto text-center"
     x-data="{
        guestName: '',
        attendance: 'attending',
        headcount: 2,
        phone: '',
        email: '',
        dietary: '',
        wish: '',
        hpVal: '',
        submitting: false,
        submitted: false,
        isUpdate: false,
        responseMessage: '',
        errorMessage: '',

        async submitRsvp() {
            this.errorMessage = '';
            if (!this.guestName.trim()) {
                this.errorMessage = '{{ __('Please enter your full name.') }}';
                return;
            }
            if (!this.phone.trim() && !this.email.trim()) {
                this.errorMessage = '{{ __('Please provide either a phone number or email address so the hosts can reach you.') }}';
                return;
            }

            this.submitting = true;
            const slug = window.utsobEventSlug || (window.location.pathname.split('/')[2] || 'celebration');

            try {
                const response = await fetch(`/e/${slug}/rsvp`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        guest_name: this.guestName,
                        attendance_status: this.attendance,
                        total_headcount: this.attendance === 'attending' ? parseInt(this.headcount) : 0,
                        guest_phone: this.phone,
                        guest_email: this.email,
                        dietary_notes: this.dietary,
                        guest_wish: this.wish,
                        hp_guest_val: this.hpVal
                    })
                });

                const data = await response.json();
                this.submitting = false;

                if (response.ok && data.success) {
                    this.submitted = true;
                    this.isUpdate = data.is_update;
                    this.responseMessage = data.message;
                    if (this.attendance === 'attending') {
                        this.launchConfetti();
                    }
                } else {
                    this.errorMessage = data.message || '{{ __('Submission failed. Please check your information and try again.') }}';
                }
            } catch (err) {
                this.submitting = false;
                this.errorMessage = '{{ __('A network error occurred. Please try again.') }}';
            }
        },

        launchConfetti() {
            const container = document.getElementById('rsvpConfettiCanvas');
            if (!container) return;
            const ctx = container.getContext('2d');
            container.width = container.offsetWidth;
            container.height = container.offsetHeight;

            const particles = [];
            const colors = ['#D4AF37', '#4A1521', '#10B981', '#F59E0B', '#F43F5E'];

            for (let i = 0; i < 60; i++) {
                particles.push({
                    x: container.width / 2,
                    y: container.height / 2,
                    vx: (Math.random() - 0.5) * 8,
                    vy: (Math.random() - 0.5) * 8 - 3,
                    size: Math.random() * 6 + 4,
                    color: colors[Math.floor(Math.random() * colors.length)],
                    alpha: 1,
                    rotation: Math.random() * 360
                });
            }

            function animate() {
                ctx.clearRect(0, 0, container.width, container.height);
                let alive = false;
                particles.forEach(p => {
                    p.x += p.vx;
                    p.y += p.vy;
                    p.vy += 0.15; // gravity
                    p.alpha -= 0.015;
                    p.rotation += 4;
                    if (p.alpha > 0) {
                        alive = true;
                        ctx.save();
                        ctx.globalAlpha = p.alpha;
                        ctx.translate(p.x, p.y);
                        ctx.rotate((p.rotation * Math.PI) / 180);
                        ctx.fillStyle = p.color;
                        ctx.fillRect(-p.size / 2, -p.size / 2, p.size, p.size);
                        ctx.restore();
                    }
                });
                if (alive) {
                    requestAnimationFrame(animate);
                } else {
                    ctx.clearRect(0, 0, container.width, container.height);
                }
            }
            animate();
        }
     }">

    <div class="relative bg-white/95 backdrop-blur p-6 sm:p-10 rounded-3xl border-2 border-[var(--utsob-color-secondary,#D4AF37)]/40 shadow-2xl space-y-6 text-left overflow-hidden">
        
        <!-- Confetti Canvas Overlay -->
        <canvas id="rsvpConfettiCanvas" class="absolute inset-0 pointer-events-none z-30 w-full h-full"></canvas>

        <!-- Header -->
        <div class="text-center space-y-1">
            <span class="text-[10px] uppercase font-bold tracking-widest text-[var(--utsob-color-secondary,#D4AF37)] block">
                {{ app()->getLocale() === 'bn' ? 'উপস্থিতি নিশ্চিতকরণ' : 'R.S.V.P.' }}
            </span>
            <h2 class="text-2xl sm:text-3xl font-display font-bold text-[var(--utsob-color-primary,#4A1521)]">
                {{ $data['heading'] ?? (app()->getLocale() === 'bn' ? 'আপনার উপস্থিতি জানান' : 'Confirm Your Presence') }}
            </h2>
            <p class="text-xs text-[var(--utsob-color-text-muted,#6B7280)] font-serif">
                {{ $data['deadline_label'] ?? (app()->getLocale() === 'bn' ? 'আয়োজকদের সুবিধার্থে অনুগ্রহ করে পূর্বেই নিশ্চিত করুন' : 'Kindly respond to assist the hosts in their arrangements.') }}
            </p>
        </div>

        <!-- Inline Error Banner -->
        <div x-show="errorMessage" x-cloak class="p-3 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs">
            <span x-text="errorMessage"></span>
        </div>

        <!-- RSVP Form (Visible when not yet submitted) -->
        <div x-show="!submitted" class="space-y-4">
            
            <!-- Honeypot Bot Trap -->
            <input type="text" x-model="hpVal" name="hp_guest_val" class="hidden" style="display:none;" tabindex="-1" autocomplete="off">

            <!-- Attendance Choice -->
            <div>
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-2">
                    {{ __('Will you be attending?') }} *
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <button type="button" 
                            @click="attendance = 'attending'"
                            :class="attendance === 'attending' 
                                ? 'bg-[var(--utsob-color-primary,#4A1521)] text-[var(--utsob-color-secondary,#D4AF37)] shadow-md border-transparent ring-2 ring-[var(--utsob-color-secondary,#D4AF37)]' 
                                : 'bg-stone-50 text-stone-700 border-stone-200 hover:bg-stone-100'"
                            class="py-3 px-4 rounded-2xl text-xs font-bold border transition text-center flex items-center justify-center gap-1.5">
                        <span>✓</span>
                        <span>{{ app()->getLocale() === 'bn' ? 'উপস্থিত থাকব' : 'Joyfully Accepts' }}</span>
                    </button>
                    <button type="button" 
                            @click="attendance = 'declined'"
                            :class="attendance === 'declined' 
                                ? 'bg-stone-800 text-white shadow-md border-transparent ring-2 ring-stone-500' 
                                : 'bg-stone-50 text-stone-700 border-stone-200 hover:bg-stone-100'"
                            class="py-3 px-4 rounded-2xl text-xs font-bold border transition text-center flex items-center justify-center gap-1.5">
                        <span>✕</span>
                        <span>{{ app()->getLocale() === 'bn' ? 'আসতে পারছি না' : 'Regretfully Declines' }}</span>
                    </button>
                </div>
            </div>

            <!-- Headcount Selector (Visible only if attending) -->
            <div x-show="attendance === 'attending'" x-transition class="space-y-1">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                    {{ __('Total Number of Guests Attending') }} *
                </label>
                <select x-model="headcount" 
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-300 bg-white text-xs text-stone-800 focus:ring-2 focus:ring-[var(--utsob-color-secondary,#D4AF37)] focus:border-transparent">
                    @for($i = 1; $i <= ($data['max_party_size'] ?? 6); $i++)
                        <option value="{{ $i }}">{{ $i }} {{ $i === 1 ? __('Guest') : __('Guests') }}</option>
                    @endfor
                </select>
            </div>

            <!-- Full Name -->
            <div class="space-y-1">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                    {{ __('Your Full Name / Family Name') }} *
                </label>
                <input type="text"
                       x-model="guestName"
                       placeholder="{{ app()->getLocale() === 'bn' ? 'যেমন: আসিফ ও শায়লা রহমান' : 'e.g. Asif & Shaila Rahman' }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-xs focus:ring-2 focus:ring-[var(--utsob-color-secondary,#D4AF37)] focus:border-transparent">
            </div>

            <!-- Contact Row: Phone & Email -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                        {{ __('Mobile Phone Number') }}
                    </label>
                    <input type="tel"
                           x-model="phone"
                           placeholder="01712-345678"
                           class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-xs focus:ring-2 focus:ring-[var(--utsob-color-secondary,#D4AF37)] focus:border-transparent font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                        {{ __('Email Address') }}
                    </label>
                    <input type="email"
                           x-model="email"
                           placeholder="your@email.com"
                           class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-xs focus:ring-2 focus:ring-[var(--utsob-color-secondary,#D4AF37)] focus:border-transparent">
                </div>
            </div>
            <p class="text-[10px] text-stone-500 font-serif -mt-2">
                * {{ __('Provide your phone or email so the hosts can confirm arrangements.') }}
            </p>

            <!-- Dietary Requirements -->
            <div x-show="attendance === 'attending'" x-transition class="space-y-1">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                    {{ __('Dietary Requirements / Allergies') }} ({{ __('Optional') }})
                </label>
                <input type="text"
                       x-model="dietary"
                       placeholder="{{ app()->getLocale() === 'bn' ? 'যেমন: নিরামিষাশী, বাদামে অ্যালার্জি' : 'e.g. Vegetarian, Nut Allergy' }}"
                       class="w-full px-4 py-2 rounded-xl border border-stone-300 text-xs focus:ring-2 focus:ring-[var(--utsob-color-secondary,#D4AF37)] focus:border-transparent">
            </div>

            <!-- Heartfelt Wish for the Couple/Honorees -->
            <div class="space-y-1">
                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1">
                    {{ __('A Personal Wish or Message for the Hosts') }} ({{ __('Optional') }})
                </label>
                <textarea x-model="wish"
                          rows="2"
                          placeholder="{{ app()->getLocale() === 'bn' ? 'আপনার আন্তরিক শুভকামনা লিখুন...' : 'Write your warm wishes for the celebration...' }}"
                          class="w-full px-4 py-2 rounded-xl border border-stone-300 text-xs focus:ring-2 focus:ring-[var(--utsob-color-secondary,#D4AF37)] focus:border-transparent"></textarea>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="button"
                        @click="submitRsvp()"
                        :disabled="submitting"
                        class="w-full py-3.5 rounded-2xl text-xs font-bold uppercase tracking-wider shadow-lg transition duration-200 flex items-center justify-center gap-2"
                        style="background: var(--utsob-color-primary, #4A1521); color: var(--utsob-color-secondary, #D4AF37); border: 1px solid rgba(212, 175, 55, 0.4);">
                    <template x-if="submitting">
                        <span class="animate-spin w-4 h-4 border-2 border-current border-t-transparent rounded-full"></span>
                    </template>
                    <span x-text="submitting ? '{{ __('Recording Confirmation...') }}' : '{{ __('Submit RSVP Confirmation') }}'"></span>
                </button>
            </div>
        </div>

        <!-- Success Confirmation Card -->
        <div x-show="submitted" x-cloak class="p-8 bg-emerald-50/90 rounded-2xl border border-emerald-200 text-center space-y-3">
            <span class="text-4xl block animate-bounce">🎉</span>
            <h3 class="text-lg font-display font-bold text-emerald-900" x-text="responseMessage"></h3>
            <p class="text-xs text-emerald-800 font-serif">
                {{ __('Your response has been saved securely in MariaDB. If your plans change, you can return to this page with the same phone or email to update your headcount.') }}
            </p>
            <div class="pt-2">
                <button type="button" 
                        @click="submitted = false" 
                        class="px-4 py-1.5 rounded-xl text-xs font-semibold text-emerald-900 bg-white border border-emerald-300 hover:bg-emerald-100 transition shadow-sm">
                    {{ __('Modify My Response') }}
                </button>
            </div>
        </div>
    </div>
</div>
