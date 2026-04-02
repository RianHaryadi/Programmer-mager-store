@extends('layouts.app')

@section('content')
<!-- Full Dark Mode Layout inspired by Linear & Vercel -->
<div class="bg-[#050505] min-h-screen relative overflow-hidden font-inter text-slate-300 pt-10 pb-20">
    
    <!-- Background mesh gradient & noise -->
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-[0.2] mix-blend-color-dodge pointer-events-none"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#111] via-[#050505] to-[#050505] -z-10"></div>
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-purple-600/10 blur-[120px] rounded-full pointer-events-none translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute top-80 left-0 w-[400px] h-[400px] bg-blue-600/10 blur-[100px] rounded-full pointer-events-none -translate-x-1/2"></div>

    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Page Header Bento -->
        <div class="bg-[#0a0a0a] rounded-[2rem] p-10 md:p-16 mb-12 relative overflow-hidden shadow-2xl border border-white/5 flex flex-col md:flex-row items-center justify-between group glow-border transition-all duration-500">
            <div class="absolute inset-0 bg-gradient-to-br from-purple-500/[0.03] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
            
            <div class="absolute -left-20 -bottom-20 opacity-[0.05]">
                <i class="ph-duotone ph-storefront text-[400px] text-slate-500 group-hover:-rotate-12 group-hover:scale-110 transition-transform duration-700"></i>
            </div>
            
            <!-- Animated glowing orb -->
            <div class="absolute -bottom-32 right-10 w-96 h-96 bg-purple-600/20 blur-[100px] rounded-full group-hover:bg-purple-500/30 transition-colors duration-700 pointer-events-none"></div>
            
            <div class="relative z-10 md:w-3/4 mb-6 md:mb-0">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-slate-300 text-[10px] font-bold uppercase tracking-widest mb-6 backdrop-blur-md shadow-lg">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.8)]"></span>
                    TEMPLATE STORE
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-[4.5rem] font-bold text-white tracking-tighter font-space mb-6 leading-[1.05]">
                    Premium Elements <br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 via-indigo-400 to-blue-400 pb-2 inline-block">Ready to Ship</span>
                </h1>
                <p class="text-slate-400 text-lg font-medium leading-relaxed max-w-2xl">
                    Download production-ready templates, UI kits, and boilerplates designed for modern web applications. Start building immediately without configuring from scratch.
                </p>
            </div>
            
            <div class="relative z-10 hidden md:flex items-center justify-center opacity-40 group-hover:opacity-100 transition-opacity duration-500 w-40 h-40 bg-white/5 border border-white/10 rounded-[2rem] shadow-inner group-hover:border-purple-500/30">
                <i class="ph-duotone ph-shopping-bag text-[80px] text-purple-400 group-hover:-translate-y-2 transition-transform duration-500 drop-shadow-[0_0_15px_rgba(168,85,247,0.4)]"></i>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Sidebar Filter Bento -->
            <aside class="w-full lg:w-[320px] shrink-0">
                <div class="sticky top-28">
                    <form action="{{ route('shop.index') }}" method="GET" class="bg-[#0a0a0a] border border-white/5 p-8 rounded-[2rem] shadow-xl relative overflow-hidden group glow-border transition-all">
                        <div class="absolute inset-0 bg-gradient-to-b from-white/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                        
                        <h3 class="font-bold font-space text-xl mb-8 flex items-center gap-3 text-white relative z-10">
                            <div class="w-10 h-10 bg-white/5 rounded-[1rem] flex items-center justify-center border border-white/10 shadow-inner group-hover:border-purple-500/30 transition-colors">
                                <i class="ph-duotone ph-faders text-lg text-purple-400"></i>
                            </div>
                            Advanced Filters
                        </h3>

                        <!-- Search -->
                        <div class="mb-8 relative z-10">
                            <label for="search" class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-3">Search Elements</label>
                            <div class="relative">
                                <input type="text" name="search" id="search" value="{{ request('search') }}" class="block w-full rounded-xl border border-white/10 bg-white/5 focus:bg-[#111] py-3 pl-11 focus:border-purple-500 focus:ring-1 focus:ring-purple-500/50 transition-all font-medium text-sm text-white shadow-inner placeholder:text-slate-600 outline-none" placeholder="Find templates...">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pt-[1px] pointer-events-none">
                                    <i class="ph-bold ph-magnifying-glass text-slate-500 text-lg"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Category Filter -->
                        <div class="mb-8 relative z-10">
                            <label class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-3">Categories</label>
                            <div class="space-y-2 max-h-[300px] overflow-y-auto pr-2 custom-scrollbar">
                                <a href="{{ route('shop.index', array_merge(request()->except('category', 'page'))) }}" class="block p-3 rounded-xl text-sm transition-all {{ !request('category') ? 'bg-white/10 text-white font-semibold border border-white/20' : 'bg-transparent text-slate-400 font-medium hover:bg-white/5 hover:text-slate-300 border border-transparent' }}">
                                    <div class="flex items-center gap-3">
                                        <i class="ph-duotone ph-squares-four text-lg"></i> All Categories
                                    </div>
                                </a>
                                @foreach($categories as $category)
                                    <a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}" class="block p-3 rounded-xl text-sm transition-all {{ request('category') === $category->slug ? 'bg-purple-500/20 text-purple-400 font-semibold border border-purple-500/30' : 'bg-transparent text-slate-400 font-medium hover:bg-white/5 hover:text-slate-300 border border-transparent' }}">
                                        <div class="flex items-center gap-3">
                                            <span class="text-lg opacity-80">{{ $category->icon }}</span> {{ $category->name }}
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Sort By -->
                        <div class="mb-8 relative z-10">
                            <label for="sort" class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-3">Sort By</label>
                            <div class="relative">
                                <select name="sort" id="sort" class="block w-full appearance-none rounded-xl border border-white/10 bg-white/5 focus:bg-[#111] py-3 pl-4 pr-10 font-medium text-sm text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500/50 cursor-pointer shadow-inner transition-all outline-none" onchange="this.form.submit()">
                                    <option value="newest" class="bg-[#111] text-white" {{ request('sort') == 'newest' ? 'selected' : '' }}>Latest Releases</option>
                                    <option value="price_asc" class="bg-[#111] text-white" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_desc" class="bg-[#111] text-white" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                                    <option value="popular" class="bg-[#111] text-white" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                    <i class="ph-bold ph-caret-down text-slate-500"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Reset Filters -->
                        @if(request()->anyFilled(['search', 'category', 'sort']))
                        <a href="{{ route('shop.index') }}" class="w-full flex justify-center py-3 px-4 border border-red-500/20 rounded-xl shadow-inner text-sm font-semibold text-red-400 bg-red-500/5 hover:bg-red-500/10 hover:border-red-500/30 mt-4 transition-all relative z-10 group">
                            <i class="ph-duotone ph-trash mr-2"></i> Clear Filters
                        </a>
                        @endif
                    </form>
                </div>
            </aside>

            <!-- Product Grid -->
            <div class="flex-1">
                @if($products->isEmpty())
                    <!-- Empty State Bento -->
                    <div class="bg-[#0a0a0a] rounded-[2rem] p-16 text-center shadow-xl border border-white/5 flex flex-col items-center justify-center min-h-[500px] relative overflow-hidden group glow-border">
                        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-[0.05] pointer-events-none"></div>
                        <div class="w-32 h-32 bg-[#111] border border-white/5 text-slate-600 rounded-[1.5rem] flex items-center justify-center mb-8 shadow-inner group-hover:scale-110 group-hover:rotate-3 transition-transform duration-500 group-hover:border-white/10">
                            <i class="ph-duotone ph-ghost text-[60px]"></i>
                        </div>
                        <h3 class="text-3xl font-bold font-space text-white mb-4 tracking-tight">No Results Found</h3>
                        <p class="text-slate-400 text-base max-w-sm mx-auto font-medium">We couldn't find any templates matching your filters. Try adjusting your search criteria.</p>
                        <a href="{{ route('shop.index') }}" class="mt-8 px-6 py-3 bg-white text-black font-semibold rounded-full hover:bg-gray-200 transition-all hover:scale-105 shadow-[0_5px_15px_rgba(255,255,255,0.1)]">
                            Reset Filters <i class="ph-bold ph-arrow-counter-clockwise ml-1"></i>
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <div class="group relative rounded-[2rem] bg-[#0c0c0c] border border-white/5 hover:border-white/10 transition-all duration-500 flex flex-col overflow-hidden hover:-translate-y-2 shadow-xl hover:shadow-[0_20px_40px_-15px_rgba(168,85,247,0.15)] glow-border">
                                <!-- Image Container -->
                                <div class="aspect-[4/3] bg-[#050505] relative overflow-hidden border-b border-white/5 p-2">
                                    <div class="w-full h-full rounded-[1.5rem] overflow-hidden relative">
                                        @if($product->cover_image)
                                            <img src="{{ asset('storage/' . $product->cover_image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-[#0a0a0a] border border-white/5">
                                                <i class="ph-duotone ph-code text-5xl text-slate-600 group-hover:scale-110 transition-transform duration-500"></i>
                                            </div>
                                        @endif
                                        <div class="absolute inset-0 bg-gradient-to-t from-[#0a0a0a] via-transparent to-transparent opacity-80 z-10"></div>
                                    </div>
                                    
                                    <!-- Badges -->
                                    <div class="absolute top-5 left-5 z-20 flex gap-2">
                                        <span class="px-3 py-1 bg-[#111]/80 backdrop-blur-md rounded-full text-[10px] uppercase tracking-widest font-bold text-slate-300 border border-white/10 shadow-sm">
                                            {{ $product->category->name }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Card Content -->
                                <div class="p-6 flex flex-col flex-1 bg-gradient-to-b from-[#0c0c0c] to-[#050505]">
                                    <h3 class="text-xl font-space font-bold text-white mb-2 line-clamp-2 group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r group-hover:from-white group-hover:to-slate-400 transition-colors leading-snug">
                                        <a href="{{ route('shop.show', $product->slug) }}">{{ $product->name }}</a>
                                    </h3>
                                    
                                    <div class="flex items-center gap-1.5 mb-6">
                                        <div class="flex text-purple-400 text-[11px]">
                                            <i class="ph-fill ph-star"></i>
                                            <span class="ml-1 text-white font-semibold">{{ $product->average_rating ?? '0.0' }}</span>
                                        </div>
                                        <span class="text-xs text-slate-600 font-medium ml-1">({{ $product->review_count ?? 0 }} reviews)</span>
                                    </div>

                                    <div class="mt-auto flex items-center justify-between border-t border-white/5 pt-5">
                                        <div class="flex flex-col">
                                            @if($product->sale_price)
                                                <span class="text-[10px] uppercase tracking-widest text-slate-600 font-semibold mb-0.5 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-[10px] uppercase tracking-widest text-slate-500 font-semibold mb-0.5">Price</span>
                                            @endif
                                            <span class="text-xl font-semibold text-white tracking-tight leading-none bg-clip-text">
                                                Rp {{ number_format($product->effective_price, 0, ',', '.') }}
                                            </span>
                                        </div>
                                        <form action="{{ route('cart.add') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <button type="submit" class="w-10 h-10 rounded-full border border-white/10 bg-white/5 hover:bg-white text-slate-300 hover:text-black flex items-center justify-center transition-all bg-clip-padding tooltip shadow-inner hover:scale-110" title="Add to Cart">
                                                <i class="ph-bold ph-plus text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Modern Dark Pagination -->
                    <!-- Laravel pagination links usually output standard Tailwind classes if configured, 
                         we wrap it in a dark bento box to ensure it fits -->
                    <div class="mt-12 bg-[#0a0a0a] rounded-[2rem] p-4 shadow-xl border border-white/5 glow-border">
                        <div class="dark-pagination-wrapper">
                            {{ $products->links() }}
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>

<!-- Extra styles for fixing Laravel Pagination in dark mode -->
<style>
    /* Force Laravel default pagination to look dark */
    .dark-pagination-wrapper nav[role="navigation"] p { color: #94a3b8; }
    .dark-pagination-wrapper nav[role="navigation"] a { background-color: #111; border-color: rgba(255,255,255,0.05); color: #cbd5e1; }
    .dark-pagination-wrapper nav[role="navigation"] a:hover { background-color: #222; }
    .dark-pagination-wrapper nav[role="navigation"] span[aria-disabled="true"] { background-color: #0a0a0a; border-color: rgba(255,255,255,0.05); color: #475569; }
    .dark-pagination-wrapper nav[role="navigation"] [aria-current="page"] span { background-color: rgba(168, 85, 247, 0.2); border-color: rgba(168, 85, 247, 0.5); color: #c084fc; z-index: 10; }
</style>
@endsection
