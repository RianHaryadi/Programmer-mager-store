<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Programmer Mager') }} - Web Ilmiah & Jasa</title>
    
    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Tailwind CSS 4 CDN -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-primary-50: #faf5ff;
            --color-primary-100: #f3e8ff;
            --color-primary-400: #c084fc;
            --color-primary-500: #a855f7;
            --color-primary-600: #9333ea;
            --font-inter: 'Inter', sans-serif;
            --font-space: 'Space Grotesk', sans-serif;
        }
        body {
            font-family: var(--font-inter);
            background-color: #050505;
            color: #e2e8f0;
        }
        .glow-border {
            position: relative;
        }
        .glow-border::before {
            content: "";
            position: absolute;
            inset: -1px;
            border-radius: inherit;
            background: linear-gradient(to right, rgba(168, 85, 247, 0.4), rgba(59, 130, 246, 0.4));
            z-index: -1;
            opacity: 0;
            transition: opacity 0.5s ease;
        }
        .glow-border:hover::before {
            opacity: 1;
        }
    </style>

    <!-- Google Fonts: Inter & Space Grotesk -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased min-h-screen bg-[#050505] flex items-center justify-center p-4 relative overflow-hidden font-inter text-slate-300">

    <!-- Background mesh gradient & noise -->
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-[0.2] mix-blend-color-dodge pointer-events-none"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#111] via-[#050505] to-[#050505] -z-10"></div>
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-purple-600/10 blur-[120px] rounded-full pointer-events-none translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-blue-600/10 blur-[100px] rounded-full pointer-events-none -translate-x-1/2 translate-y-1/2"></div>

    <div class="w-full max-w-5xl flex flex-col md:flex-row bg-[#0a0a0a] rounded-[2rem] md:rounded-[3rem] shadow-2xl border border-white/5 overflow-hidden min-h-[600px] relative z-10 glow-border group">
        
        <!-- Left Side: Content / Form -->
        <div class="w-full md:w-1/2 p-8 md:p-12 lg:p-16 flex flex-col justify-center relative bg-[#0a0a0a] z-20">
            
            <a href="/" class="absolute top-8 left-8 md:left-12 inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-white transition-colors bg-[#111] hover:bg-[#151515] border border-white/5 px-3 py-1.5 rounded-xl uppercase tracking-widest shadow-inner">
                <i class="ph-bold ph-arrow-left"></i> Home
            </a>

            <div class="mt-12 md:mt-0 relative z-10">
                <a href="/" class="font-space font-bold text-2xl text-white tracking-tight flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 bg-[#111] text-purple-400 rounded-xl flex items-center justify-center border border-white/10 shadow-inner">
                        <i class="ph-duotone ph-code text-xl"></i>
                    </div>
                    Programmer Mager
                </a>
                
                {{ $slot }}
            </div>
            
        </div>

        <!-- Right Side: Bento Vibe -->
        <div class="hidden md:flex w-full md:w-1/2 bg-[#111] p-12 lg:p-16 flex-col justify-center relative overflow-hidden border-l border-white/5">
            <!-- Decorations -->
            <div class="absolute -right-10 -bottom-10 opacity-[0.03] pointer-events-none">
                <i class="ph-duotone ph-coffee text-[300px] text-white"></i>
            </div>
            
            <div class="absolute inset-0 bg-gradient-to-br from-purple-500/[0.05] to-transparent pointer-events-none hidden group-hover:block transition-all duration-700 delay-100"></div>

            <div class="relative z-10 w-full max-w-md mx-auto">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#050505] border border-white/10 text-emerald-400 text-[10px] font-bold uppercase tracking-widest mb-6 shadow-inner">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.8)] animate-pulse"></span> PORTAL ACCESS
                </span>
                
                <h2 class="text-4xl lg:text-5xl font-bold text-white tracking-tight font-space mb-6 leading-tight">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-blue-400">Rest Easy.</span><br/>
                    We build it.
                </h2>
                
                <p class="text-slate-400 text-sm leading-relaxed font-medium">
                    Join the ecosystem. Access hyper-optimized templates or commission custom scalable applications without writing boilerplate.
                </p>

                <!-- Small Info Cards -->
                <div class="grid grid-cols-2 gap-4 mt-10">
                    <div class="bg-[#050505] border border-white/5 rounded-2xl p-4 flex flex-col items-start gap-3 shadow-inner hover:border-white/10 transition-colors">
                        <div class="w-10 h-10 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-xl flex items-center justify-center shrink-0">
                            <i class="ph-duotone ph-rocket text-xl"></i>
                        </div>
                        <div class="text-xs font-bold text-slate-300 uppercase tracking-widest leading-tight">Rapid<br>Deployment</div>
                    </div>
                    <div class="bg-[#050505] border border-white/5 rounded-2xl p-4 flex flex-col items-start gap-3 shadow-inner hover:border-white/10 transition-colors">
                        <div class="w-10 h-10 bg-blue-500/10 text-blue-400 border border-blue-500/20 rounded-xl flex items-center justify-center shrink-0">
                            <i class="ph-duotone ph-code-block text-xl"></i>
                        </div>
                        <div class="text-xs font-bold text-slate-300 uppercase tracking-widest leading-tight">Open<br>Source Core</div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
