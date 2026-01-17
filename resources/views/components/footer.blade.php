<footer class="bg-dark-blue text-white pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-center mb-12">
            <h2 class="text-3xl font-bold mb-8">Event <span class="text-white opacity-80 font-normal italic">Planner</span></h2>
            
            <!-- Newsletter -->
            <div class="w-full max-w-xl flex flex-col sm:flex-row gap-4 mb-12">
                <input type="email" placeholder="Enter your mail" class="flex-grow bg-[#1A1A8E] border-none rounded-lg px-6 py-4 text-white placeholder-gray-400 focus:ring-2 focus:ring-primary outline-none">
                <button class="bg-primary hover:bg-primary-dark transition text-white px-8 py-4 rounded-lg font-semibold shadow-lg shadow-primary/30">Subscribe</button>
            </div>

            <!-- Links -->
            <div class="flex flex-wrap justify-center gap-8 mb-12 border-t border-white/10 pt-12 w-full">
                <a href="/" class="hover:text-primary transition">Home</a>
                <a href="{{ route('register') }}" class="hover:text-primary transition">Sign UP</a>
                <a href="{{ route('login') }}" class="hover:text-primary transition">Sign In</a>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-white/10 pt-8 flex flex-col sm:flex-row justify-center items-center text-sm text-gray-400">
            <p>Non Copyrighted © 2025 Event Planner</p>
        </div>
    </div>
</footer>
