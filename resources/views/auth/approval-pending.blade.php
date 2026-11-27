@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-lg w-full space-y-6 bg-white/90 backdrop-blur p-8 sm:p-10 rounded-2xl shadow-2xl border border-utsob-gold/40 text-center">
        <!-- Wax Seal & Envelope Decorative Graphic -->
        <div class="mx-auto w-24 h-24 rounded-full bg-gradient-to-br from-utsob-garnet to-utsob-garnet-dark flex items-center justify-center shadow-lg border-2 border-utsob-gold/60 relative">
            <svg class="w-12 h-12 text-utsob-gold animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <span class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-utsob-gold text-utsob-garnet font-display font-bold text-xs flex items-center justify-center shadow border border-white">
                উৎ
            </span>
        </div>

        <div>
            <h1 class="text-2xl sm:text-3xl font-display font-bold text-utsob-garnet">
                Your Account Application is Under Review
            </h1>
            <p class="mt-2 text-sm text-utsob-noir/70 font-serif">
                আপনার অ্যাকাউন্ট আবেদনটি আমাদের টিম সক্রিয়ভাবে পর্যালোচনা করছে
            </p>
        </div>

        <!-- Badges Grid: Email Verification & Approval Status -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 py-2">
            <!-- Email Verification Status -->
            <div class="p-3.5 rounded-xl border {{ auth()->user()?->hasVerifiedEmail() ? 'bg-emerald-50/80 border-emerald-300 text-emerald-800' : 'bg-amber-50/80 border-amber-300 text-amber-800' }} flex flex-col items-center justify-center gap-1">
                <span class="text-[10px] uppercase font-bold tracking-wider opacity-70">Email Verification</span>
                @if(auth()->user()?->hasVerifiedEmail())
                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700">
                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Email: Verified
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-amber-700">
                        <svg class="w-4 h-4 text-amber-500 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        Pending Verification
                    </span>
                @endif
            </div>

            <!-- Review Status Badge -->
            <div class="p-3.5 rounded-xl border bg-amber-50/80 border-amber-300 text-amber-800 flex flex-col items-center justify-center gap-1">
                <span class="text-[10px] uppercase font-bold tracking-wider opacity-70">Review Status</span>
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-amber-700">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                    Status: Pending Review
                </span>
            </div>
        </div>

        @if (session('status') === 'verification-link-sent')
            <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">
                A fresh verification link has been sent to your email address.
            </div>
        @elseif (session('status') === 'verified')
            <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">
                Your email address has been successfully verified! Our team is reviewing your account.
            </div>
        @endif

        <p class="text-xs sm:text-sm text-utsob-noir/70 leading-relaxed text-justify sm:text-center">
            Our administration team reviews every creator account to maintain high platform standards and ensure a spam-free celebration community. You will receive an email notification as soon as your account is approved (typically within 12 hours).
        </p>

        <!-- Action Items -->
        <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3">
            <button onclick="window.location.reload()"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold text-utsob-garnet bg-utsob-gold/20 hover:bg-utsob-gold/30 border border-utsob-gold/50 transition">
                Refresh Status
            </button>

            @if(auth()->user() && ! auth()->user()->hasVerifiedEmail())
                <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit"
                            class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold text-utsob-gold bg-utsob-garnet hover:bg-utsob-garnet-dark border border-utsob-gold/40 transition">
                        Resend Verification Email
                    </button>
                </form>
            @endif

            <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                @csrf
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold text-utsob-noir/70 hover:text-red-700 border border-gray-200 hover:border-red-200 transition">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
