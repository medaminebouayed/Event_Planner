@extends('layouts.auth')

@section('title', 'Verify Email')

@section('content')
    <div class="mb-8">
        <h1 class="text-4xl font-black text-gray-900 mb-2 tracking-tight">Verify Email</h1>
        <p class="text-gray-500 font-medium">Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you?</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 p-4 rounded-xl bg-green-50 text-green-700 text-sm font-bold border border-green-100 flex items-center gap-3">
            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            {{ __('A new verification link has been sent to your email address.') }}
        </div>
    @endif

    <div class="space-y-6">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full bg-primary hover:bg-primary-dark transition text-white py-4 rounded-xl font-black shadow-xl shadow-primary/20 text-sm">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-sm font-bold text-gray-400 hover:text-primary transition underline decoration-dashed underline-offset-4">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
@endsection
