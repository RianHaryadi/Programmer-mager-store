<x-guest-layout>
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white tracking-tight font-space mb-2">Reset Password</h1>
        <p class="text-slate-400 font-medium text-sm">Provide your new credentials to regain access to your workspace.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest flex items-center gap-2">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                class="block w-full rounded-[1rem] border-2 border-transparent focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-4 transition-all shadow-inner placeholder:text-slate-600 outline-none"
                placeholder="dev@workspace.local">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400 text-xs font-bold" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest flex items-center gap-2">New Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="block w-full rounded-[1rem] border-2 border-transparent focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-4 transition-all shadow-inner placeholder:text-slate-600 outline-none"
                placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400 text-xs font-bold" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest flex items-center gap-2">Confirm New Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="block w-full rounded-[1rem] border-2 border-transparent focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-4 transition-all shadow-inner placeholder:text-slate-600 outline-none"
                placeholder="••••••••">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400 text-xs font-bold" />
        </div>

        <button type="submit" class="w-full inline-flex justify-center items-center rounded-xl border border-white/10 bg-white hover:bg-gray-200 py-4 px-8 text-sm font-bold text-black shadow-[0_5px_15px_rgba(255,255,255,0.1)] focus:outline-none transition-all active:scale-[0.98] hover:-translate-y-0.5 gap-2 group mt-8">
            Reset Password <i class="ph-bold ph-key text-lg group-hover:rotate-12 transition-transform"></i>
        </button>
    </form>
</x-guest-layout>
