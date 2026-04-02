@extends('layouts.admin')

@section('header', 'Kelola Pengguna')

@section('content')
<style>
    .dark-table tbody tr:hover td { background: rgba(255,255,255,0.02); }
</style>
<div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border">
    <div class="px-8 py-6 border-b border-white/5 flex justify-between items-center bg-gradient-to-r from-white/[0.02] to-transparent">
        <div>
            <h3 class="text-xl font-bold text-white font-[Space_Grotesk] flex items-center gap-3">
                <i class="ph-duotone ph-users text-purple-400 text-2xl"></i> Daftar Pengguna
            </h3>
            <p class="text-[11px] tracking-widest uppercase text-slate-500 mt-1">Melihat daftar customer dan mengatur role akun.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mx-8 mt-6 p-4 text-sm font-bold text-emerald-300 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center gap-3" role="alert">
            <i class="ph-fill ph-check-circle text-emerald-400 text-xl shrink-0"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mx-8 mt-6 p-4 text-sm font-bold text-rose-300 rounded-2xl bg-rose-500/10 border border-rose-500/20 flex items-center gap-3" role="alert">
            <i class="ph-fill ph-warning-circle text-rose-400 text-xl shrink-0"></i> {{ session('error') }}
        </div>
    @endif

    <div class="px-8 py-5 border-b border-white/5 bg-[#050505]/50">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email pengguna..."
                    class="w-full rounded-2xl bg-[#111] border-white/10 text-white placeholder-slate-600 shadow-inner focus:border-purple-500 focus:ring-purple-500/20 sm:text-sm px-5 py-3 transition-colors">
            </div>
            <div class="w-full sm:w-44">
                <select name="role" class="w-full rounded-2xl bg-[#111] border-white/10 text-white shadow-inner focus:border-purple-500 focus:ring-purple-500/20 sm:text-sm px-5 py-3 transition-colors appearance-none cursor-pointer">
                    <option value="" class="bg-[#111]">Semua Role</option>
                    <option value="customer" class="bg-[#111]" {{ request('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                    <option value="admin" class="bg-[#111]" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <button type="submit" class="px-6 py-3 bg-white/5 border border-white/10 rounded-2xl text-slate-300 hover:bg-white/10 hover:text-white transition-all font-bold text-[11px] tracking-widest uppercase shadow-inner">Filter</button>
            <a href="{{ route('admin.users.index') }}" class="px-6 py-3 bg-[#111] border border-white/5 rounded-2xl text-slate-400 hover:bg-white/5 hover:text-white transition-all font-bold text-[11px] tracking-widest uppercase shadow-inner text-center">Reset</a>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full dark-table">
            <thead>
                <tr class="border-b border-white/5 bg-white/[0.02]">
                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest w-16">No</th>
                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Nama & Email</th>
                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Terdaftar</th>
                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Role</th>
                    <th scope="col" class="px-6 py-4 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Stats</th>
                    <th scope="col" class="px-6 py-4 text-right text-[10px] font-bold text-slate-500 uppercase tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($users as $index => $user)
                    <tr class="transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 font-bold">{{ $users->firstItem() + $index }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-purple-600 to-blue-600 text-white flex items-center justify-center font-black text-lg shadow-[0_0_15px_rgba(124,58,237,0.3)]">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-white hover:text-purple-400 transition-colors">
                                        <a href="{{ route('admin.users.show', $user->id) }}">{{ $user->name }}</a>
                                    </div>
                                    <div class="text-xs text-slate-500 font-medium">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-slate-300">{{ $user->created_at->format('d M Y') }}</div>
                            <div class="text-xs text-slate-500">{{ $user->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($user->role == 'admin')
                                <span class="px-3 py-1.5 inline-flex items-center text-[10px] leading-none font-bold tracking-widest uppercase rounded-xl bg-purple-500/15 text-purple-400 border border-purple-500/30"><i class="ph-fill ph-shield-star mr-1.5"></i> Admin</span>
                            @else
                                <span class="px-3 py-1.5 inline-flex text-[10px] leading-none font-bold tracking-widest uppercase rounded-xl bg-white/5 text-slate-400 border border-white/10">Customer</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-[10px] tracking-widest uppercase text-slate-500 font-bold">Order: <span class="text-white">{{ $user->orders_count ?? 0 }}</span></div>
                            <div class="text-[10px] tracking-widest uppercase text-slate-500 font-bold mt-0.5">Jasa: <span class="text-white">{{ $user->service_requests_count ?? 0 }}</span></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <a href="{{ route('admin.users.show', $user->id) }}" class="inline-flex items-center px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition-all font-bold text-[10px] tracking-widest uppercase shadow-inner hover:border-purple-500/30">
                                <i class="ph-bold ph-eye mr-2"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-4">
                                <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center text-slate-500 border border-white/5">
                                    <i class="ph ph-users text-3xl"></i>
                                </div>
                                <p class="text-slate-500 font-bold text-[11px] tracking-widest uppercase">Tidak ada pengguna ditemukan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="px-8 py-4 border-t border-white/5 bg-[#050505]/30">
        {{ $users->links() }}
    </div>
</div>
@endsection
