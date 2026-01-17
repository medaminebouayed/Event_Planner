@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
    <div class="mb-8">
        <h1 class="text-4xl font-black text-gray-900 mb-2 tracking-tight">Forgot Password?</h1>
        <p class="text-gray-500 font-medium">No problem. Just let us know your email address and we will email you a password reset link.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div class="space-y-2">
            <label for="email" class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full bg-gray-50 border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none font-medium text-gray-900 placeholder-gray-300"
                   placeholder="Enter your email">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <button type="submit" class="w-full bg-primary hover:bg-primary-dark transition text-white py-4 rounded-xl font-black shadow-xl shadow-primary/20 text-sm">
                Email Password Reset Link
            </button>
        </div>

        <div class="text-center pt-4">
            <a href="{{ route('login') }}" class="text-sm font-bold text-primary hover:underline">Back to Sign In</a>
        </div>
    </form>
@endsection
