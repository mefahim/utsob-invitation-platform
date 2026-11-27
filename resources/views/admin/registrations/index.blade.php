@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-utsob-gold/30">
        <div>
            <h1 class="text-2xl sm:text-3xl font-display font-bold text-utsob-garnet">
                Registration Review Queue
            </h1>
            <p class="text-xs sm:text-sm text-utsob-noir/70 font-serif">
                নতুন আবেদনকারী পর্যালোচনার প্রশাসনিক নিয়ন্ত্রণ কক্ষ
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-utsob-garnet/10 text-utsob-garnet border border-utsob-garnet/20">
                Super Admin Access
            </span>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-xs text-emerald-800 font-medium">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- Status Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2">
        <a href="{{ route('admin.registrations.index', ['status' => 'pending']) }}"
           class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $currentStatus === 'pending' ? 'bg-amber-600 text-white shadow' : 'bg-white text-utsob-noir/70 hover:bg-amber-50 border border-gray-200' }}">
            Pending Review ({{ $counts['pending'] }})
        </a>
        <a href="{{ route('admin.registrations.index', ['status' => 'approved']) }}"
           class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $currentStatus === 'approved' ? 'bg-emerald-700 text-white shadow' : 'bg-white text-utsob-noir/70 hover:bg-emerald-50 border border-gray-200' }}">
            Approved ({{ $counts['approved'] }})
        </a>
        <a href="{{ route('admin.registrations.index', ['status' => 'rejected']) }}"
           class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $currentStatus === 'rejected' ? 'bg-red-700 text-white shadow' : 'bg-white text-utsob-noir/70 hover:bg-red-50 border border-gray-200' }}">
            Rejected ({{ $counts['rejected'] }})
        </a>
        <a href="{{ route('admin.registrations.index', ['status' => 'suspended']) }}"
           class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $currentStatus === 'suspended' ? 'bg-gray-800 text-white shadow' : 'bg-white text-utsob-noir/70 hover:bg-gray-100 border border-gray-200' }}">
            Suspended ({{ $counts['suspended'] }})
        </a>
        <a href="{{ route('admin.registrations.index', ['status' => 'all']) }}"
           class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $currentStatus === 'all' ? 'bg-utsob-garnet text-utsob-gold shadow' : 'bg-white text-utsob-noir/70 hover:bg-gray-100 border border-gray-200' }}">
            All Users
        </a>
    </div>

    <!-- Users Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-utsob-gold/20 overflow-hidden">
        @if($users->isEmpty())
            <div class="p-12 text-center text-xs text-utsob-noir/60">
                No users found matching the filter "{{ $currentStatus }}".
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-utsob-cream border-b border-utsob-gold/20 text-utsob-noir/70 uppercase tracking-wider font-semibold">
                            <th class="p-4">Applicant</th>
                            <th class="p-4">Contact</th>
                            <th class="p-4">Email Status</th>
                            <th class="p-4">Account Status</th>
                            <th class="p-4">Applied At</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $user)
                            <tr class="hover:bg-utsob-cream/30 transition">
                                <td class="p-4">
                                    <div class="font-semibold text-utsob-noir text-sm">{{ $user->name }}</div>
                                    <div class="text-gray-400 text-[11px] font-mono">Role: {{ $user->role }}</div>
                                </td>
                                <td class="p-4">
                                    <div>{{ $user->email }}</div>
                                    <div class="text-gray-400">{{ $user->phone ?? '—' }}</div>
                                </td>
                                <td class="p-4">
                                    @if($user->hasVerifiedEmail())
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-100 text-emerald-800">
                                            ✓ Verified
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-amber-100 text-amber-800">
                                            Unverified
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    @if($user->isApproved())
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                            Approved
                                        </span>
                                    @elseif($user->isPending())
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                            Pending
                                        </span>
                                    @elseif($user->isRejected())
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-red-100 text-red-800" title="{{ $user->rejection_reason }}">
                                            Rejected
                                        </span>
                                    @elseif($user->isSuspended())
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-gray-200 text-gray-800" title="{{ $user->rejection_reason }}">
                                            Suspended
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 text-gray-500 whitespace-nowrap">
                                    {{ $user->created_at->format('M d, Y H:i') }}
                                </td>
                                <td class="p-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if(!$user->isApproved())
                                            <form method="POST" action="{{ route('admin.registrations.approve', $user) }}">
                                                @csrf
                                                <button type="submit"
                                                        class="px-3 py-1 rounded-lg text-[11px] font-semibold text-white bg-emerald-700 hover:bg-emerald-800 shadow-sm transition">
                                                    Approve
                                                </button>
                                            </form>
                                        @endif

                                        @if(!$user->isRejected() && !$user->isSuspended())
                                            <button type="button"
                                                    onclick="document.getElementById('reject-form-{{ $user->id }}').classList.toggle('hidden')"
                                                    class="px-2.5 py-1 rounded-lg text-[11px] font-semibold text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 transition">
                                                Reject
                                            </button>
                                        @endif

                                        @if($user->isApproved())
                                            <button type="button"
                                                    onclick="document.getElementById('suspend-form-{{ $user->id }}').classList.toggle('hidden')"
                                                    class="px-2.5 py-1 rounded-lg text-[11px] font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 border border-gray-300 transition">
                                                Suspend
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Inline Reject Dropdown Form -->
                                    <div id="reject-form-{{ $user->id }}" class="hidden mt-2 p-3 bg-red-50 rounded-lg border border-red-200 text-left">
                                        <form method="POST" action="{{ route('admin.registrations.reject', $user) }}">
                                            @csrf
                                            <label class="block text-[10px] font-bold text-red-800 uppercase mb-1">Rejection Reason</label>
                                            <input type="text" name="rejection_reason" required placeholder="e.g. Incomplete verification details"
                                                   class="w-full px-2 py-1 text-xs border rounded mb-2">
                                            <div class="flex justify-end gap-1">
                                                <button type="button" onclick="document.getElementById('reject-form-{{ $user->id }}').classList.add('hidden')"
                                                        class="px-2 py-0.5 text-[10px] text-gray-600">Cancel</button>
                                                <button type="submit" class="px-3 py-0.5 text-[10px] font-semibold bg-red-600 text-white rounded">Confirm Reject</button>
                                            </div>
                                        </form>
                                    </div>

                                    <!-- Inline Suspend Dropdown Form -->
                                    <div id="suspend-form-{{ $user->id }}" class="hidden mt-2 p-3 bg-gray-100 rounded-lg border border-gray-300 text-left">
                                        <form method="POST" action="{{ route('admin.registrations.suspend', $user) }}">
                                            @csrf
                                            <label class="block text-[10px] font-bold text-gray-800 uppercase mb-1">Suspension Reason</label>
                                            <input type="text" name="suspension_reason" required placeholder="e.g. Terms of Service violation"
                                                   class="w-full px-2 py-1 text-xs border rounded mb-2">
                                            <div class="flex justify-end gap-1">
                                                <button type="button" onclick="document.getElementById('suspend-form-{{ $user->id }}').classList.add('hidden')"
                                                        class="px-2 py-0.5 text-[10px] text-gray-600">Cancel</button>
                                                <button type="submit" class="px-3 py-0.5 text-[10px] font-semibold bg-gray-800 text-white rounded">Confirm Suspend</button>
                                            </div>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
