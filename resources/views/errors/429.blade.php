@extends('errors.layout')

@section('title', 'Too Many Requests / অতিরিক্ত অনুরোধ')
@section('code', '429')

@section('heading', 'Too Many Requests')
@section('subheading', 'অল্প সময়ের মধ্যে মাত্রাতিরিক্ত অনুরোধ গ্রহণ করা সম্ভব হচ্ছে না।')
@section('message', 'Our security throttle has temporarily paused incoming requests to protect service availability. Please wait a moment before trying again.')

@section('actions')
    <button onclick="setTimeout(() => window.location.reload(), 1000)" class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark transition shadow border border-utsob-gold/30">
        Try Again / পুনরায় চেষ্টা
    </button>
    <a href="{{ route('home') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold bg-white text-gray-700 hover:bg-gray-100 transition border border-gray-200">
        Return Home
    </a>
@endsection
