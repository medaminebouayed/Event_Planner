@extends('layouts.dashboard')

@section('title', 'Profile Settings')

@section('content')
    <div class="mb-10">
        <h1 class="text-4xl font-extrabold text-primary mb-12 italic">Profile Settings</h1>
        
        <div class="space-y-12">
            <!-- Update Profile Info -->
            <div class="bg-white p-8 md:p-12 rounded-[2.5rem] border border-gray-100 shadow-sm">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password -->
            <div class="bg-white p-8 md:p-12 rounded-[2.5rem] border border-gray-100 shadow-sm">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account -->
            <div class="bg-white p-8 md:p-12 rounded-[2.5rem] border border-red-50 shadow-sm bg-red-50/10">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
@endsection
