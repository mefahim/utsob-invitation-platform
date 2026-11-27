@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white/80 backdrop-blur p-8 rounded-2xl shadow-xl border border-utsob-gold/30">
        <div class="text-center">
            <span class="inline-block p-3 rounded-full bg-utsob-garnet/10 text-utsob-garnet mb-3">
                <svg class="w-8 h-8 text-utsob-garnet" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </span>
            <h2 class="text-3xl font-display font-bold text-utsob-garnet">
                Sign In to UTSOB
            </h2>
            <p class="mt-2 text-sm text-utsob-noir/70 font-serif">
                আপনার উৎসব অ্যাকাউন্টটিতে প্রবেশ করুন
            </p>
        </div>

        @if (session('status'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
                @foreach ($errors->all() as $error)
                    <p class="flex items-center gap-1.5">
                        <span class="font-bold">•</span> {{ $error }}
                    </p>
                @endforeach
            </div>
        @endif

        <form class="mt-6 space-y-5" action="{{ route('login') }}" method="POST">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-utsob-noir/80 mb-1">
                    Email Address <span class="text-red-500">*</span>
                </label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}"
                       class="w-full px-4 py-2.5 rounded-lg border border-utsob-gold/40 focus:ring-2 focus:ring-utsob-garnet focus:border-utsob-garnet transition text-sm bg-white"
                       placeholder="you@domain.com">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-utsob-noir/80">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-xs text-utsob-garnet hover:text-utsob-garnet-dark underline">
                        Forgot Password?
                    </a>
                </div>
                <input id="password" name="password" type="password" required
                       class="w-full px-4 py-2.5 rounded-lg border border-utsob-gold/40 focus:ring-2 focus:ring-utsob-garnet focus:border-utsob-garnet transition text-sm bg-white"
                       placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-utsob-gold/40 text-utsob-garnet focus:ring-utsob-garnet">
                    <span class="text-xs text-utsob-noir/70">Remember this device</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full py-3 px-4 rounded-xl text-sm font-semibold tracking-wide text-utsob-gold bg-utsob-garnet hover:bg-utsob-garnet-dark border border-utsob-gold/40 shadow-md hover:shadow-lg transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-utsob-garnet">
                Sign In to Studio
            </button>
        </form>

        <div class="text-center pt-4 border-t border-utsob-gold/20">
            <p class="text-xs text-utsob-noir/70">
                Don't have an approved account yet?
                <a href="{{ route('register') }}" class="font-semibold text-utsob-garnet hover:text-utsob-garnet-dark underline">
                    Apply for Free Access
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
