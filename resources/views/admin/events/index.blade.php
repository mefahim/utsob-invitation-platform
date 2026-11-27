@extends('layouts.admin')

@section('title', 'Invitation Moderation')
@section('admin_title', 'Invitation Feed & Content Moderation')
@section('admin_subtitle', 'প্ল্যাটফর্মের সকল ডিজিটাল আমন্ত্রণপত্র পর্যবেক্ষণ, লিংক পরীক্ষা ও স্বতন্ত্র ইভেন্ট স্থগিতকরণ')

@section('admin_content')
<div class="space-y-6">
    <!-- Controls: Search & Status Filters -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Status Tabs -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs font-semibold">
            <a href="{{ route('admin.events.index', ['status' => 'all', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl whitespace-nowrap transition {{ $currentStatus === 'all' ? 'bg-utsob-garnet text-utsob-gold shadow-sm' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}">
                All ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.events.index', ['status' => 'published', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl whitespace-nowrap transition {{ $currentStatus === 'published' ? 'bg-emerald-700 text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-emerald-50 border border-gray-200' }}">
                Published ({{ $counts['published'] }})
            </a>
            <a href="{{ route('admin.events.index', ['status' => 'draft', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl whitespace-nowrap transition {{ $currentStatus === 'draft' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-amber-50 border border-gray-200' }}">
                Drafts ({{ $counts['draft'] }})
            </a>
            <a href="{{ route('admin.events.index', ['status' => 'suspended', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl whitespace-nowrap transition {{ $currentStatus === 'suspended' ? 'bg-red-800 text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-red-50 border border-gray-200' }}">
                Suspended ({{ $counts['suspended'] }})
            </a>
        </div>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('admin.events.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $currentStatus }}">
            <div class="relative">
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Search title, slug, creator..."
                       class="w-64 sm:w-80 px-3.5 py-1.5 rounded-xl text-xs border border-gray-300 focus:ring-1 focus:ring-utsob-gold focus:border-utsob-garnet shadow-sm" />
                @if($search)
                    <a href="{{ route('admin.events.index', ['status' => $currentStatus]) }}" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-xs">✕</a>
                @endif
            </div>
            <button type="submit" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark transition">
                Search
            </button>
        </form>
    </div>

    <!-- Events Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-utsob-gold/20 overflow-hidden">
        @if($events->isEmpty())
            <div class="p-12 text-center text-xs text-gray-400">
                No celebrations found matching the filter.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-utsob-cream/60 border-b border-utsob-gold/20 text-utsob-noir/70 uppercase tracking-wider font-semibold">
                            <th class="p-4">Celebration / Title</th>
                            <th class="p-4">Creator</th>
                            <th class="p-4">Template</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">RSVPs / Wishes</th>
                            <th class="p-4">Created Date</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($events as $event)
                            <tr class="hover:bg-utsob-cream/20 transition">
                                <td class="p-4">
                                    <div class="font-semibold text-utsob-noir text-sm">{{ $event->title }}</div>
                                    <div class="text-utsob-garnet font-mono text-[11px] flex items-center gap-1.5 mt-0.5">
                                        <span>/e/{{ $event->slug }}</span>
                                        @if($event->isPublished())
                                            <a href="{{ route('events.public', $event->slug) }}" target="_blank" class="text-blue-600 hover:underline inline-flex items-center gap-0.5">
                                                ↗ Open
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                <td class="p-4">
                                    <div class="font-medium text-utsob-noir">{{ $event->user?->name ?? 'Unknown' }}</div>
                                    <div class="text-gray-400 font-mono text-[10px]">{{ $event->user?->email }}</div>
                                </td>
                                <td class="p-4">
                                    <span class="font-mono text-gray-700 bg-gray-100 px-2 py-0.5 rounded text-[11px]">
                                        {{ $event->template?->name ?? 'Custom' }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    @if($event->isPublished())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                            ✓ Published
                                        </span>
                                    @elseif($event->status === 'draft')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                            ✏️ Draft
                                        </span>
                                    @elseif($event->isSuspended())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-800">
                                            ⛔ Suspended
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 font-mono">
                                    <div class="text-xs font-semibold">{{ $event->rsvps_count }} RSVPs</div>
                                    <div class="text-[10px] text-gray-400">{{ $event->guestbook_entries_count }} wishes</div>
                                </td>
                                <td class="p-4 text-gray-400 text-[11px]">
                                    {{ $event->created_at->format('M j, Y') }}
                                </td>
                                <td class="p-4 text-right">
                                    <div class="inline-flex items-center gap-1.5 justify-end">
                                        @if($event->isSuspended())
                                            <form method="POST" action="{{ route('admin.events.restore', $event) }}">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white transition shadow-sm">
                                                    Restore
                                                </button>
                                            </form>
                                        @else
                                            <!-- Suspend Event Trigger (Alpine Modal) -->
                                            <div x-data="{ open: false }" class="relative inline-block text-left">
                                                <button @click="open = true" type="button" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 transition">
                                                    Suspend
                                                </button>

                                                <!-- Suspend Modal -->
                                                <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
                                                    <div @click.away="open = false" class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl text-left space-y-4">
                                                        <h4 class="text-sm font-bold text-red-700">Suspend Invitation: {{ $event->title }}</h4>
                                                        <p class="text-xs text-gray-600">
                                                            Suspending this event will immediately make its public URL inaccessible to recipients. The creator's other events and account status will remain unaffected.
                                                        </p>
                                                        <form method="POST" action="{{ route('admin.events.suspend', $event) }}" class="space-y-3">
                                                            @csrf
                                                            <div>
                                                                <label class="block text-[11px] font-semibold text-gray-700 mb-1">Reason for Event Suspension *</label>
                                                                <textarea name="suspension_reason" required rows="3" placeholder="Provide moderation rationale..." class="w-full text-xs p-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-red-500"></textarea>
                                                            </div>
                                                            <div class="flex justify-end gap-2 pt-2">
                                                                <button @click="open = false" type="button" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700">Cancel</button>
                                                                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-700 hover:bg-red-800 text-white">Confirm Suspension</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t border-gray-100">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
