<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-white tracking-tight font-space mb-2">Verify Account</h1>
        <p class="text-slate-400 font-medium text-sm">Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 font-medium text-[13px] text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 p-4 rounded-xl shadow-inner flex items-start gap-3">
            <i class="ph-fill ph-check-circle text-lg shrink-0"></i>
            <span>A new verification link has been sent to the email address you provided during registration.</span>
        </div>
    @endif

    <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
            @csrf

            <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center rounded-xl border border-white/10 bg-white hover:bg-gray-200 py-3.5 px-6 text-sm font-bold text-black shadow-[0_5px_15px_rgba(255,255,255,0.1)] focus:outline-none transition-all active:scale-[0.98] hover:-translate-y-0.5 gap-2 group">
                Resend Email <i class="ph-bold ph-paper-plane-right text-lg group-hover:-translate-y-0.5 group-hover:translate-x-0.5 transition-transform"></i>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
            @csrf

            <button type="submit" class="w-full sm:w-auto text-sm font-bold text-slate-500 hover:text-white transition-colors py-3.5 px-6 rounded-xl border border-transparent hover:bg-white/5 hover:border-white/10 focus:outline-none">
                Log Out
            </button>
        </form>
    </div>
</x-guest-layout>
