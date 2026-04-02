@extends('layouts.admin')

@section('header', 'Kelola Kategori')

@section('content')
<div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border relative z-10">
    <div class="px-8 py-6 border-b border-white/5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-gradient-to-r from-white/[0.02] to-transparent">
        <div>
            <h3 class="text-xl font-bold text-white font-[Space_Grotesk]">Daftar Kategori</h3>
            <p class="text-sm text-slate-400 mt-1">Kelola kategori produk template yang tersedia.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-xl font-bold text-[11px] tracking-widest uppercase text-white hover:bg-blue-700 hover:shadow-[0_0_20px_rgba(37,99,235,0.4)] hover:-translate-y-0.5 focus:outline-none transition-all duration-300 shadow-inner group">
            <i class="ph-bold ph-plus mr-2 text-lg group-hover:rotate-90 transition-transform"></i> Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 mb-2 text-sm text-emerald-400 rounded-xl bg-emerald-500/10 mx-8 mt-6 border border-emerald-500/20 shadow-inner" role="alert">
            <span class="font-bold flex items-center"><i class="ph-fill ph-check-circle mr-2 text-lg"></i> Sukses!</span> {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto custom-scrollbar">
        <table class="min-w-full divide-y divide-white/5">
            <thead class="bg-[#050505]">
                <tr>
                    <th scope="col" class="px-8 py-5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest w-16">No</th>
                    <th scope="col" class="px-8 py-5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Ikon</th>
                    <th scope="col" class="px-8 py-5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Nama Kategori</th>
                    <th scope="col" class="px-8 py-5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Slug</th>
                    <th scope="col" class="px-8 py-5 text-right text-[10px] font-bold text-slate-500 uppercase tracking-widest w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-[#0a0a0a] divide-y divide-white/5">
                @forelse($categories as $index => $category)
                    <tr class="hover:bg-white/[0.02] hover:border-l-2 hover:border-blue-500 border-l-2 border-transparent transition-all">
                        <td class="px-8 py-6 whitespace-nowrap text-sm text-slate-500 font-bold">
                            {{ $categories->firstItem() + $index }}
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap text-2xl">
                            <span class="inline-flex w-12 h-12 bg-[#111] border border-white/5 rounded-2xl items-center justify-center shadow-inner">{{ $category->icon }}</span>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap">
                            <div class="text-sm font-bold text-white font-[Space_Grotesk]">{{ $category->name }}</div>
                            <div class="text-[10px] uppercase tracking-widest {{ $category->is_active ? 'text-emerald-400' : 'text-slate-500' }} mt-1 font-bold">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap text-sm text-slate-400 font-mono text-[11px]">
                            {{ $category->slug }}
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="p-2.5 text-blue-400 bg-blue-500/10 border border-blue-500/20 rounded-xl hover:bg-blue-500/20 transition-colors tooltip shadow-inner" title="Edit">
                                    <i class="ph-bold ph-pencil-simple text-lg"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Semua produk yang terkait juga akan menjadi non-kategori.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2.5 text-rose-400 bg-rose-500/10 border border-rose-500/20 rounded-xl hover:bg-rose-500/20 transition-colors tooltip shadow-inner" title="Hapus">
                                        <i class="ph-bold ph-trash text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-8 py-16 text-center text-slate-500">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-[#111] rounded-full border border-white/5 flex items-center justify-center text-slate-600 mb-4 shadow-inner">
                                    <i class="ph-duotone ph-folder text-4xl"></i>
                                </div>
                                <p class="text-sm font-bold tracking-wide">Belum ada kategori yang ditambahkan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="px-8 py-6 border-t border-white/5 bg-gradient-to-r from-transparent to-white/[0.02]">
        {{ $categories->links() }}
    </div>
</div>
@endsection
