@extends('layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap');
    
    .font-inter { font-family: 'Inter', sans-serif; }
    .font-space { font-family: 'Space Grotesk', sans-serif; }
    
    .glow-border {
        position: relative;
    }
    .glow-border::before {
        content: "";
        position: absolute;
        inset: -1px;
        border-radius: inherit;
        padding: 1px;
        background: linear-gradient(to right, rgba(168, 85, 247, 0.4), rgba(59, 130, 246, 0.4));
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        pointer-events: none;
        transition: opacity 0.5s;
        opacity: 0;
    }
    .glow-border:hover::before {
        opacity: 1;
    }
</style>

<!-- Full Dark Mode Layout inspired by Linear & Vercel -->
<div class="bg-[#050505] min-h-screen relative overflow-hidden font-inter text-slate-300">
    
    <!-- Background mesh gradient & noise -->
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-[0.2] mix-blend-color-dodge pointer-events-none"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#111] via-[#050505] to-[#050505] -z-10"></div>
    <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-purple-600/10 blur-[120px] rounded-full mix-blend-screen pointer-events-none"></div>
    <div class="absolute top-[20%] right-[-10%] w-[40%] h-[60%] bg-blue-600/10 blur-[120px] rounded-full mix-blend-screen pointer-events-none"></div>

    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-24 relative z-10">
        
        <!-- Header Text -->
        <div class="text-center max-w-4xl mx-auto mb-20 relative">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 border border-white/10 text-xs font-semibold tracking-widest uppercase text-slate-300 mb-8 backdrop-blur-md shadow-lg shadow-white/[0.01]">
                <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse shadow-[0_0_10px_rgba(59,130,246,0.8)]"></span>
                Ultra Detailed 2026 UI Trends
            </div>
            <h1 class="text-5xl md:text-7xl lg:text-[6rem] font-bold font-space text-white tracking-tighter mb-6 leading-[1.05] drop-shadow-sm">
                Build Websites <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-500 via-indigo-500 to-blue-500 inline-block pb-2">Faster Than Ever</span>
            </h1>
            <p class="text-lg md:text-xl text-slate-400 max-w-2xl mx-auto leading-relaxed font-medium mt-6">
                Premium sleek templates, ultra-detailed UI kits, and expert web development services to accelerate your next modern startup.
            </p>
        </div>

        <!-- Asymmetric Bento Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 auto-rows-[minmax(320px,auto)] mb-32 relative">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-[500px] bg-indigo-500/5 blur-[150px] pointer-events-none -z-10"></div>
            
            <!-- Main Featured Banner (span 2x2) -->
            <div class="col-span-1 md:col-span-2 lg:col-span-2 row-span-2 bg-[#0a0a0a] rounded-[2rem] p-8 md:p-10 relative overflow-hidden group border border-white/5 transition-all duration-500 shadow-2xl glow-border">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-500/[0.03] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                
                <div class="relative z-10 flex flex-col h-full justify-between">
                    <div>
                        <div class="w-12 h-12 bg-gradient-to-br from-white/10 to-white/5 border border-white/10 rounded-[1.25rem] flex items-center justify-center mb-6 shadow-inner">
                            <i class="ph-bold ph-rocket-launch text-xl text-white"></i>
                        </div>
                        <h2 class="text-3xl lg:text-4xl font-space font-bold text-white mb-3">Ship instantly</h2>
                        <p class="text-slate-400 max-w-sm font-medium">Deploy high-performance frontend templates with 1-click. Built with Laravel & Tailwind CSS seamlessly.</p>
                    </div>

                    <!-- Glassmorphism Floating Panel Mockup in Main Hero -->
                    <div class="mt-12 relative w-full h-[240px] border border-white/10 rounded-[1.5rem] bg-white/[0.02] backdrop-blur-xl overflow-hidden shadow-[0_20px_50px_-15px_rgba(0,0,0,0.5)] transform group-hover:-translate-y-2 transition-transform duration-700">
                        <div class="absolute top-0 w-full h-11 border-b border-white/5 bg-white/[0.03] flex items-center px-4 gap-3">
                            <div class="flex gap-1.5">
                                <div class="w-3 h-3 rounded-full bg-red-500/80 shadow-[0_0_5px_rgba(239,68,68,0.5)]"></div>
                                <div class="w-3 h-3 rounded-full bg-yellow-500/80 shadow-[0_0_5px_rgba(234,179,8,0.5)]"></div>
                                <div class="w-3 h-3 rounded-full bg-green-500/80 shadow-[0_0_5px_rgba(34,197,94,0.5)]"></div>
                            </div>
                            <div class="ml-4 flex-1 h-6 bg-[#0a0a0a]/50 rounded-md border border-white/5 flex items-center justify-center px-3 relative shadow-inner">
                                <i class="ph-fill ph-lock-key text-slate-500 text-[10px] absolute left-3"></i>
                                <span class="text-slate-400 text-[11px] font-mono tracking-wider">mager.dev/dashboard</span>
                            </div>
                        </div>
                        <div class="p-6 mt-11 grid grid-cols-4 gap-5 h-full">
                            <div class="col-span-1 border border-white/5 bg-white/[0.01] rounded-xl p-4 flex flex-col gap-4">
                                <div class="h-2 w-16 bg-purple-500/40 rounded-full"></div>
                                <div class="space-y-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-4 h-4 rounded-md bg-white/5"></div>
                                        <div class="h-1.5 w-12 bg-white/10 rounded-full"></div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <div class="w-4 h-4 rounded-md bg-purple-500/20"></div>
                                        <div class="h-1.5 w-16 bg-white/20 rounded-full"></div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <div class="w-4 h-4 rounded-md bg-white/5"></div>
                                        <div class="h-1.5 w-10 bg-white/10 rounded-full"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-3 grid grid-cols-2 gap-5 h-36">
                                <div class="border border-white/5 bg-gradient-to-br from-white/[0.03] to-transparent rounded-xl p-5 flex flex-col justify-between relative overflow-hidden">
                                    <div class="absolute -right-10 -bottom-10 w-24 h-24 bg-purple-500/20 blur-[30px] rounded-full"></div>
                                    <div class="h-2 w-16 bg-white/10 rounded-full mb-2"></div>
                                    <div class="text-3xl font-space font-bold text-white relative z-10">45.2k</div>
                                    <div class="h-12 w-full mt-auto flex items-end gap-1.5 relative z-10">
                                        <div class="w-1/6 bg-purple-500/30 rounded-t-sm h-[40%]"></div>
                                        <div class="w-1/6 bg-purple-500/40 rounded-t-sm h-[60%] border-t border-purple-400/50"></div>
                                        <div class="w-1/6 bg-purple-500/30 rounded-t-sm h-[50%]"></div>
                                        <div class="w-1/6 bg-purple-500/80 rounded-t-sm h-[90%] shadow-[0_0_15px_rgba(168,85,247,0.6)]"></div>
                                        <div class="w-1/6 bg-purple-500/40 rounded-t-sm h-[70%] border-t border-purple-400/50"></div>
                                        <div class="w-1/6 bg-purple-500/30 rounded-t-sm h-[30%]"></div>
                                    </div>
                                </div>
                                <div class="border border-white/5 bg-gradient-to-br from-white/[0.03] to-transparent rounded-xl p-5 flex flex-col">
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="h-2 w-16 bg-white/10 rounded-full"></div>
                                        <div class="w-1.5 h-1.5 rounded-full bg-green-500 shadow-[0_0_5px_rgba(34,197,94,0.8)]"></div>
                                    </div>
                                    <div class="flex -space-x-3 mb-5">
                                        <div class="w-8 h-8 rounded-full border-[3px] border-[#101010] bg-gradient-to-br from-blue-400 to-blue-600 shadow-md"></div>
                                        <div class="w-8 h-8 rounded-full border-[3px] border-[#101010] bg-gradient-to-br from-purple-400 to-purple-600 shadow-md"></div>
                                        <div class="w-8 h-8 rounded-full border-[3px] border-[#101010] bg-[#1a1a1a] flex items-center justify-center text-[10px] text-white font-medium z-10">+3</div>
                                    </div>
                                    <div class="h-1.5 w-full bg-white/10 rounded-full mb-2.5"></div>
                                    <div class="h-1.5 w-2/3 bg-white/5 rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SaaS UI Card -->
            <div class="col-span-1 md:col-span-1 lg:col-span-2 bg-[#0a0a0a] rounded-[2rem] p-8 border border-white/5 transition-all duration-500 relative overflow-hidden group flex flex-col justify-between glow-border shadow-xl">
                <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-blue-500/10 blur-[80px] rounded-full group-hover:bg-blue-500/20 transition-colors pointer-events-none"></div>
                <div class="relative z-10 flex justify-between items-start mb-6">
                    <div>
                        <h3 class="text-2xl font-space font-bold text-white mb-2">SaaS Dashboard Kits</h3>
                        <p class="text-slate-400 text-sm font-medium">Ultra detailed UI components for modern web apps.</p>
                    </div>
                    <a href="{{ route('shop.index') }}" class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-white/10 transition-colors shrink-0">
                        <i class="ph-bold ph-arrow-up-right text-white"></i>
                    </a>
                </div>
                
                <!-- Mini Abstract Chart Mockup -->
                <div class="relative z-10 bg-[#0f0f0f] rounded-2xl border border-white/5 p-5 mt-auto shadow-inner h-40 flex items-end justify-center group-hover:bg-white/[0.02] transition-colors overflow-hidden">
                    <div class="flex items-end gap-3 h-full w-full px-2 pb-2 pt-6">
                        <div class="flex-1 bg-white/5 rounded-t-lg h-[40%] group-hover:bg-blue-500/30 group-hover:shadow-[0_0_15px_rgba(59,130,246,0.3)] transition-all duration-500 delay-75"></div>
                        <div class="flex-1 bg-white/5 rounded-t-lg h-[70%] group-hover:bg-blue-500/40 group-hover:shadow-[0_0_15px_rgba(59,130,246,0.4)] transition-all duration-500 delay-100"></div>
                        <div class="flex-1 bg-white/5 rounded-t-lg h-[50%] group-hover:bg-blue-500/30 group-hover:shadow-[0_0_15px_rgba(59,130,246,0.3)] transition-all duration-500 delay-150"></div>
                        <div class="flex-[1.5] bg-gradient-to-t from-blue-500/40 to-blue-500/80 rounded-t-lg h-[100%] border-t-[3px] border-blue-400 shadow-[0_-5px_20px_rgba(59,130,246,0.6)] transform -translate-y-2 z-10"></div>
                        <div class="flex-1 bg-white/5 rounded-t-lg h-[60%] group-hover:bg-blue-500/40 group-hover:shadow-[0_0_15px_rgba(59,130,246,0.4)] transition-all duration-500 delay-200"></div>
                        <div class="flex-1 bg-white/5 rounded-t-lg h-[30%] group-hover:bg-blue-500/20 group-hover:shadow-[0_0_15px_rgba(59,130,246,0.2)] transition-all duration-500 delay-300"></div>
                    </div>
                </div>
            </div>

            <!-- Developer Tools -->
            <div class="col-span-1 bg-[#101010] rounded-[2rem] p-8 border border-white/5 transition-all duration-500 relative group overflow-hidden glow-border flex flex-col justify-between">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div>
                    <div class="w-12 h-12 rounded-[1rem] bg-slate-900 border border-slate-800 flex items-center justify-center mb-6 relative z-10 shadow-inner group-hover:border-indigo-500/50 transition-colors">
                        <i class="ph-duotone ph-terminal-window text-2xl text-slate-400 group-hover:text-indigo-400 transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-space font-bold text-white mb-2 relative z-10">Developer Ready</h3>
                    <p class="text-slate-400 text-sm mb-6 relative z-10 font-medium">Clean code architectures, ready to extend.</p>
                </div>
                
                <div class="bg-[#050505] rounded-[1rem] p-4 border border-white/5 font-mono text-xs text-slate-300 flex items-center justify-between transition-colors shadow-inner relative z-10 group-hover:border-white/20">
                    <span class="text-indigo-300 flex items-center gap-2"><i class="ph-bold ph-caret-right text-slate-600"></i> npm run dev</span>
                    <i class="ph-duotone ph-check-circle text-emerald-500 text-base"></i>
                </div>
            </div>

            <!-- Stats/Metrics -->
            <div class="col-span-1 bg-[#0a0a0a] rounded-[2rem] p-8 border border-white/5 transition-all duration-500 flex flex-col justify-center items-center text-center group glow-border relative overflow-hidden">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-[0.1] mix-blend-overlay"></div>
                <div class="w-16 h-16 rounded-[1rem] bg-gradient-to-br from-white/10 to-transparent border border-white/10 flex items-center justify-center mb-6 shadow-lg backdrop-blur-sm text-white relative z-10">
                    <i class="ph-duotone ph-chart-line-up text-3xl"></i>
                </div>
                <div class="text-[3.5rem] leading-none font-space font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-indigo-400 mb-3 tracking-tighter relative z-10 drop-shadow-sm group-hover:scale-110 transition-transform duration-500">
                    500<span class="text-white">+</span>
                </div>
                <div class="text-[11px] font-bold tracking-widest text-slate-500 uppercase relative z-10">Projects <br>Launched</div>
            </div>

            <!-- Services Banner -->
            <div class="col-span-1 md:col-span-2 lg:col-span-4 bg-[#0a0a0a] rounded-[2rem] border border-white/5 transition-all duration-500 relative overflow-hidden group flex glow-border shadow-xl p-0 h-[200px] sm:h-auto">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500/10 via-transparent to-blue-500/10 pointer-events-none group-hover:opacity-100 opacity-60 transition-opacity z-0"></div>
                
                <!-- Abstract glowing spheres -->
                <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-blue-500/20 rounded-full blur-[60px] group-hover:scale-110 transition-transform duration-1000"></div>
                <div class="absolute left-10 -top-10 w-40 h-40 bg-purple-500/20 rounded-full blur-[40px] group-hover:scale-125 transition-transform duration-1000 delay-100"></div>
                
                <div class="relative z-10 w-full h-full p-8 md:px-12 md:py-10 flex flex-col sm:flex-row items-center justify-between gap-8">
                    <div class="flex-1 self-start sm:self-center">
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-white/5 border border-white/10 rounded-full text-[10px] text-slate-300 uppercase tracking-widest font-bold mb-5 shadow-inner backdrop-blur-md">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.8)]"></span> Hire Experts
                        </div>
                        <h3 class="text-3xl lg:text-4xl font-space font-bold text-white mb-3 tracking-tight">Custom Web Services</h3>
                        <p class="text-slate-400 text-sm lg:text-base max-w-xl font-medium leading-relaxed">Need a complex feature? Our expert developers design and build custom solutions rapidly. <span class="text-white hover:text-purple-400 transition-colors cursor-pointer border-b border-white/20 pb-0.5">Let's talk workflow.</span></p>
                    </div>
                    <a href="{{ route('services.index') }}" class="shrink-0 self-start sm:self-center group/btn bg-white text-[#050505] font-bold px-8 py-4 rounded-[1.25rem] hover:scale-105 transition-all duration-300 flex items-center gap-3 shadow-[0_10px_30px_rgba(255,255,255,0.15)] mt-4 sm:mt-0">
                        Get Estimate <i class="ph-bold ph-arrow-right group-hover/btn:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>

        </div>

        <!-- Featured Templates Section -->
        <div class="mb-10 relative mt-20">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                <div>
                    <h2 class="text-4xl md:text-5xl font-space font-bold text-white tracking-tight mb-4">Latest Templates</h2>
                    <p class="text-slate-400 text-lg font-medium">Production-ready building blocks for your next big idea.</p>
                </div>
                <a href="{{ route('shop.index') }}" class="inline-flex items-center justify-center gap-2 text-sm font-semibold text-white bg-white/5 hover:bg-white/10 border border-white/10 px-6 py-3 rounded-full transition-all group shadow-sm backdrop-blur-md">
                    Explore Marketplace <i class="ph-bold ph-arrow-right group-hover:translate-x-1 transition-transform text-slate-400"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    <div class="group relative rounded-[2rem] bg-[#0c0c0c] border border-white/5 hover:border-white/10 transition-all duration-500 flex flex-col overflow-hidden hover:-translate-y-2 shadow-xl hover:shadow-[0_20px_40px_-15px_rgba(168,85,247,0.15)] glow-border">
                        <!-- Image Container -->
                        <div class="aspect-[4/3] bg-[#050505] relative overflow-hidden border-b border-white/5 p-2">
                            <div class="w-full h-full rounded-[1.5rem] overflow-hidden relative">
                                @if($product->cover_image)
                                    <img src="{{ asset('storage/' . $product->cover_image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-[#0a0a0a] border border-white/5">
                                        <i class="ph-duotone ph-code text-5xl text-slate-600 group-hover:scale-110 transition-transform duration-500"></i>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0a0a0a] via-transparent to-transparent opacity-80 z-10"></div>
                            </div>
                            
                            <!-- Badges -->
                            <div class="absolute top-5 left-5 z-20 flex gap-2">
                                <span class="px-3 py-1 bg-[#111]/80 backdrop-blur-md rounded-full text-[10px] uppercase tracking-widest font-bold text-slate-300 border border-white/10 shadow-sm">
                                    {{ $product->category->name }}
                                </span>
                            </div>
                        </div>

                        <!-- Card Content -->
                        <div class="p-6 md:p-8 flex flex-col flex-1 bg-gradient-to-b from-[#0c0c0c] to-[#050505] pt-5">
                            <h3 class="text-xl font-space font-bold text-white mb-2 line-clamp-2 group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r group-hover:from-white group-hover:to-slate-400 transition-colors leading-snug">
                                <a href="{{ route('shop.show', $product->slug) }}">{{ $product->name }}</a>
                            </h3>
                            
                            <div class="flex items-center gap-1.5 mb-8">
                                <div class="flex text-purple-400 text-[11px]">
                                    <i class="ph-fill ph-star"></i>
                                    <span class="ml-1 text-white font-semibold">{{ $product->average_rating ?? '0.0' }}</span>
                                </div>
                                <span class="text-xs text-slate-600 font-medium ml-1">({{ $product->review_count ?? 0 }} reviews)</span>
                            </div>

                            <div class="mt-auto flex items-center justify-between border-t border-white/5 pt-6">
                                <div class="flex flex-col">
                                    @if($product->sale_price)
                                        <span class="text-[10px] uppercase tracking-widest text-slate-600 font-semibold mb-0.5 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-[10px] uppercase tracking-widest text-slate-600 font-semibold mb-0.5">Price</span>
                                    @endif
                                    <span class="text-2xl font-semibold text-white tracking-tight leading-none bg-clip-text">
                                        Rp {{ number_format($product->effective_price, 0, ',', '.') }}
                                    </span>
                                </div>
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="w-12 h-12 rounded-[1rem] border border-white/10 bg-white/5 hover:bg-white text-slate-300 hover:text-black flex items-center justify-center transition-all bg-clip-padding tooltip shadow-inner hover:-translate-y-1 hover:shadow-[0_10px_20px_-10px_rgba(255,255,255,0.3)]" title="Add to Cart">
                                        <i class="ph-bold ph-plus text-xl"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection
