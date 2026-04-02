@extends('layouts.app')

@section('content')
<div class="bg-[#050505] min-h-screen relative overflow-hidden font-inter text-slate-300 pt-10 pb-20">
    <!-- Grid Pattern Background -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:32px_32px]"></div>
    
    <div class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6 relative z-10">
        
        <!-- Header Bento -->
        <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 p-8 flex flex-col sm:flex-row sm:items-center gap-6 group glow-border relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-purple-500/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
            
            <a href="{{ route('services.index') }}" class="w-14 h-14 rounded-[1.25rem] bg-[#111] hover:bg-white/10 border border-white/10 flex items-center justify-center text-slate-400 hover:text-white transition-all shrink-0 hover:-translate-x-1 shadow-inner z-10">
                <i class="ph-bold ph-arrow-left text-2xl"></i>
            </a>
            <div class="z-10">
                <h1 class="text-3xl font-bold text-white tracking-tight font-space mb-2">Request Custom Development</h1>
                <p class="text-slate-400 font-medium text-sm">Provide detailed specifications about your project. Our experts will review and get back to you shortly.</p>
            </div>
        </div>

        <div class="bg-[#0a0a0a] rounded-[2rem] shadow-2xl border border-white/5 overflow-hidden glow-border relative">
            <div class="absolute inset-0 bg-gradient-to-b from-white/[0.01] to-transparent pointer-events-none"></div>
            
            <div class="p-8 sm:p-12 relative z-10">
                <form action="{{ route('services.request.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Pilihan Paket Bento -->
                    <div class="mb-10">
                        <label for="service_id" class="block text-[10px] font-bold text-slate-500 mb-4 uppercase tracking-widest flex items-center gap-2">
                            <i class="ph-fill ph-tag text-purple-500"></i> Select Plan <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($services as $service)
                                <label class="relative flex cursor-pointer rounded-[1.5rem] border bg-[#050505] p-5 shadow-inner focus:outline-none transition-all duration-300 group 
                                    {{ (old('service_id', isset($selectedService) ? $selectedService->id : null) == $service->id) ? 'border-purple-500/50 bg-purple-500/5 ring-1 ring-purple-500/50' : 'border-white/5 hover:border-white/20 hover:bg-white/5' }}">
                                    <input type="radio" name="service_id" value="{{ $service->id }}" class="sr-only" 
                                        {{ (old('service_id', isset($selectedService) ? $selectedService->id : null) == $service->id) ? 'checked' : '' }} required>
                                    <span class="flex flex-1">
                                        <span class="flex flex-col">
                                            <span class="block text-lg font-bold text-white font-space group-hover:text-purple-400 transition-colors">{{ $service->name }}</span>
                                            <span class="mt-3 inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest bg-[#111] border border-white/10 px-2.5 py-1.5 rounded-lg text-slate-400 w-fit shadow-sm">
                                                @if($service->is_negotiable)
                                                    <i class="ph-duotone ph-chats text-purple-400 text-sm"></i> Est. Cost Negotiable
                                                @else
                                                    <i class="ph-duotone ph-money text-emerald-400 text-sm"></i> Starts at Rp {{ number_format($service->price, 0, ',', '.') }}
                                                @endif
                                            </span>
                                        </span>
                                    </span>
                                    <!-- Check icon for active state -->
                                    <div class="w-6 h-6 rounded-full border flex items-center justify-center shrink-0 ml-4 mt-1 transition-colors {{ (old('service_id', isset($selectedService) ? $selectedService->id : null) == $service->id) ? 'border-purple-500 bg-purple-500 text-white shadow-[0_0_10px_rgba(168,85,247,0.5)]' : 'border-white/10 text-transparent' }}">
                                        <i class="ph-bold ph-check text-xs {{ (old('service_id', isset($selectedService) ? $selectedService->id : null) == $service->id) ? 'opacity-100' : 'opacity-0' }}"></i>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('service_id')
                            <p class="mt-3 text-[11px] font-bold text-red-400 bg-red-500/10 p-2.5 rounded-xl border border-red-500/20 flex gap-2 items-center"><i class="ph-fill ph-warning-circle text-base"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <div class="w-full h-px bg-white/5 mb-10"></div>

                    <div class="grid grid-cols-1 gap-y-8 gap-x-8 sm:grid-cols-2">
                        <!-- Judul/Topik -->
                        <div class="sm:col-span-2">
                            <label for="title" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest flex items-center gap-2">
                                <i class="ph-fill ph-text-t text-purple-500"></i> Project Title <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" required placeholder="e.g., E-Commerce Platform with Real-time Bidding" class="block w-full rounded-[1.25rem] border-2 border-transparent focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-4 transition-all shadow-inner outline-none placeholder:text-slate-600">
                            <p class="mt-2 text-[11px] font-bold text-slate-600">Give your project a clear and concise name.</p>
                            @error('title')
                                <p class="mt-2 text-xs font-bold text-red-400 flex items-center gap-1.5"><i class="ph-fill ph-warning-circle"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Deskripsi -->
                        <div class="sm:col-span-2">
                            <label for="description" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest flex items-center gap-2">
                                <i class="ph-fill ph-list-dashes text-purple-500"></i> Project Description & Requirements <span class="text-red-500">*</span>
                            </label>
                            <textarea id="description" name="description" rows="6" required placeholder="Describe the core functionality, target audience, preferred tech stack, and any specific requirements here..." class="block w-full rounded-[1.25rem] border-2 border-transparent focus:bg-[#111] focus:border-purple-500 focus:ring-0 sm:text-base font-medium bg-[#050505] text-white px-5 py-4 transition-all shadow-inner resize-none outline-none placeholder:text-slate-600">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-2 text-xs font-bold text-red-400 flex items-center gap-1.5"><i class="ph-fill ph-warning-circle"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Harga Estimasi / Budget -->
                        <div>
                            <label for="budget" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest flex items-center gap-2">
                                <i class="ph-fill ph-wallet text-emerald-500"></i> Estimated Budget (Optional)
                            </label>
                            <div class="relative rounded-[1.25rem] shadow-inner overflow-hidden bg-[#050505] border-2 border-transparent focus-within:border-emerald-500 focus-within:bg-[#111] transition-all">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-5">
                                    <span class="text-slate-500 font-bold">Rp</span>
                                </div>
                                <input type="number" name="budget" id="budget" value="{{ old('budget') }}" class="block w-full border-none bg-transparent focus:ring-0 sm:text-base font-bold pl-12 pr-5 py-4 text-white outline-none placeholder:text-slate-600" placeholder="0">
                            </div>
                            <p class="mt-2 text-[11px] font-bold text-slate-600">Let us know if you have a budget constraint.</p>
                            @error('budget')
                                <p class="mt-2 text-xs font-bold text-red-400 flex items-center gap-1.5"><i class="ph-fill ph-warning-circle"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Deadline -->
                        <div>
                            <label for="deadline" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest flex items-center gap-2">
                                <i class="ph-fill ph-calendar text-rose-500"></i> Target Deadline (Optional)
                            </label>
                            <input type="date" name="deadline" id="deadline" value="{{ old('deadline') }}" class="block w-full rounded-[1.25rem] border-2 border-transparent focus:bg-[#111] focus:border-rose-500 focus:ring-0 sm:text-base font-bold text-white bg-[#050505] px-5 py-4 transition-all shadow-inner outline-none appearance-none" style="color-scheme: dark;">
                            <p class="mt-2 text-[11px] font-bold text-slate-600">When do you need this completed?</p>
                            @error('deadline')
                                <p class="mt-2 text-xs font-bold text-red-400 flex items-center gap-1.5"><i class="ph-fill ph-warning-circle"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <!-- File Reference -->
                        <div class="sm:col-span-2">
                            <label for="reference_file" class="block text-[10px] font-bold text-slate-500 mb-2 uppercase tracking-widest flex items-center gap-2">
                                <i class="ph-fill ph-file-zip text-blue-500"></i> Reference Attachments (Optional)
                            </label>
                            
                            <label class="block relative group cursor-pointer w-full mt-2">
                                <input id="reference_file" type="file" name="reference_file" accept=".pdf,.doc,.docx,.zip" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                    onchange="document.getElementById('file-name').classList.remove('hidden'); document.getElementById('file-name-text').textContent = this.files[0] ? this.files[0].name : ''; document.getElementById('upload-placeholder').classList.toggle('hidden', !!this.files[0]);">
                                
                                <div class="w-full bg-[#050505] border-2 border-dashed border-white/10 group-hover:border-blue-500/50 group-hover:bg-blue-500/5 rounded-[1.5rem] p-8 flex flex-col items-center justify-center transition-all inline-block h-48 overflow-hidden text-center shadow-inner relative">
                                    <div class="absolute inset-0 bg-gradient-to-t from-blue-500/[0.02] to-transparent pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                    <div id="upload-placeholder" class="flex flex-col items-center relative z-10">
                                        <div class="w-16 h-16 bg-[#111] border border-white/10 rounded-full flex items-center justify-center shadow-inner mb-4 group-hover:scale-110 transition-transform">
                                            <i class="ph-duotone ph-upload-simple text-3xl text-slate-400 group-hover:text-blue-400 transition-colors"></i>
                                        </div>
                                        <p class="text-sm font-bold text-slate-400 group-hover:text-blue-300 transition-colors mb-1">Click or drag PDF/DOC/ZIP files here</p>
                                        <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest">Max 5MB file size</p>
                                    </div>
                                    
                                    <div id="file-name" class="hidden flex-col items-center w-full relative z-10">
                                        <div class="w-16 h-16 bg-blue-500/10 rounded-[1rem] flex items-center justify-center text-blue-400 text-3xl mb-3 border border-blue-500/20 shadow-inner">
                                            <i class="ph-fill ph-file-text"></i>
                                        </div>
                                        <span id="file-name-text" class="text-sm font-bold text-white truncate max-w-[80%] px-4"></span>
                                        <span class="text-[10px] font-bold text-blue-400 uppercase tracking-widest mt-2 cursor-pointer hover:text-blue-300 transition-colors">Change File</span>
                                    </div>
                                </div>
                            </label>
                            
                            <p class="mt-4 text-[11px] font-bold text-amber-500/80 bg-amber-500/10 p-3.5 rounded-xl border border-amber-500/20 flex gap-3 shadow-inner items-start">
                                <i class="ph-fill ph-info text-amber-400 text-lg shrink-0"></i>
                                <span class="pt-0.5">Feel free to attach architecture diagrams, initial mockups, API specifications, or detailed project briefs to help us estimate precisely.</span>
                            </p>
                            @error('reference_file')
                                <p class="mt-2 text-xs font-bold text-red-400 flex items-center gap-1.5"><i class="ph-fill ph-warning-circle"></i> {{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-12 pt-8 border-t border-white/5 flex flex-col">
                        <button type="submit" class="w-full inline-flex justify-center items-center rounded-xl border border-white/10 bg-white hover:bg-gray-200 py-4 px-8 text-sm font-bold text-black shadow-[0_5px_15px_rgba(255,255,255,0.1)] focus:outline-none transition-all active:scale-[0.98] hover:-translate-y-0.5 gap-2 group">
                            Submit Request <i class="ph-bold ph-paper-plane-right text-lg group-hover:-translate-y-0.5 group-hover:translate-x-0.5 transition-transform"></i>
                        </button>
                        <p class="text-center text-[10px] font-bold text-slate-600 uppercase tracking-widest mt-5 flex items-center justify-center gap-1.5"><i class="ph-fill ph-lock-key"></i> Your project details are securely encrypted</p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
