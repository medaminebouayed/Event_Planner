@props(['event'])

<div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow duration-300 border border-gray-100 flex flex-col group h-full">
    <!-- Image Area -->
    <div class="relative h-48 overflow-hidden">
        @if($event->image)
            <img src="{{ asset('storage/' . $event->image) }}" 
                 alt="{{ $event->title }}" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
            <img src="https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                 alt="Placeholder" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @endif
        
        <div class="absolute top-4 left-4">
            <span class="bg-white/90 backdrop-blur px-3 py-1 rounded text-[10px] font-black text-primary uppercase tracking-widest">
                {{ $event->is_free ? 'FREE' : '$' . number_format($event->price, 2) }}
            </span>
        </div>

        <div class="absolute top-4 right-4">
            <span class="bg-primary/90 backdrop-blur px-3 py-1 rounded text-[10px] font-black text-white uppercase tracking-widest">
                {{ $event->categorie->name ?? 'ALL' }}
            </span>
        </div>
    </div>

    <!-- Content Area -->
    <div class="p-6 flex flex-col flex-grow">
        <div class="text-primary text-[10px] font-black uppercase tracking-widest mb-2">
            {{ \Carbon\Carbon::parse($event->start_date)->format('l, M d • h:i A') }}
        </div>

        <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 hover:text-primary transition leading-tight">
            <a href="{{ route('events.show', $event->id) }}">
                {{ $event->title }}
            </a>
        </h3>
        
        <div class="mt-auto pt-4 border-t border-gray-50 flex items-center justify-between">
            <div class="flex items-center gap-1.5 text-xs text-gray-500 font-medium">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                {{ $event->place }}
            </div>
            <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                {{ $event->capacity - ($event->registrations_count ?? 0) }} Left
            </div>
        </div>
    </div>
</div>
