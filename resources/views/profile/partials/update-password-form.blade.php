<section>
    <header>
        <h2 class="text-xl font-bold font-space text-white">
            Update Password
        </h2>
        <p class="mt-2 text-sm text-slate-400 font-medium tracking-wide">
            Ensure your account is using a long, random password to stay secure.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-8 space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest">Current Password</label>
            <input id="update_password_current_password" name="current_password" type="password" class="block w-full rounded-[1rem] border border-white/5 focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-3 transition-all shadow-inner outline-none" autocomplete="current-password">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-red-400 text-xs font-bold" />
        </div>

        <div>
            <label for="update_password_password" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest">New Password</label>
            <input id="update_password_password" name="password" type="password" class="block w-full rounded-[1rem] border border-white/5 focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-3 transition-all shadow-inner outline-none" autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-red-400 text-xs font-bold" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest">Confirm Password</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="block w-full rounded-[1rem] border border-white/5 focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-3 transition-all shadow-inner outline-none" autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-red-400 text-xs font-bold" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="inline-flex justify-center items-center rounded-xl border border-white/10 bg-white hover:bg-gray-200 py-3 px-6 text-sm font-bold text-black shadow-[0_5px_15px_rgba(255,255,255,0.1)] focus:outline-none transition-all active:scale-[0.98] hover:-translate-y-0.5 gap-2 group">
                Save Changes <i class="ph-bold ph-key text-lg"></i>
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-emerald-400 font-bold flex items-center gap-2 bg-emerald-500/10 px-3 py-1.5 rounded-lg border border-emerald-500/20">
                    <i class="ph-bold ph-check"></i> Saved
                </p>
            @endif
        </div>
    </form>
</section>
