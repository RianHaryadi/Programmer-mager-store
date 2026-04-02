<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white tracking-tight font-space mb-2">Welcome Back</h1>
        <p class="text-slate-400 font-medium text-sm">Authenticate to access your workspace and digital assets.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                class="block w-full rounded-[1rem] border-2 border-transparent focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-4 transition-all shadow-inner placeholder:text-slate-600 outline-none"
                placeholder="dev@workspace.local">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400 text-xs font-bold" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest flex items-center justify-between gap-2">
                <span>Password</span>
                @if (Route::has('password.request'))
                    <a class="text-[10px] text-purple-400 hover:text-purple-300 transition-colors uppercase tracking-widest" href="{{ route('password.request') }}">
                        Recover Access
                    </a>
                @endif
            </label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="block w-full rounded-[1rem] border-2 border-transparent focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-4 transition-all shadow-inner placeholder:text-slate-600 outline-none"
                placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400 text-xs font-bold" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <div class="relative flex items-center justify-center w-5 h-5 mr-3">
                    <input id="remember_me" type="checkbox" name="remember" class="peer appearance-none w-5 h-5 bg-[#050505] border border-white/10 rounded overflow-hidden checked:bg-purple-600 checked:border-purple-600 transition-colors cursor-pointer outline-none shadow-inner">
                    <i class="ph-bold ph-check text-white absolute text-xs opacity-0 peer-checked:opacity-100 pointer-events-none transition-opacity"></i>
                </div>
                <span class="text-sm font-semibold text-slate-400 group-hover:text-slate-200 transition-colors">Remember Session</span>
            </label>
        </div>

        <button type="submit" class="w-full inline-flex justify-center items-center rounded-xl border border-white/10 bg-white hover:bg-gray-200 py-4 px-8 text-sm font-bold text-black shadow-[0_5px_15px_rgba(255,255,255,0.1)] focus:outline-none transition-all active:scale-[0.98] hover:-translate-y-0.5 gap-2 group mt-8">
            Authenticate <i class="ph-bold ph-arrow-right text-lg group-hover:translate-x-1 transition-transform"></i>
        </button>
        
        <p class="text-center text-[11px] font-bold uppercase tracking-widest text-slate-500 mt-6">
            New developer? <a href="{{ route('register') }}" class="text-purple-400 hover:text-purple-300 transition-colors border-b border-purple-500/30 hover:border-purple-400 pb-0.5">Initialize Account</a>
        </p>
    </form>
</x-guest-layout>
