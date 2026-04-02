@extends('layouts.admin')

@section('header', 'Dashboard')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8 relative z-10">
    <!-- Revenue -->
    <div class="bg-[#0a0a0a] p-6 rounded-[1.5rem] shadow-xl border border-white/5 flex flex-col justify-center relative overflow-hidden group glow-border">
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/[0.03] to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
        <div class="absolute -right-4 -top-4 w-16 h-16 bg-emerald-500/10 rounded-full blur-xl pointer-events-none group-hover:bg-emerald-500/20 transition-colors"></div>
        
        <div class="flex items-center gap-3 mb-3 relative z-10">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 shadow-inner flex items-center justify-center">
                <i class="ph-duotone ph-money text-xl"></i>
            </div>
            <h3 class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Pendapatan</h3>
        </div>
        <p class="text-2xl font-bold text-white tracking-tight font-[Space_Grotesk] relative z-10">Rp {{ number_format($stats['total_sales'], 0, ',', '.') }}</p>
    </div>
    
    <!-- Orders Today -->
    <div class="bg-[#0a0a0a] p-6 rounded-[1.5rem] shadow-xl border border-white/5 flex flex-col justify-center relative overflow-hidden group glow-border">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/[0.03] to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
        <div class="absolute -right-4 -top-4 w-16 h-16 bg-blue-500/10 rounded-full blur-xl pointer-events-none group-hover:bg-blue-500/20 transition-colors"></div>

        <div class="flex items-center gap-3 mb-3 relative z-10">
            <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-400 border border-blue-500/20 shadow-inner flex items-center justify-center">
                <i class="ph-duotone ph-shopping-cart text-xl"></i>
            </div>
            <h3 class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Order Hari Ini</h3>
        </div>
        <div class="relative z-10 flex items-baseline gap-2">
            <p class="text-2xl font-bold text-white tracking-tight font-[Space_Grotesk]">{{ $stats['orders_today'] }}</p>
            <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider">order baru</span>
        </div>
    </div>
    
    <!-- Pending Orders -->
    <div class="bg-[#0a0a0a] p-6 rounded-[1.5rem] shadow-xl border border-white/5 flex flex-col justify-center relative overflow-hidden group glow-border">
        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/[0.03] to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
        <div class="absolute -right-4 -top-4 w-16 h-16 bg-yellow-500/10 rounded-full blur-xl pointer-events-none group-hover:bg-yellow-500/20 transition-colors"></div>

        @if($stats['pending_orders'] > 0)
        <span class="absolute top-0 right-0 py-1.5 px-3 bg-red-500/10 border-b border-l border-red-500/20 text-red-400 text-[9px] font-bold rounded-bl-xl uppercase tracking-widest shadow-inner z-20">Action Needed</span>
        @endif
        <div class="flex items-center gap-3 mb-3 relative z-10">
            <div class="w-10 h-10 rounded-xl bg-yellow-500/10 text-yellow-400 border border-yellow-500/20 shadow-inner flex items-center justify-center">
                <i class="ph-duotone ph-hourglass-high text-xl"></i>
            </div>
            <h3 class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Pending Order</h3>
        </div>
        <p class="text-2xl font-bold text-white tracking-tight font-[Space_Grotesk] relative z-10">{{ $stats['pending_orders'] }}</p>
    </div>
    
    <!-- Active Services -->
    <div class="bg-[#0a0a0a] p-6 rounded-[1.5rem] shadow-xl border border-white/5 flex flex-col justify-center relative overflow-hidden group glow-border">
        <div class="absolute inset-0 bg-gradient-to-br from-purple-500/[0.03] to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
        <div class="absolute -right-4 -top-4 w-16 h-16 bg-purple-500/10 rounded-full blur-xl pointer-events-none group-hover:bg-purple-500/20 transition-colors"></div>

        @if($stats['active_services'] > 0)
        <span class="absolute top-0 right-0 py-1.5 px-3 bg-red-500/10 border-b border-l border-red-500/20 text-red-400 text-[9px] font-bold rounded-bl-xl uppercase tracking-widest shadow-inner z-20">Action Needed</span>
        @endif
        <div class="flex items-center gap-3 mb-3 relative z-10">
            <div class="w-10 h-10 rounded-xl bg-purple-500/10 text-purple-400 border border-purple-500/20 shadow-inner flex items-center justify-center">
                <i class="ph-duotone ph-envelope-simple text-xl"></i>
            </div>
            <h3 class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Request Aktif</h3>
        </div>
        <p class="text-2xl font-bold text-white tracking-tight font-[Space_Grotesk] relative z-10">{{ $stats['active_services'] }}</p>
    </div>

    <!-- Customers -->
    <div class="bg-[#0a0a0a] p-6 rounded-[1.5rem] shadow-xl border border-white/5 flex flex-col justify-center relative overflow-hidden group glow-border">
        <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/[0.03] to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
        <div class="absolute -right-4 -top-4 w-16 h-16 bg-cyan-500/10 rounded-full blur-xl pointer-events-none group-hover:bg-cyan-500/20 transition-colors"></div>

        <div class="flex items-center gap-3 mb-3 relative z-10">
            <div class="w-10 h-10 rounded-xl bg-cyan-500/10 text-cyan-400 border border-cyan-500/20 shadow-inner flex items-center justify-center">
                <i class="ph-duotone ph-users text-xl"></i>
            </div>
            <h3 class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Pelanggan</h3>
        </div>
        <div class="relative z-10 flex items-baseline gap-2">
            <p class="text-2xl font-bold text-white tracking-tight font-[Space_Grotesk]">{{ $stats['customers'] }}</p>
            <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider">user terdaftar</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-8 relative z-10">
    
    <!-- Latest Orders -->
    <div class="bg-[#0a0a0a] border border-white/5 rounded-[2rem] shadow-2xl overflow-hidden glow-border group/table">
        <div class="px-8 py-6 border-b border-white/5 flex justify-between items-center bg-gradient-to-r from-white/[0.02] to-transparent">
            <h3 class="font-bold text-white font-[Space_Grotesk] text-lg flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-[#111] border border-white/10 flex items-center justify-center shadow-inner">
                    <i class="ph-duotone ph-shopping-bag text-purple-400 text-lg"></i>
                </div>
                Transaksi Template
            </h3>
            <a href="{{ route('admin.orders.index') }}" class="text-[10px] uppercase tracking-widest font-bold text-slate-400 hover:text-white bg-[#111] hover:bg-white/5 border border-white/10 px-3 py-1.5 rounded-lg transition-colors shadow-inner">Lihat Semua</a>
        </div>
        
        <div class="overflow-x-auto custom-scrollbar">
            <table class="min-w-full divide-y divide-white/5">
                <thead class="bg-[#050505]">
                    <tr>
                        <th class="px-8 py-4 text-left text-[10px] uppercase tracking-widest font-bold text-slate-500">Order ID</th>
                        <th class="px-8 py-4 text-left text-[10px] uppercase tracking-widest font-bold text-slate-500">Customer</th>
                        <th class="px-8 py-4 text-left text-[10px] uppercase tracking-widest font-bold text-slate-500">Total</th>
                        <th class="px-8 py-4 text-left text-[10px] uppercase tracking-widest font-bold text-slate-500">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-[#0a0a0a] divide-y divide-white/5">
                    @forelse($latestOrders as $order)
                        <tr class="hover:bg-white/[0.02] hover:border-l-2 hover:border-purple-500 border-l-2 border-transparent transition-all">
                            <td class="px-8 py-5 whitespace-nowrap text-sm font-bold text-white font-mono">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="hover:text-purple-400 transition-colors">{{ $order->order_number }}</a>
                            </td>
                            <td class="px-8 py-5 whitespace-nowrap">
                                <div class="text-sm font-bold text-slate-300">{{ $order->user->name }}</div>
                                <div class="text-[11px] font-medium text-slate-500 mt-0.5">{{ $order->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="px-8 py-5 whitespace-nowrap text-sm font-bold text-emerald-400 font-[Space_Grotesk]">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>
                            <td class="px-8 py-5 whitespace-nowrap">
                                {!! str_replace('bg-', 'bg-', $order->status_badge) !!}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-12 text-center text-slate-500 text-sm font-medium">Tidak ada order terbaru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Latest Service Requests -->
    <div class="bg-[#0a0a0a] border border-white/5 rounded-[2rem] shadow-2xl overflow-hidden glow-border group/table">
        <div class="px-8 py-6 border-b border-white/5 flex justify-between items-center bg-gradient-to-r from-white/[0.02] to-transparent">
            <h3 class="font-bold text-white font-[Space_Grotesk] text-lg flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-[#111] border border-white/10 flex items-center justify-center shadow-inner">
                    <i class="ph-duotone ph-code-block text-blue-400 text-lg"></i>
                </div>
                Permintaan Jasa
            </h3>
            <a href="{{ route('admin.service-requests.index') }}" class="text-[10px] uppercase tracking-widest font-bold text-slate-400 hover:text-white bg-[#111] hover:bg-white/5 border border-white/10 px-3 py-1.5 rounded-lg transition-colors shadow-inner">Lihat Semua</a>
        </div>
        
        <div class="overflow-x-auto custom-scrollbar">
            <table class="min-w-full divide-y divide-white/5">
                <thead class="bg-[#050505]">
                    <tr>
                        <th class="px-8 py-4 text-left text-[10px] uppercase tracking-widest font-bold text-slate-500">Customer</th>
                        <th class="px-8 py-4 text-left text-[10px] uppercase tracking-widest font-bold text-slate-500">Kebutuhan</th>
                        <th class="px-8 py-4 text-left text-[10px] uppercase tracking-widest font-bold text-slate-500">Status</th>
                        <th class="px-8 py-4 text-right text-[10px] uppercase tracking-widest font-bold text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-[#0a0a0a] divide-y divide-white/5">
                    @forelse($latestServiceRequests as $req)
                        <tr class="hover:bg-white/[0.02] hover:border-l-2 hover:border-blue-500 border-l-2 border-transparent transition-all">
                            <td class="px-8 py-5 whitespace-nowrap">
                                <div class="text-sm font-bold text-slate-300">{{ $req->user->name }}</div>
                                <div class="text-[11px] font-medium text-slate-500 mt-0.5">{{ $req->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="px-8 py-5">
                                <div class="text-sm font-bold text-white max-w-[200px] truncate" title="{{ $req->title }}">{{ $req->title }}</div>
                                <div class="text-[10px] uppercase tracking-widest font-bold text-purple-400 mt-1 inline-block bg-purple-500/10 px-2 py-0.5 rounded border border-purple-500/20">Paket {{ $req->service->name ?? 'Custom' }}</div>
                            </td>
                            <td class="px-8 py-5 whitespace-nowrap">
                                {!! str_replace('bg-', 'bg-', $req->status_badge) !!}
                            </td>
                            <td class="px-8 py-5 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('admin.service-requests.show', $req->id) }}" class="inline-flex items-center px-3 py-1.5 border border-white/10 shadow-inner rounded-xl bg-[#111] text-slate-400 hover:bg-white/10 hover:text-white transition-all text-xs font-bold uppercase tracking-widest">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-12 text-center text-slate-500 text-sm font-medium">Tidak ada permintaan jasa terbaru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
