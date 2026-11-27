@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <!-- Admin Portal Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-utsob-gold/30">
        <div>
            <div class="flex items-center gap-2 flex-wrap">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-[11px] font-mono tracking-widest uppercase text-utsob-garnet font-bold">UTSOB Governance Control Plane</span>
                @if(auth()->user()?->isSuperAdmin())
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-utsob-garnet text-utsob-gold uppercase">Superadmin</span>
                @else
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-600 text-white uppercase">Admin</span>
                @endif
                <span class="px-2 py-0.5 rounded text-[10px] font-mono bg-emerald-100 text-emerald-800 border border-emerald-300">
                    TOTP MFA Active
                </span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-display font-bold text-utsob-garnet mt-1">
                @yield('admin_title', 'Administration Suite')
            </h1>
            <p class="text-xs sm:text-sm text-utsob-noir/70 font-serif">
                @yield('admin_subtitle', 'প্ল্যাটফর্ম পরিচালনা, নিরাপত্তা পর্যবেক্ষণ ও ব্যবহারকারী যাচাইকরণ কন্ট্রোল প্যানেল')
            </p>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-xs text-gray-500 font-mono hidden sm:inline">User: <strong>{{ auth()->user()?->email }}</strong></span>
            <form method="POST" action="{{ route('admin.mfa.lock') }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 transition" title="Lock Admin Session">
                    🔒 Lock MFA
                </button>
            </form>
        </div>
    </div>

    <!-- Admin Navigation Tabs -->
    <div class="flex items-center gap-1 overflow-x-auto pb-2 border-b border-gray-200 text-xs font-semibold">
        <a href="{{ route('admin.dashboard') }}"
           class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ request()->routeIs('admin.dashboard') ? 'bg-utsob-garnet text-utsob-gold shadow-sm' : 'text-utsob-noir/70 hover:bg-gray-100' }}">
            📊 Overview
        </a>
        <a href="{{ route('admin.registrations.index') }}"
           class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ request()->routeIs('admin.registrations*') ? 'bg-utsob-garnet text-utsob-gold shadow-sm' : 'text-utsob-noir/70 hover:bg-gray-100' }}">
            ⏳ Pending Requests
        </a>
        <a href="{{ route('admin.users.index') }}"
           class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ request()->routeIs('admin.users*') ? 'bg-utsob-garnet text-utsob-gold shadow-sm' : 'text-utsob-noir/70 hover:bg-gray-100' }}">
            👥 User Management
        </a>
        <a href="{{ route('admin.events.index') }}"
           class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ request()->routeIs('admin.events*') ? 'bg-utsob-garnet text-utsob-gold shadow-sm' : 'text-utsob-noir/70 hover:bg-gray-100' }}">
            💌 Invitation Moderation
        </a>
        <a href="{{ route('admin.templates.index') }}"
           class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ request()->routeIs('admin.templates*') ? 'bg-utsob-garnet text-utsob-gold shadow-sm' : 'text-utsob-noir/70 hover:bg-gray-100' }}">
            🎨 Templates
        </a>
        <a href="{{ route('admin.categories.index') }}"
           class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ request()->routeIs('admin.categories*') ? 'bg-utsob-garnet text-utsob-gold shadow-sm' : 'text-utsob-noir/70 hover:bg-gray-100' }}">
            🏷️ Categories
        </a>
        <a href="{{ route('admin.settings.index') }}"
           class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ request()->routeIs('admin.settings*') ? 'bg-utsob-garnet text-utsob-gold shadow-sm' : 'text-utsob-noir/70 hover:bg-gray-100' }}">
            ⚙️ Platform Settings
        </a>
        <a href="{{ route('admin.audit-logs.index') }}"
           class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ request()->routeIs('admin.audit-logs*') ? 'bg-utsob-garnet text-utsob-gold shadow-sm' : 'text-utsob-noir/70 hover:bg-gray-100' }}">
            📜 Audit Logs
        </a>
    </div>

    <!-- Alert Messages -->
    @if (session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-xs text-emerald-800 font-medium flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span>✓</span>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 rounded-xl bg-red-50 border border-red-300 text-xs text-red-800 font-medium flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span>⚠️</span>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    @yield('admin_content')
</div>
@endsection
