@extends('layouts.app')

@section('content')
<div class="bg-[#050505] min-h-screen relative overflow-hidden font-inter text-slate-300 pt-10 pb-20">
    <!-- Grid Pattern Background -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:32px_32px]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6 relative z-10">
        
        <!-- Header Bento -->
        <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-6 glow-border relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-purple-500/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>

            <div class="z-10">
                <a href="{{ route('services.index') }}" class="inline-flex items-center text-[10px] font-bold uppercase tracking-widest text-slate-400 hover:text-white mb-3 transition-colors bg-[#111] border border-white/5 hover:bg-white/5 px-3 py-1.5 rounded-lg w-fit shadow-inner">
                    <i class="ph-bold ph-arrow-left mr-2"></i> Back to Services
                </a>
                <h1 class="text-3xl font-bold text-white tracking-tight font-space flex items-center gap-3">
                    <div class="w-10 h-10 bg-purple-500/10 border border-purple-500/20 text-purple-400 rounded-xl flex items-center justify-center shrink-0 shadow-inner">
                        <i class="ph-bold ph-code"></i>
                    </div>
                    My Requests
                </h1>
                <p class="mt-2 text-slate-400 text-sm font-medium">Track your project requests and see updates from our expert team.</p>
            </div>
            <a href="https://wa.me/6281214227283?text={{ urlencode('Halo, saya ingin request custom web development. Boleh diskusi dulu?') }}" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center justify-center font-bold text-sm bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white transition-all px-6 py-4 rounded-xl shadow-[0_5px_15px_rgba(16,185,129,0.25)] hover:shadow-[0_8px_25px_rgba(16,185,129,0.4)] hover:-translate-y-0.5 active:scale-95 gap-2 whitespace-nowrap z-10">
                <i class="ph-fill ph-whatsapp-logo text-xl"></i> Chat WhatsApp
            </a>
        </div>

        @if($requests->isEmpty())
            <div class="bg-[#0a0a0a] rounded-[2rem] p-16 text-center shadow-2xl border border-white/5 glow-border flex flex-col items-center justify-center min-h-[400px] relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-b from-white/[0.01] to-transparent pointer-events-none"></div>
                <div class="w-32 h-32 bg-[#050505] text-slate-600 rounded-full flex items-center justify-center mb-6 border border-white/5 shadow-inner relative z-10">
                    <i class="ph-duotone ph-briefcase text-6xl"></i>
                </div>
                <h3 class="text-2xl font-bold font-space text-white mb-2 relative z-10">No Requests Yet</h3>
                <p class="text-slate-400 text-sm max-w-md mx-auto mb-8 font-medium relative z-10">You have hasn't submitted any custom web development requests. When you do, they will appear here.</p>
                <a href="{{ route('services.index') }}" class="inline-flex items-center justify-center px-8 py-4 text-sm font-bold rounded-xl text-black bg-white hover:bg-gray-200 transition-all shadow-[0_5px_15px_rgba(255,255,255,0.1)] hover:-translate-y-0.5 active:scale-95 gap-2 relative z-10">
                    Explore Plans <i class="ph-bold ph-arrow-right"></i>
                </a>
            </div>
        @else
            <!-- Bento Grid of Requests -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($requests as $request)
                    <div class="bg-[#0a0a0a] rounded-[2rem] shadow-xl hover:shadow-2xl transition-all duration-300 border border-white/5 hover:border-white/10 glow-border overflow-hidden flex flex-col group relative">
                        <div class="absolute inset-0 bg-gradient-to-b from-white/[0.01] to-transparent pointer-events-none"></div>
                        
                        <!-- Header Status -->
                        <div class="px-6 py-5 border-b border-white/5 flex justify-between items-center bg-[#050505]/50 group-hover:bg-purple-500/5 transition-colors relative z-10 shadow-inner">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 bg-[#111] px-2.5 py-1.5 rounded-md border border-white/5 flex items-center gap-1.5 shadow-sm">
                                <i class="ph-bold ph-calendar-blank"></i> {{ $request->created_at->format('M d, Y') }}
                            </span>
                            {!! str_replace('bg-', 'bg-', $request->status_badge) !!}
                            <!-- We can leave the badge as is if it's already styled or style it here via JS/Tailwind if needed, but assuming filament handles it -->
                        </div>
                        
                        <!-- Body Content -->
                        <div class="p-6 flex-grow flex flex-col relative z-10">
                            <div class="mb-5">
                                <span class="inline-block px-2.5 py-1 bg-purple-500/10 border border-purple-500/20 text-purple-400 text-[10px] font-bold uppercase tracking-widest rounded-md mb-3 shadow-inner">
                                    {{ $request->service->name ?? 'Custom Service' }}
                                </span>
                                <h3 class="text-xl font-bold text-white leading-tight mb-2 font-space line-clamp-2" title="{{ $request->title }}">{{ $request->title }}</h3>
                                <p class="text-[13px] text-slate-400 line-clamp-3 leading-relaxed font-medium">{{ $request->description }}</p>
                            </div>
                            
                            <!-- Info Grid -->
                            <div class="grid grid-cols-2 gap-4 mt-auto pt-5 border-t border-white/5">
                                <div class="bg-[#050505] rounded-xl p-3 border border-white/5 shadow-inner">
                                    <span class="block text-[9px] uppercase font-bold tracking-widest text-slate-500 mb-1 flex items-center gap-1"><i class="ph-bold ph-target"></i> Deadline</span>
                                    <span class="block text-[13px] font-bold text-slate-300">{{ $request->deadline ? \Carbon\Carbon::parse($request->deadline)->format('M d, Y') : 'Flexible' }}</span>
                                </div>
                                <div class="bg-emerald-500/5 rounded-xl p-3 border border-emerald-500/10 shadow-inner">
                                    <span class="block text-[9px] uppercase font-bold tracking-widest text-emerald-500 mb-1 flex items-center gap-1"><i class="ph-bold ph-wallet"></i> Budget</span>
                                    <span class="block text-[13px] font-bold text-emerald-400">{{ $request->budget ? 'Rp '.number_format($request->budget, 0, ',', '.') : 'TBD' }}</span>
                                </div>
                            </div>

                            @if($request->admin_notes && $request->status !== 'pending')
                                <div class="mt-5 bg-purple-500/5 p-4 rounded-xl border border-purple-500/20 flex gap-3 relative overflow-hidden group/note shadow-inner">
                                    <div class="w-8 h-8 bg-[#111] text-purple-400 border border-purple-500/20 rounded-full flex items-center justify-center shrink-0 z-10 shadow-sm">
                                        <i class="ph-fill ph-chat-centered-text"></i>
                                    </div>
                                    <div class="z-10">
                                        <span class="block text-[10px] font-bold text-purple-400 uppercase tracking-widest mb-0.5">Admin Notes:</span>
                                        <p class="text-xs text-slate-300 italic font-medium">"{{ $request->admin_notes }}"</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-10 bg-[#0a0a0a] p-4 rounded-2xl shadow-xl border border-white/5 glow-border">
                {{ $requests->links() }}
            </div>
        @endif
        
    </div>
</div>
@endsection
