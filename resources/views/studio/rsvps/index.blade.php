@extends('layouts.app')

@section('title', 'RSVP Manager: ' . $event->title)

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <!-- Header Breadcrumbs & Controls -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-utsob-gold/30">
        <div>
            <div class="flex items-center gap-2 text-xs text-gray-500 font-mono mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-utsob-garnet">Dashboard</a>
                <span>/</span>
                <a href="{{ route('studio.edit', $event->slug) }}" class="hover:text-utsob-garnet">{{ $event->title }}</a>
                <span>/</span>
                <span class="text-utsob-garnet font-semibold">RSVP Roster</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-display font-bold text-utsob-garnet">
                Guest Attendance &amp; Headcount
            </h1>
            <p class="text-xs sm:text-sm text-utsob-noir/70 font-serif">
                {{ $event->title }} — ক্যাটারিং পরিকল্পনা ও অতিথি তালিকা ব্যবস্থাপনা
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            @if($event->isPublished())
                <a href="{{ route('events.public', $event->slug) }}" target="_blank" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 transition shadow-sm">
                    ↗ View Microsite
                </a>
            @endif
            <a href="{{ route('studio.edit', $event->slug) }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 transition">
                ← Studio Editor
            </a>
            <a href="{{ route('studio.rsvps.export', $event->slug) }}" class="px-4 py-2 rounded-xl text-xs font-semibold bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark transition shadow-sm flex items-center gap-1.5">
                <span>📥</span> Export to CSV
            </a>
        </div>
    </div>

    <!-- Summary KPI Counter Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <!-- Confirmed Headcount -->
        <div class="p-5 bg-emerald-50 rounded-2xl border border-emerald-200 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-emerald-800 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Total Headcount</span>
                <span class="text-base">🍽️</span>
            </div>
            <div class="text-3xl font-bold font-mono text-emerald-950">{{ number_format($stats['total_headcount']) }}</div>
            <div class="text-[11px] text-emerald-700 font-medium mt-1">Confirmed for catering</div>
        </div>

        <!-- Confirmed Parties -->
        <div class="p-5 bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Confirmed RSVPs</span>
                <span class="text-base">✅</span>
            </div>
            <div class="text-3xl font-bold font-mono text-utsob-noir">{{ number_format($stats['confirmed_rsvps']) }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Accepting invitations</div>
        </div>

        <!-- Declined -->
        <div class="p-5 bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Declined</span>
                <span class="text-base">❌</span>
            </div>
            <div class="text-3xl font-bold font-mono text-gray-700">{{ number_format($stats['declined_rsvps']) }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Regretfully declined</div>
        </div>

        <!-- Guestbook Wishes -->
        <div class="p-5 bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Guestbook Wishes</span>
                <span class="text-base">💌</span>
            </div>
            <div class="text-3xl font-bold font-mono text-utsob-noir">{{ number_format($stats['guestbook_wishes']) }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Heartfelt messages</div>
        </div>
    </div>

    <!-- Search & Filter Controls -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Status Tabs -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs font-semibold">
            <a href="{{ route('studio.rsvps.index', ['event' => $event->slug, 'status' => 'all', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl whitespace-nowrap transition {{ $currentStatus === 'all' ? 'bg-utsob-garnet text-utsob-gold shadow-sm' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}">
                All Responses ({{ $stats['total_responses'] }})
            </a>
            <a href="{{ route('studio.rsvps.index', ['event' => $event->slug, 'status' => 'attending', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl whitespace-nowrap transition {{ $currentStatus === 'attending' ? 'bg-emerald-700 text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-emerald-50 border border-gray-200' }}">
                Attending ({{ $stats['confirmed_rsvps'] }})
            </a>
            <a href="{{ route('studio.rsvps.index', ['event' => $event->slug, 'status' => 'declined', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl whitespace-nowrap transition {{ $currentStatus === 'declined' ? 'bg-gray-800 text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}">
                Declined ({{ $stats['declined_rsvps'] }})
            </a>
        </div>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('studio.rsvps.index', $event->slug) }}" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $currentStatus }}">
            <div class="relative">
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Search guest name, phone, notes..."
                       class="w-64 sm:w-80 px-3.5 py-1.5 rounded-xl text-xs border border-gray-300 focus:ring-1 focus:ring-utsob-gold focus:border-utsob-garnet shadow-sm" />
                @if($search)
                    <a href="{{ route('studio.rsvps.index', ['event' => $event->slug, 'status' => $currentStatus]) }}" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-xs">✕</a>
                @endif
            </div>
            <button type="submit" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark transition">
                Search
            </button>
        </form>
    </div>

    <!-- RSVP Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-utsob-gold/20 overflow-hidden">
        @if($rsvps->isEmpty())
            <div class="p-12 text-center text-xs text-gray-400">
                No RSVP responses found matching your criteria.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-utsob-cream/60 border-b border-utsob-gold/20 text-utsob-noir/70 uppercase tracking-wider font-semibold">
                            <th class="p-4">Guest</th>
                            <th class="p-4">Contact</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Headcount</th>
                            <th class="p-4">Dietary Notes &amp; Wishes</th>
                            <th class="p-4 text-right">Submitted</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($rsvps as $rsvp)
                            <tr class="hover:bg-utsob-cream/20 transition">
                                <td class="p-4">
                                    <div class="font-semibold text-utsob-noir text-sm">{{ $rsvp->guest_name }}</div>
                                </td>
                                <td class="p-4">
                                    <div class="font-mono text-gray-700">{{ $rsvp->guest_phone ?? '—' }}</div>
                                    <div class="font-mono text-gray-400 text-[10px]">{{ $rsvp->guest_email ?? '—' }}</div>
                                </td>
                                <td class="p-4">
                                    @if($rsvp->isAttending())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                            ✓ Attending
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gray-100 text-gray-700">
                                            ✕ Declined
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 font-mono font-bold text-sm text-utsob-noir">
                                    {{ $rsvp->isAttending() ? $rsvp->total_headcount : '—' }}
                                </td>
                                <td class="p-4 max-w-xs">
                                    @if($rsvp->dietary_notes)
                                        <div class="text-[11px] text-gray-700 font-medium">Dietary: {{ $rsvp->dietary_notes }}</div>
                                    @endif
                                    @if($rsvp->guest_wish)
                                        <div class="text-[11px] text-gray-500 italic mt-0.5">"{{ $rsvp->guest_wish }}"</div>
                                    @endif
                                    @if(!$rsvp->dietary_notes && !$rsvp->guest_wish)
                                        <span class="text-gray-300">—</span>
                                    @endif
                                </td>
                                <td class="p-4 text-right text-gray-400 font-mono text-[11px] whitespace-nowrap">
                                    {{ $rsvp->created_at->format('M j, Y H:i') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t border-gray-100">
                {{ $rsvps->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
