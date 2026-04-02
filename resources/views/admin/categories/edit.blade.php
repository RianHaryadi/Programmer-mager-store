@extends('layouts.admin')

@section('header', 'Edit Kategori')

@section('content')
<div class="max-w-3xl relative z-10">
    <div class="mb-6">
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center text-sm font-bold tracking-widest uppercase text-slate-500 hover:text-white transition-colors group bg-[#0a0a0a] px-4 py-2 rounded-xl border border-white/5 shadow-inner">
            <i class="ph-bold ph-arrow-left mr-3 group-hover:-translate-x-1 transition-transform"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border">
        <div class="px-8 py-6 border-b border-white/5 bg-gradient-to-r from-white/[0.02] to-transparent">
            <h3 class="text-xl font-bold text-white font-[Space_Grotesk]">Form Edit Kategori</h3>
        </div>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="p-8">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Name & Description -->
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="name" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Nama Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required autofocus
                            class="block w-full rounded-2xl bg-[#111] border-white/10 text-white shadow-inner focus:border-blue-500 focus:ring-blue-500/20 sm:text-sm px-5 py-4 transition-colors">
                        @error('name')
                            <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Deskripsi Singkat</label>
                        <textarea name="description" id="description" rows="3"
                            class="block w-full rounded-2xl bg-[#111] border-white/10 text-white shadow-inner focus:border-blue-500 focus:ring-blue-500/20 sm:text-sm px-5 py-4 transition-colors">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Icon -->
                    <div>
                        <label for="icon" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Ikon (Emoji) <span class="text-rose-500">*</span></label>
                        <input type="text" name="icon" id="icon" value="{{ old('icon', $category->icon) }}" required
                            class="block w-full rounded-2xl bg-[#111] border-white/10 text-white text-center text-3xl focus:border-blue-500 focus:ring-blue-500/20 px-5 py-4 transition-colors shadow-inner">
                        <p class="mt-3 text-[10px] text-slate-500 text-center font-bold tracking-widest uppercase">Contoh: 💻, 📱, 🌐</p>
                        @error('icon')
                            <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Sort Order -->
                    <div>
                        <label for="sort_order" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Urutan Tampil</label>
                        <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0" required
                            class="block w-full rounded-2xl bg-[#111] border-white/10 text-white shadow-inner focus:border-blue-500 focus:ring-blue-500/20 sm:text-sm px-5 py-4 transition-colors text-center font-bold">
                        @error('sort_order')
                            <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Is Active -->
                    <div class="flex items-center justify-center pb-2 bg-[#111] rounded-2xl border border-white/5 mt-6 border-white/10">
                        <label class="inline-flex items-center cursor-pointer group">
                            <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ $category->is_active ? 'checked' : '' }}>
                            <div class="relative w-14 h-7 bg-white/10 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-blue-600 shadow-inner group-hover:bg-white/20 transition-colors"></div>
                            <span class="ms-3 text-xs font-bold tracking-widest uppercase text-slate-400 peer-checked:text-blue-400 transition-colors">Aktif</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/5 flex justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}" class="inline-flex justify-center items-center rounded-2xl border border-white/10 bg-[#111] py-3.5 px-6 text-[11px] font-bold tracking-widest uppercase text-slate-400 hover:bg-white/5 hover:text-white transition-all shadow-inner">
                    Batal
                </a>
                <button type="submit" class="inline-flex justify-center items-center rounded-2xl border border-transparent bg-blue-600 py-3.5 px-8 text-[11px] font-bold tracking-widest uppercase text-white shadow-[0_0_20px_rgba(37,99,235,0.3)] hover:shadow-[0_0_30px_rgba(37,99,235,0.5)] hover:-translate-y-0.5 focus:outline-none transition-all group">
                    <i class="ph-bold ph-floppy-disk mr-2 text-lg group-hover:rotate-12 transition-transform"></i> Update Kategori
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
