@extends('layouts.dashboard')

@section('title', 'Events Management')

@section('content')
    <div class="mb-10">
        <h1 class="text-4xl font-extrabold text-primary mb-12 italic">List of Events</h1>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8 flex justify-between items-center border-b border-gray-50">
                <h2 class="text-xl font-bold text-gray-900">Events</h2>
                <a href="{{ route('admin.events.create') }}" class="bg-primary hover:bg-primary-dark transition text-white px-8 py-3 rounded-xl font-bold text-sm shadow-lg shadow-primary/20">
                    Create event
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Event name</th>
                            <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Start date</th>
                            <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">End Date</th>
                            <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Pricing</th>
                            <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Capacity</th>
                            <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Place</th>
                            <th class="px-8 py-5 text-center"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach(range(1, 5) as $i)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-8 py-6">
                                <span class="text-sm font-bold text-gray-900">BestSeller Book Bootcamp - write</span>
                            </td>
                            <td class="px-6 py-6">
                                <span class="text-sm text-gray-600">Jan 4, 2025, 7pm</span>
                            </td>
                            <td class="px-6 py-6">
                                <span class="text-sm text-gray-600">Jan 4, 2025, 11pm</span>
                            </td>
                            <td class="px-6 py-6">
                                <span class="text-sm text-gray-600">200$</span>
                            </td>
                            <td class="px-6 py-6">
                                <span class="text-sm text-gray-600">500</span>
                            </td>
                            <td class="px-6 py-6">
                                <span class="text-sm text-gray-600">IIT</span>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.events.edit', $i) }}" class="text-gray-400 hover:text-primary transition p-2 rounded-lg hover:bg-gray-100" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <button class="text-gray-400 hover:text-red-500 transition p-2 rounded-lg hover:bg-red-50" title="Delete">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
