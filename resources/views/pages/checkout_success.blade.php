@extends('layouts.app')

@section('content')
<!-- Full Dark Mode Layout inspired by Linear & Vercel -->
<div class="bg-[#050505] min-h-screen relative overflow-hidden pt-10 pb-20 font-inter text-slate-300" x-data="{ showUploadModal: false }">
    <!-- Background mesh gradient & noise -->
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-[0.2] mix-blend-color-dodge pointer-events-none"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#111] via-[#050505] to-[#050505] -z-10"></div>
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-emerald-600/10 blur-[120px] rounded-full pointer-events-none translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute top-40 left-0 w-[400px] h-[400px] bg-purple-600/10 blur-[100px] rounded-full pointer-events-none -translate-x-1/2"></div>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8 relative z-10">
        
        <!-- Success Banner Bento -->
        <div class="bg-[#0a0a0a] rounded-[2.5rem] shadow-2xl border border-white/5 overflow-hidden relative group glow-border transition-all duration-500">
            <div class="absolute inset-0 bg-gradient-to-b from-[#111] to-[#0a0a0a] z-0"></div>
            <div class="absolute top-0 right-0 w-80 h-80 bg-emerald-500/10 rounded-full blur-[80px] pointer-events-none group-hover:bg-emerald-500/20 transition-colors duration-700 z-0"></div>
            <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-purple-500/10 rounded-full blur-[60px] pointer-events-none group-hover:bg-purple-500/20 transition-colors duration-700 z-0"></div>
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-[0.03] pointer-events-none z-0"></div>
            <i class="ph-duotone ph-confetti text-[200px] text-white/5 absolute -right-10 top-0 pointer-events-none rotate-12 group-hover:-rotate-6 transition-transform duration-1000 z-0"></i>

            <div class="px-8 py-16 md:p-20 text-center text-white relative z-10 flex flex-col items-center">
                <div class="w-24 h-24 bg-[#111] rounded-[1.5rem] flex items-center justify-center mb-8 border border-white/10 shadow-[0_0_30px_rgba(16,185,129,0.2)] group-hover:scale-110 group-hover:border-emerald-500/30 transition-all duration-500">
                    <i class="ph-fill ph-check-circle text-[4.5rem] text-emerald-400 drop-shadow-md"></i>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold tracking-tight mb-4 font-space text-white leading-tight">Order Dibuat!</h1>
                <p class="text-base text-slate-400 max-w-2xl mx-auto font-medium leading-relaxed">
                    @if($order->payment?->duitku_payment_url && $order->status === 'pending')
                        Klik tombol di bawah untuk menyelesaikan pembayaran melalui <span class="text-purple-400 font-bold">Duitku</span>.
                    @else
                        Pesanan Anda telah diterima. Selesaikan pembayaran untuk mengaktifkan aset digital Anda.
                    @endif
                </p>

                <div class="mt-8 bg-[#050505] max-w-sm mx-auto rounded-[2rem] p-6 shadow-inner border border-white/5 group-hover:border-white/10 transition-colors">
                    <p class="text-[10px] uppercase tracking-widest text-emerald-500 font-bold mb-3">Order ID (Simpan Baik-baik)</p>
                    <div class="bg-[#111] py-3 px-6 rounded-xl border border-white/5 inline-block shadow-inner">
                        <p class="text-2xl font-bold text-white tracking-widest font-mono">{{ $order->order_number }}</p>
                    </div>
                </div>

                @if($order->payment?->duitku_payment_url && $order->status === 'pending')
                    <a href="{{ $order->payment->duitku_payment_url }}" target="_blank"
                        class="mt-8 inline-flex items-center gap-3 bg-purple-600 hover:bg-purple-500 text-white font-bold px-10 py-4 rounded-2xl shadow-[0_10px_30px_rgba(168,85,247,0.4)] hover:shadow-[0_10px_40px_rgba(168,85,247,0.6)] transition-all hover:scale-[1.04] active:scale-95 text-lg">
                        <i class="ph-duotone ph-wallet text-2xl"></i>
                        Selesaikan Pembayaran via Duitku
                        <i class="ph-bold ph-arrow-square-out text-xl"></i>
                    </a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Payment Instructions Bento (7 cols) -->
            <div class="lg:col-span-7 bg-[#0a0a0a] rounded-[2rem] shadow-xl border border-white/5 p-8 md:p-12 flex flex-col h-full relative overflow-hidden group glow-border transition-colors">
                <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-blue-500/5 rounded-tl-full opacity-50 pointer-events-none group-hover:scale-125 transition-transform duration-700 blur-[40px]"></div>
                
                <h2 class="text-2xl font-bold font-space text-white mb-8 flex items-center gap-4 relative z-10 tracking-tight">
                    <div class="w-12 h-12 bg-white/5 text-blue-400 rounded-xl flex items-center justify-center border border-white/10 shadow-inner group-hover:border-blue-500/30 transition-colors duration-300">
                        <i class="ph-duotone ph-wallet text-2xl"></i>
                    </div>
                    Payment Details
                </h2>
                
                <div class="text-center mb-10 p-8 bg-[#111] rounded-[2rem] border border-white/5 relative z-10 shadow-inner group/total">
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-3 group-hover/total:text-emerald-400 transition-colors">Amount Due</p>
                    <p class="text-[3rem] font-bold text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-300 font-space tracking-tight leading-none group-hover/total:scale-105 transition-transform">
                        <span class="text-2xl text-emerald-500 mr-1 font-sans">Rp</span>{{ number_format($order->total, 0, ',', '.') }}
                    </p>
                </div>

                <div class="space-y-4 mb-10 relative z-10">
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 px-2">Transfer to:</p>
                    
                    <!-- Instruction step BCA -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-[#0a0a0a] p-6 rounded-[1.5rem] border border-white/5 shadow-inner hover:border-blue-500/30 transition-all group/rek">
                        <div class="flex items-center gap-5">
                            <div class="w-24 h-12 bg-[#111] rounded-[1rem] flex items-center justify-center font-bold text-blue-400 italic tracking-widest border border-white/5 shadow-inner group-hover/rek:border-blue-500/20 transition-colors shrink-0">BCA</div>
                            <div>
                                <p class="text-2xl font-bold text-white tracking-widest font-mono bg-[#111] px-3 py-1 rounded-lg border border-white/5 inline-block mb-1 group-hover/rek:shadow-[0_0_15px_rgba(59,130,246,0.1)] transition-shadow">1234 567 890</p>
                                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest block pl-1">a.n Programmer Mager</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Instruction step MANDIRI -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-[#0a0a0a] p-6 rounded-[1.5rem] border border-white/5 shadow-inner hover:border-yellow-500/30 transition-all group/rek">
                        <div class="flex items-center gap-5">
                            <div class="w-24 h-12 bg-[#111] rounded-[1rem] flex items-center justify-center font-bold text-yellow-400 italic tracking-widest border border-white/5 shadow-inner group-hover/rek:border-yellow-500/20 transition-colors shrink-0">MANDIRI</div>
                            <div>
                                <p class="text-2xl font-bold text-white tracking-widest font-mono bg-[#111] px-3 py-1 rounded-lg border border-white/5 inline-block mb-1 group-hover/rek:shadow-[0_0_15px_rgba(234,179,8,0.1)] transition-shadow">098 765 4321</p>
                                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest block pl-1">a.n Programmer Mager</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-auto relative z-10 w-full">
                    @if($order->status == 'pending' && (!$order->payment || !$order->payment->proof_file))
                        <div class="bg-gradient-to-b from-[#111] to-[#0a0a0a] rounded-[2rem] p-8 mt-2 border border-white/10 shadow-2xl relative overflow-hidden group/form">
                            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-[0.03] pointer-events-none"></div>
                            
                            <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3 font-space relative z-10 tracking-tight">
                                <div class="w-10 h-10 bg-white/5 text-purple-400 rounded-lg flex items-center justify-center border border-white/10 shadow-inner">
                                    <i class="ph-duotone ph-upload-simple text-xl"></i> 
                                </div>
                                Upload Transfer Proof
                            </h3>
                            
                            <form action="{{ route('checkout.upload-proof', $order->id) }}" method="POST" enctype="multipart/form-data" class="relative z-10">
                                @csrf
                                <div class="space-y-6">
                                    <div class="relative group/file">
                                        <div class="absolute -inset-0.5 bg-gradient-to-r from-purple-500/20 to-blue-500/20 rounded-[1.5rem] blur opacity-0 group-hover/file:opacity-100 transition duration-1000"></div>
                                        <div class="relative bg-[#050505] border border-white/10 rounded-[1.5rem] p-2 hover:border-white/20 transition-colors overflow-hidden flex items-center shadow-inner">
                                            <input type="file" name="proof_file" accept="image/*" required 
                                                class="block w-full text-sm text-slate-400 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-bold file:uppercase file:tracking-widest file:bg-[#111] file:text-white hover:file:bg-white/10 file:cursor-pointer cursor-pointer transition-all file:border file:border-white/5 file:shadow-inner focus:outline-none">
                                        </div>
                                    </div>
                                    
                                    <button type="submit" class="w-full bg-white hover:bg-gray-200 text-black font-semibold text-lg py-4 px-6 rounded-xl shadow-[0_5px_15px_rgba(255,255,255,0.15)] transition-all flex items-center justify-center gap-3 hover:-translate-y-1 active:scale-95 group/btn">
                                        Submit Validation <i class="ph-bold ph-arrow-right text-xl group-hover/btn:translate-x-1 transition-transform"></i>
                                    </button>
                                </div>
                            </form>
                            <p class="mt-5 text-[10px] text-slate-500 font-bold uppercase tracking-widest text-center flex items-center justify-center gap-1.5 relative z-10">
                                <i class="ph-duotone ph-warning-circle text-purple-400"></i> Max 2MB (JPG/PNG). Must be readable.
                            </p>
                        </div>
                    @elseif($order->status == 'paid' || ($order->payment && $order->payment->proof_file))
                        <div class="bg-blue-500/10 text-slate-300 p-8 rounded-[2rem] border border-blue-500/20 flex flex-col md:flex-row items-start md:items-center gap-6 shadow-inner group/status mt-2">
                            <div class="w-16 h-16 bg-[#111] rounded-xl flex items-center justify-center text-blue-400 text-3xl shrink-0 shadow-inner border border-white/5 group-hover/status:scale-110 transition-transform duration-500 group-hover/status:border-blue-500/30">
                                <i class="ph-duotone ph-hourglass-high animate-pulse"></i>
                            </div>
                            <div>
                                <p class="font-bold text-xl mb-2 font-space tracking-tight text-white">Pending Validation</p>
                                <p class="text-sm font-medium text-slate-400 leading-relaxed">Proof received. Our system is verifying the transaction (max 24h). You will be notified shortly.</p>
                            </div>
                        </div>
                    @else
                        <div class="bg-emerald-500/10 text-slate-300 p-8 rounded-[2rem] border border-emerald-500/20 flex flex-col md:flex-row items-start md:items-center gap-6 shadow-inner group/status mt-2">
                            <div class="w-16 h-16 bg-[#111] rounded-xl flex items-center justify-center text-emerald-400 text-3xl shrink-0 shadow-inner border border-white/5 group-hover/status:scale-110 transition-transform duration-500 group-hover/status:border-emerald-500/30">
                                <i class="ph-duotone ph-check-circle"></i>
                            </div>
                            <div>
                                <p class="font-bold text-xl mb-2 font-space tracking-tight text-white">Payment Validated</p>
                                <p class="text-[10px] font-bold text-slate-400 leading-relaxed uppercase tracking-widest mt-2">Status: <span class="bg-emerald-500/20 text-emerald-400 px-2 py-0.5 rounded border border-emerald-500/30 shadow-inner ml-1">{{ $order->status_label }}</span></p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Order Summary Bento (5 cols) -->
            <div class="lg:col-span-5 flex flex-col h-full">
                <div class="bg-[#0a0a0a] rounded-[2rem] shadow-xl border border-white/5 p-8 md:p-10 flex flex-col h-full group glow-border transition-colors relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-48 h-48 bg-orange-500/5 rounded-full opacity-50 pointer-events-none group-hover:scale-125 transition-transform duration-700 blur-2xl"></div>
                    
                    <h2 class="text-2xl font-bold font-space text-white mb-8 flex items-center gap-4 relative z-10 tracking-tight">
                        <div class="w-12 h-12 bg-white/5 text-orange-400 rounded-xl flex items-center justify-center border border-white/10 shadow-inner group-hover:border-orange-500/30 transition-colors duration-300">
                            <i class="ph-duotone ph-package text-2xl"></i>
                        </div>
                        Payload Details
                    </h2>
                    
                    <ul class="space-y-3 mb-8 flex-1 overflow-y-auto pr-4 custom-scrollbar relative z-10">
                        @foreach($order->items as $item)
                            <li class="flex items-center gap-4 bg-[#111] p-4 rounded-[1.5rem] border border-white/5 hover:border-white/10 transition-colors shadow-inner group/item">
                                <div class="w-12 h-12 bg-[#050505] rounded-xl flex items-center justify-center shrink-0 border border-white/5 group-hover/item:border-orange-500/30 transition-colors">
                                    <i class="ph-duotone ph-file-code text-slate-500 group-hover/item:text-orange-400 text-2xl transition-colors"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-slate-300 text-sm line-clamp-2 leading-snug font-space group-hover/item:text-white transition-colors">{{ $item->product->name }}</h4>
                                    <p class="text-slate-500 font-bold text-xs mt-1">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-auto relative z-10 w-full pt-6 border-t border-white/5">
                        <a href="{{ route('orders.index') }}" class="w-full bg-[#111] hover:bg-white/10 text-white font-semibold py-4 px-6 rounded-xl transition-all flex items-center justify-center gap-3 text-sm text-center border border-white/10 shadow-inner hover:scale-[1.02] active:scale-95 group/link">
                            View Workspaces <i class="ph-bold ph-arrow-right text-lg group-hover/link:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<style>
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
