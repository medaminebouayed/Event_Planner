@extends('layouts.auth')

@section('title', 'Confirm Password')

@section('content')
    <div class="mb-8">
        <h1 class="text-4xl font-black text-gray-900 mb-2 tracking-tight">Security Check</h1>
        <p class="text-gray-500 font-medium">This is a secure area. Please confirm your password before continuing.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
        @csrf

        <!-- Password -->
        <div class="space-y-2">
            <label for="password" class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="w-full bg-gray-50 border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none font-medium text-gray-900 placeholder-gray-300"
                   placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-primary hover:bg-primary-dark transition text-white py-4 rounded-xl font-black shadow-xl shadow-primary/20 text-sm">
                Confirm Password
            </button>
        </div>

        <div class="text-center pt-4">
            <a href="{{ url()->previous() }}" class="text-sm font-bold text-gray-400 hover:text-primary transition">Go Back</a>
        </div>
    </form>
@endsection
