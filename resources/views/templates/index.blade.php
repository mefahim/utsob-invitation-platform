@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <!-- Header Title & Description -->
    <div class="text-center max-w-2xl mx-auto space-y-2">
        <span class="text-xs uppercase font-bold tracking-widest text-utsob-gold block">
            Curated Stationery Designs
        </span>
        <h1 class="text-3xl sm:text-4xl font-display font-bold text-utsob-garnet">
            {{ __('Templates') }} — উৎসব ক্যাটালগ
        </h1>
        <p class="text-xs sm:text-sm text-utsob-noir/70 font-serif">
            Select an interactive design to experience tactile animations, ambient audio, and dual-script typesetting.
        </p>
    </div>

    @if (session('warning'))
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-300 text-xs text-amber-800 font-medium text-center">
            {{ session('warning') }}
        </div>
    @endif

    <!-- Search & Filter Controls -->
    <div class="space-y-4">
        <!-- Search Bar -->
        <form method="GET" action="{{ route('templates.index') }}" class="max-w-md mx-auto flex items-center gap-2">
            @if($currentCategory)
                <input type="hidden" name="category" value="{{ $currentCategory->slug }}">
            @endif
            <div class="relative w-full">
                <input type="text" name="q" value="{{ $searchQuery ?? '' }}"
                       placeholder="Search templates by style, occasion or theme..."
                       class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-utsob-gold/40 text-xs focus:ring-1 focus:ring-utsob-garnet bg-white shadow-sm">
                <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
            </div>
            <button type="submit"
                    class="px-4 py-2.5 rounded-xl bg-utsob-garnet text-utsob-gold text-xs font-semibold hover:bg-utsob-garnet-dark transition shadow">
                Search
            </button>
            @if($searchQuery)
                <a href="{{ route('templates.index') }}" class="text-xs text-gray-500 hover:text-red-600 underline">Clear</a>
            @endif
        </form>

        <!-- Category Horizontal Tabs -->
        <div class="flex items-center justify-start sm:justify-center gap-2 overflow-x-auto pb-2 scrollbar-none">
            <a href="{{ route('templates.index') }}"
               class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ !$currentCategory ? 'bg-utsob-garnet text-utsob-gold shadow-md' : 'bg-white text-utsob-noir/70 hover:bg-utsob-gold/15 border border-gray-200' }}">
                {{ __('All Categories') }}
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('templates.category', $cat->slug) }}"
                   class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $currentCategory?->slug === $cat->slug ? 'bg-utsob-garnet text-utsob-gold shadow-md' : 'bg-white text-utsob-noir/70 hover:bg-utsob-gold/15 border border-gray-200' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Templates Grid -->
    @if($templates->isEmpty())
        <div class="p-16 text-center bg-white rounded-2xl border border-utsob-gold/20 shadow-sm max-w-md mx-auto">
            <span class="text-3xl mb-2 block">🎨</span>
            <h3 class="text-base font-semibold text-utsob-noir">No templates found</h3>
            <p class="text-xs text-utsob-noir/60 mt-1 mb-4">
                No designs match your search or filter. Try viewing all categories.
            </p>
            <a href="{{ route('templates.index') }}"
               class="px-4 py-2 rounded-xl text-xs font-semibold text-utsob-gold bg-utsob-garnet hover:bg-utsob-garnet-dark transition">
                Reset Filters
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($templates as $template)
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-utsob-gold/30 hover:border-utsob-gold transition-all duration-300 flex flex-col justify-between">
                    <!-- Template Top Card Banner -->
                    <div class="h-44 p-6 relative flex flex-col justify-between overflow-hidden"
                         style="background: {{ $template->default_theme['primary_color'] ?? '#4A1521' }}; color: {{ $template->default_theme['paper_color'] ?? '#FFF' }};">
                        <div class="flex items-center justify-between z-10">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/30 backdrop-blur text-white border border-white/20">
                                {{ $template->category?->name ?? 'Celebration' }}
                            </span>
                            <span class="text-[10px] px-2 py-0.5 rounded bg-utsob-gold/30 text-utsob-gold font-bold">
                                বাংলা + EN
                            </span>
                        </div>

                        <div class="z-10 text-center py-2">
                            <h4 class="font-display font-bold text-xl leading-tight" style="color: {{ $template->default_theme['accent_color'] ?? '#D4AF37' }}">
                                {{ $template->name }}
                            </h4>
                        </div>

                        <div class="z-10 flex items-center justify-between text-[10px] opacity-80">
                            <span>v{{ $template->version }}</span>
                            <span>Interactive WebP + Audio</span>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="p-5 flex-grow flex flex-col justify-between space-y-4">
                        <p class="text-xs text-utsob-noir/70 leading-relaxed">
                            {{ $template->description }}
                        </p>

                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                            <a href="{{ route('templates.preview', $template->slug) }}"
                               class="w-full py-2.5 rounded-xl text-center text-xs font-semibold text-utsob-garnet bg-utsob-gold/20 hover:bg-utsob-gold/40 border border-utsob-gold/50 transition">
                                {{ __('Live Preview') }} (iPhone 15) 📱
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-6">
            {{ $templates->links() }}
        </div>
    @endif
</div>
@endsection
