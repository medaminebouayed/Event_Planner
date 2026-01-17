@props(['event'])

<div x-show="open" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-black/60 backdrop-blur-sm"
     style="display: none;">
    <div @click.away="open = false" 
         class="bg-white rounded-[2.5rem] w-full max-w-md shadow-2xl transform transition-all"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="scale-95 opacity-0"
         x-transition:enter-end="scale-100 opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="scale-100 opacity-100"
         x-transition:leave-end="scale-95 opacity-0">
        
        <div class="p-12 text-center text-black">
            <h2 class="text-4xl font-black text-gray-900 mb-12 tracking-tight">Book Event</h2>
            
            <div class="space-y-4 mb-10 text-left">
                <div class="flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500 font-bold uppercase text-[10px] tracking-widest">Event</span>
                    <span class="font-bold text-sm">{{ $event->title }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-50">
                    <span class="text-gray-500 font-bold uppercase text-[10px] tracking-widest">Price</span>
                    <span class="font-bold text-sm text-primary">{{ $event->is_free ? 'FREE' : '$' . number_format($event->price, 2) }}</span>
                </div>
            </div>

            <div class="flex flex-col gap-4">
                <button @click="open = false" class="w-full py-5 rounded-2xl border-2 border-[#7848F4]/20 text-[#7848F4] font-bold text-lg hover:bg-[#7848F4]/5 transition flex items-center justify-center">
                    Cancel
                </button>
                <form action="{{ route('registrations.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="event_id" value="{{ $event->id }}">
                    <button type="submit" class="w-full py-5 rounded-2xl bg-[#7848F4] text-white font-black text-lg shadow-xl shadow-[#7848F4]/30 hover:bg-opacity-90 transition">
                        Confirm & Book Now
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
