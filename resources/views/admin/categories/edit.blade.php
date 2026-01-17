@extends('layouts.dashboard')

@section('title', 'Edit Category')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-10 flex items-center gap-4">
            <a href="{{ route('admin.categories') }}" class="w-10 h-10 rounded-xl bg-white border border-gray-100 flex items-center justify-center text-gray-400 hover:text-primary transition shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-3xl font-black text-gray-900">Edit Category</h1>
        </div>

        <form action="{{ route('admin.categories.update', $categorie->id) }}" method="POST" class="space-y-8 bg-white p-10 rounded-3xl border border-gray-100 shadow-sm">
            @csrf
            @method('PUT')
            
            <div class="space-y-2">
                <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Category Name</label>
                <input type="text" name="name" value="{{ $categorie->name }}" class="w-full bg-gray-50 border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none font-medium" required>
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="flex justify-end gap-4 pt-6">
                <a href="{{ route('admin.categories') }}" class="px-8 py-4 rounded-xl font-bold text-sm text-gray-500 hover:bg-gray-50 transition">Cancel</a>
                <button type="submit" class="bg-primary hover:bg-primary-dark transition text-white px-10 py-4 rounded-xl font-bold text-sm shadow-xl shadow-primary/20">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
@endsection