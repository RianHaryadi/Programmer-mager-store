@extends('layouts.app')

@section('content')
<!-- Full Dark Mode Layout inspired by Linear & Vercel -->
<div class="bg-[#050505] min-h-screen relative overflow-hidden font-inter text-slate-300 pt-10 pb-24">
    
    <!-- Background mesh gradient & noise -->
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-[0.2] mix-blend-color-dodge pointer-events-none"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#111] via-[#050505] to-[#050505] -z-10"></div>
    
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Breadcrumb -->
        <nav class="flex mb-8 items-center text-xs font-semibold text-slate-500 p-4 bg-[#0a0a0a] rounded-2xl shadow-lg border border-white/5 w-fit glow-border uppercase tracking-widest backdrop-blur-md">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors flex items-center gap-2"><i class="ph-duotone ph-house text-lg"></i> Home</a>
            <i class="ph-bold ph-caret-right mx-3 text-slate-700"></i>
            <a href="{{ route('shop.index') }}" class="hover:text-white transition-colors">Store</a>
            <i class="ph-bold ph-caret-right mx-3 text-slate-700"></i>
            <span class="text-white line-clamp-1 border-b border-purple-500/50 pb-0.5">{{ $product->name }}</span>
        </nav>

        <!-- Product Bento Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-12">
            
            <!-- Left: Images and Description (8 cols) -->
            <div class="lg:col-span-8 flex flex-col gap-6">
                <!-- Main Cover -->
                <div class="bg-[#0a0a0a] p-3 rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden relative group glow-border">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500/[0.03] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                    
                    <div class="absolute top-8 right-8 z-20 bg-[#111]/90 backdrop-blur-md px-4 py-2 rounded-full text-xs font-bold text-slate-300 shadow-lg border border-white/10 flex items-center gap-2 uppercase tracking-widest">
                        <i class="ph-fill ph-tag text-purple-500"></i> {{ $product->category->name }}
                    </div>
                    
                    <div class="aspect-[16/10] bg-[#050505] rounded-[1.5rem] overflow-hidden relative flex items-center justify-center border border-white/5 shadow-inner">
                        @if($product->cover_image)
                            <img src="{{ asset('storage/' . $product->cover_image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-[1.03] opacity-90 group-hover:opacity-100">
                        @else
                            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-[0.05]"></div>
                            <i class="ph-duotone ph-code text-8xl text-slate-700 group-hover:scale-110 transition-transform duration-500 relative z-10"></i>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-[#050505] via-transparent to-transparent opacity-60 pointer-events-none z-10"></div>
                    </div>
                </div>

                <!-- Product Description Bento -->
                <div class="bg-[#0a0a0a] p-8 md:p-12 rounded-[2rem] shadow-xl border border-white/5 min-h-[300px] glow-border relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-b from-white/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    
                    <h2 class="text-2xl font-bold font-space text-white mb-8 flex items-center gap-3 relative z-10">
                        <div class="w-12 h-12 rounded-[1rem] bg-white/5 text-purple-400 border border-white/10 flex items-center justify-center shadow-inner group-hover:border-purple-500/30 transition-colors">
                            <i class="ph-duotone ph-article text-2xl"></i>
                        </div>
                        Technical Overview
                    </h2>
                    
                    <div class="prose prose-lg prose-invert text-slate-400 font-medium leading-relaxed max-w-none prose-p:mb-5 prose-headings:font-space prose-headings:font-bold prose-headings:text-white prose-a:text-purple-400 hover:prose-a:text-purple-300 relative z-10 marker:text-purple-500">
                        {!! nl2br(e($product->description ?? $product->short_description ?? 'No detailed description provided for this highly optimized asset.')) !!}
                    </div>
                </div>
            </div>

            <!-- Right: Action & Features (4 cols) -->
            <div class="lg:col-span-4 flex flex-col gap-6">
                
                <!-- Call to Action Bento -->
                <div class="bg-gradient-to-b from-[#111] to-[#0a0a0a] p-8 rounded-[2rem] shadow-2xl relative overflow-hidden text-white border border-white/10 glow-border group">
                    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-[0.03] pointer-events-none"></div>
                    
                    <!-- Neon abstract glow -->
                    <div class="absolute -right-20 -top-20 w-64 h-64 bg-blue-500/20 rounded-full blur-[80px] pointer-events-none group-hover:bg-blue-500/30 transition-colors duration-700"></div>
                    
                    <h1 class="text-2xl md:text-3xl font-bold font-space mb-4 relative z-10 leading-snug tracking-tight">
                        {{ $product->name }}
                    </h1>
                    
                    <div class="flex items-center gap-3 mb-8 relative z-10 text-[11px] uppercase tracking-widest">
                        <div class="flex items-center text-purple-400 bg-black/40 px-3 py-2 rounded-xl border border-white/10 font-bold shadow-inner backdrop-blur-md">
                            <i class="ph-fill ph-star mr-1.5 text-sm"></i> {{ $product->average_rating }}
                            <span class="text-slate-500 ml-1.5">({{ $product->review_count }})</span>
                        </div>
                        <div class="flex items-center text-emerald-400 bg-black/40 px-3 py-2 rounded-xl border border-white/10 font-bold shadow-inner backdrop-blur-md">
                            <i class="ph-bold ph-download-simple mr-1.5 text-sm"></i> {{ $product->total_sales }} Sales
                        </div>
                    </div>

                    <div class="mb-8 relative z-10 bg-[#050505] p-6 rounded-[1.5rem] border border-white/5 shadow-inner">
                        <div class="text-slate-500 text-[10px] uppercase tracking-widest font-bold mb-2">License Price</div>
                        <div class="flex flex-col">
                            @if($product->sale_price)
                                <span class="text-sm text-slate-600 line-through font-bold mb-1 opacity-80 decoration-slate-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @endif
                            <span class="text-4xl font-bold text-white tracking-tight font-space">
                                Rp {{ number_format($product->effective_price, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <form action="{{ route('cart.add') }}" method="POST" class="relative z-10">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="w-full bg-white hover:bg-gray-200 text-black font-semibold text-lg py-4 px-6 rounded-xl shadow-[0_5px_15px_rgba(255,255,255,0.15)] transition-all hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-3 group/btn">
                            <i class="ph-bold ph-shopping-bag text-2xl group-hover/btn:-rotate-6 transition-transform"></i> Add to Cart
                        </button>
                    </form>
                </div>

                <!-- Features Bento -->
                <div class="bg-[#0a0a0a] p-8 rounded-[2rem] shadow-xl border border-white/5 flex-1 glow-border relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-tr from-emerald-500/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    
                    <h3 class="font-bold text-white mb-6 font-space text-xl flex items-center gap-3 relative z-10">
                        <div class="w-10 h-10 rounded-lg bg-white/5 text-emerald-400 border border-white/10 flex items-center justify-center shadow-inner">
                            <i class="ph-duotone ph-gift text-xl"></i>
                        </div>
                        What's Included
                    </h3>
                    
                    <ul class="space-y-3 font-medium text-slate-400 relative z-10">
                        @if($product->included_files && is_array($product->included_files))
                            @foreach($product->included_files as $file)
                                <li class="flex items-center gap-3 p-3 bg-[#111] rounded-xl border border-white/5 text-sm font-semibold hover:border-white/10 transition-colors shadow-sm">
                                    <div class="w-6 h-6 rounded-md bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center shrink-0">
                                        <i class="ph-bold ph-check text-[10px]"></i>
                                    </div>
                                    {{ $file }}
                                </li>
                            @endforeach
                        @else
                            <li class="flex items-center gap-3 p-3 bg-[#111] rounded-xl border border-white/5 text-sm font-semibold hover:border-white/10 transition-colors shadow-sm">
                                <div class="w-6 h-6 rounded-md bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center shrink-0"><i class="ph-bold ph-check text-[10px]"></i></div>
                                Complete Source Code
                            </li>
                            <li class="flex items-center gap-3 p-3 bg-[#111] rounded-xl border border-white/5 text-sm font-semibold hover:border-white/10 transition-colors shadow-sm">
                                <div class="w-6 h-6 rounded-md bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center shrink-0"><i class="ph-bold ph-check text-[10px]"></i></div>
                                Unminified Assets
                            </li>
                            <li class="flex items-center gap-3 p-3 bg-[#111] rounded-xl border border-white/5 text-sm font-semibold hover:border-white/10 transition-colors shadow-sm">
                                <div class="w-6 h-6 rounded-md bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center shrink-0"><i class="ph-bold ph-check text-[10px]"></i></div>
                                Implementation Guide
                            </li>
                        @endif
                    </ul>
                </div>

            </div>
        </div>
        
        <!-- Bottom Section -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Reviews Bento -->
            <div class="lg:col-span-8">
                <div class="bg-[#0a0a0a] p-8 md:p-12 rounded-[2rem] shadow-xl border border-white/5 glow-border relative overflow-hidden group">
                    <div class="flex items-center justify-between mb-8 relative z-10">
                        <h2 class="text-2xl font-bold font-space text-white flex items-center gap-3">
                            <div class="w-12 h-12 rounded-[1rem] bg-white/5 text-yellow-500 border border-white/10 flex items-center justify-center shadow-inner group-hover:border-yellow-500/30 transition-colors">
                                <i class="ph-duotone ph-chats-circle text-2xl"></i>
                            </div>
                            Verified Feedback
                        </h2>
                        <span class="px-3 py-1.5 bg-[#111] rounded-lg text-xs font-bold text-slate-500 border border-white/5 uppercase tracking-widest shadow-inner">
                            {{ $product->review_count }} Reviews
                        </span>
                    </div>

                    <div class="relative z-10">
                        @if($product->reviews->isEmpty())
                            <div class="text-center py-16 bg-[#050505] rounded-[1.5rem] border border-white/5 border-dashed">
                                <div class="w-20 h-20 bg-[#111] rounded-2xl flex items-center justify-center mx-auto shadow-inner mb-6 border border-white/5">
                                    <i class="ph-duotone ph-ghost text-4xl text-slate-600"></i>
                                </div>
                                <h3 class="text-xl font-bold text-white mb-2 font-space">No Telemetry Found</h3>
                                <p class="text-slate-500 font-medium text-sm">Be the first to deploy this asset and share your performance metrics.</p>
                            </div>
                        @else
                            <div class="space-y-4">
                                @foreach($product->reviews as $review)
                                    <div class="bg-[#111] p-6 rounded-2xl border border-white/5 flex gap-5 transition-transform hover:-translate-y-1 hover:border-white/10 shadow-sm relative overflow-hidden">
                                        
                                        <!-- Code block styling for avatar -->
                                        <div class="w-12 h-12 bg-[#0a0a0a] shadow-inner text-purple-400 border border-white/10 rounded-xl flex items-center justify-center font-bold text-lg shrink-0 uppercase relative z-10">
                                            {{ substr($review->user->name, 0, 1) }}
                                        </div>
                                        
                                        <div class="flex-1 relative z-10">
                                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                                <h4 class="font-bold text-white text-base">{{ $review->user->name }}</h4>
                                                <span class="text-[10px] uppercase tracking-widest text-slate-500 font-semibold bg-[#0a0a0a] px-2 py-1 rounded border border-white/5 shadow-inner">
                                                    {{ $review->created_at->diffForHumans() }}
                                                </span>
                                            </div>
                                            
                                            <div class="flex items-center text-purple-400 text-sm mb-3">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="{{ $i <= $review->rating ? 'ph-fill' : 'ph-bold text-slate-700' }} ph-star"></i>
                                                @endfor
                                            </div>
                                            
                                            <p class="text-slate-400 font-medium text-sm leading-relaxed border-l-2 border-white/10 pl-4 py-1 italic">
                                                "{{ $review->comment }}"
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Related Bento -->
            <div class="lg:col-span-4 flex flex-col gap-6">
                <!-- Share Bento -->
                <div class="bg-[#0a0a0a] p-6 rounded-[2rem] border border-white/5 flex items-center justify-between glow-border relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/[0.05] to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <span class="font-bold text-white font-space text-lg relative z-10">Share Asset</span>
                    <button class="w-12 h-12 bg-white/5 rounded-xl shadow-inner border border-white/10 text-blue-400 flex items-center justify-center text-xl hover:bg-white/10 hover:border-blue-500/30 transition-all relative z-10 hover:scale-105 active:scale-95">
                        <i class="ph-bold ph-share-network"></i>
                    </button>
                </div>

                <!-- Related -->
                <div class="bg-[#0a0a0a] p-8 rounded-[2rem] shadow-xl border border-white/5 flex-1 glow-border relative overflow-hidden">
                    <h2 class="text-lg font-bold font-space text-white mb-6 flex items-center gap-3 relative z-10">
                        <div class="w-8 h-8 rounded-lg bg-white/5 text-slate-400 border border-white/10 flex items-center justify-center shadow-inner">
                            <i class="ph-duotone ph-copy text-lg"></i>
                        </div>
                        Similar Assets
                    </h2>
                    
                    <div class="relative z-10">
                        @if($related->isEmpty())
                            <div class="text-center py-10 bg-[#111] rounded-2xl border border-white/5">
                                <p class="text-slate-500 font-medium text-sm">No dependencies found.</p>
                            </div>
                        @else
                            <div class="flex flex-col gap-3 border border-white/5 bg-[#050505] p-2 rounded-2xl">
                                @foreach($related as $rel)
                                    <a href="{{ route('shop.show', $rel->slug) }}" class="flex items-center gap-4 p-2 bg-[#0a0a0a] rounded-xl hover:bg-white/5 transition-all outline outline-1 outline-transparent hover:outline-white/10 group">
                                        <div class="w-16 h-16 bg-[#111] rounded-lg overflow-hidden shrink-0 border border-white/5 shadow-inner relative">
                                            @if($rel->cover_image)
                                                <img src="{{ asset('storage/' . $rel->cover_image) }}" class="w-full h-full object-cover group-hover:scale-110 group-hover:opacity-80 transition-all duration-500 opacity-60">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-slate-600 bg-[#050505]">
                                                    <i class="ph-duotone ph-code text-2xl"></i>
                                                </div>
                                            @endif
                                            <div class="absolute inset-0 bg-gradient-to-t from-[#0a0a0a] to-transparent pointer-events-none opacity-50"></div>
                                        </div>
                                        <div class="flex-1 overflow-hidden pr-2">
                                            <h4 class="font-bold text-sm text-slate-300 group-hover:text-white transition-colors line-clamp-1 mb-1 leading-snug">
                                                {{ $rel->name }}
                                            </h4>
                                            <p class="text-slate-400 font-bold text-xs font-space tracking-tight">Rp {{ number_format($rel->effective_price, 0, ',', '.') }}</p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<style>
/* Adjust Tailwind Prose for Dark Mode in this specific view if needed */
.prose-invert {
    color: #94a3b8;
}
.prose-invert h1, .prose-invert h2, .prose-invert h3, .prose-invert h4, .prose-invert h5, .prose-invert h6 {
    color: #f8fafc;
}
.prose-invert a {
    color: #c084fc;
}
.prose-invert strong {
    color: #e2e8f0;
}
</style>
@endsection