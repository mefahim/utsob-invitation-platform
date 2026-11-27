@extends('layouts.app')

@section('title', __('Creation Studio') . ' — ' . $event->title)

@section('content')
    <div x-data="utsobStudioApp()" x-init="init()" class="min-h-screen bg-stone-50 pb-16">
        <!-- Hidden Audition Audio Player Element -->
        <audio id="auditionAudioPlayer" class="hidden"></audio>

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
                            <span class="text-[10px] font-bold tracking-wider uppercase text-utsob-garnet/70 hidden sm:inline">{{ __('Creation Studio') }} •</span>
                            <h1 class="text-sm sm:text-base font-display font-bold text-utsob-noir truncate max-w-[200px] sm:max-w-xs" x-text="title || '{{ __('Untitled Celebration') }}'">
                                {{ $event->title }}
                            </h1>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wider"
                                  :class="eventStatus === 'published' ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-800'">
                                <span x-text="eventStatus === 'published' ? '{{ __('Published') }}' : '{{ __('Draft') }}'"></span>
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

                    <!-- Share Hub Trigger when Published -->
                    <template x-if="eventStatus === 'published'">
                        <div class="flex items-center gap-2">
                            <button type="button"
                                    @click="openShareModal()"
                                    class="px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-utsob-garnet text-utsob-gold border border-utsob-gold/40 shadow-sm flex items-center gap-1.5 hover:bg-utsob-garnet-dark transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                </svg>
                                <span>{{ __('Share Hub') }}</span>
                            </button>
                            <a :href="publicUrl" target="_blank" class="hidden sm:inline-flex px-3 py-1.5 rounded-xl text-xs font-semibold text-utsob-garnet bg-amber-50 hover:bg-amber-100 border border-utsob-gold/40 transition items-center gap-1">
                                <span>{{ __('Live') }} ↗</span>
                            </a>
                        </div>
                    </template>

                    <!-- Publish Button when Draft -->
                    <template x-if="eventStatus === 'draft'">
                        <button type="button"
                                @click="publishCelebration()"
                                :disabled="publishing"
                                class="px-4 py-1.5 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm flex items-center gap-1.5 transition disabled:opacity-50">
                            <template x-if="publishing">
                                <span class="animate-spin w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full"></span>
                            </template>
                            <span>🚀 {{ __('Publish') }}</span>
                        </button>
                    </template>
                </div>
            </div>
        </header>

        <!-- Stepper Navigation Header (7 Steps) -->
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

                    <!-- STEP 4: MEDIA & AMBIENT AUDIO -->
                    <div x-show="currentStep === 4" x-cloak class="space-y-6">
                        <div class="border-b border-stone-100 pb-4">
                            <h2 class="text-xl font-display font-bold text-utsob-noir">
                                {{ __('4. Media & Ambient Music') }}
                            </h2>
                            <p class="text-xs text-stone-500 mt-1 font-serif">
                                {{ __('Select background ambient celebration music and upload gallery photos with in-browser cropping.') }}
                            </p>
                        </div>

                        <!-- Ambient Audio Selection -->
                        <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200 space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-sm font-bold text-stone-900 flex items-center gap-1.5">
                                        <span>🎵</span>
                                        <span>{{ __('Background Ambient Music') }}</span>
                                    </h3>
                                    <p class="text-xs text-stone-500">{{ __('Plays softly when the guest breaks the envelope wax seal.') }}</p>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-800">
                                    {{ __('Royalty-Free') }}
                                </span>
                            </div>

                            <!-- Track list -->
                            <div class="space-y-2">
                                <template x-for="track in ambientTracks" :key="track.id">
                                    <div class="p-3 rounded-xl border transition flex items-center justify-between gap-3"
                                         :class="selectedAudioId === track.id ? 'border-utsob-gold bg-amber-50/60 ring-1 ring-utsob-gold' : 'border-stone-200 bg-white hover:bg-stone-50'">
                                        <div class="flex items-center gap-3">
                                            <input type="radio" 
                                                   name="ambient_track" 
                                                   :value="track.id" 
                                                   :checked="selectedAudioId === track.id"
                                                   @change="selectAmbientTrack(track)" 
                                                   class="text-utsob-garnet focus:ring-utsob-gold cursor-pointer">
                                            <div>
                                                <div class="text-xs font-bold text-stone-800" x-text="track.title"></div>
                                                <div class="text-[11px] text-stone-500 font-serif" x-text="track.title_bn + ' • ' + track.category"></div>
                                            </div>
                                        </div>
                                        
                                        <!-- Play/Pause Audition Button -->
                                        <button type="button"
                                                @click="toggleAudition(track)"
                                                class="px-3 py-1 rounded-lg text-xs font-semibold border flex items-center gap-1 transition"
                                                :class="playingTrackId === track.id ? 'bg-utsob-garnet text-utsob-gold border-utsob-garnet shadow-sm' : 'bg-stone-100 hover:bg-stone-200 text-stone-700 border-stone-300'">
                                            <span x-text="playingTrackId === track.id ? '❚❚' : '▶'"></span>
                                            <span x-text="playingTrackId === track.id ? '{{ __('Pause') }}' : '{{ __('Audition') }}'"></span>
                                        </button>
                                    </div>
                                </template>
                            </div>

                            <!-- Custom MP3 Upload -->
                            <div class="pt-3 border-t border-stone-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-xs font-bold text-stone-700">{{ __('Or Upload Custom Audio (MP3/WAV)') }}</div>
                                        <div class="text-[11px] text-stone-500">{{ __('Max file size 5MB. Must be valid MP3 or WAV.') }}</div>
                                    </div>
                                    <label class="cursor-pointer px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-stone-100 hover:bg-stone-200 border border-stone-300 text-stone-700 transition">
                                        <span>{{ __('Upload MP3') }}</span>
                                        <input type="file" accept="audio/mpeg,audio/mp3,audio/wav" class="hidden" @change="uploadCustomAudio($event)">
                                    </label>
                                </div>
                                <div x-show="customAudioName" class="mt-2 text-xs text-emerald-700 font-medium">
                                    ✓ {{ __('Uploaded') }}: <span x-text="customAudioName"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Celebration Photo Gallery Uploader & Canvas Cropper -->
                        <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200 space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-sm font-bold text-stone-900 flex items-center gap-1.5">
                                        <span>📷</span>
                                        <span>{{ __('Celebration Photos & Gallery') }}</span>
                                    </h3>
                                    <p class="text-xs text-stone-500">{{ __('Crop photos client-side to WebP format before uploading.') }}</p>
                                </div>
                                <label class="cursor-pointer px-4 py-2 rounded-xl text-xs font-semibold bg-utsob-garnet hover:bg-utsob-garnet-dark text-utsob-gold border border-utsob-gold/40 shadow-sm transition">
                                    <span>+ {{ __('Add Photo') }}</span>
                                    <input type="file" accept="image/jpeg,image/png,image/webp" class="hidden" @change="onImageSelectedForCrop($event)">
                                </label>
                            </div>

                            <!-- Photos Thumbnails Grid -->
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                <template x-for="(photo, pIdx) in galleryPhotos" :key="pIdx">
                                    <div class="h-28 rounded-xl border border-stone-200 bg-white p-1 relative shadow-sm group overflow-hidden">
                                        <img :src="photo.url" class="w-full h-full object-cover rounded-lg">
                                        <button type="button"
                                                @click="removePhoto(pIdx)"
                                                class="absolute top-2 right-2 w-6 h-6 rounded-full bg-stone-900/80 text-white flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition hover:bg-rose-600">
                                            ✕
                                        </button>
                                    </div>
                                </template>
                            </div>

                            <div x-show="galleryPhotos.length === 0" class="text-center py-6 border-2 border-dashed border-stone-200 rounded-xl text-xs text-stone-400">
                                {{ __('No custom photos added yet. Click "+ Add Photo" to crop and upload.') }}
                            </div>
                        </div>
                    </div>

                    <!-- STEP 5: RSVP & GUESTBOOK -->
                    <div x-show="currentStep === 5" x-cloak class="space-y-6">
                        <div class="border-b border-stone-100 pb-4">
                            <h2 class="text-xl font-display font-bold text-utsob-noir">
                                {{ __('5. RSVP & Guestbook Management') }}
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

                    <!-- STEP 6: THEME & COLOR CUSTOMIZATION -->
                    <div x-show="currentStep === 6" x-cloak class="space-y-6">
                        <div class="border-b border-stone-100 pb-4">
                            <h2 class="text-xl font-display font-bold text-utsob-noir">
                                {{ __('6. Theme Palette & Aesthetics') }}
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

                    <!-- STEP 7: REVIEW & READY -->
                    <div x-show="currentStep === 7" x-cloak class="space-y-6">
                        <div class="border-b border-stone-100 pb-4">
                            <h2 class="text-xl font-display font-bold text-utsob-noir">
                                {{ __('7. Review & Instant Publication') }}
                            </h2>
                            <p class="text-xs text-stone-500 mt-1 font-serif">
                                {{ __('Review your celebration details. Publish instantly with 100% free hosting, custom OpenGraph cards, and WhatsApp sharing.') }}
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
                                    <p class="text-xs text-stone-600 font-mono">{{ url('/e') }}/<span x-text="slug" class="font-bold text-stone-900"></span></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 pt-2 text-xs text-stone-700">
                                <div>📅 <strong>{{ __('Date') }}:</strong> <span x-text="date || 'Not set'"></span></div>
                                <div>⏰ <strong>{{ __('Time') }}:</strong> <span x-text="time || 'Not set'"></span></div>
                                <div>📍 <strong>{{ __('Venue') }}:</strong> <span x-text="venue || 'Not set'"></span></div>
                                <div>🎵 <strong>{{ __('Audio') }}:</strong> <span x-text="selectedAudioTitle"></span></div>
                                <div>📷 <strong>{{ __('Photos') }}:</strong> <span x-text="galleryPhotos.length + ' uploaded'"></span></div>
                                <div>💌 <strong>{{ __('RSVP') }}:</strong> <span x-text="rsvpEnabled ? 'Enabled' : 'Disabled'"></span></div>
                            </div>
                        </div>

                        <!-- DRAFT MODE: Publish Card -->
                        <template x-if="eventStatus === 'draft'">
                            <div class="p-6 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50/40 border border-emerald-200 text-xs text-emerald-900 space-y-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <div class="font-bold text-base text-emerald-950 flex items-center gap-1.5">
                                            <span>✦</span> {{ __('100% Free Instant Publishing') }}
                                        </div>
                                        <p class="text-emerald-800/80 mt-1">
                                            {{ __('Publish your celebration with a single tap. Zero payment forms, zero subscription fees, and no artificial delays.') }}
                                        </p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold shrink-0">
                                        {{ __('FREE FOREVER') }}
                                    </span>
                                </div>

                                <div class="pt-2 flex flex-col sm:flex-row items-center gap-3">
                                    <button type="button"
                                            @click="publishCelebration()"
                                            :disabled="publishing"
                                            class="w-full sm:w-auto px-6 py-3 rounded-xl text-xs font-bold bg-emerald-700 hover:bg-emerald-800 text-white shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 disabled:opacity-50">
                                        <template x-if="publishing">
                                            <span class="animate-spin w-4 h-4 border-2 border-white border-t-transparent rounded-full"></span>
                                        </template>
                                        <span>🚀 {{ __('Publish Celebration Now') }}</span>
                                    </button>
                                    <button type="button"
                                            @click="forceSave(true)"
                                            class="w-full sm:w-auto px-4 py-3 rounded-xl text-xs font-semibold bg-white hover:bg-stone-50 text-stone-700 border border-stone-300 transition">
                                        {{ __('Save as Draft') }}
                                    </button>
                                </div>
                            </div>
                        </template>

                        <!-- PUBLISHED MODE: Active Share Hub Panel -->
                        <template x-if="eventStatus === 'published'">
                            <div class="p-6 rounded-2xl bg-gradient-to-br from-utsob-cream to-amber-50/60 border border-utsob-gold/40 space-y-5">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="w-3 h-3 rounded-full bg-emerald-500 animate-ping"></span>
                                            <h3 class="font-display font-bold text-base text-utsob-garnet">
                                                🎉 {{ __('Celebration is Live & Published!') }}
                                            </h3>
                                        </div>
                                        <p class="text-xs text-stone-600 mt-1">
                                            {{ __('Your digital celebration microsite is active. Anyone with your link can view details, experience ambient music, and RSVP.') }}
                                        </p>
                                    </div>
                                    <button type="button"
                                            @click="unpublishCelebration()"
                                            :disabled="unpublishing"
                                            class="px-2.5 py-1 text-[11px] font-semibold text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 rounded-lg border border-rose-200 transition shrink-0">
                                        {{ __('Unpublish') }}
                                    </button>
                                </div>

                                <!-- Share Actions Bar -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                                    <a :href="whatsappUrl" 
                                       target="_blank" 
                                       rel="noopener noreferrer"
                                       class="py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs flex items-center justify-center gap-2 shadow-sm transition">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                                        </svg>
                                        <span>{{ __('One-Tap WhatsApp Share') }}</span>
                                    </a>

                                    <button type="button"
                                            @click="copyPublicLink()"
                                            class="py-3 px-4 rounded-xl bg-stone-900 hover:bg-stone-800 text-white font-semibold text-xs flex items-center justify-center gap-2 shadow-sm transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                        </svg>
                                        <span x-text="shareCopied ? '✓ Link Copied to Clipboard!' : '{{ __('Copy Public Link') }}'"></span>
                                    </button>
                                </div>

                                <!-- Public URL & Open Live -->
                                <div class="flex items-center gap-2">
                                    <input type="text"
                                           readonly
                                           :value="publicUrl"
                                           class="flex-1 px-3.5 py-2 text-xs rounded-xl bg-white border border-stone-200 text-stone-700 font-mono select-all">
                                    <a :href="publicUrl"
                                       target="_blank"
                                       class="px-4 py-2 rounded-xl text-xs font-semibold bg-utsob-garnet hover:bg-utsob-garnet-dark text-utsob-gold border border-utsob-gold/30 shadow-sm transition shrink-0 flex items-center gap-1.5">
                                        <span>{{ __('Open Page') }}</span>
                                        <span>↗</span>
                                    </a>
                                </div>

                                <!-- QR Code & OpenGraph Preview Card Grid -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-utsob-gold/20">
                                    <!-- QR Code -->
                                    <div class="p-3 bg-white rounded-xl border border-stone-200 text-center space-y-2">
                                        <span class="text-[11px] font-bold text-stone-600 uppercase tracking-wider block">
                                            {{ __('High-Res QR Code') }}
                                        </span>
                                        <template x-if="qrDataUri">
                                            <img :src="qrDataUri" alt="QR Code" class="w-32 h-32 mx-auto rounded-lg border border-stone-100">
                                        </template>
                                        <template x-if="qrDataUri">
                                            <a :href="qrDataUri" download="invitation-qr.svg" class="inline-block text-[11px] font-semibold text-utsob-garnet hover:underline">
                                                ⬇ {{ __('Download QR (SVG)') }}
                                            </a>
                                        </template>
                                    </div>

                                    <!-- OpenGraph Social Preview -->
                                    <div class="p-3 bg-white rounded-xl border border-stone-200 space-y-2">
                                        <span class="text-[11px] font-bold text-stone-600 uppercase tracking-wider block text-center">
                                            {{ __('Social Preview Card (1200x630)') }}
                                        </span>
                                        <template x-if="ogImageUrl">
                                            <img :src="ogImageUrl" alt="OpenGraph Card" class="w-full h-32 object-cover rounded-lg border border-stone-200 shadow-sm">
                                        </template>
                                        <template x-if="!ogImageUrl">
                                            <div class="w-full h-32 rounded-lg bg-stone-100 flex items-center justify-center text-[11px] text-stone-400">
                                                {{ __('OG Card Generated upon Publish') }}
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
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
                            <template x-if="currentStep < 7">
                                <button type="button"
                                        @click="currentStep++"
                                        class="px-6 py-2 rounded-xl text-xs font-semibold bg-utsob-garnet hover:bg-utsob-garnet-dark text-utsob-gold shadow-sm transition">
                                    {{ __('Next Step') }} →
                                </button>
                            </template>
                            <template x-if="currentStep === 7 && eventStatus === 'draft'">
                                <button type="button"
                                        @click="publishCelebration()"
                                        :disabled="publishing"
                                        class="px-6 py-2.5 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-md hover:shadow-lg transition flex items-center gap-2">
                                    <template x-if="publishing">
                                        <span class="animate-spin w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full"></span>
                                    </template>
                                    <span>🚀 {{ __('Publish Celebration') }}</span>
                                </button>
                            </template>
                            <template x-if="currentStep === 7 && eventStatus === 'published'">
                                <button type="button"
                                        @click="openShareModal()"
                                        class="px-6 py-2.5 rounded-xl text-xs font-bold bg-utsob-garnet hover:bg-utsob-garnet-dark text-utsob-gold border border-utsob-gold/40 shadow-md transition flex items-center gap-2">
                                    <span>💌 {{ __('Share Hub') }}</span>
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

        <!-- In-Browser HTML5 Canvas Cropping Modal -->
        <div x-show="cropperModalOpen" 
             x-cloak 
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur"
             @keydown.escape.window="closeCropper()">
            
            <div class="w-full max-w-lg bg-white rounded-3xl overflow-hidden shadow-2xl border border-stone-200 space-y-4 p-6">
                <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                    <h3 class="font-display font-bold text-base text-utsob-noir">
                        {{ __('Crop & Optimize Photo') }}
                    </h3>
                    <button type="button" @click="closeCropper()" class="text-stone-400 hover:text-stone-600 text-sm font-bold">
                        ✕
                    </button>
                </div>

                <!-- Canvas Preview Area -->
                <div class="relative w-full h-72 bg-stone-900 rounded-2xl overflow-hidden flex items-center justify-center select-none cursor-move"
                     @mousedown="startPan($event)"
                     @mousemove="doPan($event)"
                     @mouseup="endPan()"
                     @mouseleave="endPan()"
                     @touchstart="startPan($event.touches[0])"
                     @touchmove="doPan($event.touches[0])"
                     @touchend="endPan()">
                    <canvas id="cropCanvas" width="320" height="320" class="rounded-xl shadow-lg border border-white/20"></canvas>
                </div>

                <!-- Controls: Zoom & Aspect Ratio -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between text-xs text-stone-600">
                        <span>{{ __('Zoom') }}:</span>
                        <input type="range" min="1" max="3" step="0.05" x-model="cropperZoom" @input="redrawCanvas()" class="w-2/3 accent-utsob-garnet">
                        <span x-text="Math.round(cropperZoom * 100) + '%'" class="w-12 text-right font-mono font-bold"></span>
                    </div>

                    <div class="flex items-center justify-center gap-2 pt-1">
                        <button type="button" @click="setAspectRatio('1:1')" :class="cropperAspect === '1:1' ? 'bg-utsob-garnet text-utsob-gold' : 'bg-stone-100 text-stone-700'" class="px-3 py-1 rounded-lg text-xs font-semibold">1:1 Square</button>
                        <button type="button" @click="setAspectRatio('4:5')" :class="cropperAspect === '4:5' ? 'bg-utsob-garnet text-utsob-gold' : 'bg-stone-100 text-stone-700'" class="px-3 py-1 rounded-lg text-xs font-semibold">4:5 Portrait</button>
                        <button type="button" @click="setAspectRatio('16:9')" :class="cropperAspect === '16:9' ? 'bg-utsob-garnet text-utsob-gold' : 'bg-stone-100 text-stone-700'" class="px-3 py-1 rounded-lg text-xs font-semibold">16:9 Banner</button>
                    </div>
                </div>

                <!-- Action Footer -->
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-stone-100">
                    <button type="button" @click="closeCropper()" class="px-4 py-2 rounded-xl text-xs font-semibold text-stone-600 hover:bg-stone-100">
                        {{ __('Cancel') }}
                    </button>
                    <button type="button" @click="saveCroppedImage()" :disabled="cropperUploading" class="px-5 py-2 rounded-xl text-xs font-semibold bg-utsob-garnet hover:bg-utsob-garnet-dark text-utsob-gold shadow-sm flex items-center gap-1.5">
                        <template x-if="cropperUploading">
                            <span class="animate-spin w-3.5 h-3.5 border-2 border-utsob-gold border-t-transparent rounded-full"></span>
                        </template>
                        <span>{{ __('Crop & Convert to WebP') }}</span>
                    </button>
                </div>
            </div>
        </div>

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

        <!-- Share Hub Modal (Phase G) -->
        <div x-show="shareModalOpen" 
             x-cloak 
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur"
             @keydown.escape.window="shareModalOpen = false">
            <div class="w-full max-w-lg bg-white rounded-3xl overflow-hidden shadow-2xl border border-utsob-gold/40 p-6 space-y-5"
                 @click.outside="shareModalOpen = false">
                
                <!-- Modal Header -->
                <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-full bg-utsob-garnet text-utsob-gold flex items-center justify-center font-bold text-sm">উ</span>
                        <div>
                            <h3 class="font-display font-bold text-base text-utsob-noir">
                                {{ __('Celebration Share Hub') }}
                            </h3>
                            <span class="text-[10px] text-emerald-700 font-bold uppercase tracking-wider">● {{ __('Live on UTSOB Platform') }}</span>
                        </div>
                    </div>
                    <button type="button" @click="shareModalOpen = false" class="text-stone-400 hover:text-stone-600 font-bold text-sm">✕</button>
                </div>

                <!-- Event Details Brief -->
                <div class="text-center space-y-1">
                    <h4 class="font-display font-bold text-xl text-utsob-garnet" x-text="title"></h4>
                    <p class="text-xs text-stone-500 font-serif">{{ __('Your celebration is published and accessible worldwide.') }}</p>
                </div>

                <!-- One-Tap WhatsApp Share Trigger -->
                <div class="space-y-3">
                    <a :href="whatsappUrl" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs flex items-center justify-center gap-2 shadow-sm transition">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                        </svg>
                        <span>{{ __('One-Tap WhatsApp Share') }}</span>
                    </a>

                    <!-- Copy Link Input with Toast -->
                    <div class="flex items-center gap-2">
                        <input type="text" 
                               readonly 
                               :value="publicUrl" 
                               class="flex-1 px-3 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-700 font-mono select-all">
                        <button type="button"
                                @click="copyPublicLink()"
                                class="px-4 py-2 rounded-xl text-xs font-semibold bg-stone-900 hover:bg-stone-800 text-white shadow-sm transition">
                            <span x-text="shareCopied ? '✓ Copied' : '{{ __('Copy') }}'"></span>
                        </button>
                    </div>
                </div>

                <!-- QR Code & OpenGraph Card Thumbnail Row -->
                <div class="grid grid-cols-2 gap-3 pt-2 border-t border-stone-100">
                    <div class="p-3 bg-stone-50 rounded-xl text-center space-y-1.5">
                        <span class="text-[10px] font-bold text-stone-500 uppercase tracking-wider block">QR Code</span>
                        <template x-if="qrDataUri">
                            <img :src="qrDataUri" alt="QR" class="w-24 h-24 mx-auto rounded border border-stone-200">
                        </template>
                        <template x-if="qrDataUri">
                            <a :href="qrDataUri" download="invitation-qr.svg" class="text-[10px] text-utsob-garnet hover:underline block font-semibold">
                                ⬇ {{ __('Download') }}
                            </a>
                        </template>
                    </div>

                    <div class="p-3 bg-stone-50 rounded-xl text-center space-y-1.5">
                        <span class="text-[10px] font-bold text-stone-500 uppercase tracking-wider block">OpenGraph Card</span>
                        <template x-if="ogImageUrl">
                            <img :src="ogImageUrl" alt="OG Preview" class="w-full h-24 object-cover rounded border border-stone-200">
                        </template>
                        <a :href="publicUrl" target="_blank" class="text-[10px] text-utsob-garnet hover:underline block font-semibold">
                            ↗ {{ __('Visit Page') }}
                        </a>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-between pt-2 border-t border-stone-100 text-xs">
                    <button type="button" 
                            @click="unpublishCelebration()" 
                            :disabled="unpublishing"
                            class="text-rose-600 hover:text-rose-800 font-medium">
                        {{ __('Revert to Draft') }}
                    </button>
                    <button type="button" 
                            @click="shareModalOpen = false" 
                            class="px-4 py-1.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold">
                        {{ __('Done') }}
                    </button>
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
                    { label: '{{ __('4. Media & Audio') }}' },
                    { label: '{{ __('5. RSVP') }}' },
                    { label: '{{ __('6. Theme') }}' },
                    { label: '{{ __('7. Review') }}' }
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

                // Media & Ambient Audio Fields
                ambientTracks: [],
                selectedAudioId: @json($event->payload_data['ambient_audio']['id'] ?? 'shehnai-sitar-harmony'),
                selectedAudioTitle: 'Shehnai & Sitar Harmony',
                customAudioName: @json($event->payload_data['ambient_audio']['file_name'] ?? ''),
                playingTrackId: null,
                galleryPhotos: @json($event->payload_data['sections'][6]['content']['photos'] ?? []),

                // Canvas Cropper State
                cropperModalOpen: false,
                cropperUploading: false,
                cropperZoom: 1,
                cropperAspect: '1:1',
                cropImg: null,
                cropOffsetX: 0,
                cropOffsetY: 0,
                isPanning: false,
                panStartX: 0,
                panStartY: 0,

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

                // Publishing & Share Hub State (Phase G)
                eventStatus: @json($event->status ?? 'draft'),
                publishedAt: @json($event->published_at ? $event->published_at->toIso8601String() : null),
                ogImageUrl: @json($event->og_image_url ?? ''),
                publicUrl: '{{ url('/e/' . $event->slug) }}',
                whatsappUrl: '',
                qrDataUri: '',
                shareModalOpen: false,
                publishing: false,
                unpublishing: false,
                shareCopied: false,

                async init() {
                    if (this.eventStatus === 'published') {
                        this.loadShareData();
                    }
                    // Fetch ambient audio library
                    try {
                        const res = await fetch('{{ route('api.media.ambient-library') }}');
                        const data = await res.json();
                        if (data.tracks) {
                            this.ambientTracks = data.tracks;
                            const current = this.ambientTracks.find(t => t.id === this.selectedAudioId);
                            if (current) this.selectedAudioTitle = current.title;
                        }
                    } catch (e) {}

                    // Set up iframe ACK listener
                    window.addEventListener('message', (e) => {
                        if (e.data && e.data.type === 'UTSOB_FRAME_READY') {
                            this.broadcastToIframe();
                        }
                    });
                },

                // Audio Controls
                selectAmbientTrack(track) {
                    this.selectedAudioId = track.id;
                    this.selectedAudioTitle = track.title;
                    this.customAudioName = '';
                    this.onFieldChanged();
                },

                toggleAudition(track) {
                    const player = document.getElementById('auditionAudioPlayer');
                    if (this.playingTrackId === track.id) {
                        player.pause();
                        this.playingTrackId = null;
                    } else {
                        player.src = track.preview_url;
                        player.play().catch(() => {});
                        this.playingTrackId = track.id;
                    }

                    player.onended = () => {
                        this.playingTrackId = null;
                    };
                },

                async uploadCustomAudio(event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    if (file.size > 5 * 1024 * 1024) {
                        alert('{{ __('Audio file exceeds 5MB limit.') }}');
                        return;
                    }

                    const formData = new FormData();
                    formData.append('audio', file);

                    try {
                        const res = await fetch('{{ route('studio.media.upload-audio', $event->slug) }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: formData
                        });
                        const data = await res.json();
                        if (data.success && data.asset) {
                            this.customAudioName = data.asset.file_name;
                            this.selectedAudioId = 'custom';
                            this.selectedAudioTitle = data.asset.file_name;
                            this.onFieldChanged();
                        } else {
                            alert(data.message || '{{ __('Upload failed.') }}');
                        }
                    } catch (e) {
                        alert('{{ __('Upload failed.') }}');
                    }
                },

                // Photo Gallery & Cropper Controls
                onImageSelectedForCrop(event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    if (file.size > 5 * 1024 * 1024) {
                        alert('{{ __('Image file exceeds 5MB limit.') }}');
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const img = new Image();
                        img.onload = () => {
                            this.cropImg = img;
                            this.cropperZoom = 1;
                            this.cropOffsetX = 0;
                            this.cropOffsetY = 0;
                            this.cropperModalOpen = true;
                            this.$nextTick(() => this.redrawCanvas());
                        };
                        img.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                },

                setAspectRatio(aspect) {
                    this.cropperAspect = aspect;
                    this.redrawCanvas();
                },

                redrawCanvas() {
                    const canvas = document.getElementById('cropCanvas');
                    if (!canvas || !this.cropImg) return;
                    const ctx = canvas.getContext('2d');

                    let targetW = 320;
                    let targetH = 320;
                    if (this.cropperAspect === '4:5') {
                        targetW = 280;
                        targetH = 350;
                    } else if (this.cropperAspect === '16:9') {
                        targetW = 360;
                        targetH = 202;
                    }

                    canvas.width = targetW;
                    canvas.height = targetH;

                    ctx.clearRect(0, 0, canvas.width, canvas.height);

                    // Compute aspect fill
                    const scale = Math.max(targetW / this.cropImg.width, targetH / this.cropImg.height) * this.cropperZoom;
                    const drawW = this.cropImg.width * scale;
                    const drawH = this.cropImg.height * scale;

                    const x = (targetW - drawW) / 2 + this.cropOffsetX;
                    const y = (targetH - drawH) / 2 + this.cropOffsetY;

                    ctx.drawImage(this.cropImg, x, y, drawW, drawH);
                },

                startPan(e) {
                    this.isPanning = true;
                    this.panStartX = e.clientX || e.pageX;
                    this.panStartY = e.clientY || e.pageY;
                },

                doPan(e) {
                    if (!this.isPanning) return;
                    const currentX = e.clientX || e.pageX;
                    const currentY = e.clientY || e.pageY;
                    this.cropOffsetX += (currentX - this.panStartX);
                    this.cropOffsetY += (currentY - this.panStartY);
                    this.panStartX = currentX;
                    this.panStartY = currentY;
                    this.redrawCanvas();
                },

                endPan() {
                    this.isPanning = false;
                },

                closeCropper() {
                    this.cropperModalOpen = false;
                    this.cropImg = null;
                },

                saveCroppedImage() {
                    const canvas = document.getElementById('cropCanvas');
                    if (!canvas) return;

                    this.cropperUploading = true;

                    // Convert Canvas to WebP blob in-browser
                    canvas.toBlob(async (blob) => {
                        if (!blob) {
                            this.cropperUploading = false;
                            return;
                        }

                        const formData = new FormData();
                        formData.append('image', blob, 'celebration-photo.webp');

                        try {
                            const res = await fetch('{{ route('studio.media.upload-image', $event->slug) }}', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: formData
                            });

                            const data = await res.json();
                            this.cropperUploading = false;

                            if (data.success && data.asset) {
                                this.galleryPhotos.push({
                                    url: data.asset.url,
                                    title: 'Celebration Photo',
                                    id: data.asset.id
                                });
                                this.closeCropper();
                                this.onFieldChanged();
                            } else {
                                alert(data.message || '{{ __('Upload failed.') }}');
                            }
                        } catch (err) {
                            this.cropperUploading = false;
                            alert('{{ __('Upload failed.') }}');
                        }
                    }, 'image/webp', 0.85);
                },

                removePhoto(idx) {
                    const removed = this.galleryPhotos.splice(idx, 1)[0];
                    if (removed && removed.id) {
                        fetch(`/studio/{{ $event->slug }}/media/${removed.id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        }).catch(() => {});
                    }
                    this.onFieldChanged();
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
                        ambient_audio: {
                            id: this.selectedAudioId,
                            title: this.selectedAudioTitle,
                            file_name: this.customAudioName
                        },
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
                            },
                            {
                                type: 'photo_gallery',
                                order: 7,
                                enabled: this.galleryPhotos.length > 0,
                                content: {
                                    photos: this.galleryPhotos
                                }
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
                },

                // Publishing & Share Engine (Phase G)
                async publishCelebration() {
                    this.publishing = true;
                    await this.forceSave();
                    try {
                        const res = await fetch(`{{ route('studio.publish', $event->slug) }}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        });
                        const data = await res.json();
                        this.publishing = false;
                        if (res.ok && data.success) {
                            this.eventStatus = 'published';
                            this.publicUrl = data.public_url;
                            if (data.og_image_url) this.ogImageUrl = data.og_image_url;
                            await this.loadShareData();
                            this.shareModalOpen = true;
                        } else {
                            alert(data.message || '{{ __('Publishing failed.') }}');
                        }
                    } catch (err) {
                        this.publishing = false;
                        alert('{{ __('Publishing failed. Please check network connection.') }}');
                    }
                },

                async unpublishCelebration() {
                    if (!confirm('{{ __('Are you sure you want to revert this celebration to draft? Guests will no longer be able to view it.') }}')) {
                        return;
                    }
                    this.unpublishing = true;
                    try {
                        const res = await fetch(`{{ route('studio.unpublish', $event->slug) }}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        });
                        const data = await res.json();
                        this.unpublishing = false;
                        if (res.ok && data.success) {
                            this.eventStatus = 'draft';
                            this.shareModalOpen = false;
                        } else {
                            alert(data.message || '{{ __('Unpublish failed.') }}');
                        }
                    } catch (err) {
                        this.unpublishing = false;
                        alert('{{ __('Unpublish failed.') }}');
                    }
                },

                async loadShareData() {
                    try {
                        const res = await fetch(`{{ route('studio.share-data', $event->slug) }}`);
                        const data = await res.json();
                        if (data.success) {
                            this.publicUrl = data.public_url;
                            this.whatsappUrl = data.whatsapp_url;
                            this.qrDataUri = data.qr_data_uri;
                            if (data.og_image_url) this.ogImageUrl = data.og_image_url;
                        }
                    } catch (e) {}
                },

                openShareModal() {
                    this.loadShareData();
                    this.shareModalOpen = true;
                },

                copyPublicLink() {
                    const url = this.publicUrl;
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(url).then(() => {
                            this.shareCopied = true;
                            setTimeout(() => { this.shareCopied = false; }, 2500);
                        });
                    } else {
                        const tempInput = document.createElement('input');
                        tempInput.value = url;
                        document.body.appendChild(tempInput);
                        tempInput.select();
                        document.execCommand('copy');
                        document.body.removeChild(tempInput);
                        this.shareCopied = true;
                        setTimeout(() => { this.shareCopied = false; }, 2500);
                    }
                }
            };
        }
    </script>
@endsection
