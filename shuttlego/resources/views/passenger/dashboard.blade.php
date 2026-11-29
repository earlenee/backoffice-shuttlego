@extends('layouts.app')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                Hi, {{ Auth::user()->name ?? 'Farah' }}! <svg class="w-5 h-5 inline-block text-amber-500 animate-pulse" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 11V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v0"/><path d="M14 10V4a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v2"/><path d="M10 10.5V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v8"/><path d="M18 8a2 2 0 1 1 4 0v6a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.86-5.99-2.34l-3.6-3.6a2 2 0 0 1 2.83-2.82L7 15"/></svg>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500">
                Selamat datang kembali! Mau bepergian ke mana hari ini?
            </p>
        </div>
    </div>

    
    <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 rounded-3xl p-6 sm:p-8 text-white relative overflow-hidden shadow-lg shadow-blue-500/15">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-block px-2.5 py-1 bg-white/20 backdrop-blur-md rounded-md text-[10px] font-extrabold uppercase tracking-wider text-blue-100 mb-2">
                PROMO PENGGUNA BARU
            </span>
            <h2 class="text-2xl sm:text-3xl font-black tracking-tight leading-tight">
                Diskon 20% untuk perjalanan pertamamu!
            </h2>
            <p class="text-xs sm:text-sm text-blue-100 mt-2 leading-relaxed">
                Nikmati armada eksekutif dengan fasilitas reclining seat, Wi-Fi gratis, serta tepat waktu. Gunakan kode: 
                <span class="font-mono font-bold bg-white/20 px-2 py-0.5 rounded text-white">GOFIRST20</span>
            </p>
            <div class="mt-5 flex items-center gap-4">
                <a href="{{ route('passenger.routes') }}" class="px-5 py-2.5 bg-white text-blue-700 font-bold text-xs rounded-xl shadow-md hover:bg-blue-50 transition-all">
                    Pesan Sekarang
                </a>
                <span class="text-[11px] text-blue-200">
                    *S&K Berlaku hingga 30 Nov
                </span>
            </div>
        </div>

        <div class="hidden lg:block absolute right-8 top-1/2 -translate-y-1/2 opacity-90">
            <div class="w-56 h-32 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 p-3.5 shadow-inner flex flex-col justify-between">
                <div class="flex items-center justify-between text-xs font-bold">
                    <span>HiAce Premio VIP</span>
                    <span class="px-1.5 py-0.5 bg-emerald-400 text-slate-900 rounded text-[10px]">Ready</span>
                </div>
                <div class="flex justify-center text-4xl">
                    <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6v6"/><path d="M15 6v6"/><path d="M2 12h19.6"/><path d="M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3"/><circle cx="7" cy="18" r="2"/><path d="M9 18h5"/><circle cx="16" cy="18" r="2"/></svg>
                </div>
                <div class="text-[10px] text-blue-200 flex justify-between">
                    <span>Captain Seat 135°</span>
                    <span>Full AC & WiFi</span>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6v6"/><path d="M15 6v6"/><path d="M2 12h19.6"/><path d="M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3"/><circle cx="7" cy="18" r="2"/><path d="M9 18h5"/><circle cx="16" cy="18" r="2"/></svg>
                    <span>Cari Tiket Shuttle</span>
                </h3>
                <a href="{{ route('passenger.routes') }}" class="text-xs text-blue-600 font-semibold hover:underline">
                    Lihat Semua Rute →
                </a>
            </div>

            <form action="{{ route('passenger.routes') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200">
                    <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">
                        KOTA KEBERANGKATAN
                    </label>
                    <div class="flex items-center gap-2">
                        <span class="text-blue-600 text-xs"><svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg></span>
                        <input type="text" name="origin" value="Purwokerto (PWT)" class="bg-transparent text-xs font-bold text-slate-800 focus:outline-none w-full">
                    </div>
                </div>

                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200">
                    <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">
                        KOTA TUJUAN
                    </label>
                    <div class="flex items-center gap-2">
                        <span class="text-blue-600 text-xs"><svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg></span>
                        <input type="text" name="destination" value="Jakarta (Semanggi / Blok M)" class="bg-transparent text-xs font-bold text-slate-800 focus:outline-none w-full">
                    </div>
                </div>

                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200">
                    <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">
                        TANGGAL BERANGKAT
                    </label>
                    <div class="flex items-center gap-2">
                        <span class="text-blue-600 text-xs"><svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg></span>
                        <input type="text" name="date" value="11/22/2025" class="bg-transparent text-xs font-bold text-slate-800 focus:outline-none w-full">
                    </div>
                </div>

                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200">
                    <label class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">
                        PENUMPANG
                    </label>
                    <div class="flex items-center gap-2">
                        <span class="text-blue-600 text-xs"><svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 9V6a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v3"/><path d="M3 11v5a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5a2 2 0 0 0-4 0v2H7v-2a2 2 0 0 0-4 0Z"/><path d="M5 18v2"/><path d="M19 18v2"/></svg></span>
                        <input type="text" value="1 Kursi Eksekutif" class="bg-transparent text-xs font-bold text-slate-800 focus:outline-none w-full">
                    </div>
                </div>

                <div class="sm:col-span-2 mt-2 flex items-center justify-between">
                    <span class="text-xs text-slate-500 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 inline-block text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Garansi Kursi Pasti Tersedia & Berangkat</span>
                    </span>

                    <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-500/20 transition-all">
                        Cari Tiket
                    </button>
                </div>
            </form>
        </div>

        
        <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
            @if($activeBooking)
            <div>
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                        <span class="text-[10px] font-black uppercase tracking-wider text-blue-600">
                            TIKET AKTIF HARI INI
                        </span>
                    </div>
                    <span class="text-[10px] font-mono text-slate-400 font-bold">
                        Kode: {{ $activeBooking->booking_code }}
                    </span>
                </div>

                <div class="mt-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-black text-slate-900">{{ explode(' ', $activeBooking->origin)[0] }}</p>
                            <p class="text-[11px] text-slate-500">(Semanggi)</p>
                        </div>
                        <div class="flex flex-col items-center px-2">
                            <span class="text-[10px] font-bold text-blue-600">HiAce Premio</span>
                            <div class="w-16 h-0.5 bg-blue-200 relative my-1">
                                <div class="w-1.5 h-1.5 rounded-full bg-blue-600 absolute -top-[2px] right-0"></div>
                            </div>
                            <span class="text-[9px] text-slate-400">± 4 Jam</span>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-black text-slate-900">{{ explode(' ', $activeBooking->destination)[0] }}</p>
                            <p class="text-[11px] text-slate-500">(Bulupitu)</p>
                        </div>
                    </div>

                    <div class="mt-4 p-3 bg-slate-50 rounded-xl text-xs space-y-1.5 border border-slate-100">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Waktu:</span>
                            <span class="font-bold text-slate-800">{{ $activeBooking->date }} • {{ $activeBooking->time }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Kursi:</span>
                            <span class="font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-200">
                                {{ implode(', ', (array) $activeBooking->seats) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-2 pt-3 border-t border-slate-100">
                <a href="{{ route('passenger.bookings') }}" class="py-2.5 px-3 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold rounded-xl flex items-center justify-center gap-1.5 transition-colors">
                    <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span>E-Tiket & QR</span>
                </a>
                <button onclick="alert('Pelacakan GPS: Armada Toyota HiAce Premio sedang melintas Tol Cipali KM 102. Kecepatan 85 km/jam, Tepat Waktu.')" class="py-2.5 px-3 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl flex items-center justify-center gap-1.5 transition-colors">
                    <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                    <span>Lacak Armada</span>
                </button>
            </div>
            @endif
        </div>
    </div>

    
    <div>
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-lg font-black text-slate-900 tracking-tight">Promo Spesial</h3>
                <p class="text-xs text-slate-500">Tarif terbaik untuk rute intercity terpopuler</p>
            </div>
            <a href="{{ route('passenger.routes') }}" class="text-xs text-blue-600 font-bold hover:underline">
                Lihat Semua →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            
            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2 py-0.5 bg-rose-50 text-rose-700 text-[10px] font-black uppercase rounded tracking-wider border border-rose-200">
                            HEMAT 25%
                        </span>
                        <span class="text-[11px] text-slate-400 font-medium">± 4-5 Jam (Via Cipali)</span>
                    </div>
                    <h4 class="text-base font-extrabold text-slate-900">Purwokerto → Jakarta</h4>
                    <p class="text-xs text-slate-500 mt-1">Pool Kranji, Pancoran, Semanggi & Grogol</p>
                    <div class="mt-3 text-xs text-slate-600 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>Berangkat tiap 60 Menit</span>
                    </div>
                </div>

                <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-slate-400 block">Mulai dari</span>
                        <span class="text-sm font-black text-blue-600">Rp 150.000</span>
                    </div>
                    <a href="{{ route('passenger.seat_selection', 1) }}" class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg transition-colors">
                        Pilih
                    </a>
                </div>
            </div>

            
            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2 py-0.5 bg-amber-50 text-amber-700 text-[10px] font-black uppercase rounded tracking-wider border border-amber-200">
                            FAVORIT MAHASISWA
                        </span>
                        <span class="text-[11px] text-slate-400 font-medium">± 2 Jam Cepat</span>
                    </div>
                    <h4 class="text-base font-extrabold text-slate-900">Purwokerto → Semarang</h4>
                    <p class="text-xs text-slate-500 mt-1">Simpang Lima, Banyumanik & Bandara AYIA</p>
                    <div class="mt-3 text-xs text-slate-600 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>Berangkat tiap 45 Menit</span>
                    </div>
                </div>

                <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-slate-400 block">Mulai dari</span>
                        <span class="text-sm font-black text-blue-600">Rp 95.000</span>
                    </div>
                    <a href="{{ route('passenger.seat_selection', 3) }}" class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg transition-colors">
                        Pilih
                    </a>
                </div>
            </div>

            
            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 text-[10px] font-black uppercase rounded tracking-wider border border-indigo-200">
                            WEEKEND DEAL
                        </span>
                        <span class="text-[11px] text-slate-400 font-medium">± 6 Jam Nyaman</span>
                    </div>
                    <h4 class="text-base font-extrabold text-slate-900">Purwokerto → Bandung</h4>
                    <p class="text-xs text-slate-500 mt-1">Dipatiukur, Pasteur & Buah Batu</p>
                    <div class="mt-3 text-xs text-slate-600 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>Berangkat tiap 90 Menit</span>
                    </div>
                </div>

                <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-slate-400 block">Mulai dari</span>
                        <span class="text-sm font-black text-blue-600">Rp 165.000</span>
                    </div>
                    <a href="{{ route('passenger.seat_selection', 4) }}" class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg transition-colors">
                        Pilih
                    </a>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
        <div class="p-5 bg-white rounded-2xl border border-slate-200 shadow-sm flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 font-bold text-lg">
                <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 9V6a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v3"/><path d="M3 11v5a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5a2 2 0 0 0-4 0v2H7v-2a2 2 0 0 0-4 0Z"/><path d="M5 18v2"/><path d="M19 18v2"/></svg>
            </div>
            <div>
                <h5 class="text-xs font-bold text-slate-900">Pilih Kursi Sendiri</h5>
                <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                    Bebas tentukan posisi duduk ternyaman saat checkout secara visual.
                </p>
            </div>
        </div>

        <div class="p-5 bg-white rounded-2xl border border-slate-200 shadow-sm flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 font-bold text-lg">
                <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
            </div>
            <div>
                <h5 class="text-xs font-bold text-slate-900">Bayar Instan QRIS</h5>
                <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                    Dukungan semua e-wallet & m-banking tanpa biaya admin sedikitpun.
                </p>
            </div>
        </div>

        <div class="p-5 bg-white rounded-2xl border border-slate-200 shadow-sm flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div>
                <h5 class="text-xs font-bold text-slate-900">Jaminan Tepat Waktu</h5>
                <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
                    Armada berangkat tepat jadwal tanpa harus menunggu bangku penuh.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
