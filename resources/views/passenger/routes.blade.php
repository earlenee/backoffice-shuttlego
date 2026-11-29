@extends('layouts.app')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-6">
    
    <div class="bg-gradient-to-r from-blue-700 via-blue-600 to-indigo-700 rounded-3xl p-6 sm:p-8 text-white shadow-md relative overflow-hidden">
        <div class="relative z-10 max-w-3xl">
            <div class="flex items-center gap-2 mb-2">
                <span class="px-2.5 py-0.5 rounded-full bg-white/20 text-[10px] font-extrabold uppercase tracking-wider text-blue-100">
                    Rute Intercity Favorit Pekan Ini
                </span>
                <span class="text-xs text-blue-200">• Purwokerto Hub Central</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight leading-tight">
                Daftar Rute Populer
            </h1>
            <p class="text-xs sm:text-sm text-blue-100 mt-2 max-w-2xl leading-relaxed">
                Temukan jadwal reguler, armada eksekutif ber-AC, dan titik jemput terdekat dari Purwokerto ke berbagai kota tujuan di Pulau Jawa.
            </p>

            <div class="mt-6 flex flex-wrap items-center gap-4 text-xs font-semibold">
                <div class="px-3 py-1.5 bg-white/10 rounded-xl backdrop-blur-sm border border-white/20 flex items-center gap-2">
                    <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6v6"/><path d="M15 6v6"/><path d="M2 12h19.6"/><path d="M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3"/><circle cx="7" cy="18" r="2"/><path d="M9 18h5"/><circle cx="16" cy="18" r="2"/></svg>
                    <span>ARMADA AKTIF: 24 Rute Harian</span>
                </div>
                <div class="px-3 py-1.5 bg-white/10 rounded-xl backdrop-blur-sm border border-white/20 flex items-center gap-2">
                    <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                    <span>Titik Keberangkatan: Purwokerto (Terminal Bulupitu)</span>
                </div>
            </div>
        </div>
    </div>

    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-4 rounded-3xl border border-slate-200 shadow-sm">
        <div class="flex flex-wrap items-center gap-2">
            @php $currentRegion = request('region', 'Semua'); @endphp
            @foreach(['Semua', 'Jawa Barat & DKI', 'Jawa Tengah', 'D.I. Yogyakarta', 'Jawa Timur'] as $cat)
                <a href="{{ route('passenger.routes', array_filter(['region' => $cat === 'Semua' ? null : $cat, 'sortBy' => request('sortBy')])) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all {{ $currentRegion === $cat ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        <form method="GET" class="flex items-center gap-2 text-xs">
            @if(request('origin'))<input type="hidden" name="origin" value="{{ request('origin') }}">@endif
            @if(request('destination'))<input type="hidden" name="destination" value="{{ request('destination') }}">@endif
            @if(request('date'))<input type="hidden" name="date" value="{{ request('date') }}">@endif
            @if(request('region'))<input type="hidden" name="region" value="{{ request('region') }}">@endif
            <span class="text-slate-500 font-medium">Urutkan:</span>
            <select name="sortBy" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold text-slate-700 focus:outline-none">
                <option value="populer" {{ request('sortBy') == 'populer' ? 'selected' : '' }}>Terpopuler</option>
                <option value="termurah" {{ request('sortBy') == 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                <option value="tercepat" {{ request('sortBy') == 'tercepat' ? 'selected' : '' }}>Durasi Tercepat</option>
            </select>
        </form>
    </div>

    @if(request()->filled('origin') || request()->filled('destination') || request()->filled('date'))
        <div class="flex flex-wrap items-center justify-between gap-3 bg-blue-50/80 border border-blue-200/80 px-4 py-3 rounded-2xl text-xs">
            <div class="flex flex-wrap items-center gap-2 text-slate-700">
                <span class="font-bold text-[#0052cc]">Hasil Pencarian:</span>
                @if(request('origin'))
                    <span class="px-2.5 py-1 bg-white rounded-lg border border-blue-100 font-semibold">{{ request('origin') }}</span>
                @endif
                @if(request('origin') && request('destination'))
                    <span class="text-slate-400">→</span>
                @endif
                @if(request('destination'))
                    <span class="px-2.5 py-1 bg-white rounded-lg border border-blue-100 font-semibold">{{ request('destination') }}</span>
                @endif
                @if(request('date'))
                    <span class="px-2.5 py-1 bg-white rounded-lg border border-blue-100 font-semibold">{{ request('date') }}</span>
                @endif
                <span class="text-slate-500">({{ $routes->count() }} rute ditemukan)</span>
            </div>
            <a href="{{ route('passenger.routes') }}" class="text-xs font-bold text-[#0052cc] hover:underline">
                Tampilkan Semua Rute
            </a>
        </div>
    @endif

    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($routes as $route)
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-lg transition-all flex flex-col justify-between group hover:border-blue-400">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2 py-0.5 text-[10px] font-black uppercase rounded tracking-wider {{ $route->tag == 'Terfavorit' ? 'bg-rose-50 text-rose-700 border border-rose-200' : ($route->tag == 'Express' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-blue-50 text-blue-700 border border-blue-200') }}">
                            {{ $route->tag ?? 'Reguler' }}
                        </span>
                        <span class="text-xs font-bold text-slate-500 inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>{{ $route->duration }}</span>
                        </span>
                    </div>

                    <h3 class="text-base font-black text-slate-900 group-hover:text-blue-600 transition-colors">
                        {{ $route->name }}
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $route->route_via }}
                    </p>

                    <div class="mt-4 p-3 bg-slate-50 rounded-2xl space-y-1.5 border border-slate-100 text-xs">
                        <div class="flex items-center justify-between text-slate-700 font-semibold">
                            <span>Unit Armada:</span>
                            <span class="text-blue-600 font-bold">{{ $route->vehicle_type }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-500 text-[11px]">
                            <span>Jadwal:</span>
                            <span>{{ $route->frequency }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-500 text-[11px]">
                            <span>Jarak Tempuh:</span>
                            <span>{{ $route->distance_km }} km</span>
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-slate-400 block font-medium">Mulai dari</span>
                        <div class="flex items-baseline gap-1">
                            <span class="text-base font-black text-blue-600">
                                Rp {{ number_format($route->price, 0, ',', '.') }}
                            </span>
                            <span class="text-[10px] text-slate-400">/kursi</span>
                        </div>
                    </div>

                    <a href="{{ route('passenger.seat_selection', array_filter(['route' => $route->id, 'date' => request('date')])) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-sm transition-all flex items-center gap-1.5">
                        <span>Pilih Rute</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-3xl border border-slate-200 p-10 text-center space-y-3">
                <p class="text-sm font-bold text-slate-800">Rute yang Anda cari belum tersedia</p>
                <p class="text-xs text-slate-500">Coba ubah kota asal atau tujuan, atau lihat seluruh daftar rute ShuttleGO yang tersedia.</p>
                <a href="{{ route('passenger.routes') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-sm transition-colors">
                    Lihat Semua Rute
                </a>
            </div>
        @endforelse
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-4">
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-3xl p-6 text-white flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm">
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider bg-white/20 px-2 py-0.5 rounded">
                    PROMO SPESIAL RUTE BARU
                </span>
                <h4 class="text-lg font-black mt-1">Diskon 20% untuk Perjalanan Pertama</h4>
                <p class="text-xs text-blue-100 mt-1">
                    Gunakan kode voucher <span class="font-mono font-bold bg-white/20 px-1.5 py-0.5 rounded">SHUTTLEAYO</span> saat reservasi kursi Anda.
                </p>
            </div>
            <a href="{{ route('passenger.seat_selection', 1) }}" class="px-4 py-2.5 bg-white text-blue-700 font-bold text-xs rounded-xl hover:bg-blue-50 transition-colors shrink-0">
                Klaim Promo
            </a>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex items-start gap-4">
            <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 font-bold text-xl">
                <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <div>
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">
                    JAMINAN PERJALANAN
                </span>
                <h4 class="text-sm font-bold text-slate-900 mt-0.5">Pasti Berangkat & Tepat Waktu</h4>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    Garansi uang kembali 100% jika terjadi keterlambatan armada lebih dari 60 menit karena kendala operasional.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
