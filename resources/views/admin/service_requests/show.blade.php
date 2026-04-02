@extends('layouts.admin')

@section('header', 'Detail Permintaan Jasa')

@section('content')
<div class="max-w-6xl relative z-10">
    <div class="mb-6">
        <a href="{{ route('admin.service-requests.index') }}" class="inline-flex items-center text-sm font-bold tracking-widest uppercase text-slate-500 hover:text-white transition-colors group bg-[#0a0a0a] px-4 py-2 rounded-xl border border-white/5 shadow-inner">
            <i class="ph-bold ph-arrow-left mr-3 group-hover:-translate-x-1 transition-transform"></i> Kembali ke Daftar Request
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 mb-6 text-sm text-emerald-400 rounded-xl bg-emerald-500/10 border border-emerald-500/20 shadow-inner" role="alert">
            <span class="font-bold flex items-center"><i class="ph-fill ph-check-circle mr-2 text-lg"></i> Sukses!</span> {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        
        <!-- Left Col: Request Brief -->
        <div class="xl:col-span-2 space-y-8">
            <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border">
                <div class="px-8 py-6 border-b border-white/5 bg-gradient-to-r from-white/[0.02] to-transparent flex justify-between items-center">
                    <h2 class="text-xl font-bold text-white font-[Space_Grotesk]">{{ $request->title }}</h2>
                    {!! str_replace('bg-', 'bg-', $request->status_badge) !!}
                </div>
                
                <div class="p-8">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                        <div class="bg-[#111] p-5 rounded-2xl border border-white/5 shadow-inner">
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2"><i class="ph-duotone ph-package text-slate-400 mr-1"></i> Paket Jasa</span>
                            <span class="font-bold text-blue-400">{{ $request->service->name ?? 'Custom / Dihapus' }}</span>
                        </div>
                        <div class="bg-[#111] p-5 rounded-2xl border border-white/5 shadow-inner">
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2"><i class="ph-duotone ph-money text-slate-400 mr-1"></i> Budget</span>
                            <span class="font-bold text-emerald-400">{{ $request->budget ? 'Rp ' . number_format($request->budget, 0, ',', '.') : 'Tanya / Nego' }}</span>
                        </div>
                        <div class="bg-[#111] p-5 rounded-2xl border border-white/5 shadow-inner">
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2"><i class="ph-duotone ph-clock text-slate-400 mr-1"></i> Deadline</span>
                            <span class="font-bold text-rose-400">{{ $request->deadline ? \Carbon\Carbon::parse($request->deadline)->format('d M Y') : 'Fleksibel' }}</span>
                        </div>
                        <div class="bg-[#111] p-5 rounded-2xl border border-white/5 shadow-inner">
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2"><i class="ph-duotone ph-calendar-blank text-slate-400 mr-1"></i> Tgl Request</span>
                            <span class="font-bold text-white">{{ $request->created_at->format('d M Y') }}</span>
                        </div>
                    </div>

                    <div class="mb-8 relative">
                        <h3 class="text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-3 ml-1">Deskripsi Detail Kebutuhan</h3>
                        <div class="prose max-w-none text-slate-300 text-sm leading-relaxed bg-[#111] p-6 rounded-2xl border border-white/5 shadow-inner whitespace-pre-line relative z-10">
                            <div class="absolute top-2 right-2 text-white/5 text-6xl font-[Space_Grotesk] pointer-events-none">"</div>
                            {{ $request->description }}
                        </div>
                    </div>

                    @if($request->reference_file_path)
                    <div>
                        <h3 class="text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-3 ml-1">Lampiran Referensi</h3>
                        <a href="{{ asset('storage/' . $request->reference_file_path) }}" target="_blank" class="inline-flex items-center justify-between w-full sm:w-auto px-6 py-4 bg-purple-500/10 text-purple-400 rounded-2xl border border-purple-500/20 hover:bg-purple-500/20 transition-all shadow-inner group">
                            <div class="flex items-center gap-3 font-bold uppercase tracking-widest text-[11px]">
                                <i class="ph-duotone ph-file-arrow-down text-2xl group-hover:-translate-y-1 transition-transform"></i>
                                Download File Referensi
                            </div>
                        </a>
                        <p class="text-[10px] text-slate-500 mt-2 ml-1">Format file tergantung dari upload customer.</p>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Update Status & Admin Notes Form -->
            <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 relative overflow-hidden glow-border">
                <div class="absolute top-0 left-0 w-2 h-full bg-blue-500 shadow-[0_0_15px_rgba(59,130,246,0.5)]"></div>
                <div class="px-8 py-6 border-b border-white/5 bg-gradient-to-r from-white/[0.02] to-transparent">
                    <h3 class="font-bold text-white font-[Space_Grotesk] flex items-center gap-2"><i class="ph-duotone ph-chat-circle-dots text-blue-400 text-xl"></i> Update Progress & Catatan Admin</h3>
                </div>
                
                <form action="{{ route('admin.service-requests.update', $request->id) }}" method="POST" class="p-8">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-8">
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-4 ml-1">Ubah Status Pengerjaan</label>
                        <div class="flex flex-wrap gap-4">
                            <label class="cursor-pointer relative group">
                                <input type="radio" name="status" value="pending" class="peer sr-only" {{ $request->status == 'pending' ? 'checked' : '' }}>
                                <div class="px-5 py-3 rounded-2xl border-2 border-white/5 bg-[#111] peer-checked:border-yellow-500/50 peer-checked:bg-yellow-500/10 peer-checked:text-yellow-400 text-slate-500 font-bold text-xs uppercase tracking-widest transition-all flex items-center gap-2 shadow-inner group-hover:border-white/20">
                                    <i class="ph-bold ph-hourglass-high"></i> Pending
                                </div>
                            </label>
                            
                            <label class="cursor-pointer relative group">
                                <input type="radio" name="status" value="reviewing" class="peer sr-only" {{ $request->status == 'reviewing' ? 'checked' : '' }}>
                                <div class="px-5 py-3 rounded-2xl border-2 border-white/5 bg-[#111] peer-checked:border-blue-500/50 peer-checked:bg-blue-500/10 peer-checked:text-blue-400 text-slate-500 font-bold text-xs uppercase tracking-widest transition-all flex items-center gap-2 shadow-inner group-hover:border-white/20">
                                    <i class="ph-bold ph-magnifying-glass"></i> Reviewing
                                </div>
                            </label>

                            <label class="cursor-pointer relative group">
                                <input type="radio" name="status" value="in_progress" class="peer sr-only" {{ $request->status == 'in_progress' ? 'checked' : '' }}>
                                <div class="px-5 py-3 rounded-2xl border-2 border-white/5 bg-[#111] peer-checked:border-purple-500/50 peer-checked:bg-purple-500/10 peer-checked:text-purple-400 text-slate-500 font-bold text-xs uppercase tracking-widest transition-all flex items-center gap-2 shadow-inner group-hover:border-white/20">
                                    <i class="ph-bold ph-wrench"></i> In Progress
                                </div>
                            </label>
                            
                            <label class="cursor-pointer relative group">
                                <input type="radio" name="status" value="completed" class="peer sr-only" {{ $request->status == 'completed' ? 'checked' : '' }}>
                                <div class="px-5 py-3 rounded-2xl border-2 border-white/5 bg-[#111] peer-checked:border-emerald-500/50 peer-checked:bg-emerald-500/10 peer-checked:text-emerald-400 text-slate-500 font-bold text-xs uppercase tracking-widest transition-all flex items-center gap-2 shadow-inner group-hover:border-white/20">
                                    <i class="ph-bold ph-check-circle"></i> Selesai
                                </div>
                            </label>
                            
                            <label class="cursor-pointer relative group">
                                <input type="radio" name="status" value="cancelled" class="peer sr-only" {{ $request->status == 'cancelled' ? 'checked' : '' }}>
                                <div class="px-5 py-3 rounded-2xl border-2 border-white/5 bg-[#111] peer-checked:border-rose-500/50 peer-checked:bg-rose-500/10 peer-checked:text-rose-400 text-slate-500 font-bold text-xs uppercase tracking-widest transition-all flex items-center gap-2 shadow-inner group-hover:border-white/20">
                                    <i class="ph-bold ph-x-circle"></i> Batal
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-8">
                        <label for="admin_notes" class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-3 ml-1">Tinggalkan Pesan/Catatan</label>
                        <textarea name="admin_notes" id="admin_notes" rows="4" class="block w-full rounded-2xl bg-[#111] border-white/10 text-white placeholder-slate-600 shadow-inner focus:border-blue-500 focus:ring-blue-500/30 sm:text-sm px-5 py-4 transition-colors font-medium" placeholder="Contoh: Kami butuh akses cPanel Anda / File desain sudah kami terima.">{{ old('admin_notes', $request->admin_notes) }}</textarea>
                        <p class="mt-3 text-[10px] text-slate-500 tracking-wider flex items-center gap-1"><i class="ph-duotone ph-info text-blue-400 text-sm"></i> Catatan ini akan dikirim via Email ke Customer otomatis.</p>
                    </div>
                    
                    <div class="flex justify-end pt-2">
                        <button type="submit" class="inline-flex justify-center items-center rounded-2xl border border-transparent bg-blue-600 py-3.5 px-8 text-xs font-bold uppercase tracking-widest text-white shadow-[0_0_20px_rgba(37,99,235,0.3)] hover:shadow-[0_0_30px_rgba(37,99,235,0.5)] hover:-translate-y-0.5 focus:outline-none transition-all gap-2 group">
                            <i class="ph-bold ph-floppy-disk text-lg group-hover:rotate-12 transition-transform"></i> Update & Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Right Col: Customer Profile -->
        <div class="xl:col-span-1 space-y-8">
            <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden sticky top-24 glow-border">
                <div class="px-8 py-6 border-b border-white/5 bg-gradient-to-r from-white/[0.02] to-transparent">
                    <h3 class="font-bold text-white font-[Space_Grotesk] flex items-center gap-2"><i class="ph-duotone ph-user text-emerald-400 text-xl"></i> Profil Pemesan</h3>
                </div>
                <div class="p-8">
                    <div class="text-center mb-8 relative">
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-32 h-32 bg-emerald-500/10 rounded-full blur-[40px] pointer-events-none"></div>
                        <div class="w-24 h-24 rounded-[2rem] bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-[Space_Grotesk] font-bold text-4xl mx-auto shadow-inner border border-emerald-500/20 relative z-10 transition-transform hover:scale-105 duration-500">
                            {{ substr($request->user->name, 0, 1) }}
                        </div>
                        <h4 class="font-bold text-xl text-white mt-5 font-[Space_Grotesk]">{{ $request->user->name }}</h4>
                        <p class="text-[10px] uppercase tracking-widest text-slate-500 mt-1 font-bold">{{ $request->user->role == 'admin' ? 'Administrator' : 'Customer' }}</p>
                    </div>
                    
                    <div class="space-y-5 pt-6 border-t border-white/5">
                        <div class="bg-[#111] p-4 rounded-2xl border border-white/5 shadow-inner">
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 flex justify-between items-center">
                                <span><i class="ph-bold ph-envelope-simple"></i> Email</span>
                                <a href="mailto:{{ $request->user->email }}" class="text-emerald-400 hover:text-emerald-300 transition-colors bg-emerald-500/10 px-2 py-0.5 rounded border border-emerald-500/20">Kirim Email</a>
                            </span>
                            <span class="text-sm font-bold text-white block truncate">{{ $request->user->email }}</span>
                        </div>
                        
                        <div class="bg-[#111] p-4 rounded-2xl border border-white/5 shadow-inner">
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 flex justify-between items-center">
                                <span><i class="ph-bold ph-phone"></i> WhatsApp</span>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $request->user->phone) }}" target="_blank" class="text-green-400 hover:text-green-300 transition-colors bg-green-500/10 px-2 py-0.5 rounded border border-green-500/20 flex items-center gap-1"><i class="ph-bold ph-whatsapp-logo"></i> Chat</a>
                            </span>
                            <span class="text-sm font-bold text-white block">{{ $request->user->phone ?? 'Belum diset' }}</span>
                        </div>
                        
                        <div class="pt-2">
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-3 ml-1 text-center">Riwayat Transaksi</span>
                            <div class="grid grid-cols-2 gap-3">
                                <span class="text-xs font-bold text-blue-400 bg-blue-500/10 py-3 rounded-2xl border border-blue-500/20 text-center shadow-inner flex flex-col items-center justify-center gap-1" title="Total Order Template">
                                    <span class="text-xl font-[Space_Grotesk]">{{ $request->user->orders()->count() }}</span>
                                    <span class="text-[9px] uppercase tracking-widest opacity-80">Pesanan</span>
                                </span>
                                <span class="text-xs font-bold text-purple-400 bg-purple-500/10 py-3 rounded-2xl border border-purple-500/20 text-center shadow-inner flex flex-col items-center justify-center gap-1" title="Total Request Jasa">
                                    <span class="text-xl font-[Space_Grotesk]">{{ $request->user->serviceRequests()->count() }}</span>
                                    <span class="text-[9px] uppercase tracking-widest opacity-80">Request</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
