@extends('layouts.public')

@section('title', 'Event Hive - College Events')

@section('content')
<div class="bg-[#F8F7FA] overflow-x-hidden">

    <!-- ================= HEADER ================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
        <h1 class="text-4xl md:text-6xl font-black text-gray-900 mb-12">
            Checkout your <span class="text-[#7848F4] italic">college events</span> now!!
        </h1>
    </div>

    <!-- ============ HORIZONTAL COLLEGE CARDS ============ -->
    <!-- ============ HORIZONTAL COLLEGE CARDS (CENTERED) ============ -->
<div class="w-full overflow-x-hidden">
    <div class="overflow-x-auto">
        <div class="flex justify-center">
            <div class="flex gap-8 snap-x pb-8 px-4 sm:px-6 lg:px-8">

                <!-- Card 1 -->
                <div class="flex-none w-[280px] sm:w-[340px] lg:w-[400px] h-[250px] rounded-3xl overflow-hidden relative group shadow-xl snap-center">
                    <img src="https://images.unsplash.com/photo-1541339907198-e08756ebafe3"
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-black/40 flex flex-col justify-center items-center text-white">
                        <p class="text-2xl font-black">IIT Mandi</p>
                        <p class="text-sm italic font-bold opacity-80">Tech-Fest'23</p>
                        <p class="text-xs mt-2 font-medium">14 Feb'23</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="flex-none w-[280px] sm:w-[340px] lg:w-[400px] h-[250px] rounded-3xl overflow-hidden relative group shadow-xl snap-center">
                    <img src="https://images.unsplash.com/photo-1562774053-701939374585"
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-black/40 flex flex-col justify-center items-center text-white">
                        <p class="text-2xl font-black">UPES Dehradun</p>
                        <p class="text-sm italic font-bold opacity-80">Culturals'23</p>
                        <p class="text-xs mt-2 font-medium">20 Mar'23</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="flex-none w-[280px] sm:w-[340px] lg:w-[400px] h-[250px] rounded-3xl overflow-hidden relative group shadow-xl snap-center">
                    <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1"
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute inset-0 bg-black/40 flex flex-col justify-center items-center text-white">
                        <p class="text-2xl font-black">IIT Lucknow</p>
                        <p class="text-sm italic font-bold opacity-80">Sports Meet</p>
                        <p class="text-xs mt-2 font-medium">05 Apr'23</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


    <!-- ================= EVENTS LIST ================= -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <!-- Filters -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-6 mb-12">
            <h2 class="text-3xl font-black border-l-8 border-primary pl-6">
                Colleges <span class="text-primary italic">near you</span>
            </h2>

            <form action="{{ route('home3') }}" method="GET" class="flex flex-wrap gap-4">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search events..."
                       class="bg-white border rounded-xl px-6 py-3 text-sm font-bold shadow-sm w-64">

                <select name="category_id" onchange="this.form.submit()"
                        class="bg-white border rounded-xl px-6 py-3 text-sm font-bold shadow-sm">
                    <option value="">Any category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @if(request()->anyFilled(['search','category_id']))
                    <a href="{{ route('home3') }}" class="bg-white border px-6 py-3 rounded-xl text-sm font-bold">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Event Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 pb-20">
            @forelse($events as $event)
                <x-event-card :event="$event" />
            @empty
                <div class="col-span-full text-center py-20 text-gray-400 font-bold">
                    No events found.
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="pb-20">
            @if($events->hasMorePages())
                <div class="flex justify-center mb-8">
                    <a href="{{ $events->nextPageUrl() }}"
                       class="bg-primary text-white px-10 py-4 rounded-xl font-bold shadow-xl">
                        Voir plus...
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
