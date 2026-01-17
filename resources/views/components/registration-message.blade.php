<div 
    x-data="{ show: true }" 
    x-show="show"
    x-init="setTimeout(() => show = false, 5000)"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 transform translate-y-4"
    x-transition:enter-end="opacity-100 transform translate-y-0"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="opacity-100 transform translate-y-0"
    x-transition:leave-end="opacity-0 transform translate-y-4"
    class="fixed bottom-10 right-10 z-[100]"
>
    <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 p-6 flex flex-col items-center min-w-[300px]">
        <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        
        <h3 class="text-xl font-bold text-gray-900 mb-2">Registration Successful</h3>
        <p class="text-gray-500 text-center text-sm mb-6">
            You have successfully registered for the event. We've sent the details to your email.
        </p>

        <button 
            @click="show = false"
            class="w-full bg-primary hover:bg-primary-dark transition text-white py-3 rounded-xl font-bold text-sm shadow-xl shadow-primary/20"
        >
            Dismiss
        </button>
    </div>
</div>
