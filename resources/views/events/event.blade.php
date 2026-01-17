@extends('layouts.public')

@section('title', $event->title . ' - Event Detail')

@section('content')
<div x-data="{ open: false }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
    <!-- Booking Modal Component -->
    <x-booking-modal :event="$event" />

    <!-- Hero Image Section -->
    <div class="relative h-[300px] md:h-[500px] rounded-3xl overflow-hidden shadow-2xl">
        @if($event->image)
            <img src="{{ asset('storage/' . $event->image) }}" 
                 alt="{{ $event->title }}" 
                 class="w-full h-full object-cover">
        @else
            <img src="https://images.unsplash.com/photo-1540575861501-7cf05a4b125a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80" 
                 alt="Hero" 
                 class="w-full h-full object-cover">
        @endif
        
        <div class="absolute inset-0 bg-black/40 flex flex-col justify-end p-8 md:p-16">
            <a href="/" class="mb-8 inline-flex items-center gap-2 bg-[#7848F4] text-white px-6 py-2 rounded-xl text-xs font-bold hover:bg-opacity-90 transition w-fit">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back
            </a>
            <h1 class="text-white text-5xl md:text-7xl font-black mb-4 tracking-tight leading-none">{{ $event->title }}</h1>
            <p class="text-white/90 text-2xl font-bold mb-8">{{ $event->place }}</p>
            <p class="text-white/70 text-lg max-w-2xl font-medium line-clamp-3 mb-10">
                {{ Str::limit($event->description, 200) }}
            </p>
            <div>
                @auth
                    @if(Auth::user()->hasRole('admin'))
                        <button disabled class="bg-gray-500 cursor-not-allowed text-white/50 px-12 py-4 rounded-xl font-bold shadow-xl border border-white/10" title="Administrators cannot book events">
                            Book now
                        </button>
                        <p class="text-red-300 text-xs mt-2 font-bold bg-red-500/10 inline-block px-2 py-1 rounded">Admins cannot book events</p>
                    @else
                        <button @click="open = true" class="bg-[#7848F4] hover:bg-opacity-90 transition text-white px-12 py-4 rounded-xl font-bold shadow-2xl shadow-[#7848F4]/40">
                            Book now
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="inline-block bg-[#7848F4] hover:bg-opacity-90 transition text-white px-12 py-4 rounded-xl font-bold shadow-2xl shadow-[#7848F4]/40">
                        Book now
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="py-16 grid grid-cols-1 lg:grid-cols-3 gap-16">
        <div class="lg:col-span-2">
            <h2 class="text-3xl font-black text-gray-900 mb-8 tracking-tight">Description</h2>
            <div class="text-gray-400 font-medium leading-relaxed space-y-6">
                {!! nl2br(e($event->description)) !!}
            </div>
        </div>
        
        <div class="space-y-12">
            <div>
                <h3 class="text-2xl font-black text-gray-900 mb-6 tracking-tight">Date & Time</h3>
                <div class="space-y-3">
                    <p class="text-gray-400 font-bold">Start: <span class="text-[#7848F4] ml-2">{{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y @ h:i A') }}</span></p>
                    <p class="text-gray-400 font-bold">End: <span class="text-[#7848F4] ml-2">{{ \Carbon\Carbon::parse($event->end_date)->format('M d, Y @ h:i A') }}</span></p>
                </div>
            </div>

            <div>
                <h3 class="text-2xl font-black text-gray-900 mb-6 tracking-tight">Capacity</h3>
                <p class="text-gray-400 font-bold">Seats number : <span class="text-[#7848F4] ml-2">{{ $event->capacity }} persons</span></p>
            </div>

            <div>
                <h3 class="text-2xl font-black text-gray-900 mb-6 tracking-tight">Category</h3>
                <span class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-bold bg-[#7848F4]/10 text-[#7848F4] uppercase tracking-wider">
                    {{ $event->categorie->name ?? 'Special' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Recommendations -->
    <div class="pb-20 border-t border-gray-100 pt-20">
        <h2 class="text-3xl font-black text-gray-900 mb-12 tracking-tight">Other events you may like</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 text-black">
            @foreach($recommendations ?? [] as $recommendation)
                <x-event-card :event="$recommendation" />
            @endforeach
        </div>
    </div>
</div>
@endsection
