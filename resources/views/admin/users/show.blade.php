@extends('layouts.admin')

@section('header', 'Detail Pengguna')

@section('content')
<div class="max-w-6xl relative z-10">
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-sm font-bold tracking-widest uppercase text-slate-500 hover:text-white transition-colors group bg-[#0a0a0a] px-4 py-2 rounded-xl border border-white/5 shadow-inner">
            <i class="ph-bold ph-arrow-left mr-3 group-hover:-translate-x-1 transition-transform"></i> Kembali ke Daftar Pengguna
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 font-bold text-emerald-300 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center gap-3" role="alert">
            <i class="ph-fill ph-check-circle text-emerald-400 text-xl shrink-0"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 font-bold text-rose-300 rounded-2xl bg-rose-500/10 border border-rose-500/20 flex items-center gap-3" role="alert">
            <i class="ph-fill ph-warning-circle text-rose-400 text-xl shrink-0"></i> {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Kolom Kiri: Profil & Form Ubah Role -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Detail Profil -->
            <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border sticky top-6">
                <div class="px-6 py-5 border-b border-white/5 bg-gradient-to-r from-white/[0.02] to-transparent">
                    <h3 class="font-bold text-white flex items-center gap-2 font-[Space_Grotesk]">
                        <i class="ph-fill ph-user-circle text-purple-400 text-lg"></i> Informasi Akun
                    </h3>
                </div>
                <div class="p-6">
                    <div class="text-center mb-6">
                        <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-purple-600 to-blue-600 text-white flex items-center justify-center font-black text-4xl mx-auto shadow-[0_0_30px_rgba(124,58,237,0.4)]">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <h4 class="font-black text-xl text-white mt-4 font-[Space_Grotesk]">{{ $user->name }}</h4>
                        <div class="mt-3">
                            @if($user->role == 'admin')
                                <span class="px-3 py-1.5 inline-flex items-center text-[10px] font-bold tracking-widest uppercase rounded-xl bg-purple-500/15 text-purple-400 border border-purple-500/30"><i class="ph-fill ph-shield-star mr-1.5"></i> Administrator</span>
                            @else
                                <span class="px-3 py-1.5 inline-flex text-[10px] font-bold tracking-widest uppercase rounded-xl bg-white/5 text-slate-400 border border-white/10">Customer Umum</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="space-y-4 pt-4 border-t border-white/5">
                        <div>
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">
                                Email
                                <a href="mailto:{{ $user->email }}" class="text-blue-400 float-right hover:underline lowercase font-medium tracking-normal normal-case">Kirim Email</a>
                            </span>
                            <span class="text-sm font-bold text-white bg-[#111] px-4 py-3 rounded-2xl block border border-white/5 truncate shadow-inner">{{ $user->email }}</span>
                        </div>
                        
                        <div>
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Telepon / WhatsApp</span>
                            @if($user->phone)
                            <div class="flex gap-2">
                                <span class="text-sm font-bold text-white bg-[#111] px-4 py-3 rounded-2xl block border border-white/5 flex-1 shadow-inner">{{ $user->phone }}</span>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $user->phone) }}" target="_blank" class="bg-emerald-600 text-white rounded-2xl px-3 py-3 hover:bg-emerald-500 hover:shadow-[0_0_15px_rgba(16,185,129,0.4)] transition-all flex items-center justify-center">
                                    <i class="ph-fill ph-whatsapp-logo text-lg"></i>
                                </a>
                            </div>
                            @else
                                <span class="text-sm italic text-slate-500 bg-[#111] px-4 py-3 rounded-2xl block border border-white/5 shadow-inner">Belum diisi</span>
                            @endif
                        </div>

                        <div>
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Alamat Domisili</span>
                            <div class="text-sm text-slate-300 bg-[#111] px-4 py-3 rounded-2xl block border border-white/5 whitespace-pre-line shadow-inner">{{ $user->address ?? 'Belum diisi' }}</div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-3 mt-2">
                            <div class="bg-blue-500/10 p-4 rounded-2xl border border-blue-500/20 text-center shadow-inner">
                                <span class="block text-2xl font-black text-blue-400">{{ $user->orders()->count() }}</span>
                                <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mt-1">Pembelian</span>
                            </div>
                            <div class="bg-purple-500/10 p-4 rounded-2xl border border-purple-500/20 text-center shadow-inner">
                                <span class="block text-2xl font-black text-purple-400">{{ $user->serviceRequests()->count() }}</span>
                                <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mt-1">Jasa Req</span>
                            </div>
                        </div>

                        <div class="pt-2 text-center text-[10px] tracking-widest uppercase text-slate-600 font-bold">
                            Terdaftar: {{ $user->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Zona Bahaya -->
            <div class="bg-rose-900/10 rounded-[2rem] shadow-2xl border border-rose-500/20 overflow-hidden">
                <div class="px-6 py-5 border-b border-rose-500/20 bg-rose-500/5">
                    <h3 class="font-bold text-rose-300 flex items-center gap-2 font-[Space_Grotesk]">
                        <i class="ph-fill ph-warning-circle text-rose-400 text-lg"></i> Zona Bahaya
                    </h3>
                </div>
                <div class="p-6">
                    <form action="{{ route('admin.users.update-role', $user->id) }}" method="POST" class="mb-6 pb-6 border-b border-rose-500/20">
                        @csrf
                        <label for="role" class="block text-[10px] font-bold tracking-widest uppercase text-rose-400 mb-3">Ubah Role Akun</label>
                        <div class="flex gap-2">
                            <select name="role" id="role" class="block w-full rounded-2xl bg-[#111] border-rose-500/30 text-white shadow-inner focus:border-rose-500 focus:ring-rose-500/20 sm:text-sm px-4 py-3 appearance-none cursor-pointer">
                                <option value="customer" class="bg-[#111]" {{ $user->role == 'customer' ? 'selected' : '' }}>Customer (Terbatas)</option>
                                <option value="admin" class="bg-[#111]" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrator (Penuh)</option>
                            </select>
                            <button type="submit" class="bg-rose-600 hover:bg-rose-500 hover:shadow-[0_0_15px_rgba(220,38,38,0.4)] text-white font-bold py-3 px-5 rounded-2xl shadow-inner transition-all text-[10px] tracking-widest uppercase whitespace-nowrap" onclick="return confirm('Yakin ubah akses akun ini?');">
                                Simpan
                            </button>
                        </div>
                        <p class="mt-3 text-[10px] tracking-widest uppercase text-rose-500 font-bold">Admin memiliki akses ke seluruh data.</p>
                    </form>

                    <div>
                        <h4 class="text-[10px] font-bold tracking-widest uppercase text-rose-400 mb-3">Hapus Akun Permanen</h4>
                        <p class="text-xs text-rose-400/70 mb-4 leading-relaxed">Tindakan ini permanen. Semua data order, review, dan request akan terhapus atau kehilangan relasi.</p>
                        
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-[#0a0a0a] border-2 border-rose-500/50 text-rose-400 hover:bg-rose-600 hover:text-white hover:border-rose-600 hover:shadow-[0_0_20px_rgba(220,38,38,0.3)] font-bold py-3 px-4 rounded-2xl shadow-inner transition-all text-[10px] tracking-widest uppercase flex justify-center items-center gap-2" onclick="return confirm('SANGAT KRITIS: Yakin hapus akun ini secara permanen?');">
                                <i class="ph ph-trash"></i> Hapus Akun Permanen
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
        </div>

        <!-- Kolom Kanan: History Transaksi -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Riwayat Pembelian -->
            <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border">
                <div class="px-6 py-5 border-b border-white/5 bg-gradient-to-r from-white/[0.02] to-transparent flex items-center justify-between">
                    <h3 class="font-bold text-white flex items-center gap-2 font-[Space_Grotesk]">
                        <i class="ph-fill ph-shopping-bag text-blue-400 text-lg"></i> Riwayat Pembelian
                    </h3>
                    <span class="text-[10px] font-bold tracking-widest uppercase bg-blue-500/10 text-blue-400 border border-blue-500/20 px-3 py-1.5 rounded-xl">{{ $user->orders()->count() }} Total</span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-white/5 bg-white/[0.02]">
                                <th scope="col" class="px-6 py-3 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Order ID & Tanggal</th>
                                <th scope="col" class="px-6 py-3 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Total</th>
                                <th scope="col" class="px-6 py-3 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Status</th>
                                <th scope="col" class="px-6 py-3 text-right text-[10px] font-bold text-slate-500 uppercase tracking-widest">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($user->orders()->latest()->get() as $order)
                                <tr class="transition-colors hover:bg-white/[0.02]">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-black text-white font-mono hover:text-blue-400 transition-colors">
                                            <a href="{{ route('admin.orders.show', $order->id) }}">{{ $order->order_number }}</a>
                                        </div>
                                        <div class="text-xs text-slate-500">{{ $order->created_at->format('d M Y, H:i') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-black text-blue-400">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                                        <div class="text-xs text-slate-500">{{ $order->items->count() }} item</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">{!! $order->status_badge !!}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center px-3 py-1.5 bg-white/5 border border-white/10 rounded-xl text-blue-400 hover:bg-blue-500/10 hover:border-blue-500/30 transition-all font-bold text-[10px] tracking-widest uppercase">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-slate-500 text-sm font-bold text-[11px] tracking-widest uppercase">Belum ada transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- History Request Jasa -->
            <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border">
                <div class="px-6 py-5 border-b border-white/5 bg-gradient-to-r from-white/[0.02] to-transparent flex items-center justify-between">
                    <h3 class="font-bold text-white flex items-center gap-2 font-[Space_Grotesk]">
                        <i class="ph-fill ph-code-block text-purple-400 text-lg"></i> Riwayat Permintaan Jasa
                    </h3>
                    <span class="text-[10px] font-bold tracking-widest uppercase bg-purple-500/10 text-purple-400 border border-purple-500/20 px-3 py-1.5 rounded-xl">{{ $user->serviceRequests()->count() }} Total</span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-white/5 bg-white/[0.02]">
                                <th scope="col" class="px-6 py-3 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Tanggal & Judul</th>
                                <th scope="col" class="px-6 py-3 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Paket Jasa</th>
                                <th scope="col" class="px-6 py-3 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Status</th>
                                <th scope="col" class="px-6 py-3 text-right text-[10px] font-bold text-slate-500 uppercase tracking-widest">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($user->serviceRequests()->latest()->get() as $req)
                                <tr class="transition-colors hover:bg-white/[0.02]">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-bold text-white max-w-[250px] truncate hover:text-purple-400 transition-colors" title="{{ $req->title }}">
                                            <a href="{{ route('admin.service-requests.show', $req->id) }}">{{ $req->title }}</a>
                                        </div>
                                        <div class="text-xs text-slate-500">{{ $req->created_at->format('d M Y') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-[10px] font-bold tracking-widest uppercase text-slate-400 bg-white/5 border border-white/10 px-3 py-1.5 rounded-xl">{{ $req->service->name ?? 'Custom' }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">{!! $req->status_badge !!}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <a href="{{ route('admin.service-requests.show', $req->id) }}" class="inline-flex items-center px-3 py-1.5 bg-white/5 border border-white/10 rounded-xl text-purple-400 hover:bg-purple-500/10 hover:border-purple-500/30 transition-all font-bold text-[10px] tracking-widest uppercase">Proses</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-slate-500 text-[11px] font-bold tracking-widest uppercase">Belum ada request jasa.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
