@extends('layouts.auth')

@section('title', 'Sign In')
@section('heading', 'Sign In to Event Planner')
@section('subtitle', 'To keep connected with us provide us with your information')
@section('actionLink', route('register'))
@section('actionText', 'Sign Up')
@section('image')
    {{ asset('images/login.png') }}
@endsection


@section('content')
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <h1 class="text-3xl font-black text-center mb-10 text-gray-900">Sign In to Event Planner</h1>

        <!-- Email Address -->
        <div class="space-y-2">
            <label for="email" class="text-[10px] font-black uppercase tracking-widest text-[#4D4D4D]">Your Email</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" 
                   placeholder="Enter your mail"
                   class="w-full bg-[#FAFAFA] border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <div class="flex justify-between items-center">
                <label for="password" class="text-[10px] font-black uppercase tracking-widest text-[#4D4D4D]">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-[10px] font-bold text-gray-400 hover:text-primary" href="{{ route('password.request') }}">
                        Forgot your password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   placeholder="Enter your password"
                   class="w-full bg-[#FAFAFA] border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <button type="submit" class="w-full bg-primary hover:bg-primary-dark transition text-white py-4 rounded-xl font-bold shadow-xl shadow-primary/30 mt-4">
            Sign In
        </button>
    </form>
@endsection
