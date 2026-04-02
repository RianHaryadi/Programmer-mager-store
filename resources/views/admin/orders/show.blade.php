@extends('layouts.admin')

@section('header', 'Detail Transaksi')

@section('content')
<div class="max-w-6xl relative z-10">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center text-sm font-bold tracking-widest uppercase text-slate-500 hover:text-white transition-colors group bg-[#0a0a0a] px-4 py-2 rounded-xl border border-white/5 shadow-inner">
            <i class="ph-bold ph-arrow-left mr-3 group-hover:-translate-x-1 transition-transform"></i> Kembali ke Daftar Transaksi
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 mb-6 text-sm text-emerald-400 rounded-xl bg-emerald-500/10 border border-emerald-500/20 shadow-inner" role="alert">
            <span class="font-bold flex items-center"><i class="ph-fill ph-check-circle mr-2 text-lg"></i> Sukses!</span> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 mb-6 text-sm text-rose-400 rounded-xl bg-rose-500/10 border border-rose-500/20 shadow-inner" role="alert">
            <span class="font-bold flex items-center"><i class="ph-fill ph-warning-circle mr-2 text-lg"></i> Error!</span> {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Col: Order Detail & Items -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- Header Card -->
            <div class="bg-[#0a0a0a] border border-white/5 rounded-[2rem] shadow-2xl p-8 flex items-center justify-between glow-border relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500/[0.02] to-transparent pointer-events-none"></div>
                <div class="relative z-10">
                    <h2 class="text-2xl font-bold text-white font-[Space_Grotesk] tracking-wider flex items-center gap-3">
                        <i class="ph-duotone ph-receipt text-purple-500 text-3xl"></i>
                        Order {{ $order->order_number }}
                    </h2>
                    <p class="text-sm text-slate-400 mt-2 font-medium flex items-center gap-2">
                        <i class="ph-duotone ph-calendar-blank text-slate-500"></i> {{ $order->created_at->format('d F Y, H:i') }}
                    </p>
                </div>
                <div class="relative z-10">
                    {!! str_replace('bg-', 'bg-', $order->status_badge) !!}
                </div>
            </div>

            <!-- Items Card -->
            <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border">
                <div class="px-8 py-6 border-b border-white/5 bg-gradient-to-r from-white/[0.02] to-transparent">
                    <h3 class="font-bold text-white font-[Space_Grotesk] text-lg flex items-center gap-2">
                        <i class="ph-duotone ph-shopping-cart text-blue-400 text-xl"></i> Daftar Produk ({{ $order->items->count() }})
                    </h3>
                </div>
                <div class="p-0">
                    <ul class="divide-y divide-white/5">
                        @foreach($order->items as $item)
                            <li class="p-8 flex items-start gap-6 hover:bg-white/[0.02] transition-colors group">
                                @if($item->product->cover_image)
                                    <div class="relative w-20 h-20 rounded-2xl overflow-hidden border border-white/10 shadow-inner group-hover:scale-105 transition-transform duration-500 shrink-0">
                                        <div class="absolute inset-0 bg-purple-500/20 mix-blend-overlay z-10"></div>
                                        <img src="{{ asset('storage/' . $item->product->cover_image) }}" class="w-full h-full object-cover" alt="">
                                    </div>
                                @else
                                    <div class="w-20 h-20 rounded-2xl bg-[#111] flex items-center justify-center text-slate-600 border border-white/10 shadow-inner shrink-0 group-hover:bg-white/5 transition-colors"><i class="ph-duotone ph-image text-3xl"></i></div>
                                @endif
                                <div class="flex-1 mt-1">
                                    <h4 class="font-bold text-lg text-white mb-2 font-[Space_Grotesk]"><a href="{{ route('admin.products.edit', $item->product->id) }}" class="hover:text-purple-400 transition-colors">{{ $item->product->name }}</a></h4>
                                    <p class="text-[11px] font-bold tracking-widest uppercase text-slate-500">Harga: Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                </div>
                                <div class="font-bold text-emerald-400 text-right text-lg font-[Space_Grotesk] mt-1 bg-emerald-500/10 px-4 py-2 rounded-xl border border-emerald-500/20 shadow-inner">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="px-8 py-6 bg-gradient-to-r from-transparent to-white/[0.02] border-t border-white/5">
                    <div class="flex justify-between items-center text-sm mb-3 text-slate-400 font-medium">
                        <span class="text-[11px] font-bold tracking-widest uppercase">Subtotal</span>
                        <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center mt-6 pt-6 border-t border-white/5">
                        <span class="font-bold text-lg text-white font-[Space_Grotesk]">Total Tagihan</span>
                        <span class="text-2xl font-bold text-emerald-400 font-[Space_Grotesk] drop-shadow-[0_0_10px_rgba(52,211,153,0.3)]">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Generated Downloads List (if confirmed) -->
            @if($order->status == 'confirmed' && $order->downloads->count() > 0)
                <div class="bg-emerald-500/5 rounded-[2rem] shadow-2xl border border-emerald-500/20 overflow-hidden relative">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-500/10 blur-[80px] rounded-full pointer-events-none"></div>
                    <div class="px-8 py-6 border-b border-emerald-500/10 bg-emerald-500/5 flex justify-between items-center relative z-10">
                        <h3 class="font-bold text-emerald-400 font-[Space_Grotesk] text-lg flex items-center gap-3"><i class="ph-duotone ph-link text-2xl"></i> Link Download Terbuat</h3>
                        <form action="{{ route('admin.orders.send-downloads', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-[11px] tracking-widest uppercase bg-[#111] px-4 py-2 rounded-xl border border-emerald-500/30 text-emerald-400 hover:bg-emerald-500/20 hover:text-emerald-300 font-bold transition shadow-inner flex items-center gap-2" onclick="return confirm('Kirim ulang email link download ke customer?');">
                                <i class="ph-bold ph-paper-plane-tilt"></i> Kirim Ulang Email
                            </button>
                        </form>
                    </div>
                    <div class="p-8 relative z-10">
                        <div class="space-y-4">
                            @foreach($order->downloads as $download)
                                <div class="bg-[#111]/80 backdrop-blur-md p-6 rounded-2xl border border-emerald-500/20 shadow-inner flex flex-col md:flex-row justify-between items-start md:items-center gap-4 hover:border-emerald-500/40 transition-colors">
                                    <div>
                                        <p class="font-bold text-white text-lg mb-2 max-w-[250px] truncate font-[Space_Grotesk]" title="{{ $download->productFile->name }}">{{ $download->productFile->name }}</p>
                                        <div class="text-[10px] text-slate-400 font-mono tracking-widest uppercase bg-white/5 px-3 py-1.5 rounded-lg inline-block border border-white/10 shadow-inner">
                                            Token: <span class="text-white">{{ substr($download->token, 0, 8) }}...{{ substr($download->token, -8) }}</span>
                                        </div>
                                    </div>
                                    <div class="text-left md:text-right bg-black/30 p-3 rounded-xl border border-white/5 w-full md:w-auto">
                                        <p class="text-[11px] font-bold uppercase tracking-widest {{ $download->isValid() ? 'text-emerald-400' : 'text-rose-500' }}">
                                            Sisa: <span class="text-white">{{ $download->max_downloads - $download->download_count }}x</span>
                                        </p>
                                        <p class="text-[11px] font-bold uppercase tracking-widest text-slate-500 mt-1">
                                            Exp: <span class="text-slate-300">{{ $download->expires_at->format('d M H:i') }}</span>
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        </div>

        <!-- Right Col: Customer & Payment Action -->
        <div class="lg:col-span-1 space-y-8">
            
            <!-- Customer Info -->
            <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border">
                <div class="px-8 py-6 border-b border-white/5 bg-gradient-to-r from-white/[0.02] to-transparent">
                    <h3 class="font-bold text-white font-[Space_Grotesk] text-lg flex items-center gap-2">
                        <i class="ph-duotone ph-user text-purple-400 text-xl"></i> Informasi Customer
                    </h3>
                </div>
                <div class="p-8">
                    <div class="flex items-center gap-5 mb-8">
                        <div class="w-16 h-16 rounded-2xl bg-purple-500/10 text-purple-400 flex items-center justify-center font-[Space_Grotesk] font-bold text-2xl border border-purple-500/20 shadow-[inset_0_2px_10px_rgba(168,85,247,0.2)] shrink-0">
                            {{ substr($order->user->name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-bold text-white text-lg truncate">{{ $order->user->name }}</h4>
                            <a href="mailto:{{ $order->user->email }}" class="text-xs text-slate-400 hover:text-purple-400 transition-colors truncate block mt-1"><i class="ph-duotone ph-envelope-simple mr-1"></i> {{ $order->user->email }}</a>
                        </div>
                    </div>
                    @if($order->user->phone)
                        <div class="mb-6 bg-[#111] p-4 rounded-xl border border-white/5 shadow-inner">
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 flex items-center gap-1.5"><i class="ph-bold ph-phone text-slate-400"></i> WhatsApp/Telepon</span>
                            <span class="text-sm font-bold text-white">{{ $order->user->phone }}</span>
                        </div>
                    @endif
                    @if($order->notes)
                        <div class="mt-6 pt-6 border-t border-white/5">
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-3 flex items-center gap-1.5"><i class="ph-bold ph-note text-yellow-500"></i> Catatan Pesanan</span>
                            <div class="bg-yellow-500/10 border border-yellow-500/20 rounded-xl p-5 text-sm text-yellow-400 italic shadow-inner leading-relaxed relative">
                                <div class="absolute top-2 right-2 text-yellow-500/20 text-4xl font-[Space_Grotesk]">"</div>
                                <span class="relative z-10">{{ $order->notes }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Payment Action -->
            <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border">
                <div class="px-8 py-6 border-b border-white/5 bg-gradient-to-r from-white/[0.02] to-transparent">
                    <h3 class="font-bold text-white font-[Space_Grotesk] text-lg flex items-center gap-2">
                        <i class="ph-duotone ph-wallet text-emerald-400 text-xl"></i> Konfirmasi Bayar
                    </h3>
                </div>
                <div class="p-8">
                    <div class="mb-6">
                        <span class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">Metode Pembayaran</span>
                        <div class="bg-[#111] border border-white/10 px-4 py-3 rounded-xl shadow-inner inline-flex items-center gap-2">
                            <i class="ph-duotone ph-bank text-blue-400"></i>
                            <span class="font-bold text-white text-sm">{{ $order->payment->payment_method == 'manual_transfer' ? 'Manual Transfer Bank' : $order->payment->payment_method }}</span>
                        </div>
                    </div>

                    <div class="mb-8">
                        <span class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-3 flex items-center justify-between">
                            <span>Bukti Transfer</span>
                            @if($order->payment && $order->payment->proof_file)
                                <a href="{{ asset('storage/' . $order->payment->proof_file) }}" target="_blank" class="text-blue-400 hover:text-blue-300 transition flex items-center gap-1"><i class="ph-bold ph-arrows-out-simple"></i> Buka Penuh</a>
                            @endif
                        </span>
                        
                        @if($order->payment && $order->payment->proof_file)
                            <a href="{{ asset('storage/' . $order->payment->proof_file) }}" target="_blank" class="block w-full relative group rounded-2xl overflow-hidden border border-white/10 shadow-2xl aspect-[4/3]">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity z-10 flex items-center justify-center">
                                    <span class="bg-[#111] text-white text-xs font-bold uppercase tracking-widest px-4 py-2 rounded-xl border border-white/10 shadow-2xl flex items-center gap-2">
                                        <i class="ph-bold ph-eye"></i> Fullscreen
                                    </span>
                                </div>
                                <img src="{{ asset('storage/' . $order->payment->proof_file) }}" alt="Bukti Transfer" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            </a>
                        @else
                            <div class="w-full aspect-[4/3] bg-[#111] border-2 border-dashed border-white/10 rounded-2xl flex flex-col items-center justify-center text-slate-600 shadow-inner">
                                <i class="ph-duotone ph-image text-4xl mb-3 opacity-50"></i>
                                <span class="text-[11px] font-bold uppercase tracking-widest opacity-50">Belum diupload</span>
                            </div>
                        @endif
                    </div>

                    @if(in_array($order->status, ['pending', 'paid']))
                        <div class="border-t border-white/5 pt-8">
                            <div class="bg-[#111] p-5 rounded-2xl border border-white/5 mb-6 shadow-inner relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/5 blur-[40px] rounded-full pointer-events-none"></div>
                                <p class="text-xs text-slate-400 font-medium leading-relaxed mb-3 relative z-10">Lakukan konfirmasi jika dana sudah masuk ke rekening dengan nominal:</p>
                                <p class="text-2xl font-bold text-emerald-400 font-[Space_Grotesk] drop-shadow-[0_0_10px_rgba(52,211,153,0.3)] relative z-10">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                            </div>
                            
                            <form action="{{ route('admin.orders.confirm', $order->id) }}" method="POST" onsubmit="return confirm('Anda yakin data valid dan ingin konfirmasi pembayaran? Sistem akan mengikirim link download ke customer.');">
                                @csrf
                                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-400 text-black font-bold font-[Space_Grotesk] tracking-wide py-4 px-6 rounded-2xl shadow-[0_0_20px_rgba(16,185,129,0.3)] hover:shadow-[0_0_30px_rgba(16,185,129,0.5)] hover:-translate-y-1 transition-all flex items-center justify-center gap-3 relative overflow-hidden group">
                                    <div class="absolute inset-0 bg-gradient-to-r from-emerald-400 to-emerald-300 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                    <i class="ph-bold ph-check-circle text-xl relative z-10"></i> <span class="relative z-10">Konfirmasi Pembayaran</span>
                                </button>
                            </form>
                            
                            <form action="{{ route('admin.orders.reject', $order->id) }}" method="POST" onsubmit="return confirm('Tolak/Batalkan order ini?');" class="mt-4">
                                @csrf
                                <button type="submit" disabled class="w-full bg-[#111] border border-rose-500/20 hover:bg-rose-500/10 hover:border-rose-500/40 text-rose-500 font-bold uppercase tracking-widest text-[11px] py-4 px-4 rounded-2xl transition-all shadow-inner hidden">
                                    <i class="ph-bold ph-x mr-1"></i> Tolak (Invalid)
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="border-t border-white/5 pt-8">
                            <div class="bg-emerald-500/10 text-emerald-400 p-5 rounded-2xl border border-emerald-500/20 text-sm font-bold text-center flex flex-col items-center justify-center gap-3 shadow-inner">
                                <div class="w-12 h-12 rounded-full bg-emerald-500/20 flex items-center justify-center border border-emerald-500/30">
                                    <i class="ph-fill ph-check-circle text-2xl drop-shadow-[0_0_5px_rgba(52,211,153,0.8)]"></i> 
                                </div>
                                <span class="uppercase tracking-widest text-[11px]">Pembayaran Terkonfirmasi</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
