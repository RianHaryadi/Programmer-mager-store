@extends('layouts.admin')

@section('header', 'Kelola Transaksi')

@section('content')
<div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border relative z-10">
    <!-- Header -->
    <div class="px-8 py-6 border-b border-white/5 flex justify-between items-center bg-gradient-to-r from-white/[0.02] to-transparent">
        <div>
            <h3 class="text-xl font-bold text-white font-[Space_Grotesk]">Daftar Transaksi Template</h3>
            <p class="text-sm text-slate-400 mt-1">Pantau dan konfirmasi pembayaran dari customer.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 mb-2 text-sm text-emerald-400 rounded-xl bg-emerald-500/10 mx-8 mt-6 border border-emerald-500/20 shadow-inner" role="alert">
            <span class="font-bold flex items-center"><i class="ph-fill ph-check-circle mr-2 text-lg"></i> Sukses!</span> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 mb-2 text-sm text-rose-400 rounded-xl bg-rose-500/10 mx-8 mt-6 border border-rose-500/20 shadow-inner" role="alert">
            <span class="font-bold flex items-center"><i class="ph-fill ph-warning-circle mr-2 text-lg"></i> Error!</span> {{ session('error') }}
        </div>
    @endif

    <!-- Filter Form -->
    <div class="p-8 border-b border-white/5 bg-[#0a0a0a]">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Order ID atau nama customer..." class="w-full rounded-xl bg-[#111] border-white/10 text-white placeholder-slate-600 shadow-inner focus:border-purple-500 focus:ring-purple-500/20 sm:text-sm px-5 py-3 transition-colors">
            </div>
            <div class="w-full sm:w-48">
                <select name="status" class="w-full rounded-xl bg-[#111] border-white/10 text-white shadow-inner focus:border-purple-500 focus:ring-purple-500/20 sm:text-sm px-5 py-3 transition-colors appearance-none cursor-pointer">
                    <option value="" class="bg-[#111]">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }} class="bg-[#111]">Pending</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }} class="bg-[#111]">Sudah Dibayar</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }} class="bg-[#111]">Confirmed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }} class="bg-[#111]">Cancelled</option>
                </select>
            </div>
            <button type="submit" class="px-6 py-3 bg-white/10 border border-white/10 rounded-xl text-white hover:bg-white/20 transition-all font-bold tracking-widest uppercase text-[11px] shadow-inner flex items-center justify-center">Filter</button>
            <a href="{{ route('admin.orders.index') }}" class="px-6 py-3 bg-[#111] border border-white/10 rounded-xl text-slate-400 hover:bg-white/5 hover:text-white transition-all font-bold tracking-widest uppercase text-[11px] shadow-inner flex items-center justify-center">Reset</a>
        </form>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto custom-scrollbar">
        <table class="min-w-full divide-y divide-white/5">
            <thead class="bg-[#050505]">
                <tr>
                    <th scope="col" class="px-8 py-5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Tanggal & ID</th>
                    <th scope="col" class="px-8 py-5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Customer</th>
                    <th scope="col" class="px-8 py-5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Total Tagihan</th>
                    <th scope="col" class="px-8 py-5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Metode & Bukti</th>
                    <th scope="col" class="px-8 py-5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Status</th>
                    <th scope="col" class="px-8 py-5 text-right text-[10px] font-bold text-slate-500 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-[#0a0a0a] divide-y divide-white/5">
                @forelse($orders as $order)
                    <tr class="hover:bg-white/[0.02] hover:border-l-2 hover:border-blue-500 border-l-2 border-transparent transition-all">
                        <td class="px-8 py-6 whitespace-nowrap">
                            <div class="text-sm font-bold text-white font-mono"><a href="{{ route('admin.orders.show', $order->id) }}" class="hover:text-blue-400 transition-colors">{{ $order->order_number }}</a></div>
                            <div class="text-[11px] font-medium text-slate-500 mt-1">{{ $order->created_at->format('d M Y H:i') }}</div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-slate-300">{{ $order->user->name }}</div>
                            <div class="text-[11px] font-medium text-slate-500 mt-1">{{ $order->user->email }}</div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap">
                            <div class="text-sm font-bold text-emerald-400 font-[Space_Grotesk]">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                            <div class="text-[11px] text-slate-500 uppercase tracking-widest font-bold mt-1">{{ $order->items->count() }} item</div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap">
                            <div class="font-bold text-xs text-slate-400 uppercase tracking-widest mb-2">
                                {{ $order->payment->payment_method == 'manual_transfer' ? 'Transfer Bank' : $order->payment->payment_method }}
                            </div>
                            @if($order->payment && $order->payment->proof_file)
                                <a href="{{ asset('storage/' . $order->payment->proof_file) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest bg-blue-500/10 text-blue-400 rounded-lg border border-blue-500/20 hover:bg-blue-500/20 transition-colors shadow-inner">
                                    <i class="ph-duotone ph-image mr-1.5 text-sm"></i> Lihat Bukti
                                </a>
                            @else
                                <span class="text-[10px] uppercase font-bold tracking-widest text-rose-500/70 bg-rose-500/5 px-2 py-1 rounded-md border border-rose-500/10">Belum ada bukti</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap">
                            {!! str_replace('bg-', 'bg-', $order->status_badge) !!}
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center px-4 py-2 bg-[#111] border border-white/10 rounded-xl text-slate-400 hover:bg-white/10 hover:text-white transition-all shadow-inner text-xs font-bold uppercase tracking-widest">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-8 py-16 text-center text-slate-500">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-[#111] rounded-full border border-white/5 flex items-center justify-center text-slate-600 mb-4 shadow-inner">
                                    <i class="ph-duotone ph-receipt text-4xl"></i>
                                </div>
                                <p class="text-sm font-bold tracking-wide">Belum ada transaksi ditemukan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="px-8 py-6 border-t border-white/5 bg-gradient-to-r from-transparent to-white/[0.02]">
        {{ $orders->links() }}
    </div>
</div>
@endsection
