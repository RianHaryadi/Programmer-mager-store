@extends('layouts.app')

@section('content')
<div class="bg-[#050505] min-h-screen relative overflow-hidden font-inter py-12">
    <!-- Background mesh -->
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#111] via-[#050505] to-[#050505] -z-10"></div>
    
    <div class="max-w-[1000px] mx-auto sm:px-6 lg:px-8 space-y-8 relative z-10">
        
        <!-- Header Bento -->
        <div class="bg-[#0a0a0a] rounded-[2rem] p-8 md:p-10 shadow-2xl border border-white/5 flex items-center gap-6 group glow-border relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-purple-500/[0.02] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
            
            <div class="w-16 h-16 bg-[#111] text-purple-400 rounded-2xl flex items-center justify-center border border-white/10 shadow-inner group-hover:border-purple-500/30 transition-colors z-10 shrink-0">
                <i class="ph-duotone ph-user-circle-gear text-3xl"></i>
            </div>
            
            <div class="z-10">
                <h1 class="text-3xl font-bold text-white tracking-tight font-space mb-1">Developer Profile</h1>
                <p class="text-slate-400 font-medium text-sm">Manage your personal settings, credentials, and workspace preferences.</p>
            </div>
        </div>

        <div class="grid gap-8">
            <!-- Profile Info Form -->
            <div class="bg-[#0a0a0a] p-8 md:p-10 rounded-[2rem] shadow-xl border border-white/5 relative overflow-hidden group glow-border">
                <div class="absolute inset-0 bg-gradient-to-b from-white/[0.01] to-transparent pointer-events-none"></div>
                <div class="max-w-xl relative z-10">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password Form -->
            <div class="bg-[#0a0a0a] p-8 md:p-10 rounded-[2rem] shadow-xl border border-white/5 relative overflow-hidden group glow-border">
                <div class="absolute inset-0 bg-gradient-to-b from-white/[0.01] to-transparent pointer-events-none"></div>
                <div class="max-w-xl relative z-10">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete User Form -->
            <div class="bg-[#111]/50 p-8 md:p-10 rounded-[2rem] shadow-xl border border-red-500/10 relative overflow-hidden group">
                <div class="max-w-xl relative z-10">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection
