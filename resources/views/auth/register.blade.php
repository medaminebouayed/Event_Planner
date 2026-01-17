@extends('layouts.auth')

@section('title', 'Sign Up')
@section('heading', 'Welcome back')
@section('subtitle', 'To keep connected with us provide us with your information')
@section('actionLink', route('login'))
@section('actionText', 'Sign In')
@section('image')
    {{ asset('images/register.png') }}
@endsection


@section('content')
    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <h1 class="text-3xl font-black text-center mb-10 text-gray-900">Sign Up to Event Planner</h1>

        <!-- Name -->
        <div class="space-y-2">
            <label for="name" class="text-[10px] font-black uppercase tracking-widest text-[#4D4D4D]">Your Name</label>
            <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                class="w-full bg-[#FAFAFA] border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="space-y-2">
            <label for="email" class="text-[10px] font-black uppercase tracking-widest text-[#4D4D4D]">Your Email</label>
            <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                   placeholder="Enter your email"
                   class="w-full bg-[#FAFAFA] border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <label for="password" class="text-[10px] font-black uppercase tracking-widest text-[#4D4D4D]">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   placeholder="Enter your password"
                   class="w-full bg-[#FAFAFA] border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="space-y-2">
            <label for="password_confirmation" class="text-[10px] font-black uppercase tracking-widest text-[#4D4D4D]">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   placeholder="Enter your password"
                   class="w-full bg-[#FAFAFA] border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="w-full bg-primary hover:bg-primary-dark transition text-white py-4 rounded-xl font-bold shadow-xl shadow-primary/30 mt-4">
            Sign Up
        </button>
    </form>
@endsection
