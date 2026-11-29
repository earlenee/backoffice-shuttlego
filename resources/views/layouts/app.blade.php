<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'ShuttleGO — Executive Transit Portal' }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .badge-status-dibayar { background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .badge-status-menunggu { background-color: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .badge-status-selesai { background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .badge-status-dibatalkan { background-color: #fff1f2; color: #be123c; border: 1px solid #fecdd3; }
        .badge-status-aktif { background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .badge-status-perbaikan { background-color: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .badge-status-tidak-aktif { background-color: #fff1f2; color: #be123c; border: 1px solid #fecdd3; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased selection:bg-blue-600 selection:text-white">
    
    @include('partials.center-popup')

    @auth
        @php
            $navUser = Auth::user();
            $navActiveTickets = \App\Models\Booking::where('status', 'Dibayar')
                ->where(function ($q) use ($navUser) {
                    $q->where('user_id', $navUser->id)
                      ->orWhere('user_email', $navUser->email);
                })
                ->count();
        @endphp
        <div class="min-h-screen flex">
            
            <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between h-screen sticky top-0 z-30 select-none shadow-[2px_0_12px_rgba(0,0,0,0.02)]">
                <div>
                    
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                        <a href="{{ route('passenger.dashboard') }}" class="flex items-center gap-2.5 group">
                            <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform font-black"><svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6v6"/><path d="M15 6v6"/><path d="M2 12h19.6"/><path d="M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3"/><circle cx="7" cy="18" r="2"/><path d="M9 18h5"/><circle cx="16" cy="18" r="2"/></svg></div>
                            <div>
                                <span class="font-extrabold text-xl tracking-tight text-slate-900">
                                    Shuttle<span class="text-blue-600">GO</span>
                                </span>
                                <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider -mt-1">
                                    Executive Transit
                                </p>
                            </div>
                        </a>
                    </div>

                    
                    <nav class="p-3.5 space-y-1 text-sm font-medium">
                        <a href="{{ route('passenger.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('passenger.dashboard') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-500/20' : 'text-slate-600 hover:text-blue-600 hover:bg-blue-50' }}">
                            <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            <span>Beranda</span>
                        </a>
                        <a href="{{ route('passenger.bookings') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('passenger.bookings') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-500/20' : 'text-slate-600 hover:text-blue-600 hover:bg-blue-50' }}">
                            <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
                            <span>Pemesanan</span>
                        </a>
                        <a href="{{ route('passenger.routes') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('passenger.routes') || request()->routeIs('passenger.seat_selection') || request()->routeIs('passenger.booking_summary') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-500/20' : 'text-slate-600 hover:text-blue-600 hover:bg-blue-50' }}">
                            <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" x2="9" y1="3" y2="18"/><line x1="15" x2="15" y1="6" y2="21"/></svg>
                            <span>Rute & Jadwal</span>
                        </a>
                        <a href="{{ route('passenger.profile') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('passenger.profile') ? 'bg-blue-600 text-white font-bold shadow-md shadow-blue-500/20' : 'text-slate-600 hover:text-blue-600 hover:bg-blue-50' }}">
                            <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                            <span>Pengaturan Akun</span>
                        </a>
                    </nav>
                </div>

                
                <div class="p-3.5 border-t border-slate-100 space-y-2">
                    <a href="{{ route('help') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('help') ? 'text-blue-600 bg-blue-50 font-bold' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                        <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                        <span>Pusat Bantuan</span>
                    </a>
                    <a href="{{ route('about') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('about') ? 'text-blue-600 bg-blue-50 font-bold' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                        <svg class="w-4 h-4 inline-block text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="12 16v-4"/><path d="12 8h.01"/></svg>
                        <span>Tentang Aplikasi</span>
                    </a>

                    
                    @if($navUser->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between px-3 py-2 bg-gradient-to-r from-slate-900 to-blue-950 text-white rounded-xl text-xs font-bold shadow hover:opacity-95 transition-opacity">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <span>Panel Admin (CRUD)</span>
                        </span>
                        <span>→</span>
                    </a>
                    @endif

                    
                    <div class="px-3 py-2 bg-slate-50 rounded-lg border border-slate-100">
                        <div class="flex items-center gap-1.5 text-[10px] text-emerald-600 font-bold uppercase tracking-wider">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            Operasional 24/7
                        </div>
                        <p class="text-[10px] text-slate-400 mt-0.5 leading-tight">
                            Sistem aktif melayani armada intercity.
                        </p>
                    </div>

                    <a href="{{ route('logout') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 rounded-xl transition-colors">
                        <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                        <span>Keluar</span>
                    </a>
                </div>
            </aside>

            
            <div class="flex-1 flex flex-col min-w-0">
                
                <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-20 px-6 flex items-center justify-between shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
                    
                    <form action="{{ route('passenger.routes') }}" method="GET" class="relative w-full max-w-md">
                        <input type="text" name="destination" value="{{ request('destination') }}" placeholder="Cari kota tujuan atau rute..." class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><svg class="w-4 h-4 inline-block text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></span>
                    </form>

                    
                    <div class="flex items-center gap-3">
                        <a href="{{ route('passenger.bookings') }}" class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-full text-xs text-slate-700 font-medium">
                            <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
                            <span>Tiket Aktif: <strong class="text-blue-600">{{ $navActiveTickets }} Perjalanan</strong></span>
                        </a>

                        <div class="hidden md:flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 border border-amber-200 rounded-full text-xs text-amber-800 font-medium">
                            <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m8 21 8 0"/><path d="M12 17v4"/><path d="M7 4h10"/><path d="M18 4v7a6 6 0 0 1-12 0V4Z"/></svg>
                            <span>POIN GO: <strong class="text-amber-700">{{ $navUser->points ?? 0 }} Pts</strong></span>
                        </div>

                        <a href="{{ route('passenger.profile') }}" class="flex items-center gap-2 pl-2 pr-3 py-1 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-full transition-colors">
                            @if($navUser->avatar_url)
                                <img src="{{ $navUser->avatar_url }}" alt="{{ $navUser->name }}" class="w-7 h-7 rounded-full object-cover ring-2 ring-blue-500/20">
                            @else
                                <div class="w-7 h-7 rounded-full bg-[#0052cc] text-white flex items-center justify-center text-xs font-extrabold ring-2 ring-blue-500/20">
                                    {{ strtoupper(substr($navUser->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="text-left leading-tight hidden sm:block">
                                <p class="text-xs font-bold text-slate-800">{{ $navUser->name }}</p>
                                <p class="text-[10px] text-blue-600 font-semibold">{{ $navUser->membership_tier ?? 'Member' }}</p>
                            </div>
                        </a>
                    </div>
                </header>

                
                <main class="flex-1 overflow-y-auto pb-12">
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        <div class="min-h-screen bg-gradient-to-b from-[#FFFFFF] via-[#F2F7FD] to-[#E3EDF9] flex flex-col justify-between">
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
                    <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'text-[#0052cc] font-bold' : 'text-slate-600 hover:text-[#0052cc] transition-colors' }}">
                        Beranda
                    </a>
                    <a href="{{ route('passenger.routes') }}" class="{{ request()->routeIs('passenger.routes') ? 'text-[#0052cc] font-bold' : 'text-slate-600 hover:text-[#0052cc] transition-colors' }}">
                        Cek Rute
                    </a>
                    <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-[#0052cc] font-bold' : 'text-slate-600 hover:text-[#0052cc] transition-colors' }}">
                        Tentang Kami
                    </a>
                    <a href="{{ route('help') }}" class="{{ request()->routeIs('help') ? 'text-[#0052cc] font-bold' : 'text-slate-600 hover:text-[#0052cc] transition-colors' }}">
                        Bantuan
                    </a>
                </nav>

                <div class="flex items-center gap-3">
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
                </div>
            </header>

            <main class="flex-1 pb-12">
                @yield('content')
            </main>

            <footer class="bg-white border-t border-slate-200/70 px-6 sm:px-12 lg:px-20 py-4 text-xs text-slate-500">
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
                        <a href="{{ route('landing') }}" class="hover:text-[#0052cc] transition-colors">Beranda</a>
                        <a href="{{ route('about') }}" class="hover:text-[#0052cc] transition-colors">Tentang Kami</a>
                        <a href="{{ route('help') }}" class="hover:text-[#0052cc] transition-colors">Pusat Bantuan</a>
                    </div>
                </div>
            </footer>
        </div>
    @endauth
    @stack('scripts')
</body>
</html>
