<nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            <div class="flex items-center gap-12">
                <a href="/" class="text-2xl font-bold flex items-center">
                    <span class="text-black">Event</span>
                    <span class="text-primary ml-1">Planner</span>
                </a>
                
                <div class="hidden sm:flex items-center gap-6">
                    @role('admin')
                    <a href="{{ route('admin.events') }}" class="text-sm font-medium transition {{ request()->routeIs('admin.events') ? 'text-primary font-bold border-b-2 border-primary py-7' : 'text-gray-500 hover:text-primary' }}">Events</a>
                    <a href="{{ route('admin.categories') }}" class="text-sm font-medium transition {{ request()->routeIs('admin.categories') ? 'text-primary font-bold border-b-2 border-primary py-7' : 'text-gray-500 hover:text-primary' }}">Categories</a>
                    <a href="{{ route('admin.registrations.index') }}" class="text-sm font-medium transition {{ request()->routeIs('admin.registrations.index') || request()->routeIs('admin.dashboard') ? 'text-primary font-bold border-b-2 border-primary py-7' : 'text-gray-500 hover:text-primary' }}">Registrations</a>
                    @endrole
                    @role('user')
                    <a href="{{ route('home') }}" class="text-sm font-medium transition {{ request()->routeIs('home') ? 'text-primary font-bold border-b-2 border-primary py-7' : 'text-gray-500 hover:text-primary' }}">Events</a>
                        <a href="{{ route('registrations.index') }}" class="text-sm font-medium transition {{ request()->routeIs('registrations.index') ? 'text-primary font-bold border-b-2 border-primary py-7' : 'text-gray-500 hover:text-primary' }}">Registrations</a>
                    @endrole
                </div>
            </div>

            <!-- User Info & Logout -->
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-gray-900 leading-none">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                    </div>
                    <img src="https://i.pravatar.cc/150?u={{ Auth::id() }}" alt="User" class="w-10 h-10 rounded-full border border-gray-100">
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 transition shadow-sm" title="Logout">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>