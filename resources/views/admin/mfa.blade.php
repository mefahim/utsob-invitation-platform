@extends('layouts.app')

@section('title', 'Admin Multi-Factor Authentication')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-utsob-gold/30 p-8 space-y-6">
        <!-- Shield Icon Header -->
        <div class="text-center space-y-2">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-utsob-garnet/10 border border-utsob-garnet/20 flex items-center justify-center text-utsob-garnet text-2xl shadow-inner">
                🛡️
            </div>
            <h1 class="text-2xl font-display font-bold text-utsob-garnet">
                {{ $isSetup ? 'Setup Two-Factor MFA' : 'Admin Security Verification' }}
            </h1>
            <p class="text-xs text-utsob-noir/70 font-serif">
                {{ $isSetup ? 'অ্যাডমিন অ্যাকাউন্ট সুরক্ষায় Google Authenticator বা Authy দিয়ে QR কোড স্ক্যান করুন।' : 'আপনার অথেন্টিকেটর অ্যাপ থেকে ৬ ডিজিটের কোডটি প্রদান করুন।' }}
            </p>
        </div>

        @if(session('success'))
            <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-300 text-xs text-emerald-800 font-medium text-center">
                {{ session('success') }}
            </div>
        @endif

        @if($isSetup)
            <!-- Initial TOTP Setup Box -->
            <div class="p-4 rounded-2xl bg-utsob-cream/60 border border-utsob-gold/20 space-y-4">
                <div class="text-center">
                    <span class="text-[11px] font-semibold text-utsob-noir/80 uppercase tracking-wider block mb-2">Step 1: Scan with Authenticator App</span>
                    <div class="inline-block p-3 bg-white rounded-xl shadow-sm border border-gray-200">
                        <img src="{{ $qrCodeData }}" alt="UTSOB Admin TOTP QR Code" class="w-44 h-44 mx-auto" />
                    </div>
                </div>

                <div class="space-y-1 text-center">
                    <span class="text-[10px] text-gray-500 uppercase font-mono">Manual Entry Secret Key:</span>
                    <div class="p-2 bg-white rounded-lg border border-gray-200 font-mono text-xs font-bold text-utsob-garnet select-all tracking-widest break-all">
                        {{ chunk_split($secret, 4, ' ') }}
                    </div>
                </div>
            </div>
        @endif

        <!-- Code Verification Form -->
        <form method="POST" action="{{ route('admin.mfa.verify') }}" class="space-y-5">
            @csrf

            <div>
                <label for="code" class="block text-xs font-semibold uppercase tracking-wider text-utsob-noir/80 mb-1.5 text-center">
                    {{ $isSetup ? 'Step 2: Enter 6-Digit Verification Code' : '6-Digit TOTP Authenticator Code' }}
                </label>
                <div class="relative">
                    <input type="text"
                           id="code"
                           name="code"
                           inputmode="numeric"
                           pattern="[0-9]*"
                           maxlength="6"
                           autocomplete="one-time-code"
                           autofocus
                           required
                           placeholder="123456"
                           class="w-full text-center text-2xl font-mono tracking-[0.5em] px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-utsob-gold focus:border-utsob-garnet shadow-inner transition @error('code') border-red-500 bg-red-50 @enderror" />
                </div>
                @error('code')
                    <p class="text-xs text-red-600 mt-2 text-center font-medium">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full py-3 px-6 rounded-xl bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark font-semibold text-sm shadow-md transition-all hover:scale-[1.01] active:scale-[0.99] border border-utsob-gold/30">
                {{ $isSetup ? 'Activate MFA & Access Admin' : 'Verify & Continue' }}
            </button>
        </form>

        <div class="text-center pt-2 border-t border-gray-100">
            <a href="{{ route('home') }}" class="text-xs text-utsob-noir/60 hover:text-utsob-garnet transition">
                ← Return to Public Homepage
            </a>
        </div>
    </div>
</div>
@endsection
