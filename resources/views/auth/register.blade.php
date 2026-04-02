<x-guest-layout>
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white tracking-tight font-space mb-2">Initialize Account</h1>
        <p class="text-slate-400 font-medium text-sm">Provision your developer workspace and gain access to all assets.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest flex items-center gap-2">Developer Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                class="block w-full rounded-[1rem] border-2 border-transparent focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-4 transition-all shadow-inner placeholder:text-slate-600 outline-none"
                placeholder="Senior Engineer">
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400 text-xs font-bold" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest flex items-center gap-2">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                class="block w-full rounded-[1rem] border-2 border-transparent focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-4 transition-all shadow-inner placeholder:text-slate-600 outline-none"
                placeholder="dev@workspace.local">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400 text-xs font-bold" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest flex items-center gap-2">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="block w-full rounded-[1rem] border-2 border-transparent focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-4 transition-all shadow-inner placeholder:text-slate-600 outline-none"
                placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400 text-xs font-bold" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest flex items-center gap-2">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="block w-full rounded-[1rem] border-2 border-transparent focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-4 transition-all shadow-inner placeholder:text-slate-600 outline-none"
                placeholder="••••••••">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400 text-xs font-bold" />
        </div>

        <button type="submit" class="w-full inline-flex justify-center items-center rounded-xl border border-white/10 bg-white hover:bg-gray-200 py-4 px-8 text-sm font-bold text-black shadow-[0_5px_15px_rgba(255,255,255,0.1)] focus:outline-none transition-all active:scale-[0.98] hover:-translate-y-0.5 gap-2 group mt-8">
            Create Workspace <i class="ph-bold ph-rocket-launch text-lg group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></i>
        </button>
        
        <p class="text-center text-[11px] font-bold uppercase tracking-widest text-slate-500 mt-6">
            Already provisioned? <a href="{{ route('login') }}" class="text-purple-400 hover:text-purple-300 transition-colors border-b border-purple-500/30 hover:border-purple-400 pb-0.5">Authenticate Auth</a>
        </p>
    </form>
</x-guest-layout>
