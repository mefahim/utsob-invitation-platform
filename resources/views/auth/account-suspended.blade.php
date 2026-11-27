@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6 bg-white/90 backdrop-blur p-8 rounded-2xl shadow-xl border border-red-300 text-center">
        <div class="mx-auto w-16 h-16 rounded-full bg-red-100 flex items-center justify-center text-red-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
            </svg>
        </div>

        <div>
            <h1 class="text-2xl font-display font-bold text-red-900">
                Account Suspended
            </h1>
            <p class="mt-2 text-xs text-utsob-noir/70 font-serif">
                নীতিমালা লঙ্ঘনের কারণে আপনার অ্যাকাউন্ট সাময়িকভাবে স্থগিত করা হয়েছে
            </p>
        </div>

        @if(session('reason'))
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-left text-xs text-red-800 space-y-1">
                <span class="font-semibold block uppercase tracking-wider text-[10px] text-red-700">Administrative Notice:</span>
                <p>{{ session('reason') }}</p>
            </div>
        @endif

        <p class="text-xs text-utsob-noir/70 leading-relaxed">
            All active sessions for this account have been invalidated immediately. If you wish to appeal this action, please contact our support team at
            <a href="mailto:support@utsob.com" class="font-semibold text-utsob-garnet underline">support@utsob.com</a>.
        </p>

        <div class="pt-4 flex items-center justify-center gap-3">
            <a href="{{ route('login') }}"
               class="px-5 py-2.5 rounded-xl text-xs font-semibold text-utsob-gold bg-utsob-garnet hover:bg-utsob-garnet-dark border border-utsob-gold/40 transition">
                Return to Login
            </a>
        </div>
    </div>
</div>
@endsection
