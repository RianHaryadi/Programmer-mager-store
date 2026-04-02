<section>
    <header>
        <h2 class="text-xl font-bold font-space text-white">
            Profile Information
        </h2>
        <p class="mt-2 text-sm text-slate-400 font-medium tracking-wide">
            Update your account's profile information and email address.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-8 space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest">Name</label>
            <input id="name" name="name" type="text" class="block w-full rounded-[1rem] border border-white/5 focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-3 transition-all shadow-inner outline-none" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            <x-input-error class="mt-2 text-red-400 text-xs font-bold" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest">Email Address</label>
            <input id="email" name="email" type="email" class="block w-full rounded-[1rem] border border-white/5 focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-3 transition-all shadow-inner outline-none" value="{{ old('email', $user->email) }}" required autocomplete="username">
            <x-input-error class="mt-2 text-red-400 text-xs font-bold" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3">
                    <p class="text-[13px] text-slate-300">
                        Your email address is unverified.

                        <button form="send-verification" class="text-purple-400 hover:text-purple-300 text-[13px] underline decoration-purple-500/30 hover:decoration-purple-400 transition-colors bg-transparent border-0 p-0 text-left">
                            Click here to re-send the verification email.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-[13px] font-medium text-emerald-400">
                            A new verification link has been sent to your email address.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="inline-flex justify-center items-center rounded-xl border border-white/10 bg-white hover:bg-gray-200 py-3 px-6 text-sm font-bold text-black shadow-[0_5px_15px_rgba(255,255,255,0.1)] focus:outline-none transition-all active:scale-[0.98] hover:-translate-y-0.5 gap-2 group">
                Save Changes <i class="ph-bold ph-floppy-disk text-lg"></i>
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-emerald-400 font-bold flex items-center gap-2 bg-emerald-500/10 px-3 py-1.5 rounded-lg border border-emerald-500/20">
                    <i class="ph-bold ph-check"></i> Saved
                </p>
            @endif
        </div>
    </form>
</section>
