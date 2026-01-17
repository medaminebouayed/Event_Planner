@extends('layouts.dashboard')

@section('title', 'Create Event')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-10 flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-primary transition shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-3xl font-black text-gray-900">Create New Event</h1>
        </div>

        <form action="{{ route('admin.events.store') }}" method="POST" class="space-y-8 bg-white p-10 rounded-3xl border border-gray-100 shadow-sm" enctype="multipart/form-data">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Title -->
                <div class="md:col-span-2 space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Event Title</label>
                    <x-text-input type="text" name="title" placeholder="Enter event title" required value="{{ old('title') }}" />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>

                <!-- Category -->
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Category</label>
                    <select name="category_id" class="w-full bg-gray-50 border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none font-medium cursor-pointer" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                <!-- Pricing -->
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Pricing ($)</label>
                    <x-text-input type="number" step="0.01" name="price" placeholder="0 for Free" required value="{{ old('price', 0) }}" />
                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                </div>

                <!-- Date -->
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Start Date & Time</label>
                    <x-text-input type="datetime-local" name="start_date" required value="{{ old('start_date') }}" />
                    <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                </div>

                <!-- End Date -->
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">End Date & Time</label>
                    <x-text-input type="datetime-local" name="end_date" required value="{{ old('end_date') }}" />
                    <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                </div>

                <!-- Capacity -->
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Capacity</label>
                    <x-text-input type="number" name="capacity" placeholder="Max persons" required value="{{ old('capacity') }}" />
                    <x-input-error :messages="$errors->get('capacity')" class="mt-2" />
                </div>

                <!-- Description -->
                <div class="md:col-span-2 space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Description</label>
                    <textarea rows="6" name="description" placeholder="Describe your event..." class="w-full bg-gray-50 border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none font-medium resize-none" required>{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <!-- Location -->
                <div class="md:col-span-2 space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Location / Venue</label>
                    <x-text-input type="text" name="place" placeholder="Physical address or Online link" required value="{{ old('place') }}" />
                    <x-input-error :messages="$errors->get('place')" class="mt-2" />
                </div>

                <!-- Status -->
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Status</label>
                    <select name="status" class="w-full bg-gray-50 border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none font-medium text-gray-900 cursor-pointer" required>
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>

                <!-- Image Upload -->
                <div class="md:col-span-2 space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Event Image</label>
                    <input type="file" name="image" accept="image/*" class="w-full">
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                </div>
            </div>

            <div class="flex justify-end gap-4 pt-6">
                <a href="{{ route('admin.events') }}" class="px-8 py-4 rounded-xl font-bold text-sm text-gray-500 hover:bg-gray-50 transition">Cancel</a>
                <x-primary-button>
                    Publish Event
                </x-primary-button>
            </div>
        </form>
    </div>
@endsection