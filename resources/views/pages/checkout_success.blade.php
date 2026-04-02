@extends('layouts.app')

@section('content')
<!-- Full Dark Mode Layout with Midtrans Status Support -->
<div class="bg-[#050505] min-h-screen relative overflow-hidden pt-10 pb-20 font-inter text-slate-300">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-[0.2] mix-blend-color-dodge pointer-events-none"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#111] via-[#050505] to-[#050505] -z-10"></div>
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-emerald-600/10 blur-[120px] rounded-full pointer-events-none translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute top-40 left-0 w-[400px] h-[400px] bg-purple-600/10 blur-[100px] rounded-full pointer-events-none -translate-x-1/2"></div>

    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8 relative z-10">

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 p-5 rounded-2xl flex items-center gap-3 text-sm font-medium">
                <i class="ph-fill ph-check-circle text-emerald-400 text-xl shrink-0"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('info'))
            <div class="bg-blue-500/10 border border-blue-500/30 text-blue-300 p-5 rounded-2xl flex items-center gap-3 text-sm font-medium">
                <i class="ph-fill ph-info text-blue-400 text-xl shrink-0"></i>
                {{ session('info') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-500/10 border border-red-500/30 text-red-300 p-5 rounded-2xl flex items-center gap-3 text-sm font-medium">
                <i class="ph-fill ph-warning-circle text-red-400 text-xl shrink-0"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Success Banner -->
        <div class="bg-[#0a0a0a] rounded-[2.5rem] shadow-2xl border border-white/5 overflow-hidden relative group glow-border transition-all duration-500">
            <div class="absolute inset-0 bg-gradient-to-b from-[#111] to-[#0a0a0a] z-0"></div>
            <div class="absolute top-0 right-0 w-80 h-80 bg-emerald-500/10 rounded-full blur-[80px] pointer-events-none group-hover:bg-emerald-500/20 transition-colors duration-700 z-0"></div>
            <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-purple-500/10 rounded-full blur-[60px] pointer-events-none group-hover:bg-purple-500/20 transition-colors duration-700 z-0"></div>
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-[0.03] pointer-events-none z-0"></div>
            <i class="ph-duotone ph-confetti text-[200px] text-white/5 absolute -right-10 top-0 pointer-events-none rotate-12 group-hover:-rotate-6 transition-transform duration-1000 z-0"></i>

            <div class="px-8 py-16 md:p-20 text-center text-white relative z-10 flex flex-col items-center">
                <div class="w-24 h-24 bg-[#111] rounded-[1.5rem] flex items-center justify-center mb-8 border border-white/10 shadow-[0_0_30px_rgba(16,185,129,0.2)] group-hover:scale-110 group-hover:border-emerald-500/30 transition-all duration-500">
                    @if($order->status === 'paid' || $order->status === 'confirmed' || $order->status === 'completed')
                        <i class="ph-fill ph-check-circle text-[4.5rem] text-emerald-400 drop-shadow-md"></i>
                    @elseif($order->status === 'cancelled')
                        <i class="ph-fill ph-x-circle text-[4.5rem] text-red-400 drop-shadow-md"></i>
                    @else
                        <i class="ph-fill ph-clock text-[4.5rem] text-amber-400 drop-shadow-md"></i>
                    @endif
                </div>

                <h1 class="text-4xl md:text-5xl font-bold tracking-tight mb-4 font-space text-white leading-tight">
                    @if($order->status === 'paid' || $order->status === 'confirmed' || $order->status === 'completed')
                        Pembayaran Berhasil!
                    @elseif($order->status === 'cancelled')
                        Pembayaran Dibatalkan
                    @else
                        Order Dibuat!
                    @endif
                </h1>

                <p class="text-base text-slate-400 max-w-2xl mx-auto font-medium leading-relaxed">
                    @if($order->status === 'paid' || $order->status === 'confirmed' || $order->status === 'completed')
                        Pembayaran Anda telah dikonfirmasi. Aset digital Anda sedang diproses.
                    @elseif($order->status === 'cancelled')
                        Pembayaran gagal atau dibatalkan. Silakan buat order baru jika ingin mencoba lagi.
                    @elseif($order->payment?->midtrans_snap_token && $order->status === 'pending')
                        Selesaikan pembayaran melalui <span class="text-blue-400 font-bold">Midtrans</span>. Klik tombol di bawah untuk melanjutkan.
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

                <!-- Midtrans Snap re-pay button if still pending -->
                @if($order->payment?->midtrans_snap_token && $order->status === 'pending')
                    <button id="snap-repay-btn"
                        data-token="{{ $order->payment->midtrans_snap_token }}"
                        data-finish="{{ route('checkout.midtrans.finish') }}"
                        data-pending="{{ route('checkout.midtrans.pending') }}"
                        data-error="{{ route('checkout.midtrans.error') }}"
                        class="mt-8 inline-flex items-center gap-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white font-bold px-10 py-4 rounded-2xl shadow-[0_10px_30px_rgba(99,102,241,0.4)] hover:shadow-[0_10px_40px_rgba(99,102,241,0.6)] transition-all hover:scale-[1.04] active:scale-95 text-lg">
                        <i class="ph-duotone ph-wallet text-2xl"></i>
                        Selesaikan Pembayaran via Midtrans
                        <i class="ph-bold ph-arrow-square-out text-xl"></i>
                    </button>
                @elseif($order->payment?->midtrans_redirect_url && $order->status === 'pending')
                    <a href="{{ $order->payment->midtrans_redirect_url }}" target="_blank"
                        class="mt-8 inline-flex items-center gap-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white font-bold px-10 py-4 rounded-2xl shadow-[0_10px_30px_rgba(99,102,241,0.4)] hover:shadow-[0_10px_40px_rgba(99,102,241,0.6)] transition-all hover:scale-[1.04] active:scale-95 text-lg">
                        <i class="ph-duotone ph-wallet text-2xl"></i>
                        Selesaikan Pembayaran via Midtrans
                        <i class="ph-bold ph-arrow-square-out text-xl"></i>
                    </a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Payment Status Bento -->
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

                <!-- Payment Info Grid -->
                <div class="space-y-3 mb-8 relative z-10">
                    <div class="flex items-center justify-between bg-[#0a0a0a] p-4 rounded-2xl border border-white/5">
                        <span class="text-[10px] uppercase tracking-widest text-slate-500 font-bold">Status Order</span>
                        {!! $order->status_badge !!}
                    </div>
                    <div class="flex items-center justify-between bg-[#0a0a0a] p-4 rounded-2xl border border-white/5">
                        <span class="text-[10px] uppercase tracking-widest text-slate-500 font-bold">Payment Gateway</span>
                        <span class="flex items-center gap-2 text-sm font-bold text-white">
                            <i class="ph-fill ph-shield-check text-blue-400"></i>
                            Midtrans {{ config('services.midtrans.is_production') ? '(Production)' : '(Sandbox)' }}
                        </span>
                    </div>
                    @if($order->payment?->midtrans_payment_type)
                    <div class="flex items-center justify-between bg-[#0a0a0a] p-4 rounded-2xl border border-white/5">
                        <span class="text-[10px] uppercase tracking-widest text-slate-500 font-bold">Metode Bayar</span>
                        <span class="text-sm font-bold text-white capitalize">{{ str_replace('_', ' ', $order->payment->midtrans_payment_type) }}</span>
                    </div>
                    @endif
                    @if($order->payment?->midtrans_transaction_id)
                    <div class="flex items-center justify-between bg-[#0a0a0a] p-4 rounded-2xl border border-white/5">
                        <span class="text-[10px] uppercase tracking-widest text-slate-500 font-bold">Transaction ID</span>
                        <span class="text-xs font-mono text-slate-400">{{ $order->payment->midtrans_transaction_id }}</span>
                    </div>
                    @endif
                    @if($order->payment?->paid_at)
                    <div class="flex items-center justify-between bg-[#0a0a0a] p-4 rounded-2xl border border-white/5">
                        <span class="text-[10px] uppercase tracking-widest text-slate-500 font-bold">Paid At</span>
                        <span class="text-sm font-bold text-white">{{ $order->payment->paid_at->format('d M Y, H:i') }}</span>
                    </div>
                    @endif
                </div>

                <!-- Status CTA -->
                <div class="mt-auto relative z-10 w-full">
                    @if($order->status === 'pending')
                        <div class="bg-amber-500/10 text-slate-300 p-8 rounded-[2rem] border border-amber-500/20 flex flex-col md:flex-row items-start md:items-center gap-6 shadow-inner">
                            <div class="w-16 h-16 bg-[#111] rounded-xl flex items-center justify-center text-amber-400 text-3xl shrink-0 shadow-inner border border-white/5">
                                <i class="ph-duotone ph-hourglass-high animate-pulse"></i>
                            </div>
                            <div>
                                <p class="font-bold text-xl mb-2 font-space tracking-tight text-white">Menunggu Pembayaran</p>
                                <p class="text-sm font-medium text-slate-400 leading-relaxed">Selesaikan pembayaran melalui Midtrans. Notifikasi otomatis akan dikirim setelah pembayaran berhasil.</p>
                            </div>
                        </div>
                    @elseif($order->status === 'paid')
                        <div class="bg-blue-500/10 text-slate-300 p-8 rounded-[2rem] border border-blue-500/20 flex flex-col md:flex-row items-start md:items-center gap-6 shadow-inner">
                            <div class="w-16 h-16 bg-[#111] rounded-xl flex items-center justify-center text-blue-400 text-3xl shrink-0 shadow-inner border border-white/5">
                                <i class="ph-duotone ph-hourglass-high animate-pulse"></i>
                            </div>
                            <div>
                                <p class="font-bold text-xl mb-2 font-space tracking-tight text-white">Pembayaran Diterima</p>
                                <p class="text-sm font-medium text-slate-400 leading-relaxed">Pembayaran berhasil dikonfirmasi oleh Midtrans. Admin sedang memproses order Anda.</p>
                            </div>
                        </div>
                    @elseif(in_array($order->status, ['confirmed', 'completed']))
                        <div class="bg-emerald-500/10 text-slate-300 p-8 rounded-[2rem] border border-emerald-500/20 flex flex-col md:flex-row items-start md:items-center gap-6 shadow-inner">
                            <div class="w-16 h-16 bg-[#111] rounded-xl flex items-center justify-center text-emerald-400 text-3xl shrink-0 shadow-inner border border-white/5">
                                <i class="ph-duotone ph-check-circle"></i>
                            </div>
                            <div>
                                <p class="font-bold text-xl mb-2 font-space tracking-tight text-white">Payment Validated</p>
                                <p class="text-[10px] font-bold text-slate-400 leading-relaxed uppercase tracking-widest mt-2">Status: <span class="bg-emerald-500/20 text-emerald-400 px-2 py-0.5 rounded border border-emerald-500/30 shadow-inner ml-1">{{ $order->status_label }}</span></p>
                            </div>
                        </div>
                    @elseif($order->status === 'cancelled')
                        <div class="bg-red-500/10 text-slate-300 p-8 rounded-[2rem] border border-red-500/20 flex flex-col md:flex-row items-start md:items-center gap-6 shadow-inner">
                            <div class="w-16 h-16 bg-[#111] rounded-xl flex items-center justify-center text-red-400 text-3xl shrink-0 shadow-inner border border-white/5">
                                <i class="ph-duotone ph-x-circle"></i>
                            </div>
                            <div>
                                <p class="font-bold text-xl mb-2 font-space tracking-tight text-white">Pembayaran Gagal</p>
                                <p class="text-sm font-medium text-slate-400 leading-relaxed">Pembayaran dibatalkan atau kadaluarsa. Silakan buat order baru.</p>
                                <a href="{{ route('shop.index') }}" class="mt-3 inline-flex items-center gap-2 text-sm font-bold text-blue-400 hover:text-blue-300 transition-colors">
                                    <i class="ph-bold ph-arrow-left"></i> Kembali ke Shop
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Order Summary Bento -->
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
.custom-scrollbar::-webkit-scrollbar { width: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }
</style>

@if($order->payment?->midtrans_snap_token && $order->status === 'pending')
<!-- Midtrans Snap.js for re-payment on this page -->
<script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
    data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('snap-repay-btn');
    if (!btn) return;

    btn.addEventListener('click', function() {
        const token   = btn.dataset.token;
        const finish  = btn.dataset.finish;
        const pending = btn.dataset.pending;
        const error   = btn.dataset.error;

        window.snap.pay(token, {
            onSuccess: function(result) {
                window.location.href = finish + '?order_id=' + result.order_id;
            },
            onPending: function(result) {
                window.location.href = pending + '?order_id=' + result.order_id;
            },
            onError: function(result) {
                window.location.href = error + '?order_id=' + result.order_id;
            },
            onClose: function() {
                /* user closed popup, do nothing */
            }
        });
    });
});
</script>
@endif

@endsection
