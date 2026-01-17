<section>
    <header class="mb-8">
        <h2 class="text-2xl font-black text-gray-900 tracking-tight italic">Update Password</h2>
        <p class="text-sm text-gray-500 font-medium mt-2">Ensure your account is using a long, random password to stay secure.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div class="space-y-2">
            <label for="update_password_current_password" class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Current Password</label>
            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                   class="w-full bg-gray-50 border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none font-medium text-gray-900 placeholder-gray-300"
                   placeholder="••••••••">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div class="space-y-2">
            <label for="update_password_password" class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">New Password</label>
            <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                   class="w-full bg-gray-50 border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none font-medium text-gray-900 placeholder-gray-300"
                   placeholder="••••••••">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div class="space-y-2">
            <label for="update_password_password_confirmation" class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Confirm Password</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                   class="w-full bg-gray-50 border-none rounded-xl px-6 py-4 text-sm focus:ring-2 focus:ring-primary outline-none font-medium text-gray-900 placeholder-gray-300"
                   placeholder="••••••••">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-6 pt-4">
            <button type="submit" class="bg-primary hover:bg-primary-dark transition text-white px-10 py-4 rounded-xl font-bold text-sm shadow-xl shadow-primary/20">
                Update Password
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                   class="text-sm font-bold text-green-600 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    Password updated
                </p>
            @endif
        </div>
    </form>
</section>
