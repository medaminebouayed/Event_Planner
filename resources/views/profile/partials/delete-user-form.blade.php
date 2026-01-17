<section class="space-y-8">
    <header>
        <h2 class="text-2xl font-black text-red-600 tracking-tight italic">Delete Account</h2>
        <p class="text-sm text-gray-500 font-medium mt-2 italic">Once your account is deleted, all of its resources and data will be permanently wiped. Proceed with absolute caution.</p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-red-500 hover:bg-red-600 transition text-white px-8 py-4 rounded-xl font-bold text-sm shadow-xl shadow-red-500/20"
    >
        Delete Account
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-12 md:p-16">
            @csrf
            @method('delete')

            <h2 class="text-3xl font-black text-gray-900 mb-4 tracking-tight leading-none italic">
                Are you sure?
            </h2>

            <p class="text-gray-500 font-medium mb-10 leading-relaxed">
                Once deleted, your account data cannot be recovered. Please enter your password to confirm this action.
            </p>

            <div class="space-y-3">
                <label for="password" class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Password</label>
                <input id="password" name="password" type="password" placeholder="Confirm your password"
                       class="w-full bg-gray-50 border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none font-medium text-gray-900 placeholder-gray-300">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-10 flex flex-col md:flex-row gap-4">
                <button type="button" x-on:click="$dispatch('close')" class="flex-1 py-4 rounded-xl border-2 border-gray-100 text-gray-400 font-bold text-sm hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" class="flex-1 bg-red-500 hover:bg-red-600 transition text-white py-4 rounded-xl font-black shadow-xl shadow-red-500/20 text-sm">
                    Delete Permanently
                </button>
            </div>
        </form>
    </x-modal>
</section>
