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

    
    <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 rounded-3xl p-6 sm:p-8 text-white relative overflow-hidden shadow-lg shadow-blue-500/15 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div class="relative z-10 max-w-xl">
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

        <div class="relative z-10 w-full sm:w-72 shrink-0">
            <div class="w-full h-40 rounded-2xl overflow-hidden relative border border-white/25 shadow-2xl bg-slate-900 group">
                <img src="{{ asset('images/hiace-premio-vip.jpg') }}" alt="Toyota HiAce Premio VIP" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/15 to-slate-950/60 pointer-events-none"></div>
                <div class="absolute top-2.5 left-3 right-3 flex items-center justify-between text-xs font-bold">
                    <span class="drop-shadow-sm">HiAce Premio VIP</span>
                    <span class="px-2 py-0.5 bg-emerald-400 text-slate-900 rounded-md text-[10px] font-extrabold shadow-sm">Ready</span>
                </div>
                <div class="absolute bottom-2.5 left-3 right-3 text-[10px] text-blue-100 font-semibold flex items-center justify-between">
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

                @php
                    preg_match('/\(([^)]+)\)/', $activeBooking->origin ?? '', $origMatch);
                    preg_match('/\(([^)]+)\)/', $activeBooking->destination ?? '', $destMatch);
                    $origSub = $origMatch[1] ?? 'Pool Pusat';
                    $destSub = $destMatch[1] ?? 'Pool Tujuan';
                    $shortVehicle = str_replace('Toyota ', '', $activeBooking->vehicle_type ?? 'HiAce Premio');
                @endphp
                <div class="mt-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-black text-slate-900">{{ explode(' ', $activeBooking->origin)[0] }}</p>
                            <p class="text-[11px] text-slate-500">({{ $origSub }})</p>
                        </div>
                        <div class="flex flex-col items-center px-2">
                            <span class="text-[10px] font-bold text-blue-600">{{ $shortVehicle }}</span>
                            <div class="w-16 h-0.5 bg-blue-200 relative my-1">
                                <div class="w-1.5 h-1.5 rounded-full bg-blue-600 absolute -top-[2px] right-0"></div>
                            </div>
                            <span class="text-[9px] text-slate-400">± 4 Jam</span>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-black text-slate-900">{{ explode(' ', $activeBooking->destination)[0] }}</p>
                            <p class="text-[11px] text-slate-500">({{ $destSub }})</p>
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
                    <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
                    <span>E-Tiket & QR</span>
                </a>
                <button type="button" onclick="openTrackFleetModal({{ $activeBooking->id }})" class="py-2.5 px-3 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl flex items-center justify-center gap-1.5 transition-all active:scale-95 shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                    </span>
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

