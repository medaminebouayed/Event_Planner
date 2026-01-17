<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Event Planner')) - Authentication</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white h-screen">
    <div class="flex h-full flex-col lg:flex-row">
        <!-- Image Side -->
        <div class="relative hidden lg:block lg:w-1/2 h-full">
            <img src="@yield('image')" 
                 alt="Auth Scene" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/50 flex flex-col justify-center items-center text-center p-12">
                <h2 class="text-white text-5xl font-black mb-6">@yield('heading', 'Hello Friend')</h2>
                <p class="text-white/80 text-lg max-w-md leading-relaxed mb-10">@yield('subtitle', 'To keep connected with us provide us with your information')</p>
                
                @hasSection('actionLink')
                    <a href="@yield('actionLink')" class="px-12 py-3 rounded-xl border border-white/30 backdrop-blur-md text-white font-bold hover:bg-white hover:text-black transition-all">
                        @yield('actionText', 'Sign Up')
                    </a>
                @endif
            </div>
        </div>

        <!-- Form Side -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 overflow-y-auto">
            <div class="w-full max-w-md">
                <div class="mb-12 text-center">
                    <a href="/" class="text-2xl font-bold">
                        <span class="text-black">Event</span>
                        <span class="text-primary ml-1">Planner</span>
                    </a>
                </div>
                
                <x-alert />
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
