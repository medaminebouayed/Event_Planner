@extends('layouts.dashboard')

@section('title', 'Manage Categories')

@section('content')
    <div x-data="{ openCreateModal: {{ $errors->has('name') ? 'true' : 'false' }} }" class="mb-10">
        <div class="flex justify-between items-center mb-12">
            <h1 class="text-4xl font-extrabold text-primary italic">Manage Categories</h1>
            <button @click="openCreateModal = true" class="bg-primary hover:bg-primary-dark transition text-white px-8 py-3 rounded-xl font-bold text-sm shadow-lg shadow-primary/20">
                Create category
            </button>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-8 border-b border-gray-50">
                <h2 class="text-xl font-bold text-gray-900">Categories Listing</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-8 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest">Category Name</th>
                            <th class="px-6 py-5 text-xs font-bold text-gray-400 uppercase tracking-widest w-40">Events Count</th>
                            <th class="px-8 py-5 text-center w-32">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($categories as $category)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-8 py-6">
                                <span class="text-sm font-bold text-gray-900">{{ $category->name }}</span>
                            </td>
                            <td class="px-6 py-6" >
                                <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-bold">{{ $category->events()->count() }}</span>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-gray-400 hover:text-primary transition p-2 rounded-lg hover:bg-gray-100" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-red-500 transition p-2 rounded-lg hover:bg-red-50" title="Delete">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-8 py-6 text-center text-gray-500">No categories found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Create Category Modal -->
        <div 
            x-show="openCreateModal" 
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            style="display: none;"
        >
            <div 
                class="bg-white w-full max-w-lg rounded-[2.5rem] overflow-hidden shadow-2xl"
                @click.away="openCreateModal = false"
                x-transition:enter="transition ease-out duration-300 transform scale-95"
                x-transition:enter-start="scale-95 opacity-0"
                x-transition:enter-end="scale-100 opacity-100"
            >
                <div class="p-10 md:p-12">
                    <h2 class="text-3xl font-black text-gray-900 mb-8 tracking-tight italic">Create Category</h2>
                    
                    <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-8">
                        @csrf
                        <div class="space-y-3">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Category Name</label>
                            <input type="text" name="name" placeholder="e.g. Technology, Health, Music" class="w-full bg-gray-50 border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none font-medium text-gray-900" required>
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div class="flex justify-end gap-4 pt-4">
                            <button type="button" @click="openCreateModal = false" class="px-8 py-4 rounded-xl font-bold text-sm text-gray-500 hover:bg-gray-50 transition">
                                Cancel
                            </button>
                            <x-primary-button>
                                Create Category
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection