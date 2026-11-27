@extends('errors.layout')

@section('title', 'Page Not Found / পাতাটি খুঁজে পাওয়া যায়নি')
@section('code', '404')

@section('heading', 'Page Not Found')
@section('subheading', 'কাঙ্ক্ষিত নিমন্ত্রণপত্র বা পাতাটি খুঁজে পাওয়া যায়নি।')
@section('message', 'The celebration invitation or link you are trying to visit may have been moved, removed, or has an incorrect address.')

@section('actions')
    <a href="{{ route('home') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark transition shadow border border-utsob-gold/30">
        Return Home / মূল পাতায় ফিরুন
    </a>
    <a href="{{ route('templates.index') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold bg-white text-gray-700 hover:bg-gray-100 transition border border-gray-200">
        Explore Templates / টেমপ্লেট ক্যাটালগ
    </a>
@endsection
