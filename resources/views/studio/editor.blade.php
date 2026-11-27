@extends('layouts.app')

@section('title', __('Creation Studio') . ' — ' . $event->title)

@section('content')
    <div x-data="utsobStudioApp()" x-init="init()" class="min-h-screen bg-stone-50 pb-16">
        <!-- Top Studio Command Bar -->
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-stone-200 px-4 sm:px-8 py-3">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <a href="{{ route('dashboard') }}" 
                       class="p-2 rounded-xl text-stone-500 hover:text-utsob-garnet hover:bg-stone-100 transition"
                       title="{{ __('Back to Dashboard') }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="text-sm sm:text-base font-display font-bold text-utsob-noir truncate max-w-[200px] sm:max-w-xs" x-text="title || '{{ __('Untitled Celebration') }}'">
                                {{ $event->title }}
                            </h1>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-800 uppercase tracking-wider">
                                {{ __('Draft') }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2 text-[11px] text-stone-500">
                            <span>{{ __('Template') }}: <strong class="text-utsob-garnet">{{ $template->name }}</strong></span>
                            <span>•</span>
                            <!-- Dynamic Auto-save indicator -->
                            <span class="flex items-center gap-1 font-medium"
                                  :class="{
                                      'text-emerald-600': saveStatus === 'saved',
                                      'text-amber-600': saveStatus === 'saving' || saveStatus === 'dirty',
                                      'text-rose-600': saveStatus === 'error'
                                  }">
                                <template x-if="saveStatus === 'saved'">
                                    <span>✓ {{ __('All changes saved') }}</span>
                                </template>
                                <template x-if="saveStatus === 'saving'">
                                    <span class="animate-pulse">⏳ {{ __('Saving draft...') }}</span>
                                </template>
                                <template x-if="saveStatus === 'dirty'">
                                    <span>● {{ __('Unsaved changes') }}</span>
                                </template>
                                <template x-if="saveStatus === 'error'">
                                    <span>⚠️ {{ __('Save error — retry') }}</span>
                                </template>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Mobile View Preview Toggle -->
                    <button type="button"
                            @click="previewModalOpen = true"
                            class="lg:hidden px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-utsob-garnet text-utsob-gold border border-utsob-gold/40 shadow-sm flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <span>{{ __('Live Preview') }}</span>
                    </button>

                    <!-- Manual Save Trigger -->
                    <button type="button"
                            @click="forceSave()"
                            :disabled="saveStatus === 'saving'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-semibold text-stone-700 hover:text-stone-900 bg-stone-100 hover:bg-stone-200 border border-stone-300 transition">
                        {{ __('Save Now') }}
                    </button>
                </div>
            </div>
        </header>

        <!-- Stepper Navigation Header -->
        <div class="bg-white border-b border-stone-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-8 py-3 overflow-x-auto no-scrollbar">
                <nav class="flex items-center gap-1 sm:gap-2 min-w-max">
                    <template x-for="(s, index) in steps" :key="index">
                        <button type="button"
                                @click="currentStep = index + 1"
                                class="flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-semibold transition"
                                :class="currentStep === (index + 1) 
                                    ? 'bg-utsob-garnet text-utsob-gold shadow-sm' 
                                    : (currentStep > (index + 1) ? 'text-stone-700 hover:bg-stone-100' : 'text-stone-400 hover:text-stone-600')">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center text-[11px] font-bold"
                                  :class="currentStep === (index + 1) ? 'bg-utsob-gold text-utsob-garnet' : 'bg-stone-200 text-stone-600'"
                                  x-text="index + 1">
                            </span>
                            <span x-text="s.label"></span>
                        </button>
                    </template>
                </nav>
            </div>
        </div>

        <!-- Main Workspace (Dual-Column Desktop / Mobile Responsive) -->
        <main class="max-w-7xl mx-auto px-4 sm:px-8 py-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left Column: Form Stepper Canvas (7 cols) -->
                <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-stone-200 space-y-6">
                    
                    <!-- STEP 1: BASICS -->
                    <div x-show="currentStep === 1" x-cloak class="space-y-6">
                        <div class="border-b border-stone-100 pb-4">
                            <h2 class="text-xl font-display font-bold text-utsob-noir">
                                {{ __('1. Basic Event Details') }}
                            </h2>
                            <p class="text-xs text-stone-500 mt-1 font-serif">
                                {{ __('Set your invitation titles, couple/honoree names, and your personalized web link.') }}
                            </p>
                        </div>

                        <!-- English Title -->
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                                {{ __('Event Title (English)') }} *
                            </label>
                            <input type="text"
                                   x-model="title"
                                   @input="onTitleChanged()"
                                   placeholder="e.g. Tahmid & Anika Wedding"
                                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-utsob-gold focus:border-utsob-garnet">
                        </div>

                        <!-- Bengali Title -->
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                                {{ __('বাংলা শিরোনাম (Bengali Title)') }}
                            </label>
                            <input type="text"
                                   x-model="titleBn"
                                   @input="onFieldChanged()"
                                   placeholder="যেমন: তাহমিদ ও অনিকার শুভ বিবাহ"
                                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-serif focus:ring-2 focus:ring-utsob-gold focus:border-utsob-garnet">
                        </div>

                        <!-- Honorees / Couple Names -->
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                                {{ __('Honorees / Hosts / Couple Names') }}
                            </label>
                            <input type="text"
                                   x-model="honorees"
                                   @input="onFieldChanged()"
                                   placeholder="e.g. Tahmid Rahman & Anika Tabassum"
                                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-utsob-gold focus:border-utsob-garnet">
                            <span class="text-[11px] text-stone-400 mt-1 block">
                                {{ __('Names of the celebrated persons or hosts displayed elegantly on the invitation header.') }}
                            </span>
                        </div>

                        <!-- Custom URL Slug with Live Availability Check -->
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                                {{ __('Custom Invitation URL Slug') }} *
                            </label>
                            <div class="flex items-center rounded-xl border border-stone-300 bg-stone-50 overflow-hidden focus-within:ring-2 focus-within:ring-utsob-gold focus-within:border-utsob-garnet">
                                <span class="px-3.5 py-2.5 text-xs text-stone-500 bg-stone-100 border-r border-stone-300 font-mono select-none">
                                    utsob.me/e/
                                </span>
                                <input type="text"
                                       x-model="slug"
                                       @input="onSlugInput()"
                                       placeholder="tahmid-anika-wedding"
                                       class="w-full px-3.5 py-2.5 text-sm bg-transparent border-0 focus:ring-0 text-utsob-noir font-mono">
                            </div>

                            <!-- Live Feedback Badge -->
                            <div class="mt-2 text-xs flex items-center gap-1.5">
                                <template x-if="slugStatus.checking">
                                    <span class="text-stone-500 flex items-center gap-1">
                                        <svg class="animate-spin w-3.5 h-3.5" viewBox="0 0 24 24" fill="none">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                        </svg>
                                        {{ __('Checking availability...') }}
                                    </span>
                                </template>
                                <template x-if="!slugStatus.checking && slugStatus.checked">
                                    <span :class="slugStatus.available ? 'text-emerald-700 font-semibold' : 'text-rose-600 font-semibold'">
                                        <span x-text="slugStatus.available ? '✓ ' : '✕ '"></span>
                                        <span x-text="slugStatus.message"></span>
                                    </span>
                                </template>
                            </div>
                        </div>

                        <!-- Blessings / Header Quote -->
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                                {{ __('Blessings Message / Header Quote') }}
                            </label>
                            <textarea x-model="quote"
                                      @input="onFieldChanged()"
                                      rows="2"
                                      placeholder="Together with our families, we joyfully invite you to celebrate with us."
                                      class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-serif focus:ring-2 focus:ring-utsob-gold focus:border-utsob-garnet"></textarea>
                        </div>
                    </div>

                    <!-- STEP 2: DATES & TIME -->
                    <div x-show="currentStep === 2" x-cloak class="space-y-6">
                        <div class="border-b border-stone-100 pb-4">
                            <h2 class="text-xl font-display font-bold text-utsob-noir">
                                {{ __('2. Date, Time & Countdown') }}
                            </h2>
                            <p class="text-xs text-stone-500 mt-1 font-serif">
                                {{ __('Specify the primary celebration date and configure the live countdown clock.') }}
                            </p>
                        </div>

                        <!-- Date & Time Row -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                                    {{ __('Primary Date') }} *
                                </label>
                                <input type="date"
                                       x-model="date"
                                       @input="onDateChanged()"
                                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-utsob-gold focus:border-utsob-garnet">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                                    {{ __('Display Time') }}
                                </label>
                                <input type="text"
                                       x-model="time"
                                       @input="onFieldChanged()"
                                       placeholder="e.g. 7:00 PM onwards"
                                       class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-utsob-gold focus:border-utsob-garnet">
                            </div>
                        </div>

                        <!-- Main Venue -->
                        <div>
                            <label class="block text-xs font-bold text-stone-700 uppercase tracking-wider mb-1.5">
                                {{ __('Main Venue / Location') }}
                            </label>
                            <input type="text"
                                   x-model="venue"
                                   @input="onFieldChanged()"
                                   placeholder="e.g. Sena Malancha, Dhaka Cantonment"
                                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:ring-2 focus:ring-utsob-gold focus:border-utsob-garnet">
                        </div>

                        <!-- Countdown Clock Settings -->
                        <div class="p-4 rounded-2xl bg-amber-50/60 border border-amber-200/60 space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-sm font-bold text-amber-950">{{ __('Countdown Clock') }}</h3>
                                    <p class="text-xs text-amber-800/80">{{ __('Display an animated live ticking clock to build anticipation.') }}</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" x-model="countdownEnabled" @change="onFieldChanged()" class="sr-only peer">
                                    <div class="w-11 h-6 bg-stone-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-utsob-garnet"></div>
                                </label>
                            </div>

                            <div x-show="countdownEnabled" class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                                <div>
                                    <label class="block text-xs font-bold text-amber-900 mb-1">
                                        {{ __('Target Timestamp') }}
                                    </label>
                                    <input type="datetime-local"
                                           x-model="countdownTarget"
                                           @input="onFieldChanged()"
                                           class="w-full px-3 py-2 rounded-xl border border-amber-300 bg-white text-xs">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-amber-900 mb-1">
                                        {{ __('Countdown Label') }}
                                    </label>
                                    <input type="text"
                                           x-model="countdownLabel"
                                           @input="onFieldChanged()"
                                           placeholder="Countdown to the Auspicious Moment"
                                           class="w-full px-3 py-2 rounded-xl border border-amber-300 bg-white text-xs">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 3: VENUES & MULTI-RITUALS -->
                    <div x-show="currentStep === 3" x-cloak class="space-y-6">
                        <div class="border-b border-stone-100 pb-4">
                            <h2 class="text-xl font-display font-bold text-utsob-noir">
                                {{ __('3. Multi-Ritual Sub-Events & Itinerary') }}
                            </h2>
                            <p class="text-xs text-stone-500 mt-1 font-serif">
                                {{ __('Add traditional multi-day Bengali rituals like Gaye Holud, Biye, Walima, or Sangeet.') }}
                            </p>
                        </div>

                        <!-- Repeater Cards -->
                        <div class="space-y-4">
                            <template x-for="(item, idx) in itineraries" :key="idx">
                                <div class="p-4 rounded-2xl border border-stone-200 bg-stone-50/60 relative space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-utsob-garnet uppercase tracking-wider"
                                              x-text="'Ritual #' + (idx + 1)"></span>
                                        <button type="button"
                                                @click="removeItinerary(idx)"
                                                class="text-xs text-rose-600 hover:text-rose-800 font-semibold">
                                            ✕ {{ __('Remove') }}
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-bold text-stone-600 mb-1">{{ __('Ritual Name (English)') }}</label>
                                            <input type="text" x-model="item.name" @input="onFieldChanged()" placeholder="e.g. Gaye Holud" class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-stone-600 mb-1">{{ __('বাংলা নাম (Bengali Name)') }}</label>
                                            <input type="text" x-model="item.name_bn" @input="onFieldChanged()" placeholder="যেমন: গায়ে হলুদ" class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs font-serif">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-stone-600 mb-1">{{ __('Date & Time') }}</label>
                                            <input type="text" x-model="item.time" @input="onFieldChanged()" placeholder="e.g. Dec 16, 6:00 PM" class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-stone-600 mb-1">{{ __('Dress Code') }}</label>
                                            <input type="text" x-model="item.dress_code" @input="onFieldChanged()" placeholder="e.g. Yellow & Marigold Festive" class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-stone-600 mb-1">{{ __('Venue Name & Address') }}</label>
                                        <input type="text" x-model="item.venue" @input="onFieldChanged()" placeholder="e.g. Officers Club, Bailey Road, Dhaka" class="w-full px-3 py-1.5 rounded-lg border border-stone-300 text-xs">
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Add Sub-Event Button -->
                        <button type="button"
                                @click="addItinerary()"
                                class="w-full py-2.5 rounded-xl border-2 border-dashed border-stone-300 hover:border-utsob-gold text-xs font-bold text-stone-600 hover:text-utsob-garnet transition flex items-center justify-center gap-1.5">
                            <span>+</span>
                            <span>{{ __('Add Another Ritual / Sub-Event') }}</span>
                        </button>
                    </div>

                    <!-- STEP 4: RSVP & GUESTBOOK -->
                    <div x-show="currentStep === 4" x-cloak class="space-y-6">
                        <div class="border-b border-stone-100 pb-4">
                            <h2 class="text-xl font-display font-bold text-utsob-noir">
                                {{ __('4. RSVP & Guestbook Management') }}
                            </h2>
                            <p class="text-xs text-stone-500 mt-1 font-serif">
                                {{ __('Collect attendance confirmations and heartfelt wishes from your guests.') }}
                            </p>
                        </div>

                        <!-- RSVP Form Toggle -->
                        <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200 space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-sm font-bold text-stone-900">{{ __('Digital RSVP Form') }}</h3>
                                    <p class="text-xs text-stone-500">{{ __('Let guests accept or decline directly from the invitation.') }}</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" x-model="rsvpEnabled" @change="onFieldChanged()" class="sr-only peer">
                                    <div class="w-11 h-6 bg-stone-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-utsob-garnet"></div>
                                </label>
                            </div>

                            <div x-show="rsvpEnabled" class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                                <div>
                                    <label class="block text-xs font-bold text-stone-600 mb-1">
                                        {{ __('RSVP Deadline Date') }}
                                    </label>
                                    <input type="date" x-model="rsvpDeadline" @input="onFieldChanged()" class="w-full px-3 py-2 rounded-xl border border-stone-300 text-xs">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-stone-600 mb-1">
                                        {{ __('Max Guests per Party') }}
                                    </label>
                                    <select x-model="rsvpMaxParty" @change="onFieldChanged()" class="w-full px-3 py-2 rounded-xl border border-stone-300 text-xs">
                                        <option value="1">1 Person</option>
                                        <option value="2">2 Persons</option>
                                        <option value="4">4 Persons</option>
                                        <option value="6">6 Persons</option>
                                        <option value="10">10 Persons</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Guestbook Wall Toggle -->
                        <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200 flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-stone-900">{{ __('Guestbook Wall (শুভেচ্ছাবার্তা)') }}</h3>
                                <p class="text-xs text-stone-500">{{ __('Display blessings and congratulatory notes posted by attendees.') }}</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" x-model="guestbookEnabled" @change="onFieldChanged()" class="sr-only peer">
                                <div class="w-11 h-6 bg-stone-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-utsob-garnet"></div>
                            </label>
                        </div>
                    </div>

                    <!-- STEP 5: THEME & COLOR CUSTOMIZATION -->
                    <div x-show="currentStep === 5" x-cloak class="space-y-6">
                        <div class="border-b border-stone-100 pb-4">
                            <h2 class="text-xl font-display font-bold text-utsob-noir">
                                {{ __('5. Theme Palette & Aesthetics') }}
                            </h2>
                            <p class="text-xs text-stone-500 mt-1 font-serif">
                                {{ __('Personalize color tokens. Changes reflect instantaneously in the live sandbox.') }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Primary Color -->
                            <div class="p-3.5 rounded-xl border border-stone-200 bg-stone-50/50 flex items-center justify-between">
                                <div>
                                    <div class="text-xs font-bold text-stone-800">{{ __('Primary Color') }}</div>
                                    <div class="text-[11px] text-stone-500 font-mono" x-text="themeColors.primary"></div>
                                </div>
                                <input type="color" x-model="themeColors.primary" @input="onThemeChanged()" class="w-10 h-10 rounded-lg cursor-pointer border-0 bg-transparent">
                            </div>

                            <!-- Secondary Gold -->
                            <div class="p-3.5 rounded-xl border border-stone-200 bg-stone-50/50 flex items-center justify-between">
                                <div>
                                    <div class="text-xs font-bold text-stone-800">{{ __('Secondary Accent') }}</div>
                                    <div class="text-[11px] text-stone-500 font-mono" x-text="themeColors.secondary"></div>
                                </div>
                                <input type="color" x-model="themeColors.secondary" @input="onThemeChanged()" class="w-10 h-10 rounded-lg cursor-pointer border-0 bg-transparent">
                            </div>

                            <!-- Background Paper -->
                            <div class="p-3.5 rounded-xl border border-stone-200 bg-stone-50/50 flex items-center justify-between">
                                <div>
                                    <div class="text-xs font-bold text-stone-800">{{ __('Paper Background') }}</div>
                                    <div class="text-[11px] text-stone-500 font-mono" x-text="themeColors.background"></div>
                                </div>
                                <input type="color" x-model="themeColors.background" @input="onThemeChanged()" class="w-10 h-10 rounded-lg cursor-pointer border-0 bg-transparent">
                            </div>

                            <!-- Main Text -->
                            <div class="p-3.5 rounded-xl border border-stone-200 bg-stone-50/50 flex items-center justify-between">
                                <div>
                                    <div class="text-xs font-bold text-stone-800">{{ __('Text Noir') }}</div>
                                    <div class="text-[11px] text-stone-500 font-mono" x-text="themeColors.text_main"></div>
                                </div>
                                <input type="color" x-model="themeColors.text_main" @input="onThemeChanged()" class="w-10 h-10 rounded-lg cursor-pointer border-0 bg-transparent">
                            </div>
                        </div>

                        <!-- Reset Colors -->
                        <div class="pt-2 text-right">
                            <button type="button" @click="resetThemeColors()" class="text-xs text-stone-500 hover:text-utsob-garnet underline font-medium">
                                {{ __('Reset to Template Default Palette') }}
                            </button>
                        </div>
                    </div>

                    <!-- STEP 6: REVIEW & READY -->
                    <div x-show="currentStep === 6" x-cloak class="space-y-6">
                        <div class="border-b border-stone-100 pb-4">
                            <h2 class="text-xl font-display font-bold text-utsob-noir">
                                {{ __('6. Review & Publication Readiness') }}
                            </h2>
                            <p class="text-xs text-stone-500 mt-1 font-serif">
                                {{ __('Review your celebration details. 100% Free publishing is available in the next phase.') }}
                            </p>
                        </div>

                        <!-- Summary Card -->
                        <div class="p-6 rounded-2xl bg-amber-50/50 border border-amber-200/80 space-y-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-utsob-garnet text-utsob-gold flex items-center justify-center font-bold text-lg">
                                    উ
                                </div>
                                <div>
                                    <h3 class="font-display font-bold text-utsob-garnet text-lg" x-text="title"></h3>
                                    <p class="text-xs text-stone-600 font-mono">utsob.me/e/<span x-text="slug" class="font-bold text-stone-900"></span></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 pt-2 text-xs text-stone-700">
                                <div>📅 <strong>{{ __('Date') }}:</strong> <span x-text="date || 'Not set'"></span></div>
                                <div>⏰ <strong>{{ __('Time') }}:</strong> <span x-text="time || 'Not set'"></span></div>
                                <div>📍 <strong>{{ __('Venue') }}:</strong> <span x-text="venue || 'Not set'"></span></div>
                                <div>💌 <strong>{{ __('RSVP') }}:</strong> <span x-text="rsvpEnabled ? 'Enabled' : 'Disabled'"></span></div>
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 space-y-1">
                            <div class="font-bold">✦ {{ __('Creation Studio Draft Ready') }}</div>
                            <p>{{ __('Your invitation draft is auto-saved in MariaDB. In Phase G, you will be able to publish instantly with custom OpenGraph social cards and one-tap WhatsApp invitation distribution.') }}</p>
                        </div>
                    </div>

                    <!-- Stepper Footer Action Buttons -->
                    <div class="flex items-center justify-between border-t border-stone-200 pt-6">
                        <button type="button"
                                @click="currentStep > 1 ? currentStep-- : null"
                                :disabled="currentStep === 1"
                                class="px-5 py-2 rounded-xl text-xs font-semibold text-stone-600 hover:text-stone-900 bg-stone-100 hover:bg-stone-200 disabled:opacity-40 disabled:cursor-not-allowed transition">
                            ← {{ __('Previous') }}
                        </button>

                        <div class="flex items-center gap-2">
                            <template x-if="currentStep < 6">
                                <button type="button"
                                        @click="currentStep++"
                                        class="px-6 py-2 rounded-xl text-xs font-semibold bg-utsob-garnet hover:bg-utsob-garnet-dark text-utsob-gold shadow-sm transition">
                                    {{ __('Next Step') }} →
                                </button>
                            </template>
                            <template x-if="currentStep === 6">
                                <button type="button"
                                        @click="forceSave(true)"
                                        class="px-6 py-2 rounded-xl text-xs font-semibold bg-emerald-700 hover:bg-emerald-800 text-white shadow-sm transition">
                                    ✓ {{ __('Save Complete Draft') }}
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Interactive iPhone 15 Live Preview Sandbox (5 cols Desktop) -->
                <div class="hidden lg:block lg:col-span-5 sticky top-24">
                    <div class="text-center mb-3 flex items-center justify-between px-2">
                        <div class="flex items-center gap-1.5 text-xs text-stone-500 font-medium">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>{{ __('Live Synchronized Preview') }}</span>
                        </div>
                        <span class="text-[10px] text-stone-400 font-mono">
                            Sub-30ms postMessage Bridge
                        </span>
                    </div>

                    <!-- Realistic iPhone 15 Chasis Container -->
                    <div class="relative mx-auto w-[340px] h-[680px] bg-stone-900 rounded-[50px] p-3 shadow-2xl border-4 border-stone-800 ring-1 ring-white/10">
                        <!-- Dynamic Island Pill -->
                        <div class="absolute top-5 left-1/2 -translate-x-1/2 w-24 h-5 bg-black rounded-full z-20 flex items-center justify-between px-2">
                            <div class="w-2.5 h-2.5 rounded-full bg-stone-900"></div>
                            <div class="w-2 h-2 rounded-full bg-blue-950/80"></div>
                        </div>

                        <!-- Iframe Screen Display -->
                        <div class="w-full h-full rounded-[40px] overflow-hidden bg-white relative">
                            <iframe id="studioPreviewFrame"
                                    src="{{ route('studio.preview-frame', $event->slug) }}"
                                    class="w-full h-full border-0"
                                    title="Studio Preview"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Mobile Live Preview Modal -->
        <div x-show="previewModalOpen" 
             x-cloak 
             class="fixed inset-0 z-50 lg:hidden flex flex-col bg-stone-950/90 backdrop-blur"
             @keydown.escape.window="previewModalOpen = false">
            
            <div class="p-3 bg-stone-900 text-white flex items-center justify-between border-b border-stone-800">
                <span class="text-xs font-bold text-utsob-gold">{{ __('Live Preview') }}</span>
                <button type="button" @click="previewModalOpen = false" class="text-stone-400 hover:text-white text-sm font-bold px-2 py-1">
                    ✕ {{ __('Close') }}
                </button>
            </div>

            <div class="flex-1 w-full p-2 overflow-hidden flex items-center justify-center">
                <div class="w-full max-w-sm h-full max-h-[640px] rounded-3xl overflow-hidden bg-white shadow-2xl border-2 border-stone-800">
                    <iframe :src="'{{ route('studio.preview-frame', $event->slug) }}'"
                            class="w-full h-full border-0"
                            title="Mobile Preview"></iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js Application State & postMessage Orchestration -->
    <script>
        function utsobStudioApp() {
            return {
                currentStep: 1,
                previewModalOpen: false,
                saveStatus: 'saved', // 'saved' | 'saving' | 'dirty' | 'error'
                saveTimer: null,
                slugTimer: null,

                steps: [
                    { label: '{{ __('1. Basics') }}' },
                    { label: '{{ __('2. Date & Time') }}' },
                    { label: '{{ __('3. Rituals') }}' },
                    { label: '{{ __('4. RSVP') }}' },
                    { label: '{{ __('5. Theme') }}' },
                    { label: '{{ __('6. Review') }}' }
                ],

                // Form Fields
                title: @json($event->title ?? ''),
                titleBn: @json($event->payload_data['sections'][1]['content']['title_bn'] ?? ''),
                honorees: @json($event->payload_data['sections'][1]['content']['honorees'] ?? ''),
                slug: @json($event->slug ?? ''),
                quote: @json($event->payload_data['sections'][1]['content']['quote'] ?? ''),
                date: @json($event->primary_date ? $event->primary_date->format('Y-m-d') : ''),
                time: @json($event->payload_data['sections'][1]['content']['time'] ?? ''),
                venue: @json($event->payload_data['sections'][1]['content']['venue'] ?? ''),

                countdownEnabled: @json($event->payload_data['sections'][2]['enabled'] ?? true),
                countdownTarget: @json($event->payload_data['sections'][2]['content']['target_date'] ?? ''),
                countdownLabel: @json($event->payload_data['sections'][2]['content']['label'] ?? 'Countdown to the Auspicious Moment'),

                itineraries: @json($event->payload_data['sections'][3]['content']['itineraries'] ?? []),

                rsvpEnabled: @json($event->payload_data['sections'][4]['enabled'] ?? true),
                rsvpDeadline: @json($event->payload_data['sections'][4]['content']['deadline'] ?? ''),
                rsvpMaxParty: @json($event->payload_data['sections'][4]['content']['max_party_size'] ?? 4),

                guestbookEnabled: @json($event->payload_data['sections'][5]['enabled'] ?? true),

                themeColors: {
                    primary: @json($event->payload_data['theme']['colors']['primary'] ?? '#4A1521'),
                    secondary: @json($event->payload_data['theme']['colors']['secondary'] ?? '#D4AF37'),
                    accent: @json($event->payload_data['theme']['colors']['accent'] ?? '#8E2800'),
                    background: @json($event->payload_data['theme']['colors']['background'] ?? '#FFFDF9'),
                    text_main: @json($event->payload_data['theme']['colors']['text_main'] ?? '#1A1A24'),
                    text_muted: @json($event->payload_data['theme']['colors']['text_muted'] ?? '#6B7280'),
                },

                defaultTheme: @json($template->default_theme['colors'] ?? []),

                slugStatus: {
                    checking: false,
                    checked: true,
                    available: true,
                    message: 'Current URL'
                },

                init() {
                    // Set up iframe ACK listener
                    window.addEventListener('message', (e) => {
                        if (e.data && e.data.type === 'UTSOB_FRAME_READY') {
                            this.broadcastToIframe();
                        }
                    });
                },

                onTitleChanged() {
                    this.onFieldChanged();
                },

                onDateChanged() {
                    this.onFieldChanged();
                },

                onFieldChanged() {
                    this.saveStatus = 'dirty';
                    this.broadcastToIframe();
                    this.scheduleAutoSave();
                },

                onThemeChanged() {
                    this.saveStatus = 'dirty';
                    this.broadcastToIframe();
                    this.scheduleAutoSave();
                },

                resetThemeColors() {
                    if (this.defaultTheme && this.defaultTheme.primary) {
                        this.themeColors.primary = this.defaultTheme.primary;
                        this.themeColors.secondary = this.defaultTheme.secondary;
                        this.themeColors.background = this.defaultTheme.background;
                        this.themeColors.text_main = this.defaultTheme.text_main;
                    }
                    this.onThemeChanged();
                },

                addItinerary() {
                    this.itineraries.push({
                        name: 'New Sub-Event',
                        name_bn: '',
                        time: '',
                        venue: '',
                        dress_code: ''
                    });
                    this.onFieldChanged();
                },

                removeItinerary(idx) {
                    this.itineraries.splice(idx, 1);
                    this.onFieldChanged();
                },

                onSlugInput() {
                    this.saveStatus = 'dirty';
                    clearTimeout(this.slugTimer);
                    this.slugStatus.checking = true;

                    this.slugTimer = setTimeout(() => {
                        this.verifySlugAvailability();
                    }, 400);
                },

                async verifySlugAvailability() {
                    if (!this.slug || this.slug.trim() === '') {
                        this.slugStatus = { checking: false, checked: true, available: false, message: 'URL cannot be empty' };
                        return;
                    }

                    try {
                        const res = await fetch(`{{ route('api.slugs.check') }}?slug=${encodeURIComponent(this.slug)}&event_id={{ $event->id }}`);
                        const data = await res.json();
                        this.slugStatus = {
                            checking: false,
                            checked: true,
                            available: data.available,
                            message: data.message
                        };
                        if (data.available) {
                            this.scheduleAutoSave();
                        }
                    } catch (err) {
                        this.slugStatus = { checking: false, checked: true, available: false, message: 'Failed to verify URL' };
                    }
                },

                // Sub-16ms postMessage Bridge
                broadcastToIframe() {
                    const iframe = document.getElementById('studioPreviewFrame');
                    if (!iframe || !iframe.contentWindow) return;

                    const message = {
                        type: 'UTSOB_STUDIO_UPDATE',
                        payload: {
                            hero: {
                                title: this.title,
                                title_bn: this.titleBn,
                                honorees: this.honorees,
                                date: this.date,
                                time: this.time,
                                venue: this.venue,
                                quote: this.quote
                            },
                            theme: {
                                colors: this.themeColors
                            }
                        }
                    };

                    iframe.contentWindow.postMessage(message, '*');
                },

                scheduleAutoSave() {
                    clearTimeout(this.saveTimer);
                    this.saveTimer = setTimeout(() => {
                        this.forceSave();
                    }, 1500);
                },

                async forceSave(showSuccess = false) {
                    this.saveStatus = 'saving';

                    // Reconstruct payload
                    const payload = {
                        template_id: @json($template->slug),
                        template_version: @json($template->version ?? '1.0.0'),
                        locale_config: { primary_locale: '{{ app()->getLocale() }}' },
                        theme: {
                            colors: this.themeColors,
                            typography: @json($event->payload_data['theme']['typography'] ?? [])
                        },
                        sections: [
                            {
                                type: 'envelope_reveal',
                                order: 1,
                                enabled: true,
                                content: { wax_monogram: 'উ' }
                            },
                            {
                                type: 'hero_header',
                                order: 2,
                                enabled: true,
                                content: {
                                    title: this.title,
                                    title_bn: this.titleBn,
                                    honorees: this.honorees,
                                    date: this.date,
                                    time: this.time,
                                    venue: this.venue,
                                    quote: this.quote
                                }
                            },
                            {
                                type: 'countdown_timer',
                                order: 3,
                                enabled: this.countdownEnabled,
                                content: {
                                    target_date: this.countdownTarget,
                                    label: this.countdownLabel
                                }
                            },
                            {
                                type: 'multi_itinerary',
                                order: 4,
                                enabled: true,
                                content: {
                                    itineraries: this.itineraries
                                }
                            },
                            {
                                type: 'rsvp_form',
                                order: 5,
                                enabled: this.rsvpEnabled,
                                content: {
                                    deadline: this.rsvpDeadline,
                                    max_party_size: this.rsvpMaxParty
                                }
                            },
                            {
                                type: 'guestbook_wall',
                                order: 6,
                                enabled: this.guestbookEnabled,
                                content: { allow_wishes: true }
                            }
                        ]
                    };

                    try {
                        const response = await fetch(`{{ route('studio.autosave', $event->slug) }}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                title: this.title,
                                slug: this.slug,
                                primary_date: this.date || null,
                                payload_data: payload
                            })
                        });

                        const resData = await response.json();

                        if (response.ok && resData.success) {
                            this.saveStatus = 'saved';
                            if (resData.slug && resData.slug !== this.slug) {
                                this.slug = resData.slug;
                            }
                            if (showSuccess) {
                                alert('✓ ' + '{{ __('Celebration draft saved successfully!') }}');
                            }
                        } else {
                            this.saveStatus = 'error';
                            if (resData.message) {
                                alert(resData.message);
                            }
                        }
                    } catch (err) {
                        this.saveStatus = 'error';
                    }
                }
            };
        }
    </script>
@endsection
