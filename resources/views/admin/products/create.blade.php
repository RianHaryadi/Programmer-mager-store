@extends('layouts.admin')

@section('header', 'Tambah Template')

@section('content')
<div class="max-w-5xl relative z-10">
    <div class="mb-6">
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center text-sm font-bold tracking-widest uppercase text-slate-500 hover:text-white transition-colors group bg-[#0a0a0a] px-4 py-2 rounded-xl border border-white/5 shadow-inner">
            <i class="ph-bold ph-arrow-left mr-3 group-hover:-translate-x-1 transition-transform"></i> Kembali ke Daftar Produk
        </a>
    </div>

    <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border">
        <div class="px-8 py-6 border-b border-white/5 bg-gradient-to-r from-white/[0.02] to-transparent">
            <h3 class="text-xl font-bold text-white font-[Space_Grotesk]">Form Tambah Produk / Template Baru</h3>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Col (Main Info) -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Name & Category -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Nama Produk <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="block w-full rounded-2xl bg-[#111] border-white/10 text-white placeholder-slate-600 shadow-inner focus:border-blue-500 focus:ring-blue-500/20 sm:text-sm px-5 py-4 transition-colors" placeholder="Contoh: Template Point of Sale PHP">
                            @error('name') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="category_id" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Kategori <span class="text-rose-500">*</span></label>
                            <select name="category_id" id="category_id" required
                                class="block w-full rounded-2xl bg-[#111] border-white/10 text-white shadow-inner focus:border-blue-500 focus:ring-blue-500/20 sm:text-sm px-5 py-4 transition-colors appearance-none cursor-pointer">
                                <option value="" class="bg-[#111]">Pilih Kategori...</option>
                                @foreach(\App\Models\Category::all() as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }} class="bg-[#111]">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Short Description -->
                    <div>
                        <label for="short_description" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Deskripsi Singkat (SEO & Card View) <span class="text-rose-500">*</span></label>
                        <textarea name="short_description" id="short_description" rows="2" required maxlength="255"
                            class="block w-full rounded-2xl bg-[#111] border-white/10 text-white shadow-inner focus:border-blue-500 focus:ring-blue-500/20 sm:text-sm px-5 py-4 transition-colors">{{ old('short_description') }}</textarea>
                        @error('short_description') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <!-- Full Description -->
                    <div>
                        <label for="description" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Deskripsi Lengkap <span class="text-rose-500">*</span></label>
                        <textarea name="description" id="description" rows="8" required
                            class="block w-full rounded-2xl bg-[#111] border-white/10 text-white shadow-inner focus:border-blue-500 focus:ring-blue-500/20 sm:text-sm px-5 py-4 transition-colors p-4">{{ old('description') }}</textarea>
                        <p class="mt-3 text-[10px] text-slate-500 font-bold tracking-widest uppercase pl-1">Penjelasan detail fitur-fitur aplikasi. Support line breaks.</p>
                        @error('description') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    
                    <!-- Included Files (JSON) -->
                    <div>
                        <label for="included_files" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Daftar Isi yang Didapat (Pisahkan dengan Enter)</label>
                        <textarea name="included_files" id="included_files" rows="4"
                            class="block w-full rounded-2xl bg-[#111] border-white/10 text-white placeholder-slate-600 shadow-inner focus:border-blue-500 focus:ring-blue-500/20 sm:text-sm px-5 py-4 transition-colors" placeholder="Contoh:&#10;Full Source Code (.zip)&#10;Database (.sql)&#10;Panduan Instalasi (.pdf)">{{ is_array(old('included_files')) ? implode("\n", old('included_files')) : old('included_files') }}</textarea>
                        @error('included_files') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                    </div>

                </div>

                <!-- Right Col (Images, Pricing, Files) -->
                <div class="lg:col-span-1 space-y-6">
                    
                    <!-- Pricing -->
                    <div class="bg-[#111] p-6 rounded-3xl border border-white/5 shadow-inner">
                        <h4 class="font-bold text-white border-b border-white/5 pb-4 mb-5 flex items-center text-sm font-[Space_Grotesk]"><i class="ph-fill ph-tag text-emerald-400 mr-2 text-lg"></i> Harga Produk</h4>
                        
                        <div class="space-y-5">
                            <div>
                                <label for="price" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Harga Normal <span class="text-rose-500">*</span></label>
                                <div class="relative rounded-2xl shadow-inner bg-[#050505] overflow-hidden border border-white/5 focus-within:border-emerald-500/50 focus-within:ring-1 focus-within:ring-emerald-500/20 transition-all">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4"><span class="text-slate-400 font-bold text-sm">Rp</span></div>
                                    <input type="number" name="price" id="price" value="{{ old('price', 0) }}" required min="0" step="1000" class="block w-full bg-transparent border-0 pl-12 text-white sm:text-sm py-4 focus:ring-0">
                                </div>
                                @error('price') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                            </div>
                            
                            <div>
                                <label for="sale_price" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Harga Diskon (Opsional)</label>
                                <div class="relative rounded-2xl shadow-inner bg-[#050505] overflow-hidden border border-white/5 focus-within:border-emerald-500/50 focus-within:ring-1 focus-within:ring-emerald-500/20 transition-all">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4"><span class="text-slate-400 font-bold text-sm">Rp</span></div>
                                    <input type="number" name="sale_price" id="sale_price" value="{{ old('sale_price') }}" min="0" step="1000" placeholder="0" class="block w-full bg-transparent border-0 pl-12 text-white placeholder-slate-600 sm:text-sm py-4 focus:ring-0">
                                </div>
                                @error('sale_price') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="download_limit" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Limit Download</label>
                                <input type="number" name="download_limit" id="download_limit" value="{{ old('download_limit', 999) }}" min="1" required class="block w-full rounded-2xl bg-[#050505] border-white/5 shadow-inner focus:border-emerald-500 focus:ring-emerald-500/20 sm:text-sm py-4 px-5 text-white transition-colors">
                                <p class="mt-3 text-[10px] font-bold tracking-widest text-slate-500 uppercase pl-1">Berapa kali file bisa didownload.</p>
                                @error('download_limit') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div class="pt-4 space-y-4 border-t border-white/5">
                                <label class="flex items-center cursor-pointer group p-3 bg-[#050505] rounded-2xl border border-white/5 hover:bg-white/5 transition-colors">
                                    <input type="checkbox" name="is_active" value="1" class="sr-only peer" checked>
                                    <div class="relative w-11 h-6 bg-white/10 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 shadow-inner group-hover:bg-white/20 transition-colors"></div>
                                    <span class="ms-3 text-[11px] font-bold tracking-widest uppercase text-slate-400 peer-checked:text-blue-400 transition-colors">Aktif (Tampil)</span>
                                </label>

                                <label class="flex items-center cursor-pointer group p-3 bg-[#050505] rounded-2xl border border-white/5 hover:bg-white/5 transition-colors">
                                    <input type="checkbox" name="is_featured" value="1" class="sr-only peer">
                                    <div class="relative w-11 h-6 bg-white/10 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500 shadow-inner group-hover:bg-white/20 transition-colors"></div>
                                    <span class="ms-3 text-[11px] font-bold tracking-widest uppercase text-slate-400 peer-checked:text-amber-400 transition-colors">Featured</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Images -->
                    <div class="bg-[#111] p-6 rounded-3xl border border-white/5 shadow-inner">
                        <h4 class="font-bold text-white border-b border-white/5 pb-4 mb-5 flex items-center text-sm font-[Space_Grotesk]"><i class="ph-fill ph-image text-purple-400 mr-2 text-lg"></i> Gambar Display</h4>
                        
                        <div class="space-y-5">
                            <div>
                                <label class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Cover Thumbnail <span class="text-rose-500">*</span></label>
                                <input type="file" name="cover_image" accept="image/*" required class="block w-full text-sm text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:tracking-widest file:uppercase file:bg-white/5 file:text-white hover:file:bg-white/10 file:transition-colors bg-[#050505] border border-white/5 rounded-2xl p-2 cursor-pointer shadow-inner focus:outline-none focus:border-purple-500/50">
                                <p class="mt-3 text-[10px] font-bold tracking-widest text-slate-500 uppercase pl-1">Rasio 4:3 (Max 2MB)</p>
                                @error('cover_image') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Gambar Preview (Opsional)</label>
                                <input type="file" name="preview_image" accept="image/*" class="block w-full text-sm text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:tracking-widest file:uppercase file:bg-white/5 file:text-white hover:file:bg-white/10 file:transition-colors bg-[#050505] border border-white/5 rounded-2xl p-2 cursor-pointer shadow-inner focus:outline-none focus:border-purple-500/50">
                                <p class="mt-3 text-[10px] font-bold tracking-widest text-slate-500 uppercase pl-1">Screenshot preview (Max 5MB)</p>
                                @error('preview_image') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Digital Source Files -->
                    <div class="bg-blue-900/10 p-6 rounded-3xl border border-blue-500/20 shadow-inner relative overflow-hidden group">
                        <div class="absolute inset-0 bg-blue-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <h4 class="font-bold text-white border-b border-blue-500/20 pb-4 mb-5 flex items-center text-sm font-[Space_Grotesk] relative z-10"><i class="ph-fill ph-file-zip mr-2 text-blue-400 text-lg"></i> Upload Source Code</h4>
                        
                        <div class="relative z-10">
                            <label class="block text-[10px] font-bold tracking-widest uppercase text-blue-300 mb-3 pl-1">File Produk Digital <span class="text-rose-500">*</span></label>
                            <input type="file" name="product_files[]" multiple required class="block w-full text-sm text-blue-300 file:mr-4 file:py-3 file:px-5 file:rounded-xl file:border-0 file:text-[11px] file:font-bold file:tracking-widest file:uppercase file:bg-blue-600 file:text-white hover:file:bg-blue-500 hover:file:shadow-[0_0_15px_rgba(37,99,235,0.4)] file:transition-all hover:file:-translate-y-0.5 bg-[#050505] border border-blue-500/20 rounded-2xl p-2 cursor-pointer shadow-inner focus:outline-none">
                            <div class="mt-4 bg-blue-500/10 p-4 rounded-2xl border border-blue-500/20">
                                <p class="text-[10px] text-blue-300 font-bold tracking-widest uppercase leading-relaxed flex gap-2">
                                    <i class="ph-fill ph-info text-blue-400 text-lg shrink-0"></i>
                                    <span>Bisa upload >1 file sekaligus. Format ZIP/RAR direkomendasikan. File akan disimpan secara PRIVATE (secure).</span>
                                </p>
                            </div>
                            @error('product_files') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                            @error('product_files.*') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/5 flex justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="inline-flex justify-center items-center rounded-2xl border border-white/10 bg-[#111] py-3.5 px-6 text-[11px] font-bold tracking-widest uppercase text-slate-400 hover:bg-white/5 hover:text-white transition-all shadow-inner">
                    Batal
                </a>
                <button type="submit" class="inline-flex justify-center items-center rounded-2xl border border-transparent bg-blue-600 py-3.5 px-8 text-[11px] font-bold tracking-widest uppercase text-white shadow-[0_0_20px_rgba(37,99,235,0.3)] hover:shadow-[0_0_30px_rgba(37,99,235,0.5)] hover:-translate-y-0.5 focus:outline-none transition-all group">
                    <i class="ph-bold ph-floppy-disk mr-2 text-lg group-hover:rotate-12 transition-transform"></i> Simpan & Upload
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
