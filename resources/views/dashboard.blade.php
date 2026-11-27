@extends('layouts.app')

@section('title', 'Creator Dashboard')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-utsob-garnet to-utsob-garnet-dark rounded-3xl p-6 sm:p-8 text-utsob-cream shadow-xl border border-utsob-gold/30 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="inline-block px-3 py-0.5 rounded-full text-[11px] font-semibold bg-utsob-gold/20 text-utsob-gold border border-utsob-gold/40">
                    ✓ Account Approved &amp; Active
                </span>
                <span class="text-xs text-utsob-cream/60 font-mono">Role: Creator</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-display font-bold text-white">
                Welcome back, {{ $user->name }}!
            </h1>
            <p class="text-xs sm:text-sm text-utsob-cream/80 mt-1 font-serif">
                আপনার বিশেষ মুহূর্তগুলোকে সাজিয়ে তুলুন অনবদ্য ডিজিটাল আমন্ত্রণে
            </p>
        </div>

        <div class="flex items-center gap-3">
            @if($user->isAdmin())
                <a href="{{ route('admin.dashboard') }}"
                   class="px-4 py-2 rounded-xl text-xs font-semibold text-utsob-garnet bg-white hover:bg-utsob-cream transition shadow">
                    Admin Portal
                </a>
            @endif
            <a href="{{ route('studio.create') }}"
               class="px-5 py-2.5 rounded-xl text-xs font-semibold text-utsob-garnet bg-utsob-gold hover:bg-yellow-400 transition shadow border border-utsob-gold flex items-center gap-1.5">
                <span>+</span> Create Celebration
            </a>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-6 rounded-2xl border border-utsob-gold/20 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-utsob-noir/60">Active Celebrations</span>
                <span class="text-base">💌</span>
            </div>
            <span class="text-3xl font-display font-bold text-utsob-garnet font-mono">{{ $stats['published_events'] }}</span>
            <span class="text-[11px] text-utsob-noir/50 mt-1">Live invitations accepting RSVPs ({{ $stats['draft_events'] }} drafts)</span>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-utsob-gold/20 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-emerald-700 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-emerald-800">Confirmed Headcount</span>
                <span class="text-base">🍽️</span>
            </div>
            <span class="text-3xl font-display font-bold text-emerald-900 font-mono">{{ number_format($stats['total_headcount']) }}</span>
            <span class="text-[11px] text-emerald-700/80 mt-1">{{ number_format($stats['total_confirmed_rsvps']) }} accepting parties</span>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-utsob-gold/20 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-utsob-noir/60">Total Page Views</span>
                <span class="text-base">👁️</span>
            </div>
            <span class="text-3xl font-display font-bold text-utsob-noir font-mono">{{ number_format($stats['total_views']) }}</span>
            <span class="text-[11px] text-utsob-noir/50 mt-1">Across all your celebration links</span>
        </div>
    </div>

    <!-- My Celebrations Section -->
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-utsob-gold/20 shadow-sm space-y-6">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div>
                <h2 class="text-lg font-display font-bold text-utsob-garnet">
                    My Celebrations
                </h2>
                <p class="text-xs text-utsob-noir/60">Manage your published and draft invitation microsites</p>
            </div>
            <span class="text-xs font-mono font-semibold text-gray-500">{{ $events->count() }} total</span>
        </div>

        @if($events->isEmpty())
            <div class="py-12 text-center flex flex-col items-center justify-center">
                <div class="w-16 h-16 rounded-full bg-utsob-garnet/5 flex items-center justify-center text-utsob-garnet mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-utsob-noir">No celebrations created yet</h3>
                <p class="text-xs text-utsob-noir/60 max-w-sm mt-1 mb-4">
                    Choose an exquisite template from our catalog to begin personalizing your interactive celebration invitation.
                </p>
                <div class="flex items-center gap-3">
                    <a href="{{ route('templates.index') }}" class="px-4 py-2 rounded-xl text-xs font-semibold text-utsob-gold bg-utsob-garnet hover:bg-utsob-garnet-dark transition border border-utsob-gold/30">
                        Browse Templates
                    </a>
                    <a href="{{ route('studio.create') }}" class="px-4 py-2 rounded-xl text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 transition">
                        Quick Start Studio
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($events as $event)
                    <div class="p-5 rounded-2xl border border-gray-200 bg-white hover:border-utsob-gold/60 transition shadow-sm hover:shadow-md flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="text-[11px] font-mono font-medium text-gray-500 bg-gray-100 px-2 py-0.5 rounded">
                                    {{ $event->template?->name ?? 'Custom Template' }}
                                </span>
                                @if($event->isPublished())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                        ✓ Published
                                    </span>
                                @elseif($event->status === 'draft')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-100 text-amber-800">
                                        ✏️ Draft
                                    </span>
                                @elseif($event->isSuspended())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-red-100 text-red-800">
                                        ⛔ Suspended
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-base font-bold text-utsob-noir">
                                {{ $event->title }}
                            </h3>

                            <div class="text-xs text-utsob-garnet font-mono mt-1">
                                /e/{{ $event->slug }}
                            </div>

                            @if($event->primary_date)
                                <div class="text-xs text-gray-500 mt-2 flex items-center gap-1.5">
                                    <span>📅</span>
                                    <span>{{ $event->primary_date->format('M j, Y • g:i A') }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Stats Bar -->
                        <div class="grid grid-cols-3 gap-2 py-2.5 px-3 rounded-xl bg-gray-50 text-center font-mono text-xs border border-gray-100">
                            <div>
                                <span class="text-[10px] text-gray-400 block uppercase">RSVPs</span>
                                <span class="font-bold text-utsob-noir">{{ $event->rsvps_count }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-gray-400 block uppercase">Wishes</span>
                                <span class="font-bold text-utsob-noir">{{ $event->guestbook_entries_count }}</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-gray-400 block uppercase">Views</span>
                                <span class="font-bold text-utsob-noir">{{ $event->view_count }}</span>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-between pt-2 border-t border-gray-100 gap-2">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('studio.edit', $event->slug) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark transition">
                                    Studio Editor
                                </a>
                                <a href="{{ route('studio.rsvps.index', $event->slug) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 transition">
                                    RSVP Roster
                                </a>
                            </div>

                            @if($event->isPublished())
                                <a href="{{ route('events.public', $event->slug) }}" target="_blank" class="text-xs text-blue-600 hover:underline font-medium inline-flex items-center gap-1">
                                    <span>Live Link</span> ↗
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Recent Activity Section (if any RSVPs exist) -->
    @if(!$recentRsvps->isEmpty())
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-utsob-gold/20 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-utsob-garnet flex items-center gap-2 border-b border-gray-100 pb-3">
                <span>🎟️</span> Recent Guest RSVPs
            </h3>

            <div class="divide-y divide-gray-100">
                @foreach($recentRsvps as $rsvp)
                    <div class="py-3 flex items-center justify-between gap-4">
                        <div class="space-y-0.5">
                            <div class="text-xs font-semibold text-utsob-noir flex items-center gap-2">
                                <span>{{ $rsvp->guest_name }}</span>
                                @if($rsvp->isAttending())
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-800">Attending ({{ $rsvp->total_headcount }})</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-100 text-gray-700">Declined</span>
                                @endif
                            </div>
                            <div class="text-[11px] text-gray-400 font-serif">
                                Event: <strong>{{ $rsvp->event?->title }}</strong>
                                @if($rsvp->guest_wish)
                                    — "{{ Str::limit($rsvp->guest_wish, 50) }}"
                                @endif
                            </div>
                        </div>
                        <span class="text-[10px] font-mono text-gray-400 whitespace-nowrap">{{ $rsvp->created_at->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
