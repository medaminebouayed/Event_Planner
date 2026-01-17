<nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="/" class="text-2xl font-bold flex items-center">
                    <span class="text-black">Event</span>
                    <span class="text-primary ml-1">Planner</span>
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="hidden sm:ml-6 sm:flex sm:space-x-8 items-center">
                <a href="/" class="text-gray-600 hover:text-primary px-3 py-2 text-sm font-medium">Home</a>
                <a href="{{ route('home2') }}" class="text-gray-600 hover:text-primary px-3 py-2 text-sm font-medium">Home 2</a>
                <a href="{{ route('home3') }}" class="text-gray-600 hover:text-primary px-3 py-2 text-sm font-medium">Home 3</a>
                <a href="{{ route('profile.edit') }}" class="text-gray-600 hover:text-primary px-3 py-2 text-sm font-medium">Profile</a>
                <a href="{{ route('registrations.index') }}" class="text-gray-600 hover:text-primary px-3 py-2 text-sm font-medium">My Registrations</a>
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-primary px-3 py-2 text-sm font-medium">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-primary px-3 py-2 text-sm font-medium">Login</a>
                    <a href="{{ route('register') }}" class="bg-primary text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-primary-dark transition duration-150 shadow-lg shadow-primary/20">Signup</a>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="flex items-center sm:hidden">
                <button type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary" aria-controls="mobile-menu" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>
