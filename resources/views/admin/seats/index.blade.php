@extends('layouts.admin')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-6">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 pb-4">
        <div>
            <div class="flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                <span>ShuttleGO</span>
                <span>/</span>
                <span class="text-blue-600 font-semibold">Sistem Kontrol Shuttle</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Monitoring Ketersediaan 15 Kursi</h1>
            <p class="text-xs text-slate-500">Pantau visual okupansi kabin 15 kursi armada secara transparan dan real-time</p>
        </div>

        <!-- Filter Jadwal Keberangkatan -->
        <form method="GET" action="{{ route('admin.seats.index') }}" class="flex items-center gap-2">
            <span class="text-xs font-bold text-slate-500">Pilih Jadwal:</span>
            <select name="schedule_id" onchange="this.form.submit()" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach($schedules as $sc)
                    <option value="{{ $sc->id }}" {{ ($selectedSchedule && $selectedSchedule->id == $sc->id) ? 'selected' : '' }}>
                        {{ $sc->route->name ?? 'Rute' }} • {{ $sc->date }} {{ $sc->time }} [{{ $sc->vehicle->plate_number ?? '-' }}] ({{ $sc->occupied_count ?? 0 }}/15 Terisi)
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    @if($selectedSchedule)
        @php
            $occupiedCount = count($occupiedSeatsMap);
            $availableCount = max(0, 15 - $occupiedCount);
            $occupancyRate = round(($occupiedCount / 15) * 100);
        @endphp

        <!-- Stat Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">KAPASITAS KENDARAAN</span>
                <span class="text-2xl font-black text-slate-900 mt-1 block">15 Kursi</span>
                <span class="text-[11px] text-slate-400">Standar Armada HiAce</span>
            </div>
            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">KURSI TERISI / DIPESAN</span>
                <span class="text-2xl font-black text-blue-600 mt-1 block">{{ $occupiedCount }} Kursi</span>
                <span class="text-[11px] text-blue-500 font-semibold">Telah Terpesan</span>
            </div>
            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">KURSI TERSEDIA (KOSONG)</span>
                <span class="text-2xl font-black text-emerald-600 mt-1 block">{{ $availableCount }} Kursi</span>
                <span class="text-[11px] text-emerald-500 font-semibold">Siap Dijual Online</span>
            </div>
            <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">TINGKAT OKUPANSI</span>
                <span class="text-2xl font-black text-purple-600 mt-1 block">{{ $occupancyRate }}%</span>
                <div class="w-full bg-slate-100 rounded-full h-1.5 mt-2 overflow-hidden">
                    <div class="bg-purple-600 h-1.5 rounded-full" style="width: {{ $occupancyRate }}%"></div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Kabin Visual 15 Kursi -->
            <div class="lg:col-span-6 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
                    <div>
                        <h3 class="text-base font-black text-slate-900">Tata Letak Kabin 15 Kursi</h3>
                        <p class="text-xs text-slate-400">{{ $selectedSchedule->route->name ?? '-' }} • Plat: {{ $selectedSchedule->vehicle->plate_number ?? '-' }}</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs font-bold">
                        <div class="flex items-center gap-1.5">
                            <span class="w-3.5 h-3.5 rounded-md bg-emerald-500"></span>
                            <span class="text-slate-600">Kosong</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-3.5 h-3.5 rounded-md bg-blue-600"></span>
                            <span class="text-slate-600">Terisi</span>
                        </div>
                    </div>
                </div>

                <!-- Desain Kabin Toyota HiAce -->
                <div class="max-w-md mx-auto bg-slate-50/90 border-2 border-dashed border-slate-300 rounded-[40px] p-6 relative shadow-inner">
                    <div class="flex items-center justify-between pb-4 border-b-2 border-slate-200 mb-5 px-2">
                        <div class="px-3 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-[10px] font-bold uppercase tracking-wider border border-emerald-200 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Pintu Masuk
                        </div>
                        <div class="text-xs font-bold text-slate-600 bg-slate-200 px-3 py-1 rounded-lg">
                            Sopir: {{ $selectedSchedule->driver->name ?? 'Belum Ditugaskan' }}
                        </div>
                    </div>

                    @php
                        $cabinRows = [
                            ['title' => 'Baris 1 (Depan)', 'seats' => ['01', '02']],
                            ['title' => 'Baris 2 (Tengah 1)', 'seats' => ['03', '04', '05']],
                            ['title' => 'Baris 3 (Tengah 2)', 'seats' => ['06', '07', '08']],
                            ['title' => 'Baris 4 (Tengah 3)', 'seats' => ['09', '10', '11']],
                            ['title' => 'Baris 5 (Belakang)', 'seats' => ['12', '13', '14', '15']],
                        ];
                    @endphp

                    <div class="space-y-4">
                        @foreach($cabinRows as $cr)
                            <div class="p-2.5 bg-white rounded-2xl border border-slate-200 shadow-sm">
                                <div class="text-[9px] font-extrabold uppercase tracking-wider text-slate-400 mb-2 px-1">
                                    {{ $cr['title'] }}
                                </div>
                                <div class="grid {{ count($cr['seats']) === 2 ? 'grid-cols-2 max-w-[220px]' : (count($cr['seats']) === 3 ? 'grid-cols-3' : 'grid-cols-4') }} gap-3">
                                    @foreach($cr['seats'] as $sId)
                                        @php
                                            $isBooked = isset($occupiedSeatsMap[$sId]) || isset($occupiedSeatsMap[ltrim($sId, '0')]) || isset($occupiedSeatsMap[$sId.'A']);
                                            $seatInfo = $occupiedSeatsMap[$sId] ?? ($occupiedSeatsMap[ltrim($sId, '0')] ?? ($occupiedSeatsMap[$sId.'A'] ?? null));
                                        @endphp

                                        @if($isBooked && $seatInfo)
                                            <div onclick="showSeatDetail('{{ $sId }}', '{{ addslashes($seatInfo['passenger']) }}', '{{ $seatInfo['booking_code'] }}', '{{ $seatInfo['phone'] }}', '{{ addslashes($seatInfo['pickup_point']) }}', '{{ $seatInfo['status'] }}')" class="h-16 rounded-2xl bg-blue-600 text-white flex flex-col items-center justify-center cursor-pointer shadow-md hover:scale-105 transition-all">
                                                <span class="text-xs font-black">{{ $sId }}</span>
                                                <span class="text-[9px] font-bold text-blue-100 truncate max-w-[60px]">{{ $seatInfo['passenger'] }}</span>
                                            </div>
                                        @else
                                            <div class="h-16 rounded-2xl bg-emerald-50 text-emerald-800 border-2 border-emerald-300/80 flex flex-col items-center justify-center select-none shadow-sm">
                                                <span class="text-xs font-black">{{ $sId }}</span>
                                                <span class="text-[9px] font-extrabold text-emerald-600">Kosong</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-5 pt-3 border-t-2 border-slate-200 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                        Area Bagasi Belakang (15 Koper)
                    </div>
                </div>
            </div>

            <!-- Detail Kursi Terpilih & Manifes Jadwal -->
            <div class="lg:col-span-6 space-y-6">
                
                <!-- Box Informasi Kursi Terklik -->
                <div id="seatDetailBox" class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                        <div class="flex items-center gap-2">
                            <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black" id="detailSeatBadge">01</span>
                            <div>
                                <h4 class="text-sm font-black text-slate-900" id="detailSeatTitle">Detail Alokasi Kursi</h4>
                                <p class="text-[11px] text-slate-400">Klik kursi terisi di sebelah kiri untuk melihat rincian</p>
                            </div>
                        </div>
                        <span id="detailSeatStatus" class="px-2.5 py-1 text-[10px] font-black uppercase rounded-full badge-status-dibayar">
                            Terisi
                        </span>
                    </div>

                    <div class="space-y-3 text-xs" id="detailSeatContent">
                        <div class="grid grid-cols-2 gap-3 p-3.5 bg-slate-50 rounded-2xl border border-slate-100">
                            <div>
                                <span class="text-[10px] text-slate-400 block font-bold uppercase">NAMA PENUMPANG</span>
                                <span class="font-extrabold text-slate-800" id="detailPassenger">-</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 block font-bold uppercase">KODE BOOKING</span>
                                <span class="font-mono font-black text-blue-600" id="detailCode">-</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 block font-bold uppercase">KONTAK / WHATSAPP</span>
                                <span class="font-bold text-slate-700" id="detailPhone">-</span>
                            </div>
                            <div>
                                <span class="text-[10px] text-slate-400 block font-bold uppercase">TITIK JEMPUT RESMI</span>
                                <span class="font-bold text-slate-700" id="detailPickup">-</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Manifes Daftar Penumpang Jadwal Ini -->
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-black text-slate-900">Daftar Manifes Penumpang</h4>
                            <p class="text-[11px] text-slate-400">Total {{ $occupiedCount }} penumpang terdaftar</p>
                        </div>
                        <span class="px-2.5 py-1 bg-blue-50 text-blue-700 text-xs font-bold rounded-lg">
                            Kapasitas 15 Kursi
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-400 font-black uppercase tracking-wider text-[10px]">
                                <tr>
                                    <th class="py-3 px-4">KURSI</th>
                                    <th class="py-3 px-4">NAMA</th>
                                    <th class="py-3 px-4">TITIK JEMPUT</th>
                                    <th class="py-3 px-4">STATUS</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                @forelse($occupiedSeatsMap as $sNum => $info)
                                    <tr class="hover:bg-slate-50">
                                        <td class="py-3 px-4 font-black text-blue-600">{{ $sNum }}</td>
                                        <td class="py-3 px-4 font-bold text-slate-800">{{ $info['passenger'] }}</td>
                                        <td class="py-3 px-4 text-slate-600 max-w-xs truncate">{{ $info['pickup_point'] }}</td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider badge-status-{{ strtolower($info['status']) }}">
                                                {{ $info['status'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-6 text-center text-slate-400">Seluruh 15 kursi masih kosong pada jadwal ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="p-12 text-center bg-white rounded-3xl border border-slate-200">
            <p class="text-slate-400">Belum ada jadwal keberangkatan yang dapat dipantau.</p>
        </div>
    @endif
</div>

<script>
    function showSeatDetail(seat, passenger, code, phone, pickup, status) {
        document.getElementById('detailSeatBadge').innerText = seat;
        document.getElementById('detailSeatTitle').innerText = 'Alokasi Kursi ' + seat;
        document.getElementById('detailPassenger').innerText = passenger;
        document.getElementById('detailCode').innerText = code;
        document.getElementById('detailPhone').innerText = phone;
        document.getElementById('detailPickup').innerText = pickup;
        document.getElementById('detailSeatStatus').innerText = status;
    }
</script>
@endsection
