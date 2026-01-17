@extends('layouts.dashboard')

@section('title', 'User Registrations')

@section('content')
    <div class="mb-10">
        <h1 class="text-4xl font-extrabold text-primary mb-12 italic tracking-tight">User Registrations</h1>
        
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-10 border-b border-gray-50 flex flex-col md:flex-row justify-between items-center gap-6">
                <h2 class="text-xl font-bold text-gray-900 tracking-tight italic">Total Signups <span class="text-primary ml-2">#{{ $registrations->total() }}</span></h2>
                
                <form action="{{ route('admin.registrations.index') }}" method="GET" class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search user or event..." 
                           class="bg-gray-50 border-none rounded-2xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none w-full md:w-80 font-medium">
                    <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                    @if(request('search'))
                        <a href="{{ route('admin.registrations.index') }}" class="absolute right-12 top-1/2 -translate-y-1/2 text-[10px] font-black text-gray-400 uppercase tracking-widest hover:text-red-500 mr-2">Clear</a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50/30">
                            <th class="px-10 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] italic">User Details</th>
                            <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] italic">Event Information</th>
                            <th class="px-8 py-6 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] italic">Registration Date</th>
                            <th class="px-10 py-6 text-center w-32 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] italic">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($registrations as $reg)
                        <tr class="hover:bg-gray-50/50 transition duration-300">
                            <td class="px-10 py-8">
                                <div class="flex items-center gap-4">
                                    <img src="https://i.pravatar.cc/150?u={{ $reg->user->id }}" class="w-10 h-10 rounded-full border-2 border-white shadow-sm ring-1 ring-gray-100">
                                    <div>
                                        <p class="text-sm font-black text-gray-900 italic">{{ $reg->user->name }}</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $reg->user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-8">
                                <p class="text-sm font-black text-gray-900 leading-tight mb-1">{{ $reg->event->title }}</p>
                                <span class="bg-primary/5 text-primary text-[9px] font-black uppercase tracking-[0.2em] px-2 py-1 rounded">
                                    {{ $reg->event->categorie->name ?? 'EVENT' }}
                                </span>
                            </td>
                            <td class="px-8 py-8">
                                <div class="flex flex-col">
                                    <span class="text-xs font-black text-gray-900 italic">{{ $reg->created_at->format('d M, Y') }}</span>
                                    <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $reg->created_at->format('h:i A') }}</span>
                                </div>
                            </td>
                            <td class="px-10 py-8 text-center text-black">
                                <div class="flex justify-center gap-2">
                                    <form action="{{ route('admin.registrations.destroy', $reg->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-red-600 transition p-2.5 rounded-xl hover:bg-red-50 group" title="Cancel Booking">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-10 py-20 text-center">
                                <div class="max-w-xs mx-auto">
                                    <svg class="w-12 h-12 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <p class="text-sm font-black text-gray-400 uppercase tracking-widest italic">No registrations matching your criteria</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($registrations->hasPages())
                <div class="px-10 py-8 bg-gray-50/50 border-t border-gray-50">
                    {{ $registrations->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
