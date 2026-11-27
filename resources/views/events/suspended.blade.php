@extends('layouts.app')

@section('title', 'Invitation Unavailable')

@section('content')
<div class="min-h-[60vh] flex items-center justify-center px-4 py-16">
    <div class="max-w-md w-full bg-white rounded-3xl p-8 border border-utsob-gold/30 shadow-xl text-center space-y-4">
        <div class="w-16 h-16 mx-auto rounded-full bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-700 text-2xl">
            🕊️
        </div>
        <h1 class="text-2xl font-display font-bold text-utsob-garnet">
            Invitation Unavailable
        </h1>
        <p class="text-xs text-utsob-noir/70 font-serif leading-relaxed">
            এই আমন্ত্রণপত্রটি বর্তমানে পর্যালোচনাধীন রয়েছে বা সাময়িকভাবে স্থগিত করা হয়েছে। বিস্তারিত জানার জন্য অনুগ্রহ করে ইভেন্টের আয়োজকের সাথে যোগাযোগ করুন।
        </p>
        <p class="text-[11px] text-gray-400">
            This celebration invitation is currently under moderation review or has been temporarily suspended.
        </p>
        <div class="pt-4 border-t border-gray-100">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-utsob-garnet hover:text-utsob-garnet-dark">
                ← Return to UTSOB Homepage
            </a>
        </div>
    </div>
</div>
@endsection
