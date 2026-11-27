@extends('errors.layout')

@section('title', 'Service Error / কারিগরি ত্রুটি')
@section('code', '500')

@section('heading', 'Internal Server Error')
@section('subheading', 'অনাকাঙ্ক্ষিত কারিগরি বিঘ্নের সৃষ্টি হয়েছে।')
@section('message', 'We are experiencing a temporary system issue. Our technical team has been notified. Please try again in a few moments.')

@section('actions')
    <a href="{{ route('home') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark transition shadow border border-utsob-gold/30">
        Return Home / মূল পাতায় ফিরুন
    </a>
    <button onclick="window.location.reload()" class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold bg-white text-gray-700 hover:bg-gray-100 transition border border-gray-200">
        Reload Page / রিলোড
    </button>
@endsection
