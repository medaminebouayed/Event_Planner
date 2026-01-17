@extends('layouts.public')

@section('title', 'Event Hive - Business & Stats')

@section('content')
<div class="bg-[#F8F7FA]">
    <!-- Blue Hero Section (Matches all-event.png / all-event1.png) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <div class="bg-primary rounded-[3rem] p-12 md:p-20 relative overflow-hidden flex flex-col md:flex-row items-center min-h-[500px]">
            <div class="z-10 text-white space-y-8 md:w-3/5">
                <span class="text-white/80 font-bold uppercase tracking-widest text-sm">Thriving Above Event Expectations.</span>
                <h1 class="text-5xl md:text-7xl font-black leading-none">Event<span class="text-[#7848F4]">Hive</span>-ing the Best. Day. Ever.</h1>
                
                <!-- Stats Cards -->
                <div class="flex gap-6 pt-6">
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 w-40">
                        <p class="text-3xl font-black">2k+</p>
                        <p class="text-[10px] font-bold uppercase text-white/60">Total Events Hosted</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 w-40">
                        <p class="text-3xl font-black">100+</p>
                        <p class="text-[10px] font-bold uppercase text-white/60">Total Events Live</p>
                    </div>
                </div>
            </div>

            <!-- Decorative Elements  -->
            <div class="md:w-2/5 mt-12 md:mt-0 relative h-full flex items-center justify-center">
                <div class="bg-white/20 backdrop-blur-xl w-64 h-64 rounded-[3rem] rotate-12 absolute -right-20 -top-20"></div>
                <div class="bg-[#7848F4]/30 w-80 h-80 rounded-[4rem] -rotate-6"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                     <div class="bg-white rounded-3xl p-8 shadow-2xl transform hover:scale-105 transition duration-500">
                        <div class="w-12 h-12 bg-primary rounded-xl mb-4 flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <p class="text-primary font-black text-xl italic">Event Hive</p>
                     </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col md:flex-row justify-between items-end gap-6">
            <h2 class="text-3xl font-black text-gray-900 italic">Events near you</h2>
            <form action="{{ route('home2') }}" method="GET" class="flex flex-wrap gap-4">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search events..." class="bg-white border-none rounded-xl pl-6 pr-10 py-3 text-sm font-bold shadow-sm focus:ring-2 focus:ring-primary w-64 outline-none">
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg class="w-5 h-5 transition hover:text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </div>
                
                <select name="category_id" class="bg-white border-none rounded-xl px-6 py-3 text-sm font-bold shadow-sm focus:ring-2 focus:ring-primary cursor-pointer min-w-[140px]" onchange="this.form.submit()">
                    <option value="">Any category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @if(request()->anyFilled(['search', 'category_id']))
                    <a href="{{ route('home2') }}" class="bg-white text-gray-500 px-6 py-3 rounded-xl text-sm font-bold shadow-sm hover:bg-gray-50 transition">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Events Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse($events as $event)
                <x-event-card :event="$event" />
            @empty
                <div class="col-span-full py-20 text-center">
                     <p class="text-xl font-bold text-gray-400">No events found matching your criteria.</p>
                </div>
            @endforelse
        </div>
        
        <div class="mt-20">
            @if($events->hasMorePages())
                <div class="flex justify-center mb-8">
                    <a href="{{ $events->nextPageUrl() }}" class="bg-white border-2 border-primary/10 text-primary hover:bg-primary hover:text-white transition px-12 py-4 rounded-xl font-bold shadow-sm inline-flex items-center gap-2 group">
                        Voir plus...
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7"/></svg>
                    </a>
                </div>
            @endif

            <div class="flex justify-center">
                {{ $events->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
