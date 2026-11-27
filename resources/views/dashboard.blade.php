@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-utsob-garnet to-utsob-garnet-dark rounded-2xl p-6 sm:p-8 text-utsob-cream shadow-xl border border-utsob-gold/30 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-semibold bg-utsob-gold/20 text-utsob-gold border border-utsob-gold/40 mb-2">
                ✓ Account Approved & Active
            </span>
            <h1 class="text-2xl sm:text-3xl font-display font-bold text-white">
                Welcome back, {{ auth()->user()->name }}!
            </h1>
            <p class="text-xs sm:text-sm text-utsob-cream/80 mt-1 font-serif">
                আপনার বিশেষ মুহূর্তগুলোকে সাজিয়ে তুলুন অনবদ্য ডিজিটাল আমন্ত্রণে
            </p>
        </div>

        <div class="flex items-center gap-3">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.registrations.index') }}"
                   class="px-4 py-2 rounded-xl text-xs font-semibold text-utsob-garnet bg-white hover:bg-utsob-cream transition shadow">
                    Admin Queue
                </a>
            @endif
            <a href="#"
               class="px-5 py-2.5 rounded-xl text-xs font-semibold text-utsob-garnet bg-utsob-gold hover:bg-yellow-400 transition shadow border border-utsob-gold">
                + Create Celebration
            </a>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl border border-utsob-gold/20 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-utsob-noir/60 block">Active Celebrations</span>
            <span class="text-3xl font-display font-bold text-utsob-garnet mt-2 block">0</span>
            <span class="text-[11px] text-utsob-noir/50 mt-1 block">Live invitations accepting RSVPs</span>
        </div>
        <div class="bg-white p-5 rounded-xl border border-utsob-gold/20 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-utsob-noir/60 block">Confirmed Guests</span>
            <span class="text-3xl font-display font-bold text-utsob-emerald mt-2 block">0</span>
            <span class="text-[11px] text-utsob-noir/50 mt-1 block">Total confirmed RSVP headcount</span>
        </div>
        <div class="bg-white p-5 rounded-xl border border-utsob-gold/20 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-utsob-noir/60 block">Total Views</span>
            <span class="text-3xl font-display font-bold text-utsob-noir mt-2 block">0</span>
            <span class="text-[11px] text-utsob-noir/50 mt-1 block">Invitation visits & interactions</span>
        </div>
    </div>

    <!-- Active Events Section -->
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-utsob-gold/20 shadow-sm">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <h2 class="text-lg font-display font-bold text-utsob-garnet">
                My Celebrations
            </h2>
            <span class="text-xs text-utsob-noir/60">0 celebrations found</span>
        </div>

        <div class="py-12 text-center flex flex-col items-center justify-center">
            <div class="w-16 h-16 rounded-full bg-utsob-garnet/5 flex items-center justify-center text-utsob-garnet mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
            </div>
            <h3 class="text-base font-semibold text-utsob-noir">No celebrations created yet</h3>
            <p class="text-xs text-utsob-noir/60 max-w-sm mt-1 mb-4">
                Choose a template from our curated catalog to begin customizing your interactive invitation.
            </p>
            <a href="#" class="px-4 py-2 rounded-xl text-xs font-semibold text-utsob-gold bg-utsob-garnet hover:bg-utsob-garnet-dark transition border border-utsob-gold/30">
                Browse Templates
            </a>
        </div>
    </div>
</div>
@endsection
