<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'ShuttleGO — Driver Partner Portal' }}</title>
    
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
        .badge-status-aktif { background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .badge-status-perbaikan { background-color: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .badge-status-dibayar { background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .badge-status-menunggu { background-color: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .badge-status-selesai { background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .badge-status-dibatalkan { background-color: #fff1f2; color: #be123c; border: 1px solid #fecdd3; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased selection:bg-blue-600 selection:text-white">
    
    @include('partials.center-popup')

    <div class="min-h-screen flex">
        
        <!-- Sidebar Driver -->
        <aside class="w-64 bg-[#0B132B] text-slate-200 border-r border-slate-800 flex flex-col justify-between h-screen sticky top-0 z-30 select-none shadow-xl">
            <div>
                <!-- Brand Logo -->
                <div class="p-5 border-b border-slate-800/80">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-md shadow-blue-500/30 font-black">
                            <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6v6"/><path d="M15 6v6"/><path d="M2 12h19.6"/><path d="M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3"/><circle cx="7" cy="18" r="2"/><path d="M9 18h5"/><circle cx="16" cy="18" r="2"/></svg>
                        </div>
                        <div>
                            <span class="font-extrabold text-lg tracking-tight text-white flex items-center">
                                Shuttle<span class="text-blue-500">GO</span>
                            </span>
                            <div class="flex items-center gap-1.5">
                                <span class="text-[10px] text-emerald-400 font-bold uppercase tracking-widest">
                                    PORTAL DRIVER
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="p-3 space-y-1 text-sm font-medium">
                    <a href="{{ route('driver.dashboard') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('driver.dashboard') ? 'bg-blue-600 text-white font-bold shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                        <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        <span>Beranda Tugas</span>
                    </a>
                    <a href="{{ route('driver.schedules') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('driver.schedules') || request()->routeIs('driver.schedule_detail') ? 'bg-blue-600 text-white font-bold shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                        <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M8 2v4"/><path d="M16 2v4"/><path d="M3 10h18"/></svg>
                        <span>Jadwal Perjalanan</span>
                    </a>
                </nav>
            </div>

            <!-- Profile & Logout -->
            <div class="p-4 border-t border-slate-800/80 space-y-3">
                <div class="p-3 bg-white/5 rounded-2xl border border-white/5 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 text-white font-black flex items-center justify-center text-sm shadow">
                        DR
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name ?? 'Driver Senior' }}</p>
                        <p class="text-[10px] text-emerald-400 font-mono flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            Driver Aktif
                        </p>
                    </div>
                </div>

                <a href="{{ route('logout') }}" class="w-full flex items-center gap-2.5 px-3 py-2 text-xs font-medium text-rose-400 hover:bg-rose-500/10 rounded-xl transition-colors">
                    <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                    <span>Keluar Sesi Driver</span>
                </a>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Bar -->
            <header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-20 px-6 flex items-center justify-between shadow-[0_2px_8px_rgba(0,0,0,0.02)]">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-extrabold text-slate-800">Operasional Driver Mitra Travel</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[10px] font-bold border border-blue-200">Toyota HiAce 15 Seat</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="text-xs font-bold text-slate-800">{{ Auth::user()->name ?? 'Driver' }}</p>
                        <p class="text-[10px] text-slate-400 font-mono">{{ Auth::user()->phone ?? '+62 813-9876-5432' }}</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-blue-600 text-white font-black flex items-center justify-center text-sm shadow">
                        {{ strtoupper(substr(Auth::user()->name ?? 'D', 0, 2)) }}
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto pb-12">
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