{{-- Modal Pelacakan GPS Armada Real-Time --}}
<div id="track-fleet-modal" class="fixed inset-0 z-50 bg-slate-900/65 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-5 sm:p-6 shadow-2xl border border-slate-100 relative max-h-[92vh] overflow-y-auto">
        {{-- Header Modal --}}
        <div class="flex items-start justify-between gap-4 pb-4 border-b border-slate-100">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-[10px] font-black uppercase tracking-wider text-emerald-700">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-500 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-600"></span>
                        </span>
                        LIVE GPS TRACKING
                    </span>
                    <span id="track-booking-code" class="text-[11px] font-mono font-bold text-slate-500">-</span>
                </div>
                <h3 id="track-route-title" class="text-lg font-black text-slate-900 mt-1.5">Memuat pelacakan armada...</h3>
                <p id="track-updated-at" class="text-[11px] text-slate-400 font-medium">Menghubungkan ke satelit GPS armada...</p>
            </div>

            <button type="button" onclick="closeTrackFleetModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-colors shrink-0">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        {{-- Live Vector Map --}}
        <div class="mt-4 rounded-2xl bg-[#EEF5FF] border border-blue-100 relative overflow-hidden p-3">
            <div class="flex items-center justify-between text-[10px] font-bold text-slate-500 mb-1.5 px-1">
                <span id="track-gps-coords" class="font-mono bg-white/90 px-2 py-0.5 rounded-md border border-blue-100 text-[#0052cc]">LAT - • LNG -</span>
                <span id="track-status-pill" class="px-2 py-0.5 rounded-md bg-blue-600 text-white font-extrabold">Dalam Perjalanan</span>
            </div>

            <svg id="live-route-map" viewBox="0 0 600 190" class="w-full h-auto select-none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="mapGrid" width="30" height="30" patternUnits="userSpaceOnUse">
                        <path d="M 30 0 L 0 0 0 30" fill="none" stroke="#DCE8FA" stroke-width="1"/>
                    </pattern>
                    <linearGradient id="progressStroke" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#0052cc"/>
                        <stop offset="100%" stop-color="#0ea5e9"/>
                    </linearGradient>
                </defs>

                {{-- Map Grid & Terrain Accents --}}
                <rect width="600" height="190" rx="12" fill="#F4F8FF"/>
                <rect width="600" height="190" rx="12" fill="url(#mapGrid)"/>
                <path d="M 0,155 Q 140,120 280,150 T 600,135 L 600,190 L 0,190 Z" fill="#E6F0FD" opacity="0.65"/>
                <path d="M 110,0 Q 170,70 155,190" fill="none" stroke="#E2ECFB" stroke-width="8"/>
                <path d="M 415,0 Q 430,90 460,190" fill="none" stroke="#E2ECFB" stroke-width="6"/>

                {{-- Route Base Track (Dashed) --}}
                <path id="track-route-base" d="M 65,125 C 175,45 315,150 430,75 C 475,48 510,58 535,68" fill="none" stroke="#CBD5E1" stroke-width="6" stroke-linecap="round" stroke-dasharray="10 8"/>

                {{-- Route Active Progress Track --}}
                <path id="track-route-progress" d="M 65,125 C 175,45 315,150 430,75 C 475,48 510,58 535,68" fill="none" stroke="url(#progressStroke)" stroke-width="6" stroke-linecap="round" pathLength="100" stroke-dasharray="55 100"/>

                {{-- Origin Marker --}}
                <g transform="translate(65, 125)">
                    <circle r="9" fill="#FFFFFF" stroke="#0052cc" stroke-width="3"/>
                    <circle r="3.5" fill="#0052cc"/>
                    <rect x="-36" y="15" width="72" height="18" rx="6" fill="#FFFFFF" stroke="#DBEAFE"/>
                    <text id="map-origin-label" x="0" y="27" text-anchor="middle" font-size="9" font-weight="800" fill="#0F2942">Asal</text>
                </g>

                {{-- Mid Highway Node --}}
                <g transform="translate(290, 108)">
                    <circle r="4.5" fill="#94A3B8"/>
                </g>

                {{-- Destination Marker --}}
                <g transform="translate(535, 68)">
                    <circle r="9" fill="#FFFFFF" stroke="#10B981" stroke-width="3"/>
                    <circle r="3.5" fill="#10B981"/>
                    <rect x="-38" y="15" width="76" height="18" rx="6" fill="#FFFFFF" stroke="#D1FAE5"/>
                    <text id="map-dest-label" x="0" y="27" text-anchor="middle" font-size="9" font-weight="800" fill="#065F46">Tujuan</text>
                </g>

                {{-- Live Vehicle Marker (Updated dynamically via JS along Bezier path) --}}
                <g id="live-vehicle-marker" transform="translate(290, 108)" style="transition: transform 0.9s ease-out;">
                    <circle r="18" fill="#0052cc" opacity="0.20">
                        <animate attributeName="r" values="12;24;12" dur="1.8s" repeatCount="indefinite"/>
                        <animate attributeName="opacity" values="0.35;0;0.35" dur="1.8s" repeatCount="indefinite"/>
                    </circle>
                    <circle r="13" fill="#0052cc" stroke="#FFFFFF" stroke-width="2.5"/>
                    {{-- Mini van icon --}}
                    <rect x="-6.5" y="-4" width="13" height="7" rx="1.8" fill="#FFFFFF"/>
                    <rect x="-4.5" y="-2.5" width="4" height="2.5" rx="0.6" fill="#0052cc"/>
                    <rect x="0.5" y="-2.5" width="4" height="2.5" rx="0.6" fill="#0052cc"/>
                    <circle cx="-3.5" cy="3.5" r="1.4" fill="#0F2942"/>
                    <circle cx="3.5" cy="3.5" r="1.4" fill="#0F2942"/>
                    {{-- Live Floating Badge --}}
                    <g transform="translate(0, -24)">
                        <rect x="-46" y="-11" width="92" height="17" rx="6" fill="#0F2942"/>
                        <text id="map-live-badge" x="0" y="0.5" text-anchor="middle" font-size="8.5" font-weight="800" fill="#FFFFFF">84 km/j • Live</text>
                    </g>
                </g>
            </svg>

            {{-- Progress Bar + Location Banner --}}
            <div class="mt-2 bg-white rounded-xl p-2.5 border border-blue-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0"></span>
                    <span class="text-slate-500 shrink-0">Lokasi Terkini:</span>
                    <strong id="track-current-location" class="text-slate-800 truncate">-</strong>
                </div>
                <span id="track-progress-text" class="text-[11px] font-black text-[#0052cc] shrink-0">0% Terlampaui</span>
            </div>
        </div>

        {{-- Live Telemetry Cards --}}
        <div class="grid grid-cols-3 gap-2.5 mt-3">
            <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100 text-center">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Kecepatan</span>
                <span id="track-speed" class="text-base font-black text-slate-900 mt-0.5 block">- km/jam</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100 text-center">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Sisa Jarak</span>
                <span id="track-remaining" class="text-base font-black text-[#0052cc] mt-0.5 block">- km</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100 text-center">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Estimasi Tiba</span>
                <span id="track-eta" class="text-base font-black text-emerald-600 mt-0.5 block">-</span>
            </div>
        </div>

        {{-- Vehicle & Driver Card --}}
        <div class="mt-3 p-3.5 bg-slate-50 rounded-2xl border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/hiace-premio-vip.jpg') }}" alt="Armada HiAce Premio" class="w-16 h-11 rounded-xl object-cover border border-slate-200 shrink-0">
                <div>
                    <div class="flex items-center gap-2">
                        <p id="track-vehicle-name" class="text-xs font-black text-slate-900">Toyota HiAce Premio</p>
                        <span id="track-plate-number" class="px-1.5 py-0.5 bg-white border border-slate-200 rounded text-[10px] font-mono font-bold text-slate-700">-</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-0.5">
                        Pengemudi: <strong id="track-driver-name" class="text-slate-700">-</strong>
                    </p>
                </div>
            </div>
            <a id="track-driver-wa" href="#" target="_blank" rel="noopener" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl text-center transition-colors shrink-0">
                Hubungi Pengemudi
            </a>
        </div>

        {{-- Live Journey Checkpoints --}}
        <div class="mt-4">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block mb-2.5">Timeline Perjalanan Live</span>
            <div id="track-checkpoints-list" class="space-y-2.5"></div>
        </div>

        {{-- Footer Actions --}}
        <div class="mt-5 pt-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
            <span class="text-[11px] text-slate-400">Sinkronisasi otomatis setiap 3 detik</span>
            <div class="flex items-center gap-2">
                <button type="button" onclick="copyTrackingSummary()" id="btn-copy-track" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-colors">
                    Salin Info Lokasi
                </button>
                <button type="button" onclick="refreshTrackFleet()" class="px-4 py-2 bg-[#0052cc] hover:bg-[#0047b3] text-white text-xs font-bold rounded-xl shadow-sm transition-colors">
                    Perbarui GPS
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let trackTimer = null;
    let currentTrackBookingId = null;
    let trackTickCount = 0;
    let lastTrackData = null;

    function openTrackFleetModal(bookingId) {
        currentTrackBookingId = bookingId;
        trackTickCount = 0;
        const modal = document.getElementById('track-fleet-modal');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        refreshTrackFleet();
        if (trackTimer) clearInterval(trackTimer);
        trackTimer = setInterval(() => {
            trackTickCount++;
            fetchTrackData(currentTrackBookingId, trackTickCount);
        }, 3000);
    }

    function closeTrackFleetModal() {
        const modal = document.getElementById('track-fleet-modal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        if (trackTimer) {
            clearInterval(trackTimer);
            trackTimer = null;
        }
    }

    function refreshTrackFleet() {
        if (!currentTrackBookingId) return;
        trackTickCount++;
        fetchTrackData(currentTrackBookingId, trackTickCount);
    }

    async function fetchTrackData(bookingId, tick) {
        try {
            const resp = await fetch(`/api/lacak-armada/${bookingId}?tick=${tick}`);
            if (!resp.ok) return;
            const d = await resp.json();
            if (!d.success) return;
            lastTrackData = d;
            renderTrackData(d);
        } catch (err) {
            console.error('GPS tracking error:', err);
        }
    }

    function renderTrackData(d) {
        document.getElementById('track-booking-code').textContent = d.booking_code;
        document.getElementById('track-route-title').textContent = `${d.origin_city} → ${d.destination_city}`;
        document.getElementById('track-updated-at').textContent = `Diperbarui otomatis • ${d.updated_at}`;
        document.getElementById('track-gps-coords').textContent = `LAT ${d.lat}° • LNG ${d.lng}°`;
        document.getElementById('track-status-pill').textContent = d.trip_status;
        document.getElementById('track-current-location').textContent = d.current_location;
        document.getElementById('track-progress-text').textContent = `${d.progress_percent}% Terlampaui`;

        document.getElementById('track-speed').textContent = `${d.speed_kmh} km/jam`;
        document.getElementById('track-remaining').textContent = `${d.distance_remaining_km} km`;
        document.getElementById('track-eta').textContent = d.eta_text;

        document.getElementById('track-vehicle-name').textContent = d.vehicle_type;
        document.getElementById('track-plate-number').textContent = d.plate_number;
        document.getElementById('track-driver-name').textContent = d.driver_name;

        const waDigits = (d.driver_phone || '').replace(/[^0-9]/g, '').replace(/^0/, '62');
        const waBtn = document.getElementById('track-driver-wa');
        if (waBtn) {
            waBtn.href = waDigits ? `https://wa.me/${waDigits}?text=${encodeURIComponent('Halo Pak ' + d.driver_name + ', saya penumpang ShuttleGO kode ' + d.booking_code)}` : '#';
        }

        document.getElementById('map-origin-label').textContent = d.origin_city;
        document.getElementById('map-dest-label').textContent = d.destination_city;
        document.getElementById('map-live-badge').textContent = `${d.speed_kmh} km/j • KM ${d.distance_covered_km}`;

        // Update SVG Route Progress & Live Vehicle Marker Position along path
        const pathEl = document.getElementById('track-route-base');
        const progressEl = document.getElementById('track-route-progress');
        const markerEl = document.getElementById('live-vehicle-marker');
        if (pathEl && progressEl && markerEl) {
            const pct = Math.max(0, Math.min(100, Number(d.progress_percent)));
            progressEl.setAttribute('stroke-dasharray', `${pct} 100`);
            const totalLen = pathEl.getTotalLength();
            const pt = pathEl.getPointAtLength((pct / 100) * totalLen);
            markerEl.setAttribute('transform', `translate(${pt.x.toFixed(1)}, ${pt.y.toFixed(1)})`);
        }

        // Render Checkpoints
        const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        const list = document.getElementById('track-checkpoints-list');
        if (list && Array.isArray(d.checkpoints)) {
            list.innerHTML = d.checkpoints.map((cp) => {
                const dotClass = cp.state === 'done'
                    ? 'bg-emerald-500 text-white'
                    : (cp.state === 'active' ? 'bg-[#0052cc] text-white ring-4 ring-blue-100' : 'bg-slate-200 text-slate-400');
                const badgeText = cp.state === 'done'
                    ? 'text-emerald-700 bg-emerald-50 border-emerald-200'
                    : (cp.state === 'active' ? 'text-[#0052cc] bg-blue-50 border-blue-200' : 'text-slate-500 bg-slate-50 border-slate-200');
                return `
                    <div class="flex items-start justify-between gap-3 p-2.5 rounded-xl border border-slate-100 bg-white">
                        <div class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full ${dotClass} flex items-center justify-center text-[10px] font-black shrink-0 mt-0.5">
                                ${cp.state === 'done' ? '✓' : (cp.state === 'active' ? '●' : '○')}
                            </span>
                            <div>
                                <p class="text-xs font-bold text-slate-800">${esc(cp.label)}</p>
                                <p class="text-[11px] text-slate-500">${esc(cp.detail)}</p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded-md border text-[10px] font-bold shrink-0 ${badgeText}">${esc(cp.time)}</span>
                    </div>
                `;
            }).join('');
        }
    }

    function copyTrackingSummary() {
        if (!lastTrackData) return;
        const summary = `ShuttleGO Live Tracking (${lastTrackData.booking_code}) - ${lastTrackData.vehicle_type} (${lastTrackData.plate_number}): ${lastTrackData.current_location} | Kecepatan ${lastTrackData.speed_kmh} km/jam | Estimasi tiba: ${lastTrackData.eta_text}`;
        navigator.clipboard?.writeText(summary);
        const btn = document.getElementById('btn-copy-track');
        if (btn) {
            const oldText = btn.textContent;
            btn.textContent = 'Tersalin!';
            setTimeout(() => btn.textContent = oldText, 2000);
        }
    }

    document.getElementById('track-fleet-modal')?.addEventListener('click', (e) => {
        if (e.target === document.getElementById('track-fleet-modal')) closeTrackFleetModal();
    });
</script>
@endpush
@endsection
