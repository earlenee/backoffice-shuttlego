@extends('layouts.driver')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-6">
    
    <!-- Welcome Header -->
    <div class="bg-gradient-to-br from-[#0B132B] via-blue-950 to-slate-900 text-white p-6 sm:p-8 rounded-3xl shadow-lg border border-slate-800 relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">
            <span class="px-3 py-1 bg-blue-500/20 text-blue-300 border border-blue-500/30 rounded-full text-[10px] font-black uppercase tracking-wider">
                Portal Pengemudi Mitra Travel
            </span>
            <h1 class="text-2xl sm:text-3xl font-black mt-2 tracking-tight">
                Halo, {{ $driver->name ?? 'Bambang Wijaya' }}! 👋
            </h1>
            <p class="text-xs text-slate-300 mt-2 leading-relaxed">
                Selamat bertugas! Pastikan armada selalu dalam kondisi prima, periksa kelengkapan 15 kursi penumpang, dan pantau titik penjemputan resmi yang telah ditentukan secara tepat waktu.
            </p>
        </div>
    </div>

    <!-- KPI Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">JADWAL TUGAS HARI INI</span>
            <span class="text-3xl font-black text-blue-600 mt-1 block">{{ $todaySchedules->count() }} Trip</span>
            <span class="text-[11px] text-slate-400">Keberangkatan terjadwal</span>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">PENUMPANG TERDAFTAR</span>
            <span class="text-3xl font-black text-emerald-600 mt-1 block">{{ $totalPassengersToday }} Orang</span>
            <span class="text-[11px] text-emerald-600 font-semibold">Telah reservasi online</span>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">KAPASITAS ARMADA</span>
            <span class="text-3xl font-black text-slate-900 mt-1 block">15 Kursi</span>
            <span class="text-[11px] text-slate-400">Toyota HiAce Executive</span>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">TITIK JEMPUT RESMI</span>
            <span class="text-3xl font-black text-purple-600 mt-1 block">{{ $pickupPoints->count() }} Lokasi</span>
            <span class="text-[11px] text-purple-600 font-semibold">Titik kumpul tetap</span>
        </div>
    </div>

    <!-- Jadwal Perjalanan Terdekat & Manifes Penumpang -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Tabel Jadwal Perjalanan Driver -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-black text-slate-900">Jadwal Perjalanan Ditugaskan</h3>
                    <p class="text-xs text-slate-400">Daftar trip yang menjadi tanggung jawab Anda</p>
                </div>
                <a href="{{ route('driver.schedules') }}" class="text-xs font-bold text-blue-600 hover:underline">
                    Lihat Semua Jadwal →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-400 font-black uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="py-3.5 px-4">RUTE PERJALANAN</th>
                            <th class="py-3.5 px-4">ARMADA</th>
                            <th class="py-3.5 px-4">TANGGAL & JAM</th>
                            <th class="py-3.5 px-4">OKUPANSI (15 SEAT)</th>
                            <th class="py-3.5 px-4">STATUS</th>
                            <th class="py-3.5 px-4 text-center">MANIFES</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($schedules as $sc)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-3.5 px-4 font-bold text-slate-800">
                                    {{ $sc->route->name ?? '-' }}
                                    <span class="block text-[10px] text-slate-400 font-normal">{{ $sc->route->duration ?? '' }}</span>
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-blue-600">
                                    {{ $sc->vehicle->plate_number ?? '-' }}
                                    <span class="block text-[9px] text-slate-400 font-sans font-normal">15 Kursi</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-slate-800 block">{{ $sc->date }}</span>
                                    <span class="font-mono text-blue-600 font-bold text-[11px]">{{ $sc->time }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-slate-800">{{ $sc->booked_count ?? 0 }} / 15 Kursi</span>
                                    <div class="w-20 bg-slate-100 rounded-full h-1.5 mt-1 overflow-hidden">
                                        <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ min(100, round((($sc->booked_count ?? 0) / 15) * 100)) }}%"></div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider badge-status-aktif">
                                        {{ $sc->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <a href="{{ route('driver.schedule_detail', $sc->id) }}" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition-all inline-flex items-center gap-1">
                                        <span>Buka Manifes</span>
                                        <span>→</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">Tidak ada jadwal perjalanan saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kolom Kanan: Titik Jemput Resmi Mitra Travel -->
        <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <h3 class="text-sm font-black text-slate-900">Titik Jemput Tetap Resmi</h3>
                </div>
                <span class="text-[10px] font-bold text-slate-400 uppercase">Standar Mitra</span>
            </div>

            <p class="text-[11px] text-slate-500 leading-relaxed">
                Lokasi penjemputan resmi mitra travel telah ditentukan di lokasi strategis. Pengemudi wajib standby sesuai urutan penjemputan.
            </p>

            <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
                @foreach($pickupPoints->take(6) as $p)
                    <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100 space-y-1">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-xs text-slate-800">{{ $p->name }}</span>
                            <span class="text-[9px] font-bold px-2 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200">{{ $p->city }}</span>
                        </div>
                        <p class="text-[10px] text-slate-500">{{ $p->address }}</p>
                        <p class="text-[10px] text-emerald-600 font-semibold flex items-center gap-1 pt-0.5">
                            <svg class="w-3 h-3 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>{{ $p->time_description }}</span>
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
