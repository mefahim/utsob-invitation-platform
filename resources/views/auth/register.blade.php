@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white/80 backdrop-blur p-8 rounded-2xl shadow-xl border border-utsob-gold/30">
        <div class="text-center">
            <span class="inline-block p-3 rounded-full bg-utsob-garnet/10 text-utsob-garnet mb-3">
                <svg class="w-8 h-8 text-utsob-garnet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </span>
            <h2 class="text-3xl font-display font-bold text-utsob-garnet">
                Apply for Creator Access
            </h2>
            <p class="mt-2 text-sm text-utsob-noir/70 font-serif">
                নিবন্ধন করুন এবং আপনার বিশেষ উৎসব উদযাপনের আমন্ত্রণ তৈরি করুন
            </p>
        </div>

        <!-- Platform Notice Box -->
        <div class="p-4 rounded-xl bg-utsob-garnet/5 border border-utsob-gold/30 text-xs text-utsob-noir/80 leading-relaxed">
            <div class="flex items-start gap-2.5">
                <span class="text-utsob-gold font-bold text-base">✦</span>
                <div>
                    <strong class="font-semibold text-utsob-garnet block mb-1">100% Free & Curated Platform</strong>
                    UTSOB is an exclusive, free celebration platform. To maintain a spam-free, dignified community, all creator accounts are reviewed and approved by our team before studio access is granted.
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
                @foreach ($errors->all() as $error)
                    <p class="flex items-center gap-1.5">
                        <span class="font-bold">•</span> {{ $error }}
                    </p>
                @endforeach
            </div>
        @endif

        <form class="mt-6 space-y-5" action="{{ route('register') }}" method="POST">
            @csrf

            <!-- Honeypot Field (Traps Automated Spambots) -->
            <div style="display:none !important; position:absolute; left:-9999px; width:1px; height:1px;" aria-hidden="true">
                <label for="hp_account_val">Leave this field blank</label>
                <input type="text" id="hp_account_val" name="hp_account_val" tabindex="-1" autocomplete="off" value="">
            </div>

            <!-- Submission Timing Token (Enforces >= 3s Human Verification) -->
            <input type="hidden" name="form_rendered_at" value="{{ $formRenderedAt }}">

            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-utsob-noir/80 mb-1">
                    Full Name / পুরো নাম <span class="text-red-500">*</span>
                </label>
                <input id="name" name="name" type="text" required value="{{ old('name') }}"
                       class="w-full px-4 py-2.5 rounded-lg border border-utsob-gold/40 focus:ring-2 focus:ring-utsob-garnet focus:border-utsob-garnet transition text-sm bg-white"
                       placeholder="e.g. Farhan Ahmed">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-utsob-noir/80 mb-1">
                    Email Address / ইমেইল ঠিকানা <span class="text-red-500">*</span>
                </label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}"
                       class="w-full px-4 py-2.5 rounded-lg border border-utsob-gold/40 focus:ring-2 focus:ring-utsob-garnet focus:border-utsob-garnet transition text-sm bg-white"
                       placeholder="you@domain.com">
            </div>

            <div>
                <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-utsob-noir/80 mb-1">
                    Mobile Phone / মোবাইল নম্বর <span class="text-utsob-noir/40 font-normal">(Optional)</span>
                </label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}"
                       class="w-full px-4 py-2.5 rounded-lg border border-utsob-gold/40 focus:ring-2 focus:ring-utsob-garnet focus:border-utsob-garnet transition text-sm bg-white"
                       placeholder="+880 1712-345678">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-utsob-noir/80 mb-1">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <input id="password" name="password" type="password" required
                           class="w-full px-4 py-2.5 rounded-lg border border-utsob-gold/40 focus:ring-2 focus:ring-utsob-garnet focus:border-utsob-garnet transition text-sm bg-white"
                           placeholder="Min. 8 characters">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-utsob-noir/80 mb-1">
                        Confirm Password <span class="text-red-500">*</span>
                    </label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                           class="w-full px-4 py-2.5 rounded-lg border border-utsob-gold/40 focus:ring-2 focus:ring-utsob-garnet focus:border-utsob-garnet transition text-sm bg-white"
                           placeholder="Confirm password">
                </div>
            </div>

            <button type="submit"
                    class="w-full py-3 px-4 rounded-xl text-sm font-semibold tracking-wide text-utsob-gold bg-utsob-garnet hover:bg-utsob-garnet-dark border border-utsob-gold/40 shadow-md hover:shadow-lg transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-utsob-garnet">
                Submit Application for Approval
            </button>
        </form>

        <div class="text-center pt-4 border-t border-utsob-gold/20">
            <p class="text-xs text-utsob-noir/70">
                Already have an approved account?
                <a href="{{ route('login') }}" class="font-semibold text-utsob-garnet hover:text-utsob-garnet-dark underline">
                    Log In
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
