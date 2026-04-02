@extends('layouts.admin')

@section('header', 'Edit Paket Jasa')

@section('content')
<div class="max-w-4xl relative z-10">
    <div class="mb-6">
        <a href="{{ route('admin.services.index') }}" class="inline-flex items-center text-sm font-bold tracking-widest uppercase text-slate-500 hover:text-white transition-colors group bg-[#0a0a0a] px-4 py-2 rounded-xl border border-white/5 shadow-inner">
            <i class="ph-bold ph-arrow-left mr-3 group-hover:-translate-x-1 transition-transform"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border">
        <div class="px-8 py-6 border-b border-white/5 bg-gradient-to-r from-white/[0.02] to-transparent">
            <h3 class="text-xl font-bold text-white font-[Space_Grotesk]">Form Edit Paket Jasa: <span class="text-blue-400">{{ $service->name }}</span></h3>
        </div>

        <form action="{{ route('admin.services.update', $service->id) }}" method="POST" class="p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Nama Paket <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $service->name) }}" required
                        class="block w-full rounded-2xl bg-[#111] border-white/10 text-white placeholder-slate-600 shadow-inner focus:border-blue-500 focus:ring-blue-500/20 sm:text-sm px-5 py-4 transition-colors">
                    @error('name') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="description" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Deskripsi Singkat <span class="text-rose-500">*</span></label>
                    <textarea name="description" id="description" rows="3" required
                        class="block w-full rounded-2xl bg-[#111] border-white/10 text-white placeholder-slate-600 shadow-inner focus:border-blue-500 focus:ring-blue-500/20 sm:text-sm px-5 py-4 transition-colors">{{ old('description', $service->description) }}</textarea>
                    @error('description') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                </div>

                <!-- Price & Is Negotiable -->
                <div>
                    <label for="price" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Harga (Mulai dari) <span class="text-rose-500">*</span></label>
                    <div class="relative rounded-2xl shadow-inner bg-[#111] overflow-hidden border border-white/10 focus-within:border-emerald-500/50 focus-within:ring-1 focus-within:ring-emerald-500/20 transition-all">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                            <span class="text-slate-400 font-bold text-sm">Rp</span>
                        </div>
                        <input type="number" name="price" id="price" value="{{ old('price', $service->price) }}" required min="0" step="1000"
                            class="block w-full bg-transparent border-0 pl-12 text-white sm:text-sm py-4 focus:ring-0">
                    </div>
                    @error('price') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                    
                    <label class="flex items-center cursor-pointer group mt-4 p-3 bg-[#111] rounded-2xl border border-white/5 hover:bg-white/5 transition-colors">
                        <input id="is_negotiable" name="is_negotiable" type="checkbox" value="1" {{ old('is_negotiable', $service->is_negotiable) ? 'checked' : '' }} class="h-4 w-4 rounded border-white/20 bg-[#050505] text-emerald-500 focus:ring-emerald-500/20">
                        <label for="is_negotiable" class="ml-3 text-[11px] font-bold tracking-widest uppercase text-slate-400 cursor-pointer">Harga Bisa Nego / Sesuai Kompleksitas</label>
                    </label>
                </div>

                <!-- Badge Color -->
                <div>
                    <label for="badge_color" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Warna Badge <span class="text-rose-500">*</span></label>
                    <select name="badge_color" id="badge_color" required
                        class="block w-full rounded-2xl bg-[#111] border-white/10 text-white shadow-inner focus:border-blue-500 focus:ring-blue-500/20 sm:text-sm px-5 py-4 transition-colors appearance-none cursor-pointer">
                        @php $colors = ['blue', 'indigo', 'purple', 'pink', 'red', 'orange', 'yellow', 'green', 'teal', 'cyan', 'gray']; @endphp
                        @foreach($colors as $color)
                            <option value="{{ $color }}" class="bg-[#111]" {{ old('badge_color', $service->badge_color) == $color ? 'selected' : '' }}>{{ ucfirst($color) }}</option>
                        @endforeach
                    </select>
                    @error('badge_color') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                </div>

                <!-- Delivery Days -->
                <div>
                    <label for="delivery_days" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Estimasi Pengerjaan (Hari)</label>
                    <input type="number" name="delivery_days" id="delivery_days" value="{{ old('delivery_days', $service->delivery_days) }}" min="1"
                        class="block w-full rounded-2xl bg-[#111] border-white/10 text-white placeholder-slate-600 shadow-inner focus:border-blue-500 focus:ring-blue-500/20 sm:text-sm px-5 py-4 transition-colors">
                    @error('delivery_days') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="revisions" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Jumlah Revisi</label>
                    <input type="number" name="revisions" id="revisions" value="{{ old('revisions', $service->revisions) }}" min="0" placeholder="Biarkan kosong jika tidak ada"
                        class="block w-full rounded-2xl bg-[#111] border-white/10 text-white placeholder-slate-600 shadow-inner focus:border-blue-500 focus:ring-blue-500/20 sm:text-sm px-5 py-4 transition-colors">
                    <p class="mt-2 text-[10px] font-bold tracking-widest uppercase text-slate-500 pl-1">Isi 0 untuk "Revisi Unlimited"</p>
                    @error('revisions') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                </div>

                <!-- Features -->
                <div class="md:col-span-2">
                    <label for="features" class="block text-[10px] font-bold tracking-widest uppercase text-slate-500 mb-2 pl-1">Fitur-fitur (Pisahkan dengan Enter)</label>
                    @php
                        $featuresText = old('features');
                        if(!$featuresText && is_array($service->features)) {
                            $featuresText = implode("\n", $service->features);
                        } elseif (is_array($featuresText)) {
                             $featuresText = implode("\n", $featuresText);
                        }
                    @endphp
                    <textarea name="features" id="features" rows="5"
                        class="block w-full rounded-2xl bg-[#111] border-white/10 text-white placeholder-slate-600 shadow-inner focus:border-blue-500 focus:ring-blue-500/20 sm:text-sm px-5 py-4 transition-colors" placeholder="Contoh:&#10;Halaman Company Profile&#10;Admin Panel&#10;Mobile Responsive">{{ $featuresText }}</textarea>
                    <p class="mt-2 text-[10px] font-bold tracking-widest uppercase text-slate-500 pl-1">Masukkan satu fitur per baris.</p>
                    @error('features') <p class="mt-2 text-xs font-bold text-rose-400">{{ $message }}</p> @enderror
                </div>

                <!-- Toggles -->
                <div class="md:col-span-2 border-t border-white/5 pt-6 mt-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="flex items-center cursor-pointer group p-4 bg-[#111] rounded-2xl border border-white/5 hover:bg-white/5 hover:border-emerald-500/30 transition-all shadow-inner">
                        <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }} class="h-5 w-5 rounded border-white/20 bg-[#050505] text-emerald-500 focus:ring-emerald-500/20">
                        <label for="is_active" class="ml-3 font-bold text-[11px] tracking-widest uppercase text-slate-400 cursor-pointer group-hover:text-emerald-400 transition-colors">Aktifkan Paket Ini</label>
                    </label>
                    <label class="flex items-center cursor-pointer group p-4 bg-amber-900/10 rounded-2xl border border-amber-500/20 hover:bg-amber-500/10 transition-all shadow-inner">
                        <input id="is_featured" name="is_featured" type="checkbox" value="1" {{ old('is_featured', $service->is_featured) ? 'checked' : '' }} class="h-5 w-5 rounded border-amber-500/30 bg-[#050505] text-amber-500 focus:ring-amber-500/20">
                        <label for="is_featured" class="ml-3 font-bold text-[11px] tracking-widest uppercase text-amber-600 cursor-pointer group-hover:text-amber-400 transition-colors">Tandai Highlight / Favorit</label>
                    </label>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/5 flex justify-end gap-3">
                <a href="{{ route('admin.services.index') }}" class="inline-flex justify-center items-center rounded-2xl border border-white/10 bg-[#111] py-3.5 px-6 text-[11px] font-bold tracking-widest uppercase text-slate-400 hover:bg-white/5 hover:text-white transition-all shadow-inner">
                    Batal
                </a>
                <button type="submit" class="inline-flex justify-center items-center rounded-2xl border border-transparent bg-blue-600 py-3.5 px-8 text-[11px] font-bold tracking-widest uppercase text-white shadow-[0_0_20px_rgba(37,99,235,0.3)] hover:shadow-[0_0_30px_rgba(37,99,235,0.5)] hover:-translate-y-0.5 focus:outline-none transition-all group">
                    <i class="ph-bold ph-floppy-disk mr-2 text-lg group-hover:rotate-12 transition-transform"></i> Update Paket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
