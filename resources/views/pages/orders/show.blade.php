@extends('layouts.app')

@section('content')
<!-- Full Dark Mode Layout inspired by Linear & Vercel -->
<div class="bg-[#050505] min-h-screen pt-10 pb-20 font-inter text-slate-300 relative overflow-hidden" x-data="{ 
    showUploadModal: false, 
    showReviewModal: false, 
    selectedProductId: null, 
    selectedProductName: '',
    init() {
        if(window.location.hash === '#review') {
            this.showReviewModal = true;
            @if($order->items->count() > 0)
                this.selectedProductId = {{ $order->items->first()->product_id }};
                this.selectedProductName = '{{ addslashes($order->items->first()->product->name) }}';
            @endif
        }
    }
}">
    <!-- Background mesh gradient & noise -->
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-[0.2] mix-blend-color-dodge pointer-events-none"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#111] via-[#050505] to-[#050505] -z-10"></div>
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-purple-600/10 blur-[120px] rounded-full pointer-events-none translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute top-40 left-0 w-[400px] h-[400px] bg-blue-600/10 blur-[100px] rounded-full pointer-events-none -translate-x-1/2"></div>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6 relative z-10">
        
        <!-- Order Header Bento -->
        <div class="bg-[#0a0a0a] rounded-[2rem] shadow-xl border border-white/5 p-8 flex flex-col md:flex-row md:items-center justify-between gap-6 glow-border transition-all">
            <div>
                <a href="{{ route('orders.index') }}" class="inline-flex items-center text-[10px] font-bold uppercase tracking-widest text-purple-400 hover:text-purple-300 mb-4 transition-colors bg-purple-500/10 hover:bg-purple-500/20 border border-purple-500/20 px-3 py-1.5 rounded-lg w-fit shadow-inner">
                    <i class="ph-bold ph-arrow-left mr-2"></i> Back to History
                </a>
                <h1 class="text-3xl font-bold text-white font-space tracking-tight flex items-center gap-3">
                    Order Details
                </h1>
                <p class="text-slate-400 mt-2 text-sm font-medium">Transaction ID: <span class="font-mono font-bold text-slate-300 bg-[#111] border border-white/5 px-2 py-0.5 rounded ml-1 shadow-inner">#{{ $order->order_number }}</span></p>
            </div>
            <div class="flex flex-col md:items-end gap-3 p-4 bg-[#111] rounded-[1.5rem] border border-white/5 shrink-0 shadow-inner">
                <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500"><i class="ph-bold ph-calendar-blank"></i> {{ $order->created_at->format('M d, Y - H:i') }}</span>
                {!! $order->status_badge !!}
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6">
            
            <!-- Download Section (Conditional) -->
            @if($order->isDownloadable())
                <div class="bg-gradient-to-r from-emerald-500/20 to-teal-500/20 rounded-[2rem] p-1 border border-emerald-500/30 shadow-[0_0_30px_rgba(16,185,129,0.15)] overflow-hidden group">
                    <div class="bg-[#050505] rounded-[1.8rem] text-white relative overflow-hidden h-full flex flex-col pt-6 px-6 pb-4 shadow-inner">
                        <div class="absolute top-0 right-0 w-48 h-48 bg-emerald-500/10 rounded-full blur-[40px] pointer-events-none group-hover:bg-emerald-500/20 transition-colors duration-700"></div>
                        
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4 relative z-10">
                            <div>
                                <h2 class="text-xl font-bold font-space flex items-center gap-3 mb-1">
                                    <div class="w-10 h-10 bg-emerald-500/10 rounded-xl flex items-center justify-center border border-emerald-500/20 shadow-inner text-emerald-400">
                                        <i class="ph-duotone ph-vault text-2xl"></i>
                                    </div>
                                    Vault Unlocked
                                </h2>
                                <p class="text-slate-400 text-sm font-medium mt-2">Access your digital assets before the links expire.</p>
                            </div>
                            <span class="bg-[#111] px-4 py-2 rounded-xl text-xs font-bold border border-white/5 text-slate-300 flex items-center gap-2 shrink-0 shadow-inner">
                                <i class="ph-bold ph-files text-emerald-400"></i> {{ $order->downloads->count() }} Files Ready
                            </span>
                        </div>
                        
                        <div class="space-y-3 relative z-10">
                            @foreach($order->downloads as $download)
                                <div class="bg-[#111] hover:bg-[#151515] border border-white/5 hover:border-emerald-500/30 p-4 rounded-2xl transition-all flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-inner">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-[#050505] rounded-xl flex items-center justify-center text-emerald-400 border border-white/5 shrink-0 shadow-inner">
                                            <i class="ph-duotone ph-file-zip text-2xl"></i>
                                        </div>
                                        <div class="min-w-0 pr-2">
                                            <p class="font-bold text-slate-200 text-sm leading-tight mb-1 truncate font-space">{{ $download->productFile->name }}</p>
                                            <div class="flex items-center gap-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                                                <span class="bg-[#050505] px-2 py-1 rounded border border-white/5 shadow-inner"><i class="ph-bold ph-hard-drive"></i> {{ $download->productFile->formatted_size }}</span>
                                                <span class="bg-emerald-500/10 text-emerald-400 px-2 py-1 rounded border border-emerald-500/20 shadow-inner"><i class="ph-bold ph-arrow-counter-clockwise"></i> Limits: {{ $download->max_downloads - $download->download_count }}x</span>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="{{ route('download', $download->token) }}" class="w-full md:w-auto bg-emerald-500/10 hover:bg-emerald-500 text-emerald-400 hover:text-slate-900 px-5 py-3 rounded-xl font-semibold text-sm transition-all shadow-inner border border-emerald-500/20 hover:border-emerald-400 flex items-center justify-center gap-2 active:scale-95 group/dl">
                                        <i class="ph-bold ph-download-simple text-lg group-hover/dl:-translate-y-0.5 transition-transform"></i> <span class="hidden md:inline">Download</span><span class="md:hidden">Download</span>
                                    </a>
                                </div>
                            @endforeach
                            <div class="px-4 py-3 text-[10px] text-amber-500 font-bold uppercase tracking-widest flex items-center justify-center gap-2 bg-[#111] rounded-xl border border-amber-500/20 text-center shadow-inner mt-2">
                                <i class="ph-duotone ph-warning-circle text-lg"></i> Links expire in 48 hours. Please save to local storage.
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Main Info Card Bento -->
            <div class="bg-[#0a0a0a] rounded-[2rem] shadow-xl border border-white/5 overflow-hidden flex flex-col lg:flex-row glow-border">
                
                <!-- Products -->
                <div class="flex-1 p-8 lg:border-r border-white/5 overflow-hidden">
                    <h3 class="text-xl font-bold font-space text-white mb-6 flex items-center gap-3">
                        <div class="w-10 h-10 bg-[#111] text-purple-400 rounded-xl flex items-center justify-center shrink-0 border border-white/5 shadow-inner">
                            <i class="ph-duotone ph-shopping-bag text-xl"></i>
                        </div>
                        Payload Contents
                    </h3>
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                            <div class="flex flex-col sm:flex-row gap-5 p-4 bg-[#111] rounded-[1.5rem] border border-white/5 shadow-inner">
                                <div class="w-20 h-20 bg-[#050505] rounded-xl flex items-center justify-center text-slate-600 border border-white/5 shadow-inner shrink-0 overflow-hidden">
                                     @if($item->product->cover_image)
                                        <img src="{{ asset('storage/' . $item->product->cover_image) }}" class="w-full h-full object-cover opacity-80 hover:opacity-100 transition-opacity">
                                    @else
                                        <i class="ph-duotone ph-image text-3xl"></i>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0 flex flex-col justify-center">
                                    <h4 class="font-bold text-slate-300 leading-snug text-sm mb-1 line-clamp-2 font-space">
                                        <a href="{{ route('shop.show', $item->product->slug) }}" class="hover:text-white transition-colors">{{ $item->product->name }}</a>
                                    </h4>
                                    <p class="text-emerald-400 font-bold text-xs font-mono">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                    
                                    @if($order->isDownloadable())
                                        @if(in_array($item->product_id, $reviewedProductIds))
                                            <span class="mt-3 inline-flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 px-2 py-1 rounded shadow-inner w-fit">
                                                <i class="ph-fill ph-check-circle text-sm"></i> Reviewed
                                            </span>
                                        @else
                                            <button @click="showReviewModal = true; selectedProductId = {{ $item->product->id }}; selectedProductName = '{{ addslashes($item->product->name) }}'" class="mt-3 inline-flex w-fit items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-amber-400 bg-amber-500/10 border border-amber-500/20 hover:bg-amber-500/20 px-3 py-1.5 rounded-lg transition-all shadow-inner group/rate">
                                                <i class="ph-duotone ph-star text-base group-hover/rate:text-amber-300 transition-colors"></i> Submit Rating
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Payment Info -->
                <div class="w-full lg:w-80 bg-[#111] text-white p-8 relative flex flex-col justify-between border-l border-white/5">
                    <div class="absolute inset-0 bg-gradient-to-b from-white/[0.02] to-transparent pointer-events-none"></div>
                    <div class="absolute -right-20 -top-20 w-64 h-64 bg-blue-500/5 rounded-full blur-[60px] pointer-events-none"></div>
                    
                    <div class="relative z-10">
                        <h3 class="text-xl font-bold font-space text-white mb-6 flex items-center gap-3">
                            <div class="w-10 h-10 bg-[#050505] text-blue-400 rounded-xl flex items-center justify-center shrink-0 border border-white/5 shadow-inner">
                                <i class="ph-duotone ph-receipt text-xl"></i>
                            </div>
                            Summary
                        </h3>
                        
                        <div class="space-y-4 mb-8 bg-[#050505] p-5 rounded-[1.5rem] border border-white/5 shadow-inner">
                            <div class="flex justify-between items-center text-xs font-bold text-slate-400 uppercase tracking-widest">
                                <span>Subtotal</span>
                                <span class="font-mono text-slate-300">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center border-t border-white/5 pt-4">
                                <span class="font-bold text-xs text-slate-500 uppercase tracking-widest">Total</span>
                                <span class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400 text-xl tracking-tight font-space">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 pt-4">
                        @if($order->status == 'pending' && (!$order->payment || !$order->payment->proof_file))
                            <div class="bg-amber-500/10 rounded-xl p-4 border border-amber-500/20 mb-4 backdrop-blur-sm text-center shadow-inner">
                                <p class="text-xs font-bold text-amber-400 mb-1 flex items-center justify-center gap-2 uppercase tracking-widest"><i class="ph-duotone ph-warning-circle text-base"></i> Awaiting Payment</p>
                                <p class="text-[10px] text-amber-200/50 font-medium">Please complete transfer and upload proof.</p>
                            </div>
                            <button @click="showUploadModal = true" class="w-full bg-white hover:bg-gray-200 text-black font-semibold py-3 px-4 rounded-xl shadow-[0_5px_15px_rgba(255,255,255,0.15)] transition-all flex items-center justify-center gap-2 text-sm active:scale-95 group/btn border border-white/10">
                                <i class="ph-bold ph-upload-simple text-lg group-hover/btn:-translate-y-0.5 transition-transform"></i> Upload Proof
                            </button>
                        @elseif($order->status == 'pending' && ($order->payment && $order->payment->proof_file))
                            <div class="bg-blue-500/10 rounded-2xl p-6 text-center border border-blue-500/20 backdrop-blur-sm shadow-inner">
                                <i class="ph-duotone ph-hourglass-high text-3xl mb-3 text-blue-400 animate-pulse inline-block"></i>
                                <p class="font-bold text-base text-blue-300 font-space mb-1">Verifying Payment</p>
                                <p class="text-[10px] font-medium text-slate-400 leading-relaxed uppercase tracking-widest">Admin review in progress (Max 24h).</p>
                            </div>
                        @else
                            <div class="bg-emerald-500/10 rounded-2xl p-6 text-center border border-emerald-500/20 backdrop-blur-sm shadow-inner group/status">
                                <div class="w-12 h-12 bg-[#050505] rounded-xl flex items-center justify-center text-emerald-400 border border-emerald-500/30 text-2xl mx-auto mb-4 shadow-inner group-hover/status:scale-110 transition-transform">
                                    <i class="ph-duotone ph-check-circle"></i>
                                </div>
                                <p class="font-bold text-base text-emerald-400 font-space mb-1">Payment Cleared</p>
                                <p class="text-[10px] font-medium text-slate-400 leading-relaxed uppercase tracking-widest">Transaction complete.</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            @if($order->notes)
                <div class="bg-[#111] rounded-[2rem] p-6 border border-white/5 flex items-start gap-4 shadow-inner">
                    <div class="w-10 h-10 bg-[#050505] border border-white/5 rounded-xl flex items-center justify-center text-slate-500 shrink-0 shadow-inner">
                        <i class="ph-duotone ph-note-pencil text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 mt-1">Order Notes (User Input)</h4>
                        <p class="text-slate-300 font-medium font-mono text-sm leading-relaxed p-3 bg-[#050505] rounded-xl border border-white/5 shadow-inner">"{{ $order->notes }}"</p>
                    </div>
                </div>
            @endif

        </div>
    </div>

    <!-- Modals Section -->
    <div class="relative z-[100]" x-cloak>
        
        <!-- Upload Proof Modal Bento -->
        <template x-if="showUploadModal">
            <div class="fixed inset-0 z-[110] flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-[#050505]/80 backdrop-blur-md transition-opacity" @click="showUploadModal = false"></div>
                <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl relative z-[120] max-w-lg w-full p-8 md:p-10 overflow-hidden border border-white/10 glow-border transform transition-all" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 translate-y-8 scale-95">
                    
                    <button @click="showUploadModal = false" class="absolute top-6 right-6 w-8 h-8 bg-[#111] hover:bg-white/10 text-slate-400 hover:text-white rounded-lg flex items-center justify-center transition-colors border border-white/5 shadow-inner">
                        <i class="ph-bold ph-x text-sm"></i>
                    </button>

                    <div class="text-center mb-8">
                        <div class="w-16 h-16 bg-[#111] rounded-xl flex items-center justify-center text-purple-400 border border-white/5 text-3xl mx-auto mb-5 shadow-inner">
                            <i class="ph-duotone ph-upload-simple"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white font-space">Upload Receipt</h3>
                        <p class="text-xs font-medium text-slate-400 mt-2 uppercase tracking-widest">Ensure image is clear (Max 2MB).</p>
                    </div>
                    
                    <form action="{{ route('checkout.upload-proof', $order->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-8 pl-1 pr-1">
                            <label class="block relative group cursor-pointer w-full">
                                <input type="file" name="proof_file" accept="image/*" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                    onchange="document.getElementById('file-name').textContent = this.files[0] ? this.files[0].name : 'Select Image File'">
                                <div class="w-full h-full bg-[#111] border-2 border-dashed border-white/10 group-hover:border-purple-500/50 group-hover:bg-[#151515] rounded-[1.5rem] p-8 flex flex-col items-center justify-center transition-all inline-block h-40 overflow-hidden shadow-inner">
                                     <div class="flex items-center justify-center w-full h-full my-auto flex-col text-center">
                                         <i class="ph-duotone ph-file-image text-4xl text-slate-500 group-hover:text-purple-400 transition-colors"></i>
                                         <span id="file-name" class="mt-3 text-xs font-bold text-slate-400 group-hover:text-purple-300 text-center truncate px-4 max-w-full block w-full whitespace-nowrap overflow-hidden text-ellipsis uppercase tracking-widest">Click to browse</span>
                                     </div>
                                </div>
                            </label>
                        </div>
                        <div class="flex flex-col gap-3 font-inter">
                            <button type="submit" class="w-full bg-white hover:bg-gray-200 text-black font-semibold py-3 rounded-xl shadow-[0_5px_15px_rgba(255,255,255,0.15)] transition-all text-sm flex items-center justify-center gap-2 hover:-translate-y-0.5 active:scale-95 group/submit">
                                Submit Verification <i class="ph-bold ph-paper-plane-right group-hover/submit:translate-x-1 transition-transform"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </template>

        <!-- Review Modal Bento -->
        <template x-if="showReviewModal">
            <div class="fixed inset-0 z-[110] flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-[#050505]/80 backdrop-blur-md transition-opacity" @click="showReviewModal = false"></div>
                <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl relative z-[120] max-w-lg w-full p-8 overflow-hidden border border-white/10 glow-border transform transition-all" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 translate-y-8 scale-95">
                    
                    <button @click="showReviewModal = false" class="absolute top-6 right-6 w-8 h-8 bg-[#111] hover:bg-white/10 text-slate-400 hover:text-white rounded-lg flex items-center justify-center transition-colors border border-white/5 shadow-inner z-10">
                        <i class="ph-bold ph-x text-sm"></i>
                    </button>

                    <div class="flex items-center gap-4 mb-6 text-left relative z-0">
                        <div class="w-12 h-12 bg-[#111] rounded-xl shadow-inner flex items-center justify-center text-amber-400 text-2xl shrink-0 border border-amber-500/20">
                            <i class="ph-duotone ph-star"></i>
                        </div>
                        <div class="text-left w-full h-full align-middle">
                            <h3 class="text-xl font-bold font-space text-white mb-0.5">Leave Feedback</h3>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500 line-clamp-1 truncate block w-[90%]" x-text="selectedProductName..."></p>
                        </div>
                    </div>

                    <form action="{{ route('reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" :value="selectedProductId">
                        
                        <div class="mb-6">
                            <div class="bg-[#111] rounded-[1.5rem] p-5 border border-white/5 text-center shadow-inner">
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-3">Rating Score</label>
                                <div class="flex flex-row-reverse justify-center gap-2 rating-group">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="safe_star{{ $i }}" name="rating" value="{{ $i }}" class="hidden peer" required/>
                                        <label for="safe_star{{ $i }}" class="text-4xl text-slate-700 cursor-pointer transition-all hover:scale-125 hover:-translate-y-1">
                                            <i class="ph-fill ph-star"></i>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                            <style>
                                .rating-group label:hover,
                                .rating-group label:hover ~ label,
                                .rating-group input:checked ~ label {
                                    color: #fbbf24 !important;
                                    filter: drop-shadow(0 0 8px rgba(251, 191, 36, 0.4));
                                }
                            </style>
                        </div>

                        <div class="mb-6">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 pl-2">Testimonial</label>
                            <textarea name="comment" rows="3" class="w-full bg-[#111] border border-white/5 focus:bg-[#151515] rounded-[1rem] p-4 text-slate-300 font-medium focus:border-amber-500/50 focus:ring-0 text-sm transition-all resize-none shadow-inner placeholder:text-slate-600" placeholder="e.g. This layout system is extremely helpful. Great work!"></textarea>
                        </div>

                        <div class="flex flex-col font-inter">
                            <button type="submit" class="w-full bg-white hover:bg-amber-100 text-black font-semibold py-3 rounded-xl shadow-[0_5px_15px_rgba(255,255,255,0.15)] transition-all text-sm flex items-center justify-center gap-2 hover:-translate-y-0.5 active:scale-95 group/submit">
                                Publish Review <i class="ph-bold ph-paper-plane-tilt group-hover/submit:-translate-y-0.5 group-hover/submit:translate-x-0.5 transition-transform"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </template>

    </div>

</div>

<style>
    [x-cloak] { display: none !important; }
    
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.1);
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(255,255,255,0.2);
    }
</style>
@endsection
