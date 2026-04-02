@extends('layouts.app')

@section('content')
<!-- Full Dark Mode Checkout with Duitku Integration -->
<div class="bg-[#050505] min-h-screen relative overflow-hidden font-inter text-slate-300 pt-10 pb-20">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-[0.2] mix-blend-color-dodge pointer-events-none"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#111] via-[#050505] to-[#050505] -z-10"></div>
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-purple-600/10 blur-[120px] rounded-full pointer-events-none -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute top-40 right-0 w-[400px] h-[400px] bg-blue-600/10 blur-[100px] rounded-full pointer-events-none translate-x-1/2"></div>

    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Header -->
        <div class="mb-10 p-8 bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 flex items-center gap-6 w-fit relative overflow-hidden group glow-border transition-all">
            <div class="absolute inset-0 bg-gradient-to-r from-emerald-500/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-emerald-500/10 rounded-full opacity-50 pointer-events-none group-hover:scale-150 transition-transform duration-500"></div>
            <div class="w-16 h-16 bg-[#111] text-emerald-400 rounded-[1.25rem] flex items-center justify-center border border-white/10 shadow-inner group-hover:border-emerald-500/30 transition-colors duration-300 relative z-10">
                <i class="ph-duotone ph-wallet text-3xl"></i>
            </div>
            <div class="relative z-10 pr-4">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/5 text-[10px] uppercase tracking-widest font-bold text-slate-400 mb-2 border border-white/10 shadow-inner">
                    <i class="ph-bold ph-money"></i> Payment Gateway
                </span>
                <h1 class="text-3xl lg:text-4xl font-bold text-white tracking-tight font-space mb-1">Checkout</h1>
                <p class="text-slate-500 text-sm font-medium">Pilih metode pembayaran & selesaikan pesanan Anda.</p>
            </div>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
            @csrf
            <input type="hidden" name="payment_method" id="selected-payment-method" value="VA">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- Left Column -->
                <div class="lg:col-span-7 flex flex-col gap-8">

                    <!-- Payment Method Selection -->
                    <div class="bg-[#0a0a0a] p-8 md:p-10 rounded-[2rem] shadow-xl border border-white/5 relative overflow-hidden group glow-border transition-colors">
                        <div class="absolute top-0 right-0 w-48 h-48 bg-purple-500/10 rounded-bl-full translate-x-10 -translate-y-10 group-hover:scale-110 transition-all duration-500 pointer-events-none blur-[40px]"></div>

                        <h2 class="text-2xl font-bold font-space text-white mb-2 flex items-center gap-4 relative z-10 tracking-tight">
                            <div class="w-12 h-12 bg-white/5 text-purple-400 rounded-[1rem] flex items-center justify-center border border-white/10 shadow-inner">
                                <i class="ph-duotone ph-credit-card text-2xl"></i>
                            </div>
                            Metode Pembayaran
                        </h2>
                        <p class="text-slate-500 text-xs mb-8 ml-16 relative z-10">Didukung oleh <strong class="text-purple-400">Duitku</strong> Payment Gateway — aman & terenkripsi.</p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 relative z-10" id="payment-methods">

                            <!-- Virtual Account BCA -->
                            <label class="payment-option cursor-pointer group/pm" data-method="BT">
                                <input type="radio" name="_pm" value="BT" class="hidden" checked>
                                <div class="payment-card flex items-center gap-4 p-5 rounded-[1.25rem] bg-[#111] border-2 border-purple-500/50 hover:border-purple-500 transition-all shadow-inner hover:shadow-[0_0_20px_rgba(168,85,247,0.1)] selected-payment">
                                    <div class="w-12 h-12 rounded-xl bg-purple-500/10 border border-purple-500/20 flex items-center justify-center shrink-0">
                                        <i class="ph-duotone ph-bank text-purple-400 text-2xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-white font-bold text-sm font-space">Virtual Account</p>
                                        <p class="text-slate-500 text-[11px] font-medium">BCA, Mandiri, BNI, BRI</p>
                                    </div>
                                    <div class="ml-auto w-5 h-5 rounded-full border-2 border-purple-500 flex items-center justify-center">
                                        <div class="w-2.5 h-2.5 rounded-full bg-purple-500"></div>
                                    </div>
                                </div>
                            </label>

                            <!-- QRIS -->
                            <label class="payment-option cursor-pointer group/pm" data-method="QR">
                                <input type="radio" name="_pm" value="QR" class="hidden">
                                <div class="payment-card flex items-center gap-4 p-5 rounded-[1.25rem] bg-[#111] border-2 border-white/5 hover:border-blue-500/50 transition-all shadow-inner hover:shadow-[0_0_20px_rgba(59,130,246,0.1)]">
                                    <div class="w-12 h-12 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center shrink-0">
                                        <i class="ph-duotone ph-qr-code text-blue-400 text-2xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-white font-bold text-sm font-space">QRIS</p>
                                        <p class="text-slate-500 text-[11px] font-medium">Scan QR — semua e-wallet</p>
                                    </div>
                                    <div class="ml-auto w-5 h-5 rounded-full border-2 border-white/20 flex items-center justify-center">
                                        <div class="w-2.5 h-2.5 rounded-full bg-transparent"></div>
                                    </div>
                                </div>
                            </label>

                            <!-- OVO -->
                            <label class="payment-option cursor-pointer group/pm" data-method="OV">
                                <input type="radio" name="_pm" value="OV" class="hidden">
                                <div class="payment-card flex items-center gap-4 p-5 rounded-[1.25rem] bg-[#111] border-2 border-white/5 hover:border-violet-500/50 transition-all shadow-inner hover:shadow-[0_0_20px_rgba(139,92,246,0.1)]">
                                    <div class="w-12 h-12 rounded-xl bg-violet-500/10 border border-violet-500/20 flex items-center justify-center shrink-0">
                                        <i class="ph-duotone ph-device-mobile text-violet-400 text-2xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-white font-bold text-sm font-space">OVO</p>
                                        <p class="text-slate-500 text-[11px] font-medium">Bayar langsung via OVO</p>
                                    </div>
                                    <div class="ml-auto w-5 h-5 rounded-full border-2 border-white/20 flex items-center justify-center">
                                        <div class="w-2.5 h-2.5 rounded-full bg-transparent"></div>
                                    </div>
                                </div>
                            </label>

                            <!-- ShopeePay -->
                            <label class="payment-option cursor-pointer group/pm" data-method="SP">
                                <input type="radio" name="_pm" value="SP" class="hidden">
                                <div class="payment-card flex items-center gap-4 p-5 rounded-[1.25rem] bg-[#111] border-2 border-white/5 hover:border-orange-500/50 transition-all shadow-inner hover:shadow-[0_0_20px_rgba(249,115,22,0.1)]">
                                    <div class="w-12 h-12 rounded-xl bg-orange-500/10 border border-orange-500/20 flex items-center justify-center shrink-0">
                                        <i class="ph-duotone ph-shopping-bag text-orange-400 text-2xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-white font-bold text-sm font-space">ShopeePay</p>
                                        <p class="text-slate-500 text-[11px] font-medium">Bayar via ShopeePay</p>
                                    </div>
                                    <div class="ml-auto w-5 h-5 rounded-full border-2 border-white/20 flex items-center justify-center">
                                        <div class="w-2.5 h-2.5 rounded-full bg-transparent"></div>
                                    </div>
                                </div>
                            </label>

                        </div>

                        <!-- Duitku badge -->
                        <div class="mt-6 flex items-center gap-3 relative z-10">
                            <div class="flex items-center gap-2 px-3 py-2 bg-white/5 border border-white/10 rounded-xl text-xs text-slate-400 font-medium">
                                <i class="ph-fill ph-shield-check text-emerald-400"></i>
                                Transaksi diproses oleh <span class="text-white font-bold ml-1">Duitku</span>&nbsp;— 100% aman
                            </div>
                            <div class="flex items-center gap-2 px-3 py-2 bg-white/5 border border-white/10 rounded-xl text-xs text-slate-400 font-medium">
                                <i class="ph-fill ph-lock-key text-blue-400"></i>
                                SSL Encrypted
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="bg-[#0a0a0a] p-8 md:p-10 rounded-[2rem] shadow-xl border border-white/5 relative overflow-hidden group glow-border transition-colors">
                        <div class="absolute top-0 left-0 w-32 h-32 bg-blue-500/5 rounded-br-full opacity-50 pointer-events-none group-hover:scale-110 transition-transform duration-500 blur-2xl"></div>

                        <h2 class="text-2xl font-bold font-space text-white mb-6 flex items-center gap-4 tracking-tight relative z-10">
                            <div class="w-12 h-12 bg-white/5 text-blue-400 rounded-[1rem] flex items-center justify-center border border-white/10 shadow-inner group-hover:border-blue-500/30 transition-colors duration-300">
                                <i class="ph-duotone ph-note-pencil text-2xl"></i>
                            </div>
                            Catatan Order (Opsional)
                        </h2>

                        <div class="relative z-10">
                            <textarea id="notes" name="notes" rows="4"
                                class="block w-full rounded-2xl border border-white/10 shadow-inner focus:border-purple-500 focus:ring-1 focus:ring-purple-500/50 text-sm text-white bg-[#111] focus:bg-[#151515] p-6 font-medium transition-all relative z-10 placeholder:text-slate-600 outline-none"
                                placeholder="e.g., Rush order needed by Friday."></textarea>
                            @error('notes')
                                <p class="mt-3 text-[10px] uppercase tracking-widest font-bold text-red-400 flex items-center gap-1"><i class="ph-bold ph-warning"></i> {{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Right: Order Summary -->
                <div class="lg:col-span-5 sticky top-28 h-fit">
                    <div class="bg-gradient-to-b from-[#111] to-[#0a0a0a] p-8 md:p-10 rounded-[2rem] shadow-2xl relative overflow-hidden text-white border border-white/10 flex flex-col h-full group glow-border transition-colors duration-500">
                        <div class="absolute -right-20 -top-20 w-80 h-80 bg-purple-500/10 rounded-full blur-[100px] pointer-events-none group-hover:bg-purple-500/20 transition-colors duration-700"></div>
                        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-[0.03] pointer-events-none"></div>
                        <i class="ph-duotone ph-receipt text-[150px] text-white/5 absolute -left-10 bottom-0 pointer-events-none -rotate-12 group-hover:rotate-12 transition-transform duration-700"></i>

                        <h2 class="text-2xl font-bold text-white mb-8 flex items-center gap-4 font-space relative z-10 border-b border-white/10 pb-6">
                            <i class="ph-duotone ph-receipt text-purple-400 text-3xl"></i> Ringkasan Order
                        </h2>

                        <div class="flex-1 relative z-10 overflow-y-auto max-h-[40vh] pr-4 mb-8 space-y-3 custom-scrollbar">
                            @foreach($cart->items as $item)
                                <div class="bg-[#050505] p-3 rounded-2xl border border-white/5 flex gap-4 items-center hover:border-white/10 transition-colors group/item shadow-inner">
                                    @if($item->product->cover_image)
                                        <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 border border-white/5">
                                            <img src="{{ asset('storage/' . $item->product->cover_image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover group-hover/item:scale-110 opacity-80 group-hover/item:opacity-100 transition-all duration-500">
                                        </div>
                                    @else
                                        <div class="w-16 h-16 rounded-xl bg-[#111] flex items-center justify-center shrink-0 border border-white/5">
                                            <i class="ph-duotone ph-image text-slate-600 text-2xl"></i>
                                        </div>
                                    @endif
                                    <div class="flex-1">
                                        <h4 class="font-bold text-slate-300 text-sm line-clamp-2 leading-snug group-hover/item:text-white transition-colors font-space">{{ $item->product->name }}</h4>
                                        <p class="text-emerald-400 font-bold text-sm mt-1">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="relative z-10 bg-[#050505] p-6 rounded-2xl border border-white/5 shadow-inner mb-8">
                            <div class="flex items-center justify-between text-slate-400 text-sm font-bold mb-5 pb-4 border-b border-white/5">
                                <span class="uppercase tracking-widest text-[10px] font-bold">Total Item</span>
                                <span class="text-white bg-[#111] px-2 py-1 rounded shadow-inner border border-white/5">{{ $cart->count }} Produk</span>
                            </div>
                            <div class="flex flex-col gap-2">
                                <span class="text-slate-500 text-[10px] font-bold uppercase tracking-widest">Total Pembayaran</span>
                                <span class="text-4xl font-bold text-white tracking-tight font-space mt-1">
                                    <span class="text-lg mr-1 text-slate-500 font-sans">Rp</span>{{ number_format($cart->total, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <div class="relative z-10 mt-auto">
                            <button type="submit" id="submit-btn"
                                class="w-full bg-white hover:bg-gray-200 text-black font-semibold text-lg py-4 px-6 rounded-xl shadow-[0_5px_15px_rgba(255,255,255,0.15)] transition-all hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-3 group/btn">
                                <i class="ph-duotone ph-lock-key text-xl"></i>
                                Bayar Sekarang
                                <i class="ph-bold ph-arrow-right text-xl group-hover/btn:translate-x-1 transition-transform"></i>
                            </button>
                            <p class="text-center text-slate-600 text-[10px] font-medium mt-3 uppercase tracking-widest flex items-center justify-center gap-1.5">
                                <i class="ph-fill ph-shield-check text-emerald-500 text-sm"></i>
                                Anda akan diarahkan ke halaman pembayaran Duitku
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar { width: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: rgba(255,255,255,0.02); border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const options    = document.querySelectorAll('.payment-option');
    const hiddenField = document.getElementById('selected-payment-method');

    options.forEach(label => {
        label.addEventListener('click', () => {
            // Reset all cards
            options.forEach(l => {
                const card   = l.querySelector('.payment-card');
                const dot    = l.querySelector('.w-2\\.5');
                const outer  = l.querySelector('.w-5');
                card.classList.remove('border-purple-500/50', 'border-blue-500/50',
                    'border-violet-500/50', 'border-orange-500/50', 'selected-payment');
                card.classList.add('border-white/5');
                dot.classList.remove('bg-purple-500', 'bg-blue-500', 'bg-violet-500', 'bg-orange-500');
                dot.classList.add('bg-transparent');
                outer.classList.remove('border-purple-500', 'border-blue-500',
                    'border-violet-500', 'border-orange-500');
                outer.classList.add('border-white/20');
            });

            // Activate chosen
            const method = label.dataset.method;
            hiddenField.value = method;
            const card  = label.querySelector('.payment-card');
            const dot   = label.querySelector('.w-2\\.5');
            const outer = label.querySelector('.w-5');

            const colors = {
                BT: ['border-purple-500/50', 'bg-purple-500', 'border-purple-500'],
                QR: ['border-blue-500/50',   'bg-blue-500',   'border-blue-500'],
                OV: ['border-violet-500/50', 'bg-violet-500', 'border-violet-500'],
                SP: ['border-orange-500/50', 'bg-orange-500', 'border-orange-500'],
            };

            const [borderClass, dotClass, outerBorder] = colors[method] ?? colors.BT;
            card.classList.remove('border-white/5');
            card.classList.add(borderClass, 'selected-payment');
            dot.classList.remove('bg-transparent');
            dot.classList.add(dotClass);
            outer.classList.remove('border-white/20');
            outer.classList.add(outerBorder);
        });
    });

    // Loading state on submit
    document.getElementById('checkout-form').addEventListener('submit', function () {
        const btn = document.getElementById('submit-btn');
        btn.disabled  = true;
        btn.innerHTML = '<svg class="animate-spin w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg> Memproses...';
    });
});
</script>
@endsection
