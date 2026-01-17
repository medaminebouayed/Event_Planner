@if(session('success') || session('error') || session('status'))
    <div 
        x-data="{ show: true }" 
        x-show="show" 
        x-init="setTimeout(() => show = false, 5000)"
        class="fixed top-24 right-8 z-[100] max-w-sm w-full transition-all duration-500"
        x-transition:enter="translate-x-full opacity-0"
        x-transition:enter-end="translate-x-0 opacity-100"
        x-transition:leave="translate-x-full opacity-0"
    >
        @if(session('success'))
            <div class="bg-white border-l-4 border-green-500 shadow-2xl rounded-2xl p-5 flex items-start gap-4 ring-1 ring-black/5">
                <div class="bg-green-100 p-2 rounded-xl text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div class="flex-grow pt-0.5">
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Success</p>
                    <p class="text-sm font-bold text-gray-900 leading-tight italic">{{ session('success') }}</p>
                </div>
                <button @click="show = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-white border-l-4 border-red-500 shadow-2xl rounded-2xl p-5 flex items-start gap-4 ring-1 ring-black/5">
                <div class="bg-red-100 p-2 rounded-xl text-red-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div class="flex-grow pt-0.5">
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Error</p>
                    <p class="text-sm font-bold text-gray-900 leading-tight italic">{{ session('error') }}</p>
                </div>
                <button @click="show = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        @if(session('status'))
            <div class="bg-white border-l-4 border-primary shadow-2xl rounded-2xl p-5 flex items-start gap-4 ring-1 ring-black/5">
                <div class="bg-primary/10 p-2 rounded-xl text-primary">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="flex-grow pt-0.5">
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Notice</p>
                    <p class="text-sm font-bold text-gray-900 leading-tight italic">{{ session('status') }}</p>
                </div>
                <button @click="show = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif
    </div>
@endif
