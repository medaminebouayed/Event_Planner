<div x-data="{ show: true }" 
    x-show="show"
    x-transition
    class="fixed inset-0 z-50 overflow-y-auto"
    style="display: none;">
<!-- Backdrop -->
<div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="show = false"></div>

<!-- Modal -->
<div class="flex min-h-screen items-center justify-center p-4">
    <div @click.away="show = false"
            class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 text-center">
        <!-- Close button -->
        <button @click="show = false" 
                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <!-- Success Icon -->
        <div class="mx-auto w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <!-- Message -->
        <h3 class="text-2xl font-bold text-gray-900 mb-2">Welcome to Event Planner!</h3>
        <p class="text-gray-600 mb-6">Your registration was successful. You can now browse and register for upcoming events.</p>

        <!-- Action Button -->
        <button @click="show = false" 
                class="w-full bg-primary text-white px-6 py-3 rounded-xl font-bold hover:bg-primary-dark transition">
            Start Exploring
        </button>
    </div>
</div>
</div>