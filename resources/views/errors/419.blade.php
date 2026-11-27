@extends('errors.layout')

@section('title', 'Page Expired / সেশনের মেয়াদ শেষ')
@section('code', '419')

@section('heading', 'Security Session Expired')
@section('subheading', 'নিরাপত্তাজনিত কারণে আপনার পেজটির মেয়াদ উত্তীর্ণ হয়েছে।')
@section('message', 'Your security token expired due to inactivity. Please refresh the page and try submitting your request again.')

@section('actions')
    <button onclick="window.location.reload()" class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark transition shadow border border-utsob-gold/30">
        Refresh Page / পুনরায় চেষ্টা করুন
    </button>
    <a href="{{ route('home') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold bg-white text-gray-700 hover:bg-gray-100 transition border border-gray-200">
        Return Home / মূল পাতায় ফিরুন
    </a>
@endsection
