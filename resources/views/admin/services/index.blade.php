@extends('layouts.admin')

@section('header', 'Kelola Paket Jasa')

@section('content')
<style>
    .dark-table tbody tr:hover td { background: rgba(255,255,255,0.02); }
</style>
<div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border">
    <div class="px-8 py-6 border-b border-white/5 flex justify-between items-center bg-gradient-to-r from-white/[0.02] to-transparent">
        <div>
            <h3 class="text-xl font-bold text-white font-[Space_Grotesk] flex items-center gap-3">
                <i class="ph-duotone ph-code-block text-blue-400 text-2xl"></i> Daftar Paket Jasa
            </h3>
            <p class="text-[11px] tracking-widest uppercase text-slate-500 mt-1">Kelola paket layanan pembuatan aplikasi/website.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="inline-flex items-center px-5 py-3 bg-blue-600 border border-transparent rounded-2xl font-bold text-[11px] tracking-widest uppercase text-white hover:bg-blue-500 hover:shadow-[0_0_20px_rgba(37,99,235,0.4)] hover:-translate-y-0.5 shadow-[0_0_15px_rgba(37,99,235,0.2)] transition-all group">
            <i class="ph-bold ph-plus mr-2 group-hover:rotate-90 transition-transform"></i> Tambah Paket
        </a>
    </div>

    @if(session('success'))
        <div class="mx-8 mt-6 p-4 font-bold text-emerald-300 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center gap-3" role="alert">
            <i class="ph-fill ph-check-circle text-emerald-400 text-xl shrink-0"></i> {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full dark-table">
            <thead>
                <tr class="border-b border-white/5 bg-white/[0.02]">
                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest w-16">No</th>
                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Nama Paket</th>
                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Harga</th>
                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Durasi</th>
                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Status</th>
                    <th scope="col" class="px-6 py-4 text-right text-[10px] font-bold text-slate-500 uppercase tracking-widest w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($services as $index => $service)
                    <tr class="transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 font-bold">{{ $services->firstItem() + $index }}</td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-white flex items-center gap-2">
                                {{ $service->name }}
                                @if($service->is_featured)
                                    <i class="ph-fill ph-star text-amber-400 text-base"></i>
                                @endif
                            </div>
                            <div class="text-xs text-slate-500 mt-1 line-clamp-1 max-w-[240px]" title="{{ $service->description }}">{{ $service->description }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($service->is_negotiable)
                                <span class="text-[10px] font-bold tracking-widest uppercase text-slate-400 bg-white/5 border border-white/10 px-3 py-1.5 rounded-xl">Negosiasi</span>
                            @else
                                <span class="text-sm font-black text-emerald-400">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-400">
                            {{ $service->delivery_days ? $service->delivery_days . ' Hari' : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($service->is_active)
                                <span class="px-3 py-1.5 inline-flex items-center text-[10px] leading-none font-bold tracking-widest uppercase rounded-xl bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-2 animate-pulse"></span>Aktif
                                </span>
                            @else
                                <span class="px-3 py-1.5 inline-flex text-[10px] leading-none font-bold tracking-widest uppercase rounded-xl bg-white/5 text-slate-500 border border-white/10">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.services.edit', $service->id) }}" class="p-2.5 text-blue-400 bg-blue-500/10 rounded-xl hover:bg-blue-500/20 hover:text-blue-300 transition-all border border-blue-500/20 hover:shadow-[0_0_10px_rgba(37,99,235,0.3)]" title="Edit">
                                    <i class="ph-bold ph-pencil-simple text-lg"></i>
                                </a>
                                <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus paket jasa ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2.5 text-rose-400 bg-rose-500/10 rounded-xl hover:bg-rose-500/20 hover:text-rose-300 transition-all border border-rose-500/20 hover:shadow-[0_0_10px_rgba(220,38,38,0.3)]" title="Hapus">
                                        <i class="ph-bold ph-trash text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-4">
                                <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center text-slate-500 border border-white/5">
                                    <i class="ph ph-code-block text-3xl"></i>
                                </div>
                                <p class="text-slate-500 font-bold text-[11px] tracking-widest uppercase">Belum ada paket jasa.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="px-8 py-4 border-t border-white/5 bg-[#050505]/30">
        {{ $services->links() }}
    </div>
</div>
@endsection
