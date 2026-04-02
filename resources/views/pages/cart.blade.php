@extends('layouts.app')

@section('content')
<!-- Full Dark Mode Layout inspired by Linear & Vercel -->
<div class="bg-[#050505] min-h-screen relative overflow-hidden font-inter text-slate-300 pt-10 pb-20">
    
    <!-- Background mesh gradient & noise -->
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-[0.2] mix-blend-color-dodge pointer-events-none"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#111] via-[#050505] to-[#050505] -z-10"></div>
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-purple-600/10 blur-[120px] rounded-full pointer-events-none translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute top-40 left-0 w-[400px] h-[400px] bg-blue-600/10 blur-[100px] rounded-full pointer-events-none -translate-x-1/2"></div>

    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="mb-10 p-8 bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 flex items-center gap-6 w-fit relative overflow-hidden group glow-border transition-all">
            <div class="absolute inset-0 bg-gradient-to-r from-purple-500/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
            
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-purple-500/10 rounded-full opacity-50 pointer-events-none group-hover:scale-150 transition-transform duration-500"></div>
            
            <div class="w-16 h-16 bg-[#111] text-purple-400 rounded-[1.25rem] flex items-center justify-center border border-white/10 shadow-inner group-hover:border-purple-500/30 transition-colors duration-300 relative z-10">
                <i class="ph-duotone ph-shopping-cart text-3xl"></i>
            </div>
            
            <div class="relative z-10 pr-4">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 text-[10px] uppercase tracking-widest font-bold text-slate-400 mb-2 border border-white/10 shadow-inner">
                    <i class="ph-bold ph-shopping-bag"></i> Workspace
                </span>
                <h1 class="text-3xl lg:text-4xl font-bold text-white tracking-tight font-space mb-1">Your Cart</h1>
                <p class="text-slate-500 text-sm font-medium">Review your items before proceeding to checkout.</p>
            </div>
        </div>

        @if(!$cart || $cart->items->isEmpty())
            <!-- Empty State Bento -->
            <div class="bg-[#0a0a0a] rounded-[2rem] p-16 text-center shadow-xl border border-white/5 flex flex-col items-center justify-center min-h-[500px] relative overflow-hidden group glow-border">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-[0.05] pointer-events-none"></div>
                
                <div class="w-32 h-32 bg-[#111] border border-white/5 text-slate-600 rounded-[1.5rem] flex items-center justify-center mb-8 shadow-inner group-hover:scale-110 group-hover:-rotate-3 transition-transform duration-500 group-hover:border-white/10">
                    <i class="ph-duotone ph-ghost text-[60px]"></i>
                </div>
                
                <h3 class="text-3xl font-bold font-space text-white mb-4 tracking-tight">Cart is Empty</h3>
                <p class="text-slate-400 text-base max-w-sm mx-auto mb-10 font-medium">You haven't added any products to your cart yet. Browse our store to discover premium templates.</p>
                
                <a href="{{ route('shop.index') }}" class="px-8 py-4 bg-white text-black font-semibold rounded-full hover:bg-gray-200 transition-all hover:-translate-y-1 shadow-[0_5px_15px_rgba(255,255,255,0.1)] flex items-center gap-3 relative z-10">
                    <i class="ph-bold ph-storefront text-xl"></i> Browse Store
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Main Cart Items (8 cols) -->
                <div class="lg:col-span-8 flex flex-col gap-6">
                    @foreach($cart->items as $item)
                        <div class="bg-[#0a0a0a] p-5 rounded-[2rem] shadow-xl transition-all border border-white/5 flex flex-col sm:flex-row gap-6 items-start relative group glow-border hover:-translate-y-1">
                            <div class="absolute inset-0 bg-gradient-to-r from-white/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none rounded-[2rem]"></div>
                            
                            <!-- Cover -->
                            <a href="{{ route('shop.show', $item->product->slug) }}" class="w-full sm:w-40 aspect-video sm:aspect-square bg-[#050505] rounded-[1.5rem] overflow-hidden relative shrink-0 shadow-inner border border-white/5 p-1 pb-1">
                                <div class="w-full h-full rounded-[1.25rem] overflow-hidden relative">
                                    @if($item->product->cover_image)
                                        <img src="{{ asset('storage/' . $item->product->cover_image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover group-hover:scale-110 group-hover:rotate-1 opacity-90 group-hover:opacity-100 transition-all duration-700">
                                    @else
                                        <div class="w-full h-full bg-[#111] flex items-center justify-center relative overflow-hidden">
                                            <i class="ph-duotone ph-code text-4xl text-slate-600 relative z-10 group-hover:scale-110 transition-transform duration-500"></i>
                                            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-[0.05]"></div>
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0a0a0a] via-transparent to-transparent opacity-80 z-10"></div>
                                </div>
                            </a>

                            <!-- Info -->
                            <div class="flex-1 min-w-0 flex flex-col h-full pt-2 w-full relative z-10">
                                <a href="{{ route('shop.show', $item->product->slug) }}" class="block mb-2">
                                    <h4 class="text-xl font-bold text-white leading-tight hover:text-purple-400 transition-colors font-space line-clamp-2">
                                        {{ $item->product->name }}
                                    </h4>
                                </a>
                                
                                <div class="flex flex-wrap items-center gap-2 mb-4">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest bg-[#111] px-2 py-1 rounded shadow-inner border border-white/5">
                                        {{ $item->product->category->name }}
                                    </p>
                                    <span class="inline-flex items-center px-2 py-1 rounded text-[10px] font-bold bg-emerald-500/10 text-emerald-400 uppercase tracking-widest border border-emerald-500/20">
                                        <i class="ph-bold ph-check text-xs mr-1"></i> Ready
                                    </span>
                                </div>
                                
                                <div class="mt-auto flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4 border-t border-white/5 pt-4">
                                    <div>
                                        <span class="text-[10px] uppercase font-bold text-slate-500 tracking-widest mb-1 block">Unit Price</span>
                                        <p class="text-xl font-bold text-white tracking-tight flex items-start gap-1 font-space">
                                            <span class="text-slate-400 text-xs mt-1 font-sans">Rp</span>{{ number_format($item->subtotal, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-10 h-10 rounded-[1rem] bg-white/5 text-slate-400 hover:bg-red-500/10 hover:text-red-400 border border-white/10 hover:border-red-500/30 flex items-center justify-center transition-all shadow-inner hover:-translate-y-0.5 tooltip group/btn" title="Remove Item">
                                            <i class="ph-duotone ph-trash text-lg group-hover/btn:animate-bounce"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mt-6">
                        <a href="{{ route('shop.index') }}" class="w-full sm:w-auto text-sm font-semibold text-slate-400 hover:text-white flex items-center justify-center py-4 px-6 bg-[#0a0a0a] rounded-full border border-white/10 hover:border-white/20 shadow-inner transition-all hover:scale-[1.02] group glow-border">
                            <i class="ph-bold ph-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i> Continue Browsing
                        </a>
                        
                        <form action="{{ route('cart.clear') }}" method="POST" class="w-full sm:w-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Clear entire cart?')" class="w-full sm:w-auto text-sm font-semibold text-red-400 hover:text-white flex items-center justify-center py-4 px-6 bg-red-500/5 hover:bg-red-500/10 rounded-full border border-red-500/20 hover:border-red-500/40 shadow-inner transition-all hover:scale-[1.02] group">
                                <i class="ph-duotone ph-broom mr-2 group-hover:-translate-x-1 transition-transform"></i> Clear Cart
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right: Order Summary Bento (4 cols) -->
                <div class="lg:col-span-4 sticky top-28 h-fit">
                    <div class="bg-gradient-to-b from-[#111] to-[#0a0a0a] p-8 rounded-[2rem] shadow-2xl relative overflow-hidden text-white border border-white/10 group glow-border transition-all">
                        <!-- Decorations -->
                        <div class="absolute -right-20 -top-20 w-64 h-64 bg-purple-500/10 rounded-full blur-[80px] pointer-events-none group-hover:bg-purple-500/20 transition-colors duration-700"></div>
                        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-[0.03] pointer-events-none"></div>
                        <i class="ph-duotone ph-receipt text-[120px] text-white/5 absolute -left-10 bottom-0 pointer-events-none -rotate-12 group-hover:rotate-12 transition-transform duration-700"></i>
                        
                        <h2 class="text-2xl font-bold text-white mb-8 border-b border-white/10 pb-5 flex items-center gap-3 font-space relative z-10">
                            <i class="ph-duotone ph-receipt text-purple-400 text-3xl"></i> Order Summary
                        </h2>

                        <div class="space-y-4 text-sm text-slate-400 mb-8 relative z-10 font-medium">
                            <div class="flex items-center justify-between pb-3 border-b border-white/5">
                                <span class="uppercase tracking-widest font-bold text-[10px] text-slate-500">Products</span>
                                <span class="text-white font-semibold bg-[#111] px-2 py-1 rounded shadow-inner border border-white/5">{{ $cart->count }} Items</span>
                            </div>
                            <div class="flex items-center justify-between pb-4">
                                <span class="uppercase tracking-widest font-bold text-[10px] text-slate-500">Subtotal</span>
                                <span class="text-white font-semibold text-lg font-space">Rp {{ number_format($cart->total, 0, ',', '.') }}</span>
                            </div>
                            
                            <div class="pt-6 border-t border-white/10 flex flex-col gap-2 mt-4 bg-[#050505] p-5 rounded-2xl shadow-inner border shadow-inner">
                                <span class="text-[10px] uppercase tracking-widest font-bold text-slate-500">Total</span>
                                <span class="text-4xl font-bold text-white font-space leading-none tracking-tight">
                                    <span class="text-xl mr-1 text-slate-500 font-sans">Rp</span>{{ number_format($cart->total, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <div class="relative z-10 w-full mb-3">
                            <a href="{{ route('checkout.index') }}" class="w-full bg-white hover:bg-gray-200 text-black font-semibold text-lg py-4 px-6 rounded-xl shadow-[0_5px_15px_rgba(255,255,255,0.15)] transition-all hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-3 group/checkout border border-white/10">
                                Checkout <i class="ph-bold ph-arrow-right text-xl group-hover/checkout:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                        
                        <div class="mt-6 text-center text-[10px] uppercase tracking-widest text-slate-600 flex justify-center items-center gap-2 font-bold relative z-10">
                            <i class="ph-duotone ph-shield-check text-emerald-500 text-lg"></i> SSL Encrypted Payment
                        </div>
                    </div>
                </div>
                
            </div>
        @endif
    </div>
</div>
@endsection
