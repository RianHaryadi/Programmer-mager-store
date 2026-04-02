<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - {{ config('app.name', 'Programmer Mager') }}</title>
    
    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Tailwind CSS 4 CDN -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-primary-50: #eff6ff;
            --color-primary-100: #dbeafe;
            --color-primary-500: #3b82f6;
            --color-primary-600: #2563eb;
            --color-primary-700: #1d4ed8;
            --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;
            --font-space: 'Space Grotesk', sans-serif;
        }
        body {
            font-family: var(--font-sans);
            background-color: #050505;
            color: #cbd5e1;
        }
        .glow-border {
            position: relative;
        }
        .glow-border::before {
            content: "";
            position: absolute;
            inset: -1px;
            border-radius: inherit;
            padding: 1px;
            background: linear-gradient(to right, rgba(168, 85, 247, 0.4), rgba(59, 130, 246, 0.4));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            transition: opacity 0.5s;
            opacity: 0;
        }
        .glow-border:hover::before {
            opacity: 1;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.02);
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }
    </style>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body class="antialiased flex h-screen overflow-hidden selection:bg-purple-500/30 selection:text-white relative">
    
    <!-- Background mesh -->
    <div class="fixed inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-[0.2] mix-blend-color-dodge pointer-events-none z-0"></div>

    <!-- Sidebar -->
    <aside class="w-64 bg-[#0a0a0a] border-r border-white/5 flex flex-col hidden sm:flex relative z-10 shadow-[5px_0_15px_rgba(0,0,0,0.5)]">
        <div class="h-16 flex items-center justify-center border-b border-white/5">
            <a href="{{ route('admin.dashboard') }}" class="font-bold text-xl text-white tracking-tight flex items-center gap-2 group">
                <i class="ph-fill ph-code text-2xl text-purple-500 group-hover:scale-110 transition-transform"></i>
                <span class="text-white font-[Space_Grotesk]">Admin Panel</span>
            </a>
        </div>
        
        <div class="flex-grow overflow-y-auto px-4 py-6 space-y-1 text-sm font-medium custom-scrollbar">
            <p class="px-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 mt-4">Utama</p>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }} flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all">
                <i class="ph-duotone ph-squares-four text-lg {{ request()->routeIs('admin.dashboard') ? 'text-purple-400' : '' }}"></i> Dashboard
            </a>
            
            <p class="px-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 mt-6">Manajemen Toko</p>
            <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }} flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all">
                <i class="ph-duotone ph-shopping-bag text-lg {{ request()->routeIs('admin.orders.*') ? 'text-blue-400' : '' }}"></i> Pesanan Template
            </a>
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }} flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all">
                <i class="ph-duotone ph-package text-lg {{ request()->routeIs('admin.products.*') ? 'text-purple-400' : '' }}"></i> Produk Template
            </a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }} flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all">
                <i class="ph-duotone ph-list-dashes text-lg {{ request()->routeIs('admin.categories.*') ? 'text-emerald-400' : '' }}"></i> Kategori Produk
            </a>

            <p class="px-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 mt-6">Layanan Jasa</p>
            <a href="{{ route('admin.service-requests.index') }}" class="{{ request()->routeIs('admin.service-requests.*') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }} flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all relative">
                <i class="ph-duotone ph-envelope text-lg {{ request()->routeIs('admin.service-requests.*') ? 'text-rose-400' : '' }}"></i> Permintaan Jasa
                @php $pendingRequests = \App\Models\ServiceRequest::where('status', 'pending')->count() @endphp
                @if($pendingRequests > 0)
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 bg-rose-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-md shadow-[0_0_10px_rgba(244,63,94,0.5)]">{{ $pendingRequests }}</span>
                @endif
            </a>
            <a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.*') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }} flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all">
                <i class="ph-duotone ph-briefcase text-lg {{ request()->routeIs('admin.services.*') ? 'text-blue-400' : '' }}"></i> Paket Jasa Web
            </a>

            <p class="px-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 mt-6">Sistem</p>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }} flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all">
                <i class="ph-duotone ph-users text-lg {{ request()->routeIs('admin.users.*') ? 'text-yellow-400' : '' }}"></i> Pelanggan
            </a>
            <a href="{{ route('home') }}" target="_blank" class="text-slate-400 hover:bg-white/5 hover:text-white border border-transparent flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all mt-4 group">
                <i class="ph-duotone ph-arrow-square-out text-lg group-hover:-translate-y-0.5 group-hover:translate-x-0.5 transition-transform"></i> Buka Website
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden relative z-10">
        <!-- Top Navigation -->
        <header class="h-16 bg-[#0a0a0a]/80 backdrop-blur-xl border-b border-white/5 flex items-center justify-between px-6 z-20">
            <h1 class="text-xl font-bold font-[Space_Grotesk] text-white tracking-tight">
                @yield('header', 'Dashboard')
            </h1>
            
            <div class="flex items-center gap-4">
                <div x-data="{ dropdownOpen: false }" class="relative">
                    <button @click="dropdownOpen = !dropdownOpen" class="flex items-center gap-2 text-sm font-medium text-slate-300 hover:text-white focus:outline-none transition-colors">
                        <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center text-purple-400 font-bold overflow-hidden border border-white/10 shadow-inner">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="hidden md:block">{{ explode(' ', Auth::user()->name)[0] }}</span>
                        <i class="ph-bold ph-caret-down hidden md:block text-slate-500 text-xs"></i>
                    </button>

                    <div x-show="dropdownOpen" @click.away="dropdownOpen = false" x-transition.opacity.duration.200ms class="absolute right-0 w-48 mt-3 origin-top-right bg-[#111] border border-white/10 rounded-xl shadow-2xl z-50 py-1 overflow-hidden" style="display: none;">
                        <div class="px-4 py-3 border-b border-white/5 bg-white/5">
                            <p class="text-sm font-bold text-white">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] font-medium text-slate-400 truncate mt-0.5">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="p-1">
                            <a href="{{ route('home') }}" class="block px-3 py-2 text-sm font-medium text-slate-300 hover:bg-white/5 hover:text-white rounded-lg transition-colors flex items-center gap-2"><i class="ph-duotone ph-globe"></i> Kembali ke Web</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-3 py-2 text-sm font-medium text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 rounded-lg transition-colors flex items-center gap-2"><i class="ph-duotone ph-sign-out"></i> Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-[#050505] p-6 relative custom-scrollbar">
            <!-- Background gradients -->
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-purple-600/5 blur-[120px] rounded-full pointer-events-none translate-x-1/2 -translate-y-1/2 z-0"></div>
            
            <div class="max-w-7xl mx-auto space-y-6 relative z-10">
                @if (session('success'))
                    <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-5 py-4 rounded-2xl shadow-inner flex items-center gap-3 font-medium text-sm">
                        <i class="ph-fill ph-check-circle text-xl"></i>
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 px-5 py-4 rounded-2xl shadow-inner flex items-center gap-3 font-medium text-sm">
                        <i class="ph-fill ph-warning-circle text-xl"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <!-- Flowbite JS -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    @stack('scripts')
</body>
</html>
