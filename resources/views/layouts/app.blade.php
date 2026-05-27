<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Programmer Mager') }} - Web Ilmiah & Jasa</title>
    
    <!-- Alpine JS Plugins (must load BEFORE alpine core) -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <!-- Alpine JS Core -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Tailwind CSS 4 CDN -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-primary-50: #eef2ff;
            --color-primary-100: #e0e7ff;
            --color-primary-500: #6366f1;
            --color-primary-600: #4f46e5;
            --color-primary-700: #4338ca;
            --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        @keyframes gradient-xy {
            0%, 100% {
                background-size: 400% 400%;
                background-position: left center;
            }
            50% {
                background-size: 200% 200%;
                background-position: right center;
            }
        }
        .animate-gradient {
            animation: gradient-xy 6s ease infinite;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.02);
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        body {
            font-family: var(--font-sans);
            background-color: #050505;
            color: #cbd5e1;
            -webkit-font-smoothing: antialiased;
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
        .font-space { font-family: 'Space Grotesk', sans-serif; }
    </style>

    <!-- Google Fonts: Inter & Space Grotesk -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body class="antialiased flex flex-col min-h-screen selection:bg-purple-500/30 selection:text-white">

    <!-- Global Background Elements -->
    <div class="fixed inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-[0.2] mix-blend-color-dodge pointer-events-none z-[-2]"></div>
    <div class="fixed inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#111] via-[#050505] to-[#050505] z-[-3]"></div>

    <!-- Navbar -->
    <nav x-data="{ open: false }" class="bg-[#050505]/70 backdrop-blur-xl border-b border-white/5 sticky top-0 z-50 overflow-visible">
        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 overflow-visible">
            <div class="flex justify-between h-[4.5rem] overflow-visible">
                <div class="flex">
                    <!-- Logo -->
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                            <img src="{{ asset('images/Logo.png') }}" alt="Programmer Mager Logo" class="w-10 h-10 object-contain group-hover:scale-110 transition-transform duration-300">
                            <span class="font-space font-bold text-xl text-white tracking-tight">mager<span class="text-slate-500">.dev</span></span>
                        </a>
                    </div>

                    <!-- Desktop Menu -->
                    <div class="hidden space-x-8 sm:-my-px sm:ml-12 sm:flex">
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-white border-b-2 border-white' : 'border-transparent text-slate-400 hover:text-white hover:border-white/30 border-b-2' }} inline-flex items-center px-1 pt-1 text-[13px] font-medium transition-all duration-300">Home</a>
                        <a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.*') ? 'text-white border-b-2 border-white' : 'border-transparent text-slate-400 hover:text-white hover:border-white/30 border-b-2' }} inline-flex items-center px-1 pt-1 text-[13px] font-medium transition-all duration-300">Templates</a>
                        <a href="{{ route('services.index') }}" class="{{ request()->routeIs('services.*') ? 'text-white border-b-2 border-white' : 'border-transparent text-slate-400 hover:text-white hover:border-white/30 border-b-2' }} inline-flex items-center px-1 pt-1 text-[13px] font-medium transition-all duration-300">Hire Experts</a>
                        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-white border-b-2 border-white' : 'border-transparent text-slate-400 hover:text-white hover:border-white/30 border-b-2' }} inline-flex items-center px-1 pt-1 text-[13px] font-medium transition-all duration-300">About</a>
                    </div>
                </div>

                <!-- Right Side -->
                <div class="hidden sm:flex sm:items-center sm:ml-6 gap-5">
                    @auth
                        <!-- Cart Icon -->
                        <a href="{{ route('cart.index') }}" class="text-slate-400 hover:text-white relative p-2 transition-colors flex items-center">
                            <i class="ph-duotone ph-shopping-bag text-xl"></i>
                            @php $cartCount = auth()->user()->cart?->count ?? 0; @endphp
                            @if($cartCount > 0)
                                <span class="absolute top-0.5 right-0.5 inline-flex items-center justify-center min-w-[1.25rem] h-5 px-1.5 text-[10px] font-bold leading-none text-white bg-purple-500 rounded-full border border-[#050505] shadow-[0_0_10px_rgba(168,85,247,0.5)]">{{ $cartCount }}</span>
                            @endif
                        </a>

                        <!-- Settings Dropdown -->
                        <div x-data="{ dropdownOpen: false }" class="relative ml-2" style="overflow: visible;">
                            <button @click="dropdownOpen = !dropdownOpen" class="flex items-center gap-2.5 text-[13px] font-medium text-slate-300 hover:text-white focus:outline-none transition ease-in-out bg-white/5 px-3 py-1.5 rounded-full border border-white/10 hover:border-white/20">
                                <div class="w-6 h-6 rounded-full bg-gradient-to-br from-purple-500/30 to-blue-500/30 border border-white/10 flex items-center justify-center text-white font-bold text-[10px] overflow-hidden">
                                  {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <div class="font-medium tracking-wide">{{ explode(' ', Auth::user()->name)[0] }}</div>
                                <i class="ph-bold ph-caret-down text-[10px] text-slate-500"></i>
                            </button>

                            <div x-show="dropdownOpen" @click.away="dropdownOpen = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-1" class="absolute right-0 top-full mt-2 w-56 origin-top-right bg-[#0a0a0a] border border-white/10 rounded-2xl shadow-2xl z-[200] py-2" style="display: none;">
                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 text-[13px] text-slate-300 hover:bg-white/5 hover:text-white transition-colors group">
                                        <i class="ph-duotone ph-shield-star mr-3 text-lg text-slate-500 group-hover:text-purple-400"></i> Admin Panel
                                    </a>
                                    <div class="h-px bg-white/5 my-2 mx-4"></div>
                                @endif
                                <a href="{{ route('orders.index') }}" class="flex items-center px-4 py-2 text-[13px] text-slate-300 hover:bg-white/5 hover:text-white transition-colors group">
                                    <i class="ph-duotone ph-package mr-3 text-lg text-slate-500 group-hover:text-blue-400"></i> My Orders
                                </a>
                                <a href="{{ route('services.my-requests') }}" class="flex items-center px-4 py-2 text-[13px] text-slate-300 hover:bg-white/5 hover:text-white transition-colors group">
                                    <i class="ph-duotone ph-kanban mr-3 text-lg text-slate-500 group-hover:text-indigo-400"></i> Custom Requests
                                </a>
                                <div class="h-px bg-white/5 my-2 mx-4"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center px-4 py-2 text-[13px] text-slate-400 hover:bg-red-500/10 hover:text-red-400 transition-colors">
                                        <i class="ph-duotone ph-sign-out mr-3 text-lg text-slate-500"></i> Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-[13px] text-slate-400 hover:text-white font-medium transition-colors">Sign in</a>
                        <a href="{{ route('register') }}" class="ml-2 bg-white text-black hover:bg-gray-200 text-[13px] font-semibold py-2 px-5 rounded-full transition-all shadow-[0_0_15px_rgba(255,255,255,0.1)] hover:shadow-[0_0_20px_rgba(255,255,255,0.2)]">Sign up</a>
                    @endauth
                </div>

                <!-- Hamburger -->
                <div class="-mr-2 flex items-center sm:hidden">
                    <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-white hover:bg-white/5 focus:outline-none transition duration-150 ease-in-out border border-transparent hover:border-white/10">
                        <i x-show="!open" class="ph-bold ph-list text-xl"></i>
                        <i x-show="open" class="ph-bold ph-x text-xl" style="display: none;"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" x-collapse class="sm:hidden border-b border-white/5 bg-[#0a0a0a]/95 backdrop-blur-3xl" style="display: none;">
            <div class="pt-2 pb-4 space-y-1 px-2">
                <a href="{{ route('home') }}" class="block px-4 py-3 rounded-xl border border-transparent text-base font-medium text-slate-300 hover:bg-white/5 hover:text-white">Home</a>
                <a href="{{ route('shop.index') }}" class="block px-4 py-3 rounded-xl border border-transparent text-base font-medium text-slate-300 hover:bg-white/5 hover:text-white">Templates</a>
                <a href="{{ route('services.index') }}" class="block px-4 py-3 rounded-xl border border-transparent text-base font-medium text-slate-300 hover:bg-white/5 hover:text-white">Hire Experts</a>
            </div>
            @auth
                <div class="pt-4 pb-4 border-t border-white/5">
                    <div class="px-6 flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-500/20 to-blue-500/20 border border-white/10 flex items-center justify-center text-white font-bold text-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="font-medium text-[15px] text-white">{{ Auth::user()->name }}</div>
                            <div class="font-medium text-xs text-slate-500">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                    <div class="mt-2 space-y-1 px-2">
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 rounded-xl text-[15px] font-medium text-slate-400 hover:text-white hover:bg-white/5">Admin Panel</a>
                        @endif
                        <a href="{{ route('orders.index') }}" class="block px-4 py-3 rounded-xl text-[15px] font-medium text-slate-400 hover:text-white hover:bg-white/5">My Orders</a>
                        <a href="{{ route('cart.index') }}" class="block px-4 py-3 rounded-xl text-[15px] font-medium text-slate-400 hover:text-white hover:bg-white/5">Cart</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-3 rounded-xl text-[15px] font-medium text-red-400 hover:text-red-300 hover:bg-red-500/10">Sign Out</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="pt-4 pb-6 border-t border-white/5 px-6 flex flex-col gap-3">
                    <a href="{{ route('login') }}" class="block text-center bg-white/5 border border-white/10 text-white py-3 rounded-xl font-medium hover:bg-white/10">Sign in</a>
                    <a href="{{ route('register') }}" class="block text-center bg-white text-black py-3 rounded-xl font-medium shadow-md hover:bg-gray-200">Sign up</a>
                </div>
            @endauth
        </div>
    </nav>

    <!-- Page Content -->
    <main class="flex-grow flex flex-col">
        <!-- Modernized Flash Messages -->
        @if (session('success'))
            <div class="max-w-[1400px] mx-auto w-full px-4 sm:px-6 lg:px-8 mt-8 relative z-[60]">
                <div class="bg-[#0c0c0c] border border-green-500/20 p-4 rounded-2xl shadow-2xl flex items-start gap-4 relative overflow-hidden" x-data="{ show: true }" x-show="show" x-transition>
                    <div class="absolute inset-0 bg-gradient-to-r from-green-500/10 to-transparent pointer-events-none"></div>
                    <div class="w-10 h-10 rounded-full bg-green-500/10 border border-green-500/20 flex items-center justify-center shrink-0">
                        <i class="ph-fill ph-check-circle text-xl text-green-400"></i>
                    </div>
                    <div class="w-full pt-0.5">
                        <h3 class="text-white font-semibold text-sm">Success</h3>
                        <p class="text-[13px] text-slate-400 mt-0.5 font-medium leading-relaxed">{{ session('success') }}</p>
                    </div>
                    <button @click="show = false" class="w-8 h-8 flex items-center justify-center rounded-full text-slate-500 hover:text-white hover:bg-white/10 transition-colors shrink-0">
                        <i class="ph-bold ph-x"></i>
                    </button>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-[1400px] mx-auto w-full px-4 sm:px-6 lg:px-8 mt-8 relative z-[60]">
                <div class="bg-[#0c0c0c] border border-red-500/20 p-4 rounded-2xl shadow-2xl flex items-start gap-4 relative overflow-hidden" x-data="{ show: true }" x-show="show" x-transition>
                    <div class="absolute inset-0 bg-gradient-to-r from-red-500/10 to-transparent pointer-events-none"></div>
                    <div class="w-10 h-10 rounded-full bg-red-500/10 border border-red-500/20 flex items-center justify-center shrink-0">
                        <i class="ph-fill ph-warning-circle text-xl text-red-400"></i>
                    </div>
                    <div class="w-full pt-0.5">
                        <h3 class="text-white font-semibold text-sm">Error</h3>
                        <p class="text-[13px] text-slate-400 mt-0.5 font-medium leading-relaxed">{{ session('error') }}</p>
                    </div>
                    <button @click="show = false" class="w-8 h-8 flex items-center justify-center rounded-full text-slate-500 hover:text-white hover:bg-white/10 transition-colors shrink-0">
                        <i class="ph-bold ph-x"></i>
                    </button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#050505] border-t border-white/5 mt-auto pt-20 pb-10 relative overflow-hidden">
        <!-- Footer glowing effects -->
        <div class="absolute left-1/2 bottom-0 -translate-x-1/2 w-full max-w-[800px] h-[300px] bg-gradient-to-t from-purple-500/10 via-blue-500/5 to-transparent blur-[100px] pointer-events-none rounded-full translate-y-1/2"></div>
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>
        
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 lg:gap-8 mb-16">
                <!-- Branding -->
                <div class="col-span-1 md:col-span-5 space-y-6">
                    <a href="/" class="flex items-center gap-3 w-fit group">
                        <img src="{{ asset('images/Logo.png') }}" alt="Programmer Mager Logo" class="w-12 h-12 object-contain group-hover:scale-110 transition-transform duration-300">
                        <span class="font-space font-bold text-2xl text-white tracking-tight">mager<span class="text-slate-500">.dev</span></span>
                    </a>
                    <p class="text-slate-400 text-[13px] font-medium leading-relaxed max-w-sm">
                        High-quality, production-ready web templates and on-demand development services for modern startups and developers who value their time.
                    </p>
                    <div class="flex gap-3 pt-2">
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 border border-white/5 flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 hover:border-white/20 transition-all shadow-sm tooltip" title="Twitter"><i class="ph-fill ph-twitter-logo text-lg"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 border border-white/5 flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 hover:border-white/20 transition-all shadow-sm tooltip" title="GitHub"><i class="ph-fill ph-github-logo text-lg"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 border border-white/5 flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 hover:border-white/20 transition-all shadow-sm tooltip" title="Discord"><i class="ph-fill ph-discord-logo text-lg"></i></a>
                    </div>
                </div>
                
                <!-- Links (col span 7 across 3 columns) -->
                <div class="col-span-1 md:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-8">
                    <div>
                        <h3 class="text-xs font-bold text-white tracking-widest uppercase mb-6 font-space">Products</h3>
                        <ul class="space-y-4">
                            <li><a href="{{ route('shop.index') }}" class="text-[13px] text-slate-400 hover:text-white font-medium transition-colors inline-block">SaaS Templates</a></li>
                            <li><a href="{{ route('shop.index') }}" class="text-[13px] text-slate-400 hover:text-white font-medium transition-colors inline-block">Portfolio Themes</a></li>
                            <li><a href="{{ route('shop.index') }}" class="text-[13px] text-slate-400 hover:text-white font-medium transition-colors inline-block">UI component Kits</a></li>
                            <li><a href="{{ route('services.index') }}" class="text-[13px] text-slate-400/50 hover:text-slate-400 font-medium transition-colors inline-block pointer-events-none line-through">Figma Assets (Soon)</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-white tracking-widest uppercase mb-6 font-space">Services</h3>
                        <ul class="space-y-4">
                            <li><a href="{{ route('services.index') }}" class="text-[13px] text-slate-400 hover:text-white font-medium transition-colors inline-block">Custom Development</a></li>
                            <li><a href="#" class="text-[13px] text-slate-400 hover:text-white font-medium transition-colors inline-block">Deployment Help</a></li>
                            <li><a href="#" class="text-[13px] text-slate-400 hover:text-white font-medium transition-colors inline-block">Code Review</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-white tracking-widest uppercase mb-6 font-space">Support</h3>
                        <ul class="space-y-4">
                            <li>
                                <a href="mailto:{{ config('app.contact_email', 'support@programmermager.com') }}"
                                    class="text-[13px] text-slate-400 hover:text-white font-medium transition-colors inline-flex items-start gap-2 group">
                                    <i class="ph-fill ph-envelope text-slate-500 group-hover:text-purple-400 transition-colors shrink-0 mt-0.5"></i>
                                    <span>{{ env('CONTACT_EMAIL', 'support@programmermager.com') }}</span>
                                </a>
                            </li>
                            <li>
                                <a href="tel:+6281234567890"
                                    class="text-[13px] text-slate-400 hover:text-white font-medium transition-colors inline-flex items-start gap-2 group">
                                    <i class="ph-fill ph-phone text-slate-500 group-hover:text-blue-400 transition-colors shrink-0 mt-0.5"></i>
                                    <span>{{ env('CONTACT_PHONE', '+62 812-3456-7890') }}</span>
                                </a>
                            </li>
                            <li>
                                <span class="text-[13px] text-slate-400 font-medium inline-flex items-start gap-2">
                                    <i class="ph-fill ph-map-pin text-slate-500 shrink-0 mt-0.5"></i>
                                    <span>{{ env('CONTACT_ADDRESS', 'Jakarta, Indonesia') }}</span>
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-white/5 pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-[13px] font-medium text-slate-500">&copy; {{ date('Y') }} mager.dev platform. All rights reserved.</p>
                <div class="flex items-center gap-2 text-[13px] text-slate-500 font-medium">
                    <span class="flex items-center gap-1.5 px-2 py-1 bg-white/5 rounded text-white border border-white/10 leading-none">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Systems Operational
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Flowbite JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
    
    @stack('scripts')
</body>
</html>
