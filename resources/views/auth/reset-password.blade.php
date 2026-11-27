@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6 bg-white/80 backdrop-blur p-8 rounded-2xl shadow-xl border border-utsob-gold/30">
        <div class="text-center">
            <h2 class="text-2xl font-display font-bold text-utsob-garnet">
                Choose New Password
            </h2>
            <p class="mt-2 text-xs text-utsob-noir/70">
                Please enter your email and set your new account password.
            </p>
        </div>

        @if ($errors->any())
            <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-utsob-noir/80 mb-1">
                    Email Address
                </label>
                <input id="email" name="email" type="email" required value="{{ old('email', $email) }}"
                       class="w-full px-4 py-2.5 rounded-lg border border-utsob-gold/40 focus:ring-2 focus:ring-utsob-garnet focus:border-utsob-garnet text-sm bg-white">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-utsob-noir/80 mb-1">
                    New Password
                </label>
                <input id="password" name="password" type="password" required
                       class="w-full px-4 py-2.5 rounded-lg border border-utsob-gold/40 focus:ring-2 focus:ring-utsob-garnet focus:border-utsob-garnet text-sm bg-white"
                       placeholder="Min. 8 characters">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-utsob-noir/80 mb-1">
                    Confirm New Password
                </label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="w-full px-4 py-2.5 rounded-lg border border-utsob-gold/40 focus:ring-2 focus:ring-utsob-garnet focus:border-utsob-garnet text-sm bg-white"
                       placeholder="Confirm password">
            </div>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-xl text-xs font-semibold tracking-wide text-utsob-gold bg-utsob-garnet hover:bg-utsob-garnet-dark border border-utsob-gold/40 shadow transition">
                Reset Password & Sign In
            </button>
        </form>
    </div>
</div>
@endsection
