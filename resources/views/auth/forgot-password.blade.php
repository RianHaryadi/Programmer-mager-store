<x-guest-layout>
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white tracking-tight font-space mb-2">Recover Access</h1>
        <p class="text-slate-400 font-medium text-sm">Forgot your password? No problem. Just let us know your email address and we will email you a password reset link.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest flex items-center gap-2">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="block w-full rounded-[1rem] border-2 border-transparent focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-4 transition-all shadow-inner placeholder:text-slate-600 outline-none"
                placeholder="dev@workspace.local">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400 text-xs font-bold" />
        </div>

        <button type="submit" class="w-full inline-flex justify-center items-center rounded-xl border border-white/10 bg-white hover:bg-gray-200 py-4 px-8 text-sm font-bold text-black shadow-[0_5px_15px_rgba(255,255,255,0.1)] focus:outline-none transition-all active:scale-[0.98] hover:-translate-y-0.5 gap-2 group mt-8">
            Email Reset Link <i class="ph-bold ph-paper-plane-right text-lg group-hover:-translate-y-0.5 group-hover:translate-x-0.5 transition-transform"></i>
        </button>
    </form>
</x-guest-layout>
