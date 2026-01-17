@extends('layouts.public')

@section('title', 'My Registrations')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-12 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-4xl font-black text-gray-900 tracking-tight leading-none uppercase">
                My <span class="text-primary italic">Registrations</span>
            </h1>
            <p class="text-gray-500 font-medium mt-2 italic">Keep track of the events you are attending.</p>
        </div>

        <form action="{{ route('registrations.index') }}" method="GET" class="relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search events..." 
                   class="bg-gray-100 border-none rounded-2xl pl-5 pr-12 py-4 text-sm focus:ring-2 focus:ring-primary w-full md:w-80 outline-none font-medium">
            <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </button>
        </form>
    </div>

    @if($registrations->isEmpty())
        <div class="bg-gray-50 rounded-[2.5rem] p-20 text-center border-2 border-dashed border-gray-200">
            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">No registrations found</h3>
            <p class="text-gray-500 mb-8">{{ request('search') ? 'No results match your search.' : 'You haven\'t registered for any events yet.' }}</p>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-primary text-white px-8 py-4 rounded-xl font-black shadow-xl shadow-primary/20 hover:scale-105 transition-transform uppercase tracking-widest text-xs">
                Browse Events
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($registrations as $reg)
                <div class="bg-white rounded-[2.5rem] overflow-hidden border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 group flex flex-col h-full">
                    <div class="relative h-48 overflow-hidden">
                        @if($reg->event->image)
                            <img src="{{ asset('storage/' . $reg->event->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @else
                            <img src="https://images.unsplash.com/photo-1540575861501-7cf05a4b125a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @endif
                        <div class="absolute top-6 left-6">
                            <span class="bg-white/95 backdrop-blur-sm px-4 py-1.5 rounded-full text-[10px] font-black text-primary uppercase tracking-[0.2em] shadow-sm">
                                {{ $reg->event->categorie->name ?? 'EVENT' }}
                            </span>
                        </div>
                    </div>

                    <div class="p-8 flex flex-col flex-grow">
                        <div class="text-[10px] font-black text-primary uppercase tracking-[0.2em] mb-3 italic">
                            Registered on {{ $reg->created_at->format('M d, Y') }}
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-primary transition leading-tight line-clamp-2">
                            {{ $reg->event->title }}
                        </h3>
                        <div class="flex items-center gap-2 text-gray-400 font-bold text-xs uppercase tracking-widest mb-6">
                             <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                             {{ $reg->event->place }}
                        </div>

                        <div class="mt-auto pt-6 border-t border-gray-50 flex items-center justify-between">
                            <a href="{{ route('events.show', $reg->event->id) }}" class="text-xs font-black text-primary uppercase tracking-widest hover:translate-x-1 transition-transform inline-flex items-center gap-1">
                                View Details 
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            
                            <form action="{{ route('registrations.destroy', $reg->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 transition p-2 rounded-lg hover:bg-red-50" title="Cancel Booking">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-16">
            {{ $registrations->links() }}
        </div>
    @endif
</div>
@endsection
