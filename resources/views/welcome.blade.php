@extends('layouts.public')

@section('title', 'Welcome to Event Planner')

@section('content')
    <!-- Hero Section -->
    <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
    <div class="relative h-[500px] rounded-3xl overflow-hidden shadow-2xl">

        <!-- Swiper -->
        <div class="swiper h-full">
            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <img src="{{ asset('images/welcome.png') }}" class="w-full h-full object-cover">
                </div>

                <div class="swiper-slide">
                    <img src="{{ asset('images/welcome.png') }}" class="w-full h-full object-cover">
                </div>

                <div class="swiper-slide">
                    <img src="{{ asset('images/welcome.png') }}" class="w-full h-full object-cover">
                </div>

            </div>
        </div>

        <!-- Overlay text -->
        <div class="absolute inset-0 bg-black/40 flex items-center justify-center text-center px-4 z-10">
            <h1 class="text-white text-5xl md:text-7xl font-black uppercase tracking-tighter leading-none max-w-2xl">
                Made for those <br> who do
            </h1>
        </div>

        <!-- Navigation -->
        <div class="absolute inset-x-4 top-1/2 -translate-y-1/2 flex justify-between z-20">
            <button class="swiper-button-prev-custom w-12 h-12 rounded-full bg-white/20 backdrop-blur text-white flex items-center justify-center hover:bg-white/40 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <button class="swiper-button-next-custom w-12 h-12 rounded-full bg-white/20 backdrop-blur text-white flex items-center justify-center hover:bg-white/40 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>

    <!-- Events Section -->
    <div id="events" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-12">
            <h2 class="text-4xl font-extrabold text-[#111111]">
                Upcoming <span class="text-primary italic">Events</span>
            </h2>

            <!-- Filters -->
            <form action="{{ route('home') }}#events" method="GET" class="flex flex-wrap gap-4">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search" class="bg-gray-100 border-none rounded-lg pl-4 pr-10 py-3 text-sm focus:ring-primary w-64 outline-none">
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg class="w-5 h-5 transition hover:text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </div>
                
                <select name="category_id" class="bg-gray-100 border-none rounded-lg px-4 py-3 text-sm focus:ring-primary outline-none cursor-pointer min-w-[140px]" onchange="this.form.submit()">
                    <option value="">Any category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @if(request()->anyFilled(['search', 'category_id']))
                    <a href="{{ route('home') }}#events" class="bg-gray-100 text-gray-500 px-6 py-3 rounded-lg text-sm font-bold hover:bg-gray-200 transition">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($events as $event)
                <x-event-card :event="$event" />
            @empty
                <div class="col-span-full py-20 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">No events found</h3>
                    <p class="text-gray-500 mt-2">Try adjusting your filters to find what you're looking for.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination / Voir plus -->
        <div class="mt-16">
            @if($events->hasMorePages())
                <div class="flex justify-center mb-8">
                    <a href="{{ $events->nextPageUrl() }}" class="bg-primary text-white px-10 py-4 rounded-xl font-bold shadow-xl shadow-primary/20 hover:scale-105 transition-all transform">
                        Voir plus...
                    </a>
                </div>
            @endif

            <div class="flex justify-center">
                {{ $events->links() }}
            </div>
        </div>
    </div>

    <!-- Registration Success Modal -->
    @if(session('registered'))
    <x-registration-modal />
    @endif
@endsection
