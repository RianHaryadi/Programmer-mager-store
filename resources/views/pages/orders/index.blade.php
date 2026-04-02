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
        
        <div class="mb-10 p-8 bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 w-full relative overflow-hidden group glow-border transition-all">
            <div class="absolute inset-0 bg-gradient-to-r from-purple-500/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
            
            <div class="absolute -left-4 -top-4 w-20 h-20 bg-purple-500/10 rounded-full opacity-50 pointer-events-none group-hover:scale-150 transition-transform duration-500"></div>
            
            <div class="flex items-center gap-6 relative z-10">
                <div class="w-16 h-16 bg-[#111] text-purple-400 rounded-[1.25rem] flex items-center justify-center border border-white/10 shadow-inner group-hover:border-purple-500/30 transition-colors duration-300">
                    <i class="ph-duotone ph-receipt text-3xl"></i>
                </div>
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 text-[10px] uppercase tracking-widest font-bold text-slate-400 mb-2 border border-white/10 shadow-inner">
                        <i class="ph-bold ph-history"></i> History
                    </span>
                    <h1 class="text-3xl lg:text-4xl font-bold text-white tracking-tight font-space mb-1">Your Orders</h1>
                    <p class="text-slate-500 text-sm font-medium">Review your past transactions and access your assets.</p>
                </div>
            </div>
            
            <a href="{{ route('shop.index') }}" class="w-full md:w-auto px-6 py-4 bg-white hover:bg-gray-200 text-black font-semibold rounded-xl transition-all flex items-center justify-center gap-3 shadow-[0_5px_15px_rgba(255,255,255,0.15)] hover:scale-[1.02] active:scale-[0.98] group/btn border border-white/10 relative z-10">
                Continue Browsing <i class="ph-bold ph-storefront text-xl group-hover/btn:translate-x-1 transition-transform"></i>
            </a>
        </div>

        @if($orders->isEmpty())
            <!-- Empty State Bento -->
            <div class="bg-[#0a0a0a] rounded-[2rem] p-16 text-center shadow-xl border border-white/5 flex flex-col items-center justify-center min-h-[500px] relative overflow-hidden group glow-border transition-all">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-[0.05] pointer-events-none"></div>
                
                <div class="w-32 h-32 bg-[#111] text-slate-600 rounded-[1.5rem] flex items-center justify-center mb-8 border border-white/5 shadow-inner group-hover:scale-110 group-hover:-rotate-3 transition-transform duration-500 group-hover:border-white/10">
                    <i class="ph-duotone ph-ghost text-[60px]"></i>
                </div>
                
                <h3 class="text-3xl font-bold font-space text-white mb-4 tracking-tight">No Telemetry Found</h3>
                <p class="text-slate-400 text-base max-w-sm mx-auto mb-10 font-medium">You haven't instantiated any orders yet. Discover our premium templates to get started.</p>
                
                <a href="{{ route('shop.index') }}" class="px-8 py-4 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 font-semibold rounded-full transition-all hover:-translate-y-1 shadow-inner flex items-center gap-3 group/btn border border-emerald-500/20 hover:border-emerald-500/40 relative z-10">
                    Deploy Now <i class="ph-bold ph-rocket-launch text-xl group-hover/btn:translate-x-1 transition-transform"></i>
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 relative z-10">
                @foreach($orders as $order)
                    <div class="bg-[#0a0a0a] rounded-[2rem] p-8 md:p-10 shadow-xl hover:shadow-2xl transition-all border border-white/5 flex flex-col group relative overflow-hidden hover:-translate-y-1 duration-500 glow-border">
                        
                        <!-- Background Decorations -->
                        <div class="absolute inset-0 bg-gradient-to-r from-white/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                        <div class="absolute top-0 right-0 w-64 h-64 bg-blue-500/5 rounded-bl-full translate-x-10 -translate-y-10 group-hover:bg-purple-500/10 transition-colors pointer-events-none duration-700 blur-2xl"></div>
                        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-[0.03] pointer-events-none"></div>
                        <i class="ph-duotone ph-package text-[120px] text-white/5 absolute -right-5 bottom-0 pointer-events-none rotate-12 group-hover:-rotate-6 transition-transform duration-700"></i>

                        <!-- Header Order Card Bento info -->
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-6 border-b border-white/5 relative z-10">
                            
                            <div class="flex flex-wrap items-center gap-6">
                                <div class="bg-[#111] p-4 rounded-[1.5rem] border border-white/5 shadow-inner group-hover:border-white/10 transition-colors">
                                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-1">Order ID</span>
                                    <span class="font-bold text-white font-mono text-base tracking-widest">{{ $order->order_number }}</span>
                                </div>
                                
                                <div class="flex flex-wrap items-center gap-6 bg-[#050505] p-4 rounded-[1.5rem] border border-white/5 shadow-inner">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center shrink-0 border border-blue-500/20">
                                            <i class="ph-duotone ph-calendar-blank text-xl"></i>
                                        </div>
                                        <div>
                                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-0.5">Date</span>
                                            <span class="font-bold text-slate-300 text-sm">{{ $order->created_at->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="hidden sm:block w-px h-8 bg-white/10"></div>
                                    
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-500/20">
                                            <i class="ph-duotone ph-currency-circle-dollar text-xl"></i>
                                        </div>
                                        <div>
                                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest block mb-0.5">Total</span>
                                            <span class="font-bold text-emerald-400 text-base leading-none font-space trackig-tight">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="shrink-0 flex items-center gap-4 bg-[#111] p-3 rounded-2xl border border-white/5 shadow-inner">
                                <div class="px-2">
                                    <!-- Assume status_badge renders with acceptable dark mode contrast, or apply CSS generic adjustments -->
                                    {!! $order->status_badge !!}
                                </div>
                                <div class="w-px h-6 bg-white/10"></div>
                                <a href="{{ route('orders.show', $order->id) }}" class="inline-flex items-center justify-center h-10 px-5 bg-white/5 border border-white/10 text-slate-300 font-semibold rounded-xl hover:bg-white/10 hover:border-white/20 hover:text-white transition-all shadow-inner tooltip group/link text-sm" title="View Details">
                                    Details <i class="ph-bold ph-arrow-right text-lg ml-2 group-hover/link:translate-x-1 transition-transform"></i>
                                </a>
                            </div>

                        </div>

                        <!-- Items info Bento -->
                        <div class="pt-6 relative z-10 bg-[#0a0a0a]">
                            @php $firstItem = $order->items->first(); @endphp
                            
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                                <div class="flex items-center gap-6 flex-1 min-w-0 bg-[#111] p-4 rounded-[1.5rem] border border-white/5 shadow-inner hover:border-white/10 transition-colors group/item relative overflow-hidden">
                                    <div class="absolute inset-0 bg-gradient-to-r from-purple-500/[0.01] to-transparent opacity-0 group-hover/item:opacity-100 transition-opacity"></div>
                                    
                                    <div class="w-20 h-20 bg-[#050505] rounded-[1rem] flex items-center justify-center shrink-0 border border-white/5 overflow-hidden relative shadow-inner group-hover/item:border-purple-500/30 transition-colors z-10">
                                        @if($firstItem->product->cover_image)
                                            <img src="{{ asset('storage/' . $firstItem->product->cover_image) }}" alt="{{ $firstItem->product->name }}" class="w-full h-full object-cover group-hover/item:scale-110 opacity-80 group-hover/item:opacity-100 transition-all duration-500">
                                        @else
                                            <div class="w-full h-full bg-[#111] flex items-center justify-center z-10">
                                                <i class="ph-duotone ph-image text-slate-600 text-3xl group-hover/item:scale-110 transition-transform duration-500"></i>
                                            </div>
                                        @endif
                                        @if($order->items->count() > 1)
                                            <div class="absolute inset-0 bg-[#0a0a0a]/80 backdrop-blur-sm flex items-center justify-center z-20">
                                                <span class="font-bold text-white text-xs bg-white/10 px-2 py-1 rounded-lg border border-white/10 truncate max-w-[90%] text-center shadow-inner">
                                                    +{{ $order->items->count() - 1 }} item
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="flex-1 min-w-0 pr-4 z-10">
                                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-1">Primary Asset</p>
                                        <h4 class="text-lg font-bold text-slate-300 leading-snug line-clamp-2 mb-2 font-space group-hover/item:text-white transition-colors">
                                            {{ $firstItem->product->name }}
                                        </h4>
                                        <p class="inline-flex items-center px-2 py-1 bg-[#050505] text-slate-400 text-[10px] font-bold rounded shadow-inner border border-white/5 font-mono">
                                            Rp {{ number_format($firstItem->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center gap-3 shrink-0 w-full md:w-auto mt-2 md:mt-0 relative z-10">
                                    @if($order->isDownloadable())
                                        <a href="{{ route('orders.show', $order->id) }}" class="w-full md:w-auto px-5 py-3 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 font-semibold rounded-xl transition-all shadow-inner border border-emerald-500/20 hover:border-emerald-500/40 flex items-center justify-center gap-2 group/dl text-sm">
                                            <i class="ph-duotone ph-download-simple text-lg group-hover/dl:-translate-y-0.5 transition-transform"></i> Access Vault
                                        </a>
                                        <a href="{{ route('orders.show', $order->id) }}#review" class="w-full md:w-auto px-4 py-3 bg-yellow-500/10 hover:bg-yellow-500/20 text-yellow-400 hover:text-yellow-300 font-semibold rounded-xl transition-all flex items-center justify-center gap-2 border border-yellow-500/20 hover:border-yellow-500/40 shadow-inner group/star text-sm">
                                            <i class="ph-duotone ph-star text-lg group-hover/star:text-yellow-200 transition-colors"></i> Rate
                                        </a>
                                    @elseif($order->status == 'pending' && (!isset($order->payment) || !$order->payment?->proof_path))
                                        <a href="{{ route('checkout.success', $order->id) }}" class="w-full lg:w-auto px-6 py-3 bg-white hover:bg-gray-200 text-black font-semibold rounded-xl transition-all shadow-[0_5px_15px_rgba(255,255,255,0.15)] flex items-center justify-center gap-2 group/pay border border-white/10 active:scale-95 text-sm">
                                            <i class="ph-bold ph-upload-simple text-lg group-hover/pay:-translate-y-0.5 transition-transform"></i> Finalize Payment
                                        </a>
                                    @else
                                        <a href="{{ route('orders.show', $order->id) }}" class="w-full md:w-auto px-5 py-3 bg-[#111] hover:bg-white/10 text-slate-300 font-semibold rounded-xl transition-all shadow-inner border border-white/10 hover:border-white/20 flex items-center justify-center gap-2 text-sm">
                                           Status Check
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

            <!-- Custom pagination styling for dark mode -->
            <div class="mt-12 font-outfit relative z-10 flex justify-center dark-pagination">
                {{ $orders->links() }}
            </div>
        @endif
        
    </div>
</div>

<style>
/* Adjust specific pagination elements if Laravel default views are used */
.dark-pagination nav > div > div > a,
.dark-pagination nav > div > div > span {
    background-color: #0a0a0a !important;
    border-color: rgba(255,255,255,0.05) !important;
    color: #94a3b8 !important;
}
.dark-pagination nav > div > div > a:hover {
    background-color: #111 !important;
    border-color: rgba(255,255,255,0.1) !important;
    color: #f8fafc !important;
}
.dark-pagination span[aria-current="page"] > span {
    background-color: rgba(16, 185, 129, 0.1) !important;
    border-color: rgba(16, 185, 129, 0.2) !important;
    color: #34d399 !important;
}
</style>
@endsection
