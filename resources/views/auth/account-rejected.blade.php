@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6 bg-white/90 backdrop-blur p-8 rounded-2xl shadow-xl border border-red-200 text-center">
        <div class="mx-auto w-16 h-16 rounded-full bg-red-100 flex items-center justify-center text-red-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </div>

        <div>
            <h1 class="text-2xl font-display font-bold text-red-800">
                Application Not Approved
            </h1>
            <p class="mt-2 text-xs text-utsob-noir/70 font-serif">
                আপনার অ্যাকাউন্টের আবেদনটি এই মুহূর্তে অনুমোদন করা সম্ভব হয়নি
            </p>
        </div>

        @if(auth()->user()?->rejection_reason || session('reason'))
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-left text-xs text-red-800 space-y-1">
                <span class="font-semibold block uppercase tracking-wider text-[10px] text-red-700">Reason Provided:</span>
                <p>{{ auth()->user()?->rejection_reason ?? session('reason') }}</p>
            </div>
        @endif

        <p class="text-xs text-utsob-noir/70 leading-relaxed">
            If you believe this was an error or would like to submit additional verification, please contact our community operations team at
            <a href="mailto:support@utsob.com" class="font-semibold text-utsob-garnet underline">support@utsob.com</a>.
        </p>

        <div class="pt-4 flex items-center justify-center gap-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl text-xs font-semibold text-utsob-noir/80 hover:text-red-700 border border-gray-300 transition">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
