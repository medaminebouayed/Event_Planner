@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <div class="mb-8">
        <h1 class="text-4xl font-black text-gray-900 mb-2 tracking-tight">Reset Password</h1>
        <p class="text-gray-500 font-medium">Please enter your new password below to secure your account.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="space-y-2">
            <label for="email" class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                   class="w-full bg-gray-50 border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none font-medium text-gray-900 placeholder-gray-300"
                   placeholder="Enter your email">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <label for="password" class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">New Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="w-full bg-gray-50 border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none font-medium text-gray-900 placeholder-gray-300"
                   placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="space-y-2">
            <label for="password_confirmation" class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="w-full bg-gray-50 border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none font-medium text-gray-900 placeholder-gray-300"
                   placeholder="••••••••">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-primary hover:bg-primary-dark transition text-white py-4 rounded-xl font-black shadow-xl shadow-primary/20 text-sm">
                Reset Password
            </button>
        </div>
    </form>
@endsection
