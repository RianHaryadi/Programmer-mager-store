@extends('layouts.app')

@section('content')
<div class="bg-[#050505] min-h-screen relative overflow-hidden font-inter text-slate-300 pt-10 pb-20">
    <!-- Grid Pattern Background -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:32px_32px]"></div>
    <!-- Top glowing blobs -->
    <div class="absolute top-[-10%] right-[-10%] w-[50%] h-[50%] bg-purple-600/10 blur-[120px] rounded-full mix-blend-screen pointer-events-none"></div>
    <div class="absolute top-[20%] left-[-10%] w-[40%] h-[60%] bg-blue-600/10 blur-[120px] rounded-full mix-blend-screen pointer-events-none"></div>

    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Hero Bento -->
        <div class="bg-[#0a0a0a] rounded-[2rem] p-10 md:p-16 mb-20 relative overflow-hidden shadow-2xl border border-white/5 group glow-border transition-colors duration-500">
            <!-- Decorations -->
            <div class="absolute -right-10 top-10 opacity-[0.02] pointer-events-none">
                <i class="ph-duotone ph-code text-[400px] text-white -rotate-12 group-hover:rotate-12 group-hover:scale-110 transition-transform duration-700"></i>
            </div>

            <div class="relative z-10 text-center max-w-4xl mx-auto">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 border border-white/10 text-emerald-400 text-xs font-bold uppercase tracking-widest mb-8 backdrop-blur-md shadow-inner">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse shadow-[0_0_10px_rgba(52,211,153,0.8)]"></span>
                    Custom Web Development · Via WhatsApp
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-[6rem] font-bold text-white tracking-tighter font-space mb-6 leading-[1.05] drop-shadow-sm">
                    Build Faster With <br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-500 via-indigo-500 to-blue-500 animate-gradient pb-2 pt-1 inline-block">Expert Assistance</span>
                </h1>
                <p class="text-lg md:text-xl text-slate-400 mx-auto leading-relaxed mb-10 font-medium max-w-3xl">Butuh website atau aplikasi custom? Pilih paket di bawah dan langsung chat WhatsApp untuk diskusi lebih lanjut. Cepat, mudah, tanpa ribet.</p>
                
                <div class="flex flex-wrap justify-center gap-4">
                    <span class="px-5 py-3 bg-white/5 backdrop-blur-md rounded-[1rem] text-slate-300 font-bold text-sm border border-white/10 flex items-center gap-2 shadow-inner"><div class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center border border-emerald-500/30"><i class="ph-bold ph-whatsapp-logo text-xs"></i></div> Direct WhatsApp</span>
                    <span class="px-5 py-3 bg-white/5 backdrop-blur-md rounded-[1rem] text-slate-300 font-bold text-sm border border-white/10 flex items-center gap-2 shadow-inner"><div class="w-6 h-6 rounded-full bg-purple-500/20 text-purple-400 flex items-center justify-center border border-purple-500/30"><i class="ph-bold ph-check text-xs"></i></div> Free Consultation</span>
                    <span class="px-5 py-3 bg-white/5 backdrop-blur-md rounded-[1rem] text-slate-300 font-bold text-sm border border-white/10 flex items-center gap-2 shadow-inner"><div class="w-6 h-6 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center border border-blue-500/30"><i class="ph-bold ph-check text-xs"></i></div> Full Source Code</span>
                </div>
            </div>
        </div>

        <!-- Pricing / Services Bento Grid -->
        <div class="mb-24">
            <h2 class="text-3xl lg:text-4xl font-bold text-white font-space mb-10 flex items-center gap-3 tracking-tight">
                <div class="w-12 h-12 bg-white/5 text-purple-400 rounded-2xl flex items-center justify-center text-2xl border border-white/10 shadow-inner glow-border">
                    <i class="ph-fill ph-tag"></i>
                </div> 
                Available Plans
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 items-stretch pt-4">
                @foreach($services as $service)
                    @php
                        $waMessage = urlencode("Halo, saya tertarik dengan paket *{$service->name}*" . (!$service->is_negotiable ? " (mulai dari Rp " . number_format($service->price, 0, ',', '.') . ")" : "") . ".\n\nBoleh saya tanya lebih lanjut mengenai kebutuhan saya?");
                        $waLink = "https://wa.me/6281214227283?text={$waMessage}";

                        $colors = [
                            'blue'   => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                            'indigo' => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
                            'purple' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
                            'pink'   => 'bg-pink-500/10 text-pink-400 border-pink-500/20',
                            'red'    => 'bg-red-500/10 text-red-400 border-red-500/20',
                            'orange' => 'bg-orange-500/10 text-orange-400 border-orange-500/20',
                            'yellow' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
                            'green'  => 'bg-green-500/10 text-green-400 border-green-500/20',
                            'teal'   => 'bg-teal-500/10 text-teal-400 border-teal-500/20',
                            'cyan'   => 'bg-cyan-500/10 text-cyan-400 border-cyan-500/20',
                            'gray'   => 'bg-white/5 text-slate-400 border-white/10',
                        ];
                        $badgeClass = $colors[$service->badge_color] ?? $colors['blue'];
                    @endphp

                    <div class="bg-[#0a0a0a] rounded-[2rem] p-8 flex flex-col relative group glow-border border border-white/5 hover:border-white/10 transition-all duration-500 hover:-translate-y-2 {{ $service->is_featured ? 'shadow-[0_20px_40px_-15px_rgba(168,85,247,0.15)] ring-1 ring-purple-500/50 lg:-translate-y-4 lg:hover:-translate-y-6' : 'shadow-xl' }}">
                        <div class="absolute inset-0 bg-gradient-to-br from-white/[0.01] to-transparent pointer-events-none rounded-[2rem]"></div>
                        
                        @if($service->is_featured)
                            <div class="absolute -top-4 right-8 bg-gradient-to-r from-purple-500 to-blue-500 text-white text-[10px] uppercase font-bold px-4 py-1.5 rounded-full shadow-lg border border-white/20 z-20 tracking-widest backdrop-blur-md">Most Popular</div>
                        @endif
                        
                        <!-- Header -->
                        <div class="mb-6 relative z-10">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[10px] uppercase tracking-widest font-bold mb-5 border {{ $badgeClass }}"><i class="ph-fill ph-check-circle text-sm"></i> Custom Service</span>
                            <h3 class="text-2xl font-bold text-white font-space tracking-tight group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r group-hover:from-white group-hover:to-slate-400 transition-colors">{{ $service->name }}</h3>
                            <p class="text-sm text-slate-400 mt-3 min-h-[44px] leading-relaxed font-medium">{{ $service->description }}</p>
                        </div>
                        
                        <!-- Price -->
                        <div class="mb-8 p-6 bg-[#050505] rounded-[1.5rem] border border-white/5 group-hover:border-white/10 transition-colors relative z-10 shadow-inner">
                            @if($service->is_negotiable)
                                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1 flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span> Est. Cost</div>
                                <div class="text-3xl font-bold text-white tracking-tight font-space">Negotiable</div>
                                <p class="text-xs text-purple-400 font-bold mt-2 flex items-center gap-1.5"><i class="ph-duotone ph-chat-circle-dots"></i> Diskusi dulu via WhatsApp</p>
                            @else
                                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1 flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span> Starting at</div>
                                <div class="text-4xl font-bold text-white tracking-tight font-space flex items-start gap-1">
                                    <span class="text-xl mt-1.5 text-slate-400">Rp</span>{{ number_format($service->price, 0, ',', '.') }}
                                </div>
                            @endif
                        </div>
                        
                        <!-- Features -->
                        <ul class="space-y-4 mb-10 flex-1 relative z-10">
                            @if($service->delivery_days)
                            <li class="flex items-start text-sm font-bold text-emerald-400 bg-emerald-500/10 px-4 py-3 rounded-xl mb-5 border border-emerald-500/20 shadow-inner shadow-emerald-500/5">
                                <i class="ph-fill ph-clock text-emerald-400 text-lg mr-3 shrink-0"></i>
                                <span class="uppercase tracking-widest text-[11px] mt-0.5">Est. Delivery ~{{ $service->delivery_days }} Days</span>
                            </li>
                            @endif
                            @if($service->revisions !== null)
                            <li class="flex items-center text-sm font-bold text-slate-300">
                                <i class="ph-duotone ph-arrows-clockwise text-purple-400 text-lg mr-3 shrink-0"></i>
                                Include {{ $service->revisions == 0 ? 'Unlimited Revisions' : $service->revisions . ' Revision Rounds' }}
                            </li>
                            @endif
                            
                            @if(is_array($service->features))
                                <div class="w-full h-px bg-white/5 my-4"></div>
                                @foreach($service->features as $feature)
                                    <li class="flex items-start text-[13px] text-slate-400 font-medium">
                                        <i class="ph-bold ph-check text-slate-500 text-sm mr-3 shrink-0 mt-0.5 group-hover:text-purple-400 transition-colors"></i>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        
                        <!-- Button CTA — Direct WA -->
                        <div class="mt-auto relative z-10 w-full">
                            <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
                                class="w-full text-center py-4 px-6 rounded-xl text-sm font-bold transition-all hover:-translate-y-0.5 flex justify-center items-center gap-2 active:scale-95 group/btn
                                {{ $service->is_featured
                                    ? 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-[0_5px_20px_rgba(16,185,129,0.3)] hover:shadow-[0_8px_30px_rgba(16,185,129,0.5)]'
                                    : 'bg-emerald-600/15 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-600/25 hover:border-emerald-400/50 hover:shadow-[0_0_20px_rgba(16,185,129,0.2)]' }}">
                                <i class="ph-fill ph-whatsapp-logo text-xl group-hover/btn:scale-110 transition-transform"></i>
                                Chat via WhatsApp
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Process Bento Grid -->
        <div class="bg-[#0a0a0a] rounded-[2rem] p-10 md:p-16 mb-10 relative overflow-hidden text-white group border border-white/5 glow-border shadow-2xl transition-colors duration-500">
            <!-- Background Decorations -->
            <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-blue-500/5 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/3 pointer-events-none group-hover:bg-purple-500/10 transition-colors duration-1000"></div>
            
            <div class="relative z-10 text-center mb-16 max-w-2xl mx-auto">
                <span class="inline-block px-4 py-2 rounded-full bg-white/5 border border-white/10 text-slate-300 text-[10px] font-bold mb-6 backdrop-blur-md uppercase tracking-widest shadow-inner">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block mr-1"></span> HOW IT WORKS
                </span>
                <h2 class="text-3xl md:text-5xl font-bold font-space mb-4 tracking-tight">Cara Pesan Custom Web</h2>
                <p class="text-slate-400 text-sm md:text-base font-medium leading-relaxed">Simple dan langsung. Tidak perlu isi form panjang — cukup WhatsApp!</p>
            </div>

            <div class="relative z-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Step 1 -->
                <div class="bg-[#050505] border border-white/5 rounded-[1.5rem] p-8 hover:-translate-y-2 transition-all duration-300 shadow-inner group/step">
                    <div class="w-14 h-14 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-sm group-hover/step:border-emerald-500/50 group-hover/step:shadow-[0_0_20px_rgba(16,185,129,0.2)] transition-all">
                        <i class="ph-fill ph-whatsapp-logo"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-3 tracking-tight font-space">1. Chat WA</h3>
                    <p class="text-[13px] text-slate-400 leading-relaxed font-medium">Klik tombol "Chat via WhatsApp" di kartu paket pilihan kamu. Pesan sudah terisi otomatis!</p>
                </div>

                <!-- Step 2 -->
                <div class="bg-[#050505] border border-white/5 rounded-[1.5rem] p-8 hover:-translate-y-2 transition-all duration-300 shadow-inner group/step">
                    <div class="w-14 h-14 bg-blue-500/10 text-blue-400 border border-blue-500/20 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-sm group-hover/step:border-blue-500/50 group-hover/step:shadow-[0_0_20px_rgba(37,99,235,0.2)] transition-all">
                        <i class="ph-fill ph-chats"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-3 tracking-tight font-space">2. Diskusi</h3>
                    <p class="text-[13px] text-slate-400 leading-relaxed font-medium">Ceritakan kebutuhanmu — fitur, desain, deadline, dan budget. Diskusi santai tanpa ribet.</p>
                </div>

                <!-- Step 3 -->
                <div class="bg-[#050505] border border-white/5 rounded-[1.5rem] p-8 hover:-translate-y-2 transition-all duration-300 shadow-inner group/step">
                    <div class="w-14 h-14 bg-purple-500/10 text-purple-400 border border-purple-500/20 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-sm group-hover/step:border-purple-500/50 group-hover/step:shadow-[0_0_20px_rgba(124,58,237,0.2)] transition-all">
                        <i class="ph-fill ph-code-block"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-3 tracking-tight font-space">3. Development</h3>
                    <p class="text-[13px] text-slate-400 leading-relaxed font-medium">Setelah deal, saya langsung mulai ngerjain proyeknya sesuai scope yang sudah disepakati.</p>
                </div>

                <!-- Step 4 -->
                <div class="bg-[#050505] border border-white/5 rounded-[1.5rem] p-8 hover:-translate-y-2 transition-all duration-300 shadow-inner group/step">
                    <div class="w-14 h-14 bg-amber-500/10 text-amber-400 border border-amber-500/20 rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-sm group-hover/step:border-amber-500/50 group-hover/step:shadow-[0_0_20px_rgba(245,158,11,0.2)] transition-all">
                        <i class="ph-fill ph-package"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-3 tracking-tight font-space">4. Delivery</h3>
                    <p class="text-[13px] text-slate-400 leading-relaxed font-medium">Terima source code lengkap beserta panduan instalasi. Revisi sesuai paket yang dipilih.</p>
                </div>
            </div>

            <!-- Bottom WA CTA -->
            <div class="relative z-10 mt-16 text-center">
                <p class="text-slate-500 text-sm font-medium mb-6">Masih ada pertanyaan? Langsung tanya aja 👇</p>
                <a href="https://wa.me/6281214227283?text={{ urlencode('Halo, saya ingin tanya tentang jasa custom web development yang ditawarkan.') }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-3 text-sm font-bold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 py-4 px-8 rounded-xl transition-all shadow-[0_5px_20px_rgba(16,185,129,0.3)] hover:shadow-[0_8px_30px_rgba(16,185,129,0.5)] hover:-translate-y-0.5 active:scale-[0.98] group">
                    <i class="ph-fill ph-whatsapp-logo text-2xl group-hover:scale-110 transition-transform"></i>
                    Chat WhatsApp Sekarang
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
