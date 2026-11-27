@extends('errors.layout')

@section('title', 'Access Restricted / প্রবেশাধিকার সংরক্ষিত')
@section('code', '403')

@section('heading', 'Access Restricted')
@section('subheading', 'এই পাতায় প্রবেশের অনুমতি আপনার অ্যাকাউন্টে নেই।')
@section('message', 'You do not have the necessary permissions to access this administrative resource or celebration data.')

@section('actions')
    <a href="{{ route('home') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold bg-utsob-garnet text-utsob-gold hover:bg-utsob-garnet-dark transition shadow border border-utsob-gold/30">
        Return Home / মূল পাতায় ফিরুন
    </a>
    <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-xs font-semibold bg-white text-gray-700 hover:bg-gray-100 transition border border-gray-200">
        Dashboard
    </a>
@endsection
