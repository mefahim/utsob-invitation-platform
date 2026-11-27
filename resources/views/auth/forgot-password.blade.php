@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6 bg-white/80 backdrop-blur p-8 rounded-2xl shadow-xl border border-utsob-gold/30">
        <div class="text-center">
            <h2 class="text-2xl font-display font-bold text-utsob-garnet">
                Reset Password
            </h2>
            <p class="mt-2 text-xs text-utsob-noir/70">
                Enter your email address and we will send you a password reset link.
            </p>
        </div>

        @if (session('status'))
            <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-utsob-noir/80 mb-1">
                    Email Address
                </label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}"
                       class="w-full px-4 py-2.5 rounded-lg border border-utsob-gold/40 focus:ring-2 focus:ring-utsob-garnet focus:border-utsob-garnet text-sm bg-white"
                       placeholder="you@domain.com">
            </div>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-xl text-xs font-semibold tracking-wide text-utsob-gold bg-utsob-garnet hover:bg-utsob-garnet-dark border border-utsob-gold/40 shadow transition">
                Send Reset Link
            </button>
        </form>

        <div class="text-center pt-2">
            <a href="{{ route('login') }}" class="text-xs text-utsob-garnet hover:underline">
                Back to Login
            </a>
        </div>
    </div>
</div>
@endsection
