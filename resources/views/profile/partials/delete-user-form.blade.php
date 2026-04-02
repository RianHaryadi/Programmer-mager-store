<section class="space-y-6">
    <header>
        <h2 class="text-xl font-bold font-space text-red-500">
            Delete Account
        </h2>
        <p class="mt-2 text-sm text-slate-400 font-medium tracking-wide leading-relaxed">
            Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.
        </p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex justify-center items-center rounded-xl border border-red-500/20 bg-red-500/10 hover:bg-red-500/20 py-3 px-6 text-sm font-bold text-red-400 shadow-inner focus:outline-none transition-all active:scale-[0.98] hover:-translate-y-0.5 mt-4"
    >
        Delete Account
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8 bg-[#0a0a0a] border border-white/5 relative overflow-hidden group glow-border">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-red-500/10 via-transparent to-transparent pointer-events-none"></div>
            @csrf
            @method('delete')

            <h2 class="text-xl font-bold font-space text-white relative z-10 flex items-center gap-3">
                <i class="ph-fill ph-warning-circle text-2xl text-red-500"></i> Are you sure you want to delete your account?
            </h2>

            <p class="mt-4 text-sm text-slate-400 font-medium leading-relaxed relative z-10">
                Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.
            </p>

            <div class="mt-6 relative z-10">
                <label for="password" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest flex items-center gap-2">Confirm Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="block w-full rounded-[1rem] border border-red-500/20 focus:bg-[#111] focus:border-red-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-3 transition-all shadow-inner outline-none"
                    placeholder="••••••••"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-red-400 text-xs font-bold" />
            </div>

            <div class="mt-8 flex justify-end gap-3 relative z-10">
                <button type="button" x-on:click="$dispatch('close')" class="inline-flex justify-center items-center rounded-xl border border-white/10 bg-white/5 hover:bg-white/10 py-3 px-6 text-sm font-bold text-white shadow-inner focus:outline-none transition-all active:scale-[0.98]">
                    Cancel
                </button>

                <button type="submit" class="inline-flex justify-center items-center rounded-xl border border-transparent bg-red-500 hover:bg-red-600 py-3 px-6 text-sm font-bold text-white shadow-[0_5px_15px_rgba(239,68,68,0.2)] focus:outline-none transition-all active:scale-[0.98]">
                    Delete Account
                </button>
            </div>
        </form>
    </x-modal>
</section>
