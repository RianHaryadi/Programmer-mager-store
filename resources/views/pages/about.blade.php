@extends('layouts.app')

@section('content')
<!-- Full Dark Mode Layout inspired by Linear & Vercel -->
<div class="bg-[#050505] min-h-screen relative overflow-hidden font-inter text-slate-300 pt-10 pb-20">
    
    <!-- Background mesh gradient & noise -->
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-[0.2] mix-blend-color-dodge pointer-events-none"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#111] via-[#050505] to-[#050505] -z-10"></div>
    <div class="absolute top-[-10%] right-[-10%] w-[50%] h-[50%] bg-blue-600/10 blur-[120px] rounded-full mix-blend-screen pointer-events-none"></div>

    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Bento Grid Content -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 auto-rows-[minmax(250px,auto)] relative z-10">
            
            <!-- Hero / Title (Full width) -->
            <div class="col-span-1 md:col-span-3 bg-[#0a0a0a] rounded-[2rem] p-10 md:p-16 relative overflow-hidden shadow-2xl border border-white/5 group glow-border transition-all duration-500">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-500/[0.03] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                
                <div class="absolute -right-20 -top-20 opacity-[0.05]">
                    <i class="ph-duotone ph-coffee text-[400px] text-slate-500 group-hover:rotate-12 group-hover:scale-110 group-hover:text-purple-500/30 transition-all duration-700"></i>
                </div>
                
                <!-- Animated glowing orb -->
                <div class="absolute -bottom-32 left-1/2 -translate-x-1/2 w-96 h-96 bg-purple-600/20 blur-[100px] rounded-full group-hover:bg-purple-500/30 transition-colors duration-700 pointer-events-none"></div>
                
                <div class="relative z-10 text-center max-w-4xl mx-auto">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-slate-300 text-[10px] font-bold uppercase tracking-widest mb-6 backdrop-blur-md shadow-lg">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.8)]"></span>
                        Design x Engineering
                    </span>
                    <h1 class="text-4xl md:text-6xl lg:text-[5.5rem] font-bold text-white tracking-tighter font-space mb-8 leading-[1]">
                        Meet The <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 via-indigo-400 to-blue-400 inline-block pb-1">Mager Developer</span>
                    </h1>
                    <p class="text-lg md:text-xl text-slate-400 leading-relaxed font-medium max-w-3xl mx-auto">
                        We are a collective of elite developers who value time above all else. We build hyper-optimized templates and custom web applications so you don't have to start from scratch.
                    </p>
                </div>
            </div>

            <!-- Story (2x2) -->
            <div class="col-span-1 md:col-span-2 row-span-2 bg-[#0a0a0a] border border-white/5 rounded-[2rem] p-8 md:p-12 shadow-xl flex flex-col justify-center relative overflow-hidden group glow-border transition-all duration-500">
                <div class="absolute inset-0 bg-gradient-to-br from-white/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                <div class="absolute -right-10 top-1/2 -translate-y-1/2 opacity-5 pointer-events-none">
                    <i class="ph-duotone ph-scroll text-[300px] text-white group-hover:-rotate-12 transition-transform duration-700"></i>
                </div>
                
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-white/5 border border-white/10 rounded-[1rem] flex items-center justify-center text-2xl mb-8 shadow-inner group-hover:border-purple-500/30 transition-colors">
                        <i class="ph-duotone ph-book-open-text text-white"></i>
                    </div>
                    <h2 class="text-3xl font-bold font-space text-white tracking-tight mb-8">The Backstory</h2>
                    
                    <div class="space-y-6 text-slate-400 font-medium leading-relaxed">
                        <p>
                            It started with answering "can you fix this bug?" for free. We realized that our ultimate laziness to write boilerplate over and over again could be monetized into high-quality, reusable assets for the community.
                        </p>
                        <p>
                            Thus, <strong class="text-white font-semibold">mager.dev</strong> was born. We don't just sell copy-paste junk. We deploy using the latest stacks: <span class="bg-indigo-500/10 text-indigo-400 px-2 py-0.5 rounded border border-indigo-500/20 font-mono text-sm">Laravel 12</span>, modern 2026 UI trends, and highly scalable architectures.
                        </p>
                        
                        <div class="bg-[#101010] border border-white/5 rounded-2xl p-6 shadow-inner mt-8 relative overflow-hidden">
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-purple-500 to-blue-500"></div>
                            <p class="text-slate-300 font-semibold italic text-lg m-0 relative z-10">
                                "Our goal is simple: You pay, you sleep, we code. You wake up to a production-ready application."
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats 1 -->
            <div class="col-span-1 bg-[#0a0a0a] border border-white/5 rounded-[2rem] p-8 shadow-xl flex flex-col items-center justify-center text-center group glow-border relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/[0.05] to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                
                <div class="w-16 h-16 rounded-[1rem] bg-yellow-500/10 border border-yellow-500/20 flex items-center justify-center mb-6 shadow-inner relative z-10">
                    <i class="ph-duotone ph-lightning text-3xl text-yellow-500 group-hover:scale-110 group-hover:text-yellow-400 transition-all"></i>
                </div>
                <h3 class="text-2xl font-bold font-space text-white mb-3 tracking-tight relative z-10">Rapid Delivery</h3>
                <p class="text-slate-500 font-semibold text-[11px] leading-relaxed uppercase tracking-widest relative z-10">
                    Tight deadline? We push to production before you even finish your coffee.
                </p>
            </div>

            <!-- Stats 2 -->
            <div class="col-span-1 bg-[#0a0a0a] border border-white/5 rounded-[2rem] p-8 shadow-xl flex flex-col items-center justify-center text-center group glow-border relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/[0.05] to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                
                <div class="w-16 h-16 rounded-[1rem] bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center mb-6 shadow-inner relative z-10">
                    <i class="ph-duotone ph-lock-key-open text-3xl text-emerald-500 group-hover:rotate-12 group-hover:text-emerald-400 transition-all"></i>
                </div>
                <h3 class="text-2xl font-bold font-space text-white mb-3 tracking-tight relative z-10">Open Source Core</h3>
                <p class="text-slate-500 font-semibold text-[11px] leading-relaxed uppercase tracking-widest relative z-10">
                    Zero encryption. You get the raw, beautiful code to extend freely.
                </p>
            </div>

            <!-- Contact CTA (3x1) -->
            <div class="col-span-1 md:col-span-3 bg-[#0a0a0a] rounded-[2rem] p-10 md:p-12 shadow-2xl flex flex-col md:flex-row items-center justify-between border border-white/5 relative overflow-hidden group glow-border">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500/10 to-blue-500/10 pointer-events-none group-hover:opacity-100 opacity-60 transition-opacity z-0"></div>
                
                <!-- Abstract glowing spheres -->
                <div class="absolute right-0 bottom-0 w-[400px] h-[400px] bg-blue-500/10 rounded-full blur-[80px] group-hover:bg-blue-500/20 transition-colors duration-1000 translate-x-1/3 translate-y-1/3"></div>
                
                <div class="md:w-3/5 mb-10 md:mb-0 relative z-10 text-center md:text-left">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-slate-300 text-[10px] font-bold uppercase tracking-widest mb-4 shadow-inner">
                        <i class="ph-bold ph-chat-circle-dots"></i> Let's Talk Workflow
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold font-space text-white mb-4 tracking-tight leading-[1.1]">
                        Still hesitating? <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-blue-400">Schedule a sync.</span>
                    </h2>
                    <p class="text-slate-400 text-sm font-medium leading-relaxed max-w-xl">
                        Drop us a line about your complex project requirements. We'll scope it out and give you an honest technical assessment.
                    </p>
                </div>
                
                <div class="md:w-2/5 flex flex-col gap-4 w-full relative z-10">
                    <a href="mailto:{{ env('CONTACT_EMAIL', 'support@programmermager.com') }}"
                        class="w-full text-center px-6 py-4 bg-white text-black font-semibold rounded-2xl flex items-center justify-center gap-3 transition-all hover:scale-[1.02] shadow-[0_5px_20px_rgba(255,255,255,0.15)] group/btn">
                        <i class="ph-fill ph-envelope text-2xl text-gray-700"></i>
                        {{ env('CONTACT_EMAIL', 'support@programmermager.com') }} <i class="ph-bold ph-arrow-right group-hover/btn:translate-x-1 transition-transform opacity-50 ml-auto"></i>
                    </a>
                    <a href="tel:{{ env('CONTACT_PHONE', '+6281234567890') }}"
                        class="w-full text-center px-6 py-4 bg-white/5 hover:bg-white/10 text-white border border-white/10 font-semibold rounded-2xl flex items-center justify-center gap-3 transition-all hover:scale-[1.02] shadow-inner group/btn2">
                        <i class="ph-fill ph-phone text-2xl text-emerald-400"></i>
                        {{ env('CONTACT_PHONE', '+62 812-3456-7890') }} <i class="ph-bold ph-arrow-right group-hover/btn2:translate-x-1 transition-transform opacity-50 ml-auto"></i>
                    </a>
                    <div class="w-full px-6 py-4 bg-white/5 text-slate-400 border border-white/10 font-medium rounded-2xl flex items-start gap-3 shadow-inner">
                        <i class="ph-fill ph-map-pin text-2xl text-blue-400 shrink-0 mt-0.5"></i>
                        <span class="text-sm leading-relaxed">{{ env('CONTACT_ADDRESS', 'Jakarta, Indonesia') }}</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
