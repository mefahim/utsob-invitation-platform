@extends('layouts.admin')

@section('title', 'User Management')
@section('admin_title', 'User Management & Governance')
@section('admin_subtitle', 'প্ল্যাটফর্মের সকল ব্যবহারকারী অনুসন্ধান, স্ট্যাটাস পরিবর্তন ও অ্যাকাউন্ট পরিচালনা')

@section('admin_content')
<div class="space-y-6">
    <!-- Controls: Search & Status Filters -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Status Tabs -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs font-semibold">
            <a href="{{ route('admin.users.index', ['status' => 'all', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl whitespace-nowrap transition {{ $currentStatus === 'all' ? 'bg-utsob-garnet text-utsob-gold shadow-sm' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}">
                All ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.users.index', ['status' => 'approved', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl whitespace-nowrap transition {{ $currentStatus === 'approved' ? 'bg-emerald-700 text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-emerald-50 border border-gray-200' }}">
                Approved ({{ $counts['approved'] }})
            </a>
            <a href="{{ route('admin.users.index', ['status' => 'pending', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl whitespace-nowrap transition {{ $currentStatus === 'pending' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-amber-50 border border-gray-200' }}">
                Pending ({{ $counts['pending'] }})
            </a>
            <a href="{{ route('admin.users.index', ['status' => 'suspended', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl whitespace-nowrap transition {{ $currentStatus === 'suspended' ? 'bg-red-800 text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-red-50 border border-gray-200' }}">
                Suspended ({{ $counts['suspended'] }})
            </a>
            <a href="{{ route('admin.users.index', ['status' => 'rejected', 'q' => $search]) }}"
               class="px-3.5 py-1.5 rounded-xl whitespace-nowrap transition {{ $currentStatus === 'rejected' ? 'bg-gray-800 text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}">
                Rejected ({{ $counts['rejected'] }})
            </a>
        </div>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $currentStatus }}">
            <div class="relative">
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Search name, email, phone..."
                       class="w-64 sm:w-80 px-3.5 py-1.5 rounded-xl text-xs border border-gray-300 focus:ring-1 focus:ring-utsob-gold focus:border-utsob-garnet shadow-sm" />
                @if($search)
                    <a href="{{ route('admin.users.index', ['status' => $currentStatus]) }}" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-xs">✕</a>
                @endif
            </div>
            <button type="submit" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark transition">
                Search
            </button>
        </form>
    </div>

    <!-- Users Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-utsob-gold/20 overflow-hidden">
        @if($users->isEmpty())
            <div class="p-12 text-center text-xs text-gray-400">
                No users found matching your criteria.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-utsob-cream/60 border-b border-utsob-gold/20 text-utsob-noir/70 uppercase tracking-wider font-semibold">
                            <th class="p-4">User</th>
                            <th class="p-4">Role</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Email Verification</th>
                            <th class="p-4">Events</th>
                            <th class="p-4">Registered</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $user)
                            <tr class="hover:bg-utsob-cream/20 transition">
                                <td class="p-4">
                                    <div class="font-semibold text-utsob-noir text-sm">{{ $user->name }}</div>
                                    <div class="text-gray-500 font-mono text-[11px]">{{ $user->email }}</div>
                                    @if($user->phone)
                                        <div class="text-gray-400 text-[10px]">{{ $user->phone }}</div>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono font-bold uppercase
                                        @if($user->role === 'superadmin') bg-utsob-garnet text-utsob-gold
                                        @elseif($user->role === 'admin') bg-amber-100 text-amber-800
                                        @else bg-gray-100 text-gray-700 @endif">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    @if($user->isApproved())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                            ✓ Approved
                                        </span>
                                    @elseif($user->isPending())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                            ⏳ Pending
                                        </span>
                                    @elseif($user->isSuspended())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-800" title="{{ $user->rejection_reason }}">
                                            ⛔ Suspended
                                        </span>
                                    @elseif($user->isRejected())
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gray-200 text-gray-800" title="{{ $user->rejection_reason }}">
                                            ✕ Rejected
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    @if($user->hasVerifiedEmail())
                                        <span class="text-emerald-700 font-medium">Verified</span>
                                    @else
                                        <span class="text-gray-400">Unverified</span>
                                    @endif
                                </td>
                                <td class="p-4 font-mono font-semibold">
                                    {{ $user->events_count }}
                                </td>
                                <td class="p-4 text-gray-400 text-[11px]">
                                    {{ $user->created_at->format('M j, Y') }}
                                </td>
                                <td class="p-4 text-right">
                                    <div class="inline-flex items-center gap-1.5 justify-end">
                                        @if($user->isSuspended())
                                            <form method="POST" action="{{ route('admin.users.restore', $user) }}">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white transition shadow-sm">
                                                    Restore
                                                </button>
                                            </form>
                                        @elseif($user->isRejected())
                                            <form method="POST" action="{{ route('admin.users.reevaluate', $user) }}">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-600 hover:bg-amber-700 text-white transition shadow-sm">
                                                    Re-evaluate
                                                </button>
                                            </form>
                                        @elseif($user->isApproved() && $user->id !== auth()->id())
                                            <!-- Suspend Trigger (Alpine toggle modal) -->
                                            <div x-data="{ open: false }" class="relative inline-block text-left">
                                                <button @click="open = true" type="button" class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 transition">
                                                    Suspend
                                                </button>

                                                <!-- Suspend Reason Modal -->
                                                <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
                                                    <div @click.away="open = false" class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl text-left space-y-4">
                                                        <h4 class="text-sm font-bold text-red-700">Suspend Account: {{ $user->name }}</h4>
                                                        <p class="text-xs text-gray-600">
                                                            Suspending this user will immediately invalidate their active sessions and mark all their published invitations as suspended.
                                                        </p>
                                                        <form method="POST" action="{{ route('admin.users.suspend', $user) }}" class="space-y-3">
                                                            @csrf
                                                            <div>
                                                                <label class="block text-[11px] font-semibold text-gray-700 mb-1">Reason for Suspension *</label>
                                                                <textarea name="suspension_reason" required rows="3" placeholder="Provide clear reason for suspension..." class="w-full text-xs p-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-red-500"></textarea>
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
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
