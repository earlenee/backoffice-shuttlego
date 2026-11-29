@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-[#FFFFFF] via-[#F2F7FD] to-[#E3EDF9] flex flex-col justify-between text-slate-800 relative selection:bg-blue-600 selection:text-white">

    
    <div class="absolute top-10 left-[8%] w-56 h-36 rounded-full bg-white/80 blur-3xl pointer-events-none -z-0"></div>
    <div class="absolute top-8 right-[10%] w-60 h-40 rounded-full bg-white/80 blur-3xl pointer-events-none -z-0"></div>
    <div class="absolute top-64 left-1/2 -translate-x-1/2 w-[720px] h-[360px] bg-blue-100/35 rounded-full blur-3xl pointer-events-none -z-0"></div>

    
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/70 sticky top-0 z-40 px-6 sm:px-12 lg:px-20 py-3.5 flex items-center justify-between shadow-sm shadow-blue-900/5">
        
        <a href="{{ route('landing') }}" class="flex items-center gap-2.5 group">
            <div class="w-9 h-9 rounded-xl bg-[#0052cc] flex items-center justify-center text-white shadow-md shadow-blue-500/25 group-hover:scale-105 transition-transform">
                
                <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="15" rx="3"></rect>
                    <path d="M3 9h18"></path>
                    <circle cx="7.5" cy="14.5" r="1.5"></circle>
                    <circle cx="16.5" cy="14.5" r="1.5"></circle>
                    <path d="M6 18v2"></path>
                    <path d="M18 18v2"></path>
                </svg>
            </div>
            <span class="font-black text-xl tracking-tight text-[#0F2942]">
                Shuttle<span class="text-[#0052cc]">GO</span>
            </span>
        </a>

        
        <nav class="hidden md:flex items-center gap-8 text-sm font-semibold">
            <a href="{{ route('landing') }}" class="text-[#0052cc] font-bold">
                Beranda
            </a>
            <a href="{{ route('passenger.routes') }}" class="text-slate-600 hover:text-[#0052cc] transition-colors">
                Cek Rute
            </a>
            <a href="{{ route('about') }}" class="text-slate-600 hover:text-[#0052cc] transition-colors">
                Tentang Kami
            </a>
            <a href="{{ route('help') }}" class="text-slate-600 hover:text-[#0052cc] transition-colors">
                Bantuan
            </a>
        </nav>

        
        <div class="flex items-center gap-3">
            @auth
                <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : (Auth::user()->role === 'driver' ? route('driver.dashboard') : route('passenger.dashboard')) }}" class="px-4 py-2 text-xs font-bold bg-[#0052cc] hover:bg-[#0047b3] text-white rounded-xl shadow-md shadow-blue-600/20 transition-all flex items-center gap-2">
                    <span>Dashboard ({{ Auth::user()->name }})</span>
                    <span>→</span>
                </a>
                <a href="{{ Auth::user()->role === 'admin' ? route('admin.settings.index') : (Auth::user()->role === 'driver' ? route('driver.dashboard') : route('passenger.profile')) }}" title="Profil Akun" class="w-9 h-9 rounded-full bg-blue-50/80 border border-blue-200/80 flex items-center justify-center text-[#0052cc] hover:bg-blue-100 transition-colors shadow-sm">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </a>
            @else
                <a href="{{ route('login') }}" class="px-3.5 py-1.5 text-xs font-bold text-[#0052cc] hover:text-[#0041a8] transition-colors">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="px-4 py-2 text-xs font-bold bg-[#0052cc] hover:bg-[#0047b3] text-white rounded-xl shadow-md shadow-blue-600/20 transition-all hover:scale-[1.02] active:scale-95">
                    Daftar Akun
                </a>
                <a href="{{ route('login') }}" title="Masuk Akun" class="w-9 h-9 rounded-full bg-blue-50/80 border border-blue-200/80 flex items-center justify-center text-[#0052cc] hover:bg-blue-100 transition-colors shadow-sm">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </a>
            @endauth
        </div>
    </header>

    
    <main class="flex-1 w-full max-w-5xl mx-auto px-4 sm:px-6 pt-5 pb-16 flex flex-col items-center text-center justify-center relative z-20">

        
        <div class="w-12 h-12 sm:w-13 sm:h-13 rounded-2xl bg-[#0052cc] shadow-lg shadow-blue-600/30 flex items-center justify-center text-white mb-2.5 hover:scale-105 transition-transform">
            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="15" rx="3"></rect>
                <path d="M3 9h18"></path>
                <circle cx="7.5" cy="14.5" r="1.5"></circle>
                <circle cx="16.5" cy="14.5" r="1.5"></circle>
                <path d="M6 18v2"></path>
                <path d="M18 18v2"></path>
            </svg>
        </div>

        
        <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-black tracking-tight text-[#0F2942] leading-tight">
            Shuttle<span class="text-[#0052cc]">GO</span>
        </h1>
        <p class="text-slate-500 font-medium text-xs sm:text-sm mt-0.5">
            Travel Smarter, Go Further
        </p>

        
        {{-- Bus scene with animated buildings --}}
        <div class="w-full max-w-xl mt-3 sm:mt-4 relative flex flex-col items-center select-none" style="overflow:hidden;min-height:185px;">
            {{-- Moving cityscape background --}}
            <div class="city-track" style="position:absolute;top:0;left:0;width:100%;height:185px;pointer-events:none;overflow:hidden;z-index:0;">
                <svg class="city-layer" viewBox="0 0 1100 185" preserveAspectRatio="xMinYMin meet" xmlns="http://www.w3.org/2000/svg" style="width:200%;height:100%;position:absolute;top:0;left:0;">
                    {{-- First copy of buildings --}}
                    <g opacity="0.75">
                        <rect x="10"  y="90"  width="28" height="62" fill="#D2E3F7" rx="2"/>
                        <rect x="44"  y="70"  width="34" height="82" fill="#CCE0F5" rx="2"/>
                        <line x1="61" y1="70" x2="61" y2="56" stroke="#CCE0F5" stroke-width="2"/>
                        <rect x="84"  y="98"  width="24" height="54" fill="#D8E7F9" rx="2"/>
                        <rect x="114" y="58"  width="40" height="94" fill="#C5DCF4" rx="2"/>
                        <rect x="122" y="70"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="136" y="70"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="122" y="82"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="136" y="82"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="160" y="80"  width="32" height="72" fill="#CFE2F6" rx="2"/>
                        <rect x="198" y="62"  width="38" height="90" fill="#C4DBF3" rx="2"/>
                        <rect x="242" y="86"  width="28" height="66" fill="#D3E4F8" rx="2"/>
                        <rect x="276" y="48"  width="40" height="104" fill="#BBD5F1" rx="2"/>
                        <line x1="296" y1="48" x2="296" y2="34" stroke="#BBD5F1" stroke-width="2.2"/>
                        <circle cx="296" cy="33" r="2" fill="#99c3ed"/>
                        <rect x="284" y="60"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="296" y="60"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="284" y="72"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="296" y="72"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="322" y="74"  width="34" height="78" fill="#CBE0F5" rx="2"/>
                        <rect x="362" y="90"  width="28" height="62" fill="#D6E6F9" rx="2"/>
                        <rect x="396" y="64"  width="38" height="88" fill="#C6DCF3" rx="2"/>
                        <line x1="415" y1="64" x2="415" y2="52" stroke="#C6DCF3" stroke-width="1.8"/>
                        <rect x="440" y="84"  width="28" height="68" fill="#D2E3F7" rx="2"/>
                        <rect x="474" y="52"  width="44" height="100" fill="#BBD5F1" rx="2"/>
                        <line x1="496" y1="52" x2="496" y2="38" stroke="#BBD5F1" stroke-width="2.2"/>
                        <circle cx="496" cy="37" r="2" fill="#99c3ed"/>
                        <rect x="524" y="78"  width="30" height="74" fill="#C8DEF4" rx="2"/>
                    </g>
                    {{-- Second copy of buildings (offset +550 for seamless loop) --}}
                    <g opacity="0.75">
                        <rect x="560" y="90"  width="28" height="62" fill="#D2E3F7" rx="2"/>
                        <rect x="594" y="70"  width="34" height="82" fill="#CCE0F5" rx="2"/>
                        <line x1="611" y1="70" x2="611" y2="56" stroke="#CCE0F5" stroke-width="2"/>
                        <rect x="634" y="98"  width="24" height="54" fill="#D8E7F9" rx="2"/>
                        <rect x="664" y="58"  width="40" height="94" fill="#C5DCF4" rx="2"/>
                        <rect x="672" y="70"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="686" y="70"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="672" y="82"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="686" y="82"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="710" y="80"  width="32" height="72" fill="#CFE2F6" rx="2"/>
                        <rect x="748" y="62"  width="38" height="90" fill="#C4DBF3" rx="2"/>
                        <rect x="792" y="86"  width="28" height="66" fill="#D3E4F8" rx="2"/>
                        <rect x="826" y="48"  width="40" height="104" fill="#BBD5F1" rx="2"/>
                        <line x1="846" y1="48" x2="846" y2="34" stroke="#BBD5F1" stroke-width="2.2"/>
                        <circle cx="846" cy="33" r="2" fill="#99c3ed"/>
                        <rect x="834" y="60"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="846" y="60"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="834" y="72"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="846" y="72"  width="5.5" height="5.5" fill="#EAF2FC" opacity="0.85" rx="0.5"/>
                        <rect x="872" y="74"  width="34" height="78" fill="#CBE0F5" rx="2"/>
                        <rect x="912" y="90"  width="28" height="62" fill="#D6E6F9" rx="2"/>
                        <rect x="946" y="64"  width="38" height="88" fill="#C6DCF3" rx="2"/>
                        <line x1="965" y1="64" x2="965" y2="52" stroke="#C6DCF3" stroke-width="1.8"/>
                        <rect x="990" y="84"  width="28" height="68" fill="#D2E3F7" rx="2"/>
                        <rect x="1024" y="52" width="44" height="100" fill="#BBD5F1" rx="2"/>
                        <line x1="1046" y1="52" x2="1046" y2="38" stroke="#BBD5F1" stroke-width="2.2"/>
                        <circle cx="1046" cy="37" r="2" fill="#99c3ed"/>
                        <rect x="1074" y="78" width="30" height="74" fill="#C8DEF4" rx="2"/>
                    </g>
                </svg>
            </div>

            {{-- Bus SVG (stays centered/static) --}}
            <svg viewBox="0 0 550 185" class="w-full h-auto overflow-visible" xmlns="http://www.w3.org/2000/svg" style="position:relative;z-index:1;">
                <defs>
                    <linearGradient id="busBlueGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#004bbd" />
                        <stop offset="60%" stop-color="#0052cc" />
                        <stop offset="100%" stop-color="#0a5ce0" />
                    </linearGradient>
                    <radialGradient id="figmaGroundShadow" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#93b8e4" stop-opacity="0.65" />
                        <stop offset="45%" stop-color="#b6cff2" stop-opacity="0.35" />
                        <stop offset="85%" stop-color="#dce8f9" stop-opacity="0.1" />
                        <stop offset="100%" stop-color="#eaf1fc" stop-opacity="0" />
                    </radialGradient>
                    <linearGradient id="tintedGlass" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#141e2d" />
                        <stop offset="100%" stop-color="#202c3d" />
                    </linearGradient>
                    <radialGradient id="rimMetallic" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#0f172a" />
                        <stop offset="65%" stop-color="#1e293b" />
                        <stop offset="100%" stop-color="#334155" />
                    </radialGradient>
                </defs>

                
                <ellipse cx="275" cy="152" rx="205" ry="11" fill="url(#figmaGroundShadow)" class="bus-ground-shadow" />

                
                <g class="bus-body-chassis">
                    
                    <path d="
                        M 88,142
                        L 88,64
                        Q 88,48 104,48
                        L 384,48
                        C 406,48 428,68 444,94
                        L 462,102
                        Q 466,104 466,114
                        L 466,142
                        L 430,142
                        A 31,31 0 0,0 368,142
                        L 192,142
                        A 31,31 0 0,0 130,142
                        Z
                    " fill="#FFFFFF" filter="drop-shadow(0 3px 6px rgba(15,35,65,0.07))" />

                    
                    
                    <rect x="104" y="56" width="46" height="34" rx="4" fill="url(#tintedGlass)" />
                    
                    <rect x="156" y="56" width="48" height="34" rx="4" fill="url(#tintedGlass)" />
                    
                    <rect x="210" y="56" width="48" height="34" rx="4" fill="url(#tintedGlass)" />
                    
                    <rect x="264" y="56" width="48" height="34" rx="4" fill="url(#tintedGlass)" />
                    
                    <rect x="318" y="56" width="46" height="34" rx="4" fill="url(#tintedGlass)" />

                    
                    <path d="
                        M 370,56
                        L 388,56
                        C 406,56 422,72 434,90
                        L 370,90
                        Z
                    " fill="url(#tintedGlass)" />

                    
                    <polygon points="380,58 388,58 422,88 414,88" fill="#FFFFFF" opacity="0.22" />

                    
                    <rect x="150" y="54" width="6" height="38" fill="#FFFFFF" />
                    <rect x="204" y="54" width="6" height="38" fill="#FFFFFF" />
                    <rect x="258" y="54" width="6" height="38" fill="#FFFFFF" />
                    <rect x="312" y="54" width="6" height="38" fill="#FFFFFF" />
                    <rect x="364" y="54" width="6" height="38" fill="#FFFFFF" />

                    
                    <path d="M 416,88 Q 424,87 426,82 L 434,82 Q 436,88 428,91 Z" fill="#FFFFFF" />
                    <rect x="428" y="80" width="7" height="11" rx="2" fill="#E2E8F0" />

                    
                    <path d="
                        M 88,98
                        L 448,98
                        L 466,108
                        L 466,142
                        L 430,142
                        A 31,31 0 0,0 368,142
                        L 192,142
                        A 31,31 0 0,0 130,142
                        L 88,142
                        Z
                    " fill="url(#busBlueGradient)" />

                    
                    <line x1="88" y1="99" x2="448" y2="99" stroke="#38bdf8" stroke-width="1.2" opacity="0.8" />

                    
                    
                    <g transform="translate(205, 112.5)">
                        <rect x="0" y="0" width="16" height="16" rx="3.5" fill="#FFFFFF" />
                        <rect x="3" y="3" width="10" height="7.5" rx="1.5" fill="#0052cc" />
                        <circle cx="5" cy="11.5" r="1.1" fill="#0052cc" />
                        <circle cx="11" cy="11.5" r="1.1" fill="#0052cc" />
                    </g>

                    
                    <text x="227" y="124.5" font-family="'Plus Jakarta Sans', sans-serif" fill="#FFFFFF"><tspan font-weight="900" font-size="12" letter-spacing="0.2">ShuttleGO</tspan><tspan dx="5" font-weight="700" font-size="9.5" letter-spacing="1.6" opacity="0.95">EXPRESS</tspan></text>


                    
                    
                    <path d="M 454,103 L 464,109 L 464,118 L 452,114 Z" fill="#FFF9C4" filter="drop-shadow(0 0 5px rgba(254,240,138,0.7))" />
                    <polygon points="458,106 464,109 464,115 456,112" fill="#FFFFFF" />

                    
                    <line x1="450" y1="124" x2="465" y2="124" stroke="#CBD5E1" stroke-width="1.8" stroke-linecap="round" />
                    <line x1="448" y1="129" x2="465" y2="129" stroke="#CBD5E1" stroke-width="1.8" stroke-linecap="round" />

                    
                    <rect x="88" y="100" width="3.5" height="22" rx="1" fill="#EF4444" filter="drop-shadow(0 0 4px rgba(239,68,68,0.6))" />

                    
                    <line x1="364" y1="92" x2="364" y2="142" stroke="#003d99" stroke-width="1.2" opacity="0.6" />

                    
                    
                    <g transform="translate(161, 142)">
                        
                        <circle cx="0" cy="0" r="25" fill="#182230" />
                        <circle cx="0" cy="0" r="20" fill="url(#rimMetallic)" />
                        <circle cx="0" cy="0" r="18" fill="none" stroke="#64748B" stroke-width="1.2" />

                        
                        <g class="wheel-spokes-spin">
                            
                            <line x1="0" y1="-17" x2="0" y2="17" stroke="#F1F5F9" stroke-width="3" stroke-linecap="round" />
                            <line x1="-17" y1="0" x2="17" y2="0" stroke="#F1F5F9" stroke-width="3" stroke-linecap="round" />
                            <line x1="-12" y1="-12" x2="12" y2="12" stroke="#E2E8F0" stroke-width="2.6" stroke-linecap="round" />
                            <line x1="-12" y1="12" x2="12" y2="-12" stroke="#E2E8F0" stroke-width="2.6" stroke-linecap="round" />

                            
                            <circle cx="0" cy="0" r="6.5" fill="#0052cc" />
                            <circle cx="0" cy="0" r="3.2" fill="#FFFFFF" />
                        </g>
                    </g>

                    
                    <g transform="translate(399, 142)">
                        
                        <circle cx="0" cy="0" r="25" fill="#182230" />
                        <circle cx="0" cy="0" r="20" fill="url(#rimMetallic)" />
                        <circle cx="0" cy="0" r="18" fill="none" stroke="#64748B" stroke-width="1.2" />

                        
                        <g class="wheel-spokes-spin">
                            
                            <line x1="0" y1="-17" x2="0" y2="17" stroke="#F1F5F9" stroke-width="3" stroke-linecap="round" />
                            <line x1="-17" y1="0" x2="17" y2="0" stroke="#F1F5F9" stroke-width="3" stroke-linecap="round" />
                            <line x1="-12" y1="-12" x2="12" y2="12" stroke="#E2E8F0" stroke-width="2.6" stroke-linecap="round" />
                            <line x1="-12" y1="12" x2="12" y2="-12" stroke="#E2E8F0" stroke-width="2.6" stroke-linecap="round" />

                            
                            <circle cx="0" cy="0" r="6.5" fill="#0052cc" />
                            <circle cx="0" cy="0" r="3.2" fill="#FFFFFF" />
                        </g>
                    </g>
                </g>
            </svg>
        </div>

        
        <div class="mt-3.5 flex flex-col items-center">
            <a href="{{ route('passenger.routes') }}" class="px-8 py-3 bg-[#0052cc] hover:bg-[#0047b3] text-white font-bold rounded-xl shadow-lg shadow-blue-600/25 flex items-center gap-2 transition-all hover:scale-105 active:scale-95 text-xs sm:text-sm">
                <span>Mulai Sekarang</span>
                <span class="text-sm">→</span>
            </a>

            <p class="mt-2 text-xs text-slate-500 font-medium">
                Sudah punya reservasi? 
                <button type="button" onclick="openCheckTicketModal()" class="text-[#0052cc] font-bold hover:underline transition-colors focus:outline-none">
                    Cek Status Tiket
                </button>
            </p>
        </div>

        
        <div id="search-card" class="w-full max-w-4xl mt-5 bg-white rounded-3xl shadow-xl shadow-slate-200/70 border border-slate-100 p-3.5 sm:p-4 text-left relative z-30 transition-all">
            <form action="{{ route('passenger.routes') }}" method="GET" id="search-form" class="grid grid-cols-1 md:grid-cols-12 gap-2.5 items-center">

                
                <div class="md:col-span-3 relative group">
                    <div class="p-3 bg-slate-50/80 hover:bg-slate-100/70 border border-slate-200/70 rounded-2xl cursor-pointer transition-all flex items-center gap-3" onclick="toggleDropdown('origin-menu', event)">
                        
                        <div class="w-4 h-4 rounded-full border-[3.5px] border-[#0052cc] flex-shrink-0"></div>
                        <div class="min-w-0 flex-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block leading-tight">
                                KOTA ASAL
                            </span>
                            <div class="flex items-center justify-between">
                                <span id="display-origin" class="text-xs sm:text-sm font-extrabold text-slate-800 truncate">
                                    Purwokerto (PWT)
                                </span>
                                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-blue-600 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="origin" id="input-origin" value="Purwokerto (PWT)">

                    
                    <div id="origin-menu" class="hidden absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-2xl border border-slate-200/80 py-2 z-50 max-h-64 overflow-y-auto">
                        <div class="px-3.5 py-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            Pilih Titik Keberangkatan
                        </div>
                        <div id="origin-options-list" class="divide-y divide-slate-50">
                            
                        </div>
                    </div>
                </div>

                
                <div class="hidden md:flex md:col-span-1 justify-center">
                    <button type="button" onclick="swapOriginDestination()" title="Tukar Kota Asal & Tujuan" class="w-9 h-9 rounded-full bg-slate-50 hover:bg-blue-50 text-slate-500 hover:text-[#0052cc] border border-slate-200 flex items-center justify-center cursor-pointer transition-all hover:rotate-180 hover:scale-110 active:scale-95 shadow-sm">
                        <svg class="w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3 4 7l4 4"/><path d="M4 7h16"/><path d="m16 21 4-4-4-4"/><path d="M20 17H4"/></svg>
                    </button>
                </div>

                
                <div class="md:hidden flex justify-center -my-1">
                    <button type="button" onclick="swapOriginDestination()" class="px-3 py-1 bg-slate-100 text-[#0052cc] text-xs font-bold rounded-full border border-slate-200 flex items-center gap-1.5 shadow-sm">
                        <svg class="w-3.5 h-3.5 text-[#0052cc]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3 4 7l4 4"/><path d="M4 7h16"/><path d="m16 21 4-4-4-4"/><path d="M20 17H4"/></svg>
                        <span>Tukar Asal & Tujuan</span>
                    </button>
                </div>

                
                <div class="md:col-span-3 relative group">
                    <div class="p-3 bg-slate-50/80 hover:bg-slate-100/70 border border-slate-200/70 rounded-2xl cursor-pointer transition-all flex items-center gap-3" onclick="toggleDropdown('dest-menu', event)">
                        
                        <div class="w-4 h-4 flex-shrink-0 text-[#0052cc]">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block leading-tight">
                                KOTA TUJUAN
                            </span>
                            <div class="flex items-center justify-between">
                                <span id="display-destination" class="text-xs sm:text-sm font-extrabold text-slate-800 truncate">
                                    Jakarta (Semanggi / Blok M)
                                </span>
                                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-blue-600 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="destination" id="input-destination" value="Jakarta (Semanggi / Blok M)">

                    
                    <div id="dest-menu" class="hidden absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-2xl border border-slate-200/80 py-2 z-50 max-h-64 overflow-y-auto">
                        <div class="px-3.5 py-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            Pilih Rute Tujuan Tersedia
                        </div>
                        <div id="dest-options-list" class="divide-y divide-slate-50">
                            
                        </div>
                    </div>
                </div>

                
                <div class="md:col-span-3 relative group">
                    <div class="p-3 bg-slate-50/80 hover:bg-slate-100/70 border border-slate-200/70 rounded-2xl cursor-pointer transition-all flex items-center gap-2.5" onclick="toggleDropdown('date-menu', event)">
                        
                        <div class="w-4 h-4 flex-shrink-0 text-[#0052cc]">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block leading-tight">
                                TANGGAL
                            </span>
                            <span id="display-date" class="text-xs font-extrabold text-slate-800 truncate block">
                                Hari ini, 24 Mei
                            </span>
                        </div>
                    </div>
                    <input type="hidden" name="date" id="input-date" value="Hari ini, 24 Mei">

                    
                    <div id="date-menu" class="hidden absolute top-full left-0 right-0 md:w-64 mt-2 bg-white rounded-2xl shadow-2xl border border-slate-200/80 py-2 z-50">
                        <div class="px-3.5 py-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            Pilih Tanggal Berangkat
                        </div>
                        <div class="divide-y divide-slate-50 text-xs">
                            <button type="button" onclick="selectDate('Hari ini, 24 Mei')" class="w-full text-left px-3.5 py-2 hover:bg-blue-50 text-slate-700 font-semibold flex items-center justify-between">
                                <span>Hari ini, 24 Mei 2026</span>
                                <span class="text-[10px] text-blue-600 font-bold">Tersedia</span>
                            </button>
                            <button type="button" onclick="selectDate('Besok, 25 Mei')" class="w-full text-left px-3.5 py-2 hover:bg-blue-50 text-slate-700 font-semibold flex items-center justify-between">
                                <span>Besok, 25 Mei 2026</span>
                                <span class="text-[10px] text-blue-600 font-bold">Tersedia</span>
                            </button>
                            <button type="button" onclick="selectDate('Lusa, 26 Mei')" class="w-full text-left px-3.5 py-2 hover:bg-blue-50 text-slate-700 font-semibold flex items-center justify-between">
                                <span>Lusa, 26 Mei 2026</span>
                                <span class="text-[10px] text-blue-600 font-bold">Tersedia</span>
                            </button>
                            <button type="button" onclick="selectDate('Rabu, 27 Mei')" class="w-full text-left px-3.5 py-2 hover:bg-blue-50 text-slate-700 font-semibold flex items-center justify-between">
                                <span>Rabu, 27 Mei 2026</span>
                                <span class="text-[10px] text-slate-400">Jadwal Padat</span>
                            </button>
                            <div class="p-2 border-t border-slate-100">
                                <label class="text-[10px] font-bold text-slate-400 block mb-1">Pilih dari Kalender:</label>
                                <input type="date" id="native-date-input" onchange="onNativeDateChanged(this.value)" class="w-full text-xs font-bold text-slate-700 bg-slate-50 border border-slate-200 rounded-lg p-1.5 focus:outline-none">
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="md:col-span-2">
                    <button type="submit" class="w-full py-3.5 px-6 bg-[#0052cc] hover:bg-[#0047b3] text-white font-bold rounded-2xl shadow-md shadow-blue-600/25 flex items-center justify-center gap-2 transition-all active:scale-95 text-sm">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <span>Cari</span>
                    </button>
                </div>
            </form>
        </div>

        
        <div class="mt-4 flex flex-col items-center gap-2 text-xs">
            
            <div class="flex flex-wrap items-center justify-center gap-2">
                <span class="text-slate-400 font-semibold flex items-center gap-1.5 mr-1 text-xs">
                    <svg class="w-3.5 h-3.5 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                        <polyline points="17 6 23 6 23 12"></polyline>
                    </svg>
                    <span>Rute Populer:</span>
                </span>

                
                <button type="button" onclick="quickApplyRoute('Purwokerto (PWT)', 'Jakarta (Semanggi / Blok M)')" class="px-3.5 py-1.5 bg-white/90 hover:bg-[#0052cc] hover:text-white border border-slate-200/80 rounded-full text-slate-700 font-medium transition-all shadow-sm active:scale-95 group">
                    Purwokerto → Jakarta <span class="text-slate-400 group-hover:text-blue-100 text-[11px] font-normal">(Rp 150rb)</span>
                </button>

                
                <button type="button" onclick="quickApplyRoute('Purwokerto (PWT)', 'Semarang (Simpang Lima / Kalibanteng)')" class="px-3.5 py-1.5 bg-white/90 hover:bg-[#0052cc] hover:text-white border border-slate-200/80 rounded-full text-slate-700 font-medium transition-all shadow-sm active:scale-95 group">
                    Purwokerto → Semarang <span class="text-slate-400 group-hover:text-blue-100 text-[11px] font-normal">(Rp 95rb)</span>
                </button>

                
                <button type="button" onclick="quickApplyRoute('Purwokerto (PWT)', 'Yogyakarta (Jombor / Giwangan)')" class="px-3.5 py-1.5 bg-white/90 hover:bg-[#0052cc] hover:text-white border border-slate-200/80 rounded-full text-slate-700 font-medium transition-all shadow-sm active:scale-95 group">
                    Purwokerto → Yogyakarta <span class="text-slate-400 group-hover:text-blue-100 text-[11px] font-normal">(Rp 85rb)</span>
                </button>
            </div>

            
            <div class="flex justify-center">
                <button type="button" onclick="quickApplyRoute('Purwokerto (PWT)', 'Bandung (Dipatiukur / Pasteur)')" class="px-4 py-1.5 bg-white/90 hover:bg-[#0052cc] hover:text-white border border-slate-200/80 rounded-full text-slate-700 font-medium transition-all shadow-sm active:scale-95 group">
                    Purwokerto → Bandung <span class="text-slate-400 group-hover:text-blue-100 text-[11px] font-normal">(Rp 140rb)</span>
                </button>
            </div>
        </div>
    </main>

    
    <footer class="bg-white border-t border-slate-200/70 px-6 sm:px-12 lg:px-20 py-4 text-xs text-slate-500 relative z-10">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
            
            <div class="flex items-center gap-2.5">
                <div class="w-5 h-5 rounded-md bg-[#0052cc] flex items-center justify-center text-white">
                    <svg class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <rect x="3" y="3" width="18" height="15" rx="3"></rect>
                    </svg>
                </div>
                <span class="font-extrabold text-slate-800">ShuttleGO Indonesia</span>
                <span class="text-slate-400">© 2025 ShuttleGO Transit Systems</span>
            </div>

            
            <div class="flex items-center gap-6 font-medium text-slate-500">
                <button type="button" onclick="openInfoModal('syarat')" class="hover:text-[#0052cc] transition-colors cursor-pointer">Syarat &amp; Ketentuan</button>
                <button type="button" onclick="openInfoModal('privasi')" class="hover:text-[#0052cc] transition-colors cursor-pointer">Kebijakan Privasi</button>
                <button type="button" onclick="openInfoModal('bantuan')" class="hover:text-[#0052cc] transition-colors cursor-pointer">Pusat Bantuan</button>
            </div>
        </div>
    </footer>
</div>




{{-- ===== INFO MODAL (Syarat, Privasi, Bantuan) ===== --}}
<div id="info-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-100 transform transition-all relative max-h-[80vh] overflow-y-auto">
        <button type="button" onclick="closeInfoModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div id="info-modal-content"></div>
    </div>
</div>
<div id="check-ticket-modal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-100 transform transition-all relative">
        
        <button type="button" onclick="closeCheckTicketModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-2xl bg-blue-50 text-[#0052cc] flex items-center justify-center font-black text-lg">
                <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
            </div>
            <div>
                <h3 class="text-lg font-black text-slate-900">Cek Status Reservasi Tiket</h3>
                <p class="text-xs text-slate-500">Masukkan kode booking tiket untuk memeriksa detail perjalanan Anda.</p>
            </div>
        </div>

        <form id="ticket-check-form" onsubmit="handleCheckTicket(event)" class="space-y-3">
            <div>
                <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">
                    KODE BOOKING / RESERVASI
                </label>
                <div class="relative">
                    <input type="text" id="ticket-code-input" placeholder="Masukkan Kode Booking / Reservasi Anda" class="w-full pl-4 pr-24 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#0052cc] uppercase" required>
                    <button type="submit" id="btn-submit-check" class="absolute right-1.5 top-1.5 bottom-1.5 px-4 bg-[#0052cc] hover:bg-[#0047b3] text-white rounded-lg text-xs font-bold transition-all shadow-sm">
                        Periksa
                    </button>
                </div>
            </div>
        </form>

        <div id="ticket-result" class="mt-4 hidden"></div>
    </div>
</div>




<style>
    /* ============================================
       WHEEL SPIN ANIMATION
    ============================================ */
    @keyframes spinWheelSmooth {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }
    .wheel-spokes-spin {
        animation: spinWheelSmooth 0.9s linear infinite;
        transform-origin: 0px 0px;
        will-change: transform;
    }

    /* ============================================
       BUS BODY BOUNCE (suspension feel)
    ============================================ */
    @keyframes busChassisBounce {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        25%       { transform: translateY(-1.5px) rotate(0.12deg); }
        50%       { transform: translateY(-2.8px) rotate(0deg); }
        75%       { transform: translateY(-1px) rotate(-0.1deg); }
    }
    .bus-body-chassis {
        animation: busChassisBounce 1.6s ease-in-out infinite;
        transform-origin: 275px 142px;
        will-change: transform;
    }

    /* ============================================
       GROUND SHADOW PULSE
    ============================================ */
    @keyframes shadowBreathPulse {
        0%, 100% { transform: scale(1, 1); opacity: 0.65; }
        50%       { transform: scale(0.97, 0.9); opacity: 0.45; }
    }
    .bus-ground-shadow {
        animation: shadowBreathPulse 1.6s ease-in-out infinite;
        transform-origin: 275px 152px;
        will-change: transform;
    }

    /* ============================================
       CITY PARALLAX — buildings scroll left
    ============================================ */
    @keyframes cityScroll {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .city-layer {
        animation: cityScroll 8s linear infinite;
        will-change: transform;
    }

    /* Scene container clips the scrolling city */
    .city-track {
        border-radius: 1rem;
        /* soft fade-out edges so buildings disappear naturally */
        -webkit-mask-image: linear-gradient(to right,
            transparent 0%,
            rgba(0,0,0,0.6) 8%,
            black 15%,
            black 85%,
            rgba(0,0,0,0.6) 92%,
            transparent 100%);
        mask-image: linear-gradient(to right,
            transparent 0%,
            rgba(0,0,0,0.6) 8%,
            black 15%,
            black 85%,
            rgba(0,0,0,0.6) 92%,
            transparent 100%);
    }
</style>




<script>
    // Seluruh keberangkatan ShuttleGO berpusat dari Purwokerto menuju berbagai kota tujuan
    const routesCatalogData = {
        "Purwokerto (PWT)": {
            display: "Purwokerto (PWT)",
            terminal: "Purwokerto (Terminal Bulupitu)",
            destinations: [
                { display: "Jakarta (Semanggi / Blok M)", full: "Jakarta (Semanggi / Blok M)", price: "Rp 150rb", duration: "± 4 jam" },
                { display: "Semarang (Simpang Lima)", full: "Semarang (Simpang Lima / Kalibanteng)", price: "Rp 95rb", duration: "± 2 jam" },
                { display: "Yogyakarta (Jombor)", full: "Yogyakarta (Jombor / Giwangan)", price: "Rp 85rb", duration: "± 2 jam" },
                { display: "Bandung (Dipatiukur)", full: "Bandung (Dipatiukur / Pasteur)", price: "Rp 140rb", duration: "± 6 jam" },
                { display: "Surabaya (Bungurasih)", full: "Surabaya (Bungurasih / Juanda)", price: "Rp 150rb", duration: "± 10 jam" },
                { display: "Malang (Arjosari)", full: "Malang (Arjosari / Stasiun Kota)", price: "Rp 140rb", duration: "± 8 jam" },
                { display: "Solo (Tirtonadi)", full: "Solo (Tirtonadi)", price: "Rp 90rb", duration: "± 3.5 jam" }
            ]
        }
    };

    let selectedOriginKey = "Purwokerto (PWT)";
    let selectedDestObj = routesCatalogData["Purwokerto (PWT)"].destinations[0];

    // Initialize dropdowns
    function initDropdowns() {
        // Build origin list (Hub Tunggal Purwokerto)
        const origList = document.getElementById('origin-options-list');
        if (!origList) return;
        origList.innerHTML = '';
        Object.keys(routesCatalogData).forEach(key => {
            const isSelected = key === selectedOriginKey;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = `w-full text-left px-3.5 py-2.5 hover:bg-blue-50 text-slate-700 font-semibold text-xs flex items-center justify-between transition-colors ${isSelected ? 'bg-blue-50/60 text-[#0052cc]' : ''}`;
            btn.innerHTML = `
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full border-2 ${isSelected ? 'border-[#0052cc] bg-[#0052cc]' : 'border-slate-300'}"></span>
                    <span class="font-bold">${key}</span>
                </div>
                <span class="text-[10px] text-[#0052cc] bg-blue-50 px-2 py-0.5 rounded-full font-bold">Hub Keberangkatan</span>
            `;
            btn.onclick = () => selectOrigin(key);
            origList.appendChild(btn);
        });

        updateDestinationOptions();
    }

    function selectOrigin(originKey) {
        selectedOriginKey = originKey;
        const disp = document.getElementById('display-origin');
        const inp = document.getElementById('input-origin');
        if (disp) disp.innerText = originKey;
        if (inp) inp.value = originKey;
        closeAllDropdowns();
        updateDestinationOptions();
    }

    function updateDestinationOptions() {
        const destList = document.getElementById('dest-options-list');
        if (!destList) return;
        destList.innerHTML = '';
        const availableDest = routesCatalogData[selectedOriginKey]?.destinations || [];

        availableDest.forEach(dest => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'w-full text-left px-3.5 py-2.5 hover:bg-blue-50 text-slate-700 font-semibold text-xs flex items-center justify-between transition-colors';
            btn.innerHTML = `
                <div class="flex items-center gap-2.5">
                    <span class="text-[#0052cc] text-xs"><svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg></span>
                    <span class="font-bold">${dest.display}</span>
                </div>
                <span class="text-[10px] font-bold text-[#0052cc] bg-blue-50 px-2 py-0.5 rounded-full">${dest.price}</span>
            `;
            btn.onclick = () => selectDestination(dest);
            destList.appendChild(btn);
        });

        // Set default destination for this origin
        if (availableDest.length > 0) {
            selectDestination(availableDest[0]);
        }
    }

    function selectDestination(dest) {
        selectedDestObj = dest;
        const disp = document.getElementById('display-destination');
        const inp = document.getElementById('input-destination');
        if (disp) disp.innerText = dest.display;
        if (inp) inp.value = dest.full;
        closeAllDropdowns();
    }

    // Info saat tombol tukar asal/tujuan diklik (keberangkatan khusus dari Purwokerto)
    function swapOriginDestination() {
        if (typeof window.showCenterPopup === 'function') {
            window.showCenterPopup({
                title: 'Keberangkatan dari Purwokerto',
                message: 'Seluruh layanan travel HiAce ShuttleGO hanya melayani keberangkatan dari Hub Purwokerto menuju berbagai kota tujuan.',
                type: 'info'
            });
        }
    }

    // Quick Apply from popular pills
    function quickApplyRoute(origKey, destFull) {
        if (routesCatalogData[origKey]) {
            selectOrigin(origKey);
            const foundDest = routesCatalogData[origKey].destinations.find(d => d.full === destFull || d.display.includes(destFull.split(' ')[0]));
            if (foundDest) {
                selectDestination(foundDest);
            }
        }
        document.getElementById('search-card')?.scrollIntoView({ behavior: 'smooth' });
    }

    // Date Picker Logic
    function selectDate(dateString) {
        const disp = document.getElementById('display-date');
        const inp = document.getElementById('input-date');
        if (disp) disp.innerText = dateString;
        if (inp) inp.value = dateString;
        closeAllDropdowns();
    }

    function onNativeDateChanged(val) {
        if (!val) return;
        const d = new Date(val);
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const formatted = `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
        selectDate(formatted);
    }

    // Dropdown toggles
    function toggleDropdown(id, e) {
        if (e) e.stopPropagation();
        const el = document.getElementById(id);
        if (!el) return;
        const isHidden = el.classList.contains('hidden');
        closeAllDropdowns();
        if (isHidden) {
            el.classList.remove('hidden');
        }
    }

    function closeAllDropdowns() {
        document.getElementById('origin-menu')?.classList.add('hidden');
        document.getElementById('dest-menu')?.classList.add('hidden');
        document.getElementById('date-menu')?.classList.add('hidden');
    }

    // Click outside to close dropdowns
    document.addEventListener('click', (e) => {
        if (!e.target.closest('#search-card')) {
            closeAllDropdowns();
        }
    });

    // Info Modal Logic (Syarat, Privasi, Bantuan)
    const infoContent = {
        syarat: {
            title: 'Syarat & Ketentuan',
            icon: '📋',
            body: `
                <p class="text-xs text-slate-600 leading-relaxed mb-3">Dengan menggunakan layanan ShuttleGO, Anda menyetujui syarat dan ketentuan berikut:</p>
                <ul class="text-xs text-slate-600 space-y-2 list-none">
                    <li class="flex gap-2"><span class="text-blue-500 mt-0.5">●</span><span>Pemesanan tiket bersifat mengikat setelah pembayaran berhasil dikonfirmasi.</span></li>
                    <li class="flex gap-2"><span class="text-blue-500 mt-0.5">●</span><span>Pembatalan tiket paling lambat 2 jam sebelum keberangkatan. Biaya pembatalan sebesar 10%.</span></li>
                    <li class="flex gap-2"><span class="text-blue-500 mt-0.5">●</span><span>Penumpang wajib hadir di titik jemput 10 menit sebelum jadwal keberangkatan.</span></li>
                    <li class="flex gap-2"><span class="text-blue-500 mt-0.5">●</span><span>ShuttleGO berhak membatalkan perjalanan akibat kondisi force majeure (bencana alam, gangguan keamanan, dll).</span></li>
                    <li class="flex gap-2"><span class="text-blue-500 mt-0.5">●</span><span>Data penumpang digunakan semata-mata untuk keperluan pemesanan dan tidak disebarkan ke pihak ketiga.</span></li>
                    <li class="flex gap-2"><span class="text-blue-500 mt-0.5">●</span><span>Kapasitas bagasi maksimal 20 kg per penumpang.</span></li>
                </ul>
            `
        },
        privasi: {
            title: 'Kebijakan Privasi',
            icon: '🔒',
            body: `
                <p class="text-xs text-slate-600 leading-relaxed mb-3">ShuttleGO berkomitmen menjaga privasi dan keamanan data pengguna:</p>
                <ul class="text-xs text-slate-600 space-y-2 list-none">
                    <li class="flex gap-2"><span class="text-blue-500 mt-0.5">●</span><span>Data pribadi (nama, email, nomor telepon) dikumpulkan hanya untuk keperluan operasional pemesanan tiket.</span></li>
                    <li class="flex gap-2"><span class="text-blue-500 mt-0.5">●</span><span>Informasi pembayaran diproses melalui sistem QRIS yang terenkripsi dan tidak disimpan di server kami.</span></li>
                    <li class="flex gap-2"><span class="text-blue-500 mt-0.5">●</span><span>Kami tidak menjual, menyewakan, atau berbagi data pribadi Anda kepada pihak ketiga tanpa persetujuan.</span></li>
                    <li class="flex gap-2"><span class="text-blue-500 mt-0.5">●</span><span>Cookie digunakan untuk meningkatkan pengalaman pengguna di platform kami.</span></li>
                    <li class="flex gap-2"><span class="text-blue-500 mt-0.5">●</span><span>Anda dapat meminta penghapusan akun dan data dengan menghubungi layanan pelanggan kami.</span></li>
                </ul>
            `
        },
        bantuan: {
            title: 'Pusat Bantuan',
            icon: '💬',
            body: `
                <p class="text-xs text-slate-600 leading-relaxed mb-3">Ada pertanyaan atau kendala? Kami siap membantu Anda:</p>
                <div class="space-y-3">
                    <div class="flex gap-3 p-3 bg-blue-50 rounded-xl">
                        <span class="text-lg">📞</span>
                        <div>
                            <p class="text-xs font-bold text-slate-800">Telepon / WhatsApp</p>
                            <p class="text-xs text-slate-600">+62 812-3456-7890 (Senin–Sabtu, 06.00–22.00)</p>
                        </div>
                    </div>
                    <div class="flex gap-3 p-3 bg-blue-50 rounded-xl">
                        <span class="text-lg">📧</span>
                        <div>
                            <p class="text-xs font-bold text-slate-800">Email</p>
                            <p class="text-xs text-slate-600">bantuan@shuttlego.id (Respon dalam 1×24 jam)</p>
                        </div>
                    </div>
                    <div class="flex gap-3 p-3 bg-slate-50 rounded-xl">
                        <span class="text-lg">❓</span>
                        <div>
                            <p class="text-xs font-bold text-slate-800">Pertanyaan Umum</p>
                            <p class="text-xs text-slate-600">Gunakan fitur "Cek Status Tiket" di halaman utama untuk melacak pemesanan Anda.</p>
                        </div>
                    </div>
                </div>
            `
        }
    };

    function openInfoModal(type) {
        const modal = document.getElementById('info-modal');
        const content = document.getElementById('info-modal-content');
        const data = infoContent[type];
        if (!modal || !content || !data) return;
        content.innerHTML = `
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-2xl bg-blue-50 flex items-center justify-center text-xl">${data.icon}</div>
                <div>
                    <h3 class="text-base font-black text-slate-900">${data.title}</h3>
                    <p class="text-[11px] text-slate-400">ShuttleGO Indonesia</p>
                </div>
            </div>
            <div class="border-t border-slate-100 pt-4">${data.body}</div>
        `;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeInfoModal() {
        const modal = document.getElementById('info-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Close info modal on backdrop click
    document.getElementById('info-modal')?.addEventListener('click', (e) => {
        if (e.target === document.getElementById('info-modal')) closeInfoModal();
    });

    // Check Ticket Modal Logic
    function openCheckTicketModal() {
        const modal = document.getElementById('check-ticket-modal');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.getElementById('ticket-code-input')?.focus();
    }

    function closeCheckTicketModal() {
        const modal = document.getElementById('check-ticket-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function fillTestCode(code) {
        const inp = document.getElementById('ticket-code-input');
        if (inp) inp.value = code;
        handleCheckTicket(new Event('submit'));
    }

    async function handleCheckTicket(e) {
        if (e && e.preventDefault) e.preventDefault();
        const code = document.getElementById('ticket-code-input')?.value.trim();
        if (!code) return;

        const resBox = document.getElementById('ticket-result');
        const btn = document.getElementById('btn-submit-check');
        if (btn) {
            btn.innerText = 'Memeriksa...';
            btn.disabled = true;
        }

        try {
            const resp = await fetch(`/api/cek-tiket?code=${encodeURIComponent(code)}`);
            const data = await resp.json();

            if (resBox) {
                resBox.classList.remove('hidden');
                if (data.success && data.booking) {
                    const b = data.booking;
                    const statusBadge = b.status === 'Dibayar' 
                        ? '<span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">Dibayar (Aktif)</span>'
                        : (b.status === 'Menunggu' 
                            ? '<span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold">Menunggu Pembayaran</span>'
                            : '<span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold">' + b.status + '</span>');

                    resBox.innerHTML = `
                        <div class="p-4 bg-blue-50/60 rounded-2xl border border-blue-100 text-left space-y-3">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase">KODE RESERVASI</span>
                                    <div class="font-mono font-black text-sm text-[#0052cc]">${b.code}</div>
                                </div>
                                <div>${statusBadge}</div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-xs border-t border-blue-100/60 pt-2.5">
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Nama Penumpang</span>
                                    <span class="font-bold text-slate-800">${b.passenger}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Rute Perjalanan</span>
                                    <span class="font-bold text-slate-800">${b.route}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Waktu Berangkat</span>
                                    <span class="font-bold text-slate-800">${b.date} • ${b.time}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block text-[10px]">Armada & Kursi</span>
                                    <span class="font-bold text-slate-800">${b.vehicle_type} (Kursi ${b.seats})</span>
                                </div>
                                <div class="col-span-2 bg-white/70 p-2 rounded-xl border border-blue-100/60">
                                    <span class="text-slate-400 block text-[10px]">Titik Jemput Resmi</span>
                                    <span class="font-bold text-[#0052cc]">${b.pickup_point || 'Pool ShuttleGO Bulupitu (Pusat)'}</span>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-blue-100/60 flex items-center justify-between text-xs">
                                <span class="text-slate-500">Total Biaya: <strong class="text-blue-600">${b.price}</strong></span>
                                <a href="/login" class="px-3 py-1 bg-[#0052cc] text-white rounded-lg font-bold hover:bg-[#0047b3] transition-colors">
                                    Unduh E-Tiket →
                                </a>
                            </div>
                        </div>
                    `;
                } else {
                    resBox.innerHTML = `
                        <div class="p-3.5 bg-rose-50 rounded-2xl border border-rose-200 text-rose-700 text-xs text-left flex items-start gap-2.5">
                            <svg class="w-4 h-4 inline-block text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" x2="12" y1="9" y2="13"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg>
                            <div>
                                <strong class="block font-bold">Data Reservasi Tidak Ditemukan</strong>
                                <span>${data.message || 'Pastikan nomor booking yang Anda masukkan sudah benar.'}</span>
                            </div>
                        </div>
                    `;
                }
            }
        } catch (err) {
            if (resBox) {
                resBox.classList.remove('hidden');
                resBox.innerHTML = `
                    <div class="p-3 bg-rose-50 rounded-xl text-rose-700 text-xs text-left">
                        Gagal menghubungi server untuk verifikasi tiket. Silakan coba kembali.
                    </div>
                `;
            }
        } finally {
            if (btn) {
                btn.innerText = 'Periksa';
                btn.disabled = false;
            }
        }
    }

    // Run on DOM load
    document.addEventListener('DOMContentLoaded', () => {
        initDropdowns();
    });
</script>
@endsection
