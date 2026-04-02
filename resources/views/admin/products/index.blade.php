@extends('layouts.admin')

@section('header', 'Kelola Produk & Template')

@section('content')
<div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border relative z-10">
    <div class="px-8 py-6 border-b border-white/5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-gradient-to-r from-white/[0.02] to-transparent">
        <div>
            <h3 class="text-xl font-bold text-white font-[Space_Grotesk]">Daftar Template</h3>
            <p class="text-sm text-slate-400 mt-1">Kelola produk template source code yang dijual.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-xl font-bold text-[11px] tracking-widest uppercase text-white hover:bg-blue-700 shadow-[0_0_20px_rgba(37,99,235,0.4)] hover:-translate-y-0.5 transition-all duration-300 group">
            <i class="ph-bold ph-plus mr-2 text-lg group-hover:rotate-90 transition-transform"></i> Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 mb-2 text-sm text-emerald-400 rounded-xl bg-emerald-500/10 mx-8 mt-6 border border-emerald-500/20 shadow-inner" role="alert">
            <span class="font-bold flex items-center"><i class="ph-fill ph-check-circle mr-2 text-lg"></i> Sukses!</span> {{ session('success') }}
        </div>
    @endif

    <div class="p-8 border-b border-white/5 bg-[#0a0a0a]">
        <!-- Filter Form -->
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." class="w-full rounded-xl bg-[#111] border-white/10 text-white placeholder-slate-600 shadow-inner focus:border-purple-500 focus:ring-purple-500/20 sm:text-sm px-5 py-3 transition-colors">
            </div>
            <div class="w-full sm:w-64">
                <select name="category" class="w-full rounded-xl bg-[#111] border-white/10 text-white shadow-inner focus:border-purple-500 focus:ring-purple-500/20 sm:text-sm px-5 py-3 transition-colors appearance-none cursor-pointer">
                    <option value="" class="bg-[#111]">Semua Kategori</option>
                    @foreach(\App\Models\Category::all() as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }} class="bg-[#111]">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-6 py-3 bg-white/10 border border-white/10 rounded-xl text-white hover:bg-white/20 transition-all font-bold tracking-widest uppercase text-[11px] shadow-inner flex items-center justify-center">Filter</button>
            <a href="{{ route('admin.products.index') }}" class="px-6 py-3 bg-[#111] border border-white/10 rounded-xl text-slate-400 hover:bg-white/5 hover:text-white transition-all font-bold tracking-widest uppercase text-[11px] shadow-inner flex items-center justify-center">Reset</a>
        </form>
    </div>

    <div class="overflow-x-auto custom-scrollbar">
        <table class="min-w-full divide-y divide-white/5">
            <thead class="bg-[#050505]">
                <tr>
                    <th scope="col" class="px-8 py-5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest w-16">No</th>
                    <th scope="col" class="px-8 py-5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Info Produk</th>
                    <th scope="col" class="px-8 py-5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Harga</th>
                    <th scope="col" class="px-8 py-5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Kategori</th>
                    <th scope="col" class="px-8 py-5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">Stats</th>
                    <th scope="col" class="px-8 py-5 text-right text-[10px] font-bold text-slate-500 uppercase tracking-widest w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-[#0a0a0a] divide-y divide-white/5">
                @forelse($products as $index => $product)
                    <tr class="hover:bg-white/[0.02] hover:border-l-2 hover:border-blue-500 border-l-2 border-transparent transition-all">
                        <td class="px-8 py-6 whitespace-nowrap text-sm text-slate-500 font-bold">
                            {{ $products->firstItem() + $index }}
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-5">
                                @if($product->cover_image)
                                    <img src="{{ asset('storage/' . $product->cover_image) }}" class="w-14 h-14 rounded-xl object-cover border border-white/10 shadow-lg" alt="">
                                @else
                                    <div class="w-14 h-14 rounded-xl bg-[#111] flex items-center justify-center text-slate-600 border border-white/10 shadow-inner"><i class="ph-duotone ph-image text-2xl"></i></div>
                                @endif
                                <div>
                                    <div class="font-bold text-white font-[Space_Grotesk] line-clamp-1 max-w-[200px]" title="{{ $product->name }}">{{ $product->name }}</div>
                                    <div class="text-[11px] font-bold uppercase tracking-widest text-slate-500 mt-1.5 flex items-center gap-1.5"><i class="ph-fill ph-file-zip text-blue-400"></i> {{ $product->files->count() }} Files</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap">
                            <div class="text-sm font-bold text-emerald-400 font-[Space_Grotesk]">Rp {{ number_format($product->effective_price, 0, ',', '.') }}</div>
                            @if($product->sale_price)
                                <div class="text-[11px] font-bold text-slate-500 line-through mt-1">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            @endif
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap text-sm text-slate-400">
                            <span class="bg-purple-500/10 text-purple-400 border border-purple-500/20 px-3 py-1 rounded-lg text-[10px] font-bold uppercase tracking-widest shadow-inner">{{ $product->category->name }}</span>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap">
                            <div class="text-[11px] font-bold tracking-widest uppercase text-slate-400 mb-1.5 flex items-center gap-1.5"><i class="ph-fill ph-fire text-amber-500 text-sm"></i> {{ $product->sales }} terjual</div>
                            <div class="text-[11px] font-bold tracking-widest uppercase text-slate-400 flex items-center gap-1.5"><i class="ph-fill ph-star text-yellow-500 text-sm"></i> {{ number_format($product->average_rating, 1) }} ({{ $product->review_count }})</div>
                        </td>
                        <td class="px-8 py-6 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="p-2.5 text-blue-400 bg-blue-500/10 border border-blue-500/20 rounded-xl hover:bg-blue-500/20 transition-colors tooltip shadow-inner" title="Edit">
                                    <i class="ph-bold ph-pencil-simple text-lg"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus produk ini beserta file-filenya?');">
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
                        <td colspan="6" class="px-8 py-16 text-center text-slate-500">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-[#111] rounded-full flex items-center justify-center border border-white/5 text-slate-600 mb-4 shadow-inner"><i class="ph-duotone ph-package text-4xl"></i></div>
                                <p class="text-sm font-bold tracking-wide">Belum ada produk template yang ditambahkan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="px-8 py-6 border-t border-white/5 bg-gradient-to-r from-transparent to-white/[0.02]">
        {{ $products->links() }}
    </div>
</div>
@endsection
