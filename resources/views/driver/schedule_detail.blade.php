@extends('layouts.driver')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-6">
    
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
        <div>
            <div class="flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                <a href="{{ route('driver.dashboard') }}" class="hover:text-blue-600">Beranda</a>
                <span>/</span>
                <a href="{{ route('driver.schedules') }}" class="hover:text-blue-600">Jadwal Perjalanan</a>
                <span>/</span>
                <span class="text-blue-600 font-semibold">Manifes & Titik Jemput</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">
                {{ $schedule->route->name ?? 'Detail Perjalanan' }}
            </h1>
            <p class="text-xs text-slate-500">
                {{ $schedule->date }} • {{ $schedule->time }} • Armada: {{ $schedule->vehicle->plate_number ?? '-' }} (15 Kursi)
            </p>
        </div>

        <!-- Form Update Status Perjalanan -->
        <form action="{{ route('driver.update_trip_status', $schedule->id) }}" method="POST" class="flex items-center gap-2 bg-white p-2 rounded-2xl border border-slate-200 shadow-sm self-start sm:self-auto">
            @csrf
            <span class="text-[11px] font-bold text-slate-500 pl-2">Status Trip:</span>
            <select name="status" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold text-slate-800">
                <option value="Tepat Waktu" {{ $schedule->status == 'Tepat Waktu' ? 'selected' : '' }}>Tepat Waktu (Siap Berangkat)</option>
                <option value="Dalam Perjalanan" {{ $schedule->status == 'Dalam Perjalanan' ? 'selected' : '' }}>Dalam Perjalanan (On The Way)</option>
                <option value="Tertunda" {{ $schedule->status == 'Tertunda' ? 'selected' : '' }}>Tertunda (Delay)</option>
                <option value="Selesai" {{ $schedule->status == 'Selesai' ? 'selected' : '' }}>Selesai (Tiba di Tujuan)</option>
            </select>
            <button type="submit" class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow transition-colors">
                Perbarui
            </button>
        </form>
    </div>

    <!-- KPI Ringkasan Trip -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">TOTAL KAPASITAS</span>
            <span class="text-2xl font-black text-slate-900 mt-1 block">15 Kursi</span>
            <span class="text-[11px] text-slate-400">Toyota HiAce Executive</span>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">PENUMPANG TERDAFTAR</span>
            <span class="text-2xl font-black text-blue-600 mt-1 block">{{ count($manifestPassengers) }} Orang</span>
            <span class="text-[11px] text-blue-600 font-semibold">{{ count($manifestPassengers) }} / 15 Kursi Terisi</span>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">SUDAH BOARDING (NAIK)</span>
            @php $boardedCount = collect($manifestPassengers)->where('is_boarded', true)->count(); @endphp
            <span class="text-2xl font-black text-emerald-600 mt-1 block">{{ $boardedCount }} Orang</span>
            <span class="text-[11px] text-emerald-600 font-semibold">Tervalidasi di kabin</span>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">STATUS TRIP</span>
            <span class="text-2xl font-black text-purple-600 mt-1 block">{{ $schedule->status }}</span>
            <span class="text-[11px] text-slate-400">Plat: {{ $schedule->vehicle->plate_number ?? '-' }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Sisi Kiri: Manifes Daftar Penumpang (C.4) -->
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-black text-slate-900">Daftar Manifes Penumpang (15 Kursi)</h3>
                        <p class="text-xs text-slate-400">Periksa nomor kursi, kontak WhatsApp, dan titik jemput setiap penumpang</p>
                    </div>
                    <span class="px-3 py-1 bg-blue-50 text-blue-700 text-xs font-black rounded-lg border border-blue-200">
                        {{ count($manifestPassengers) }} Penumpang
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-400 font-black uppercase tracking-wider text-[10px]">
                            <tr>
                                <th class="py-3.5 px-4 w-14 text-center">KURSI</th>
                                <th class="py-3.5 px-4">NAMA PENUMPANG</th>
                                <th class="py-3.5 px-4">TITIK JEMPUT RESMI</th>
                                <th class="py-3.5 px-4">KONTAK</th>
                                <th class="py-3.5 px-4">PEMBAYARAN</th>
                                <th class="py-3.5 px-4 text-center w-28">BOARDING</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse($manifestPassengers as $p)
                                @php
                                    $cleanPhone = preg_replace('/[^0-9]/', '', $p['phone']);
                                    if (str_starts_with($cleanPhone, '0')) {
                                        $cleanPhone = '62' . substr($cleanPhone, 1);
                                    } elseif (!str_starts_with($cleanPhone, '62')) {
                                        $cleanPhone = '62' . $cleanPhone;
                                    }
                                @endphp
                                <tr class="hover:bg-slate-50 transition-colors {{ $p['is_boarded'] ? 'bg-emerald-50/40' : '' }}">
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="w-9 h-9 rounded-xl bg-blue-600 text-white font-black text-sm flex items-center justify-center shadow-sm mx-auto">
                                            {{ $p['seat'] }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-slate-800">
                                        <div>{{ $p['name'] }}</div>
                                        <span class="text-[10px] text-slate-400 font-mono font-normal">{{ $p['booking_code'] }}</span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-1.5 font-bold text-blue-700">
                                            <svg class="w-3.5 h-3.5 shrink-0 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                                            <span>{{ $p['pickup_point'] }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20{{ urlencode($p['name']) }},%20saya%20pengemudi%20ShuttleGO%20untuk%20keberangkatan%20{{ urlencode($schedule->time) }}." target="_blank" class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold rounded-lg border border-emerald-200 transition-colors">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2z"/></svg>
                                            <span>{{ $p['phone'] }}</span>
                                        </a>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider {{ $p['status'] == 'Dibayar' ? 'badge-status-dibayar' : 'badge-status-menunggu' }}">
                                            {{ $p['status'] }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <form action="{{ route('driver.confirm_boarding', $p['booking_id']) }}" method="POST">
                                            @csrf
                                            @if($p['is_boarded'])
                                                <button type="submit" class="px-2.5 py-1 bg-emerald-100 text-emerald-800 font-bold text-[10px] rounded-lg border border-emerald-300 hover:bg-rose-50 hover:text-rose-700 hover:border-rose-300 transition-colors" title="Klik untuk batalkan boarding">
                                                    ✓ Hadir (Naik)
                                                </button>
                                            @else
                                                <button type="submit" class="px-2.5 py-1 bg-slate-100 text-slate-700 font-bold text-[10px] rounded-lg border border-slate-200 hover:bg-emerald-600 hover:text-white transition-colors" title="Konfirmasi penumpang telah naik kendaraan">
                                                    + Konfirmasi Naik
                                                </button>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400">
                                        Belum ada penumpang yang memesan tiket pada jadwal ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sisi Kanan: Informasi Titik Jemput Tetap Mitra Travel (C.3) -->
        <div class="lg:col-span-4 space-y-6">
            
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-slate-900">Informasi Titik Jemput Tetap</h3>
                            <p class="text-[11px] text-slate-400">Lokasi resmi penjemputan mitra travel</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                        Terorganisir
                    </span>
                </div>

                <p class="text-[11px] text-slate-500 leading-relaxed">
                    Pastikan armada berhenti pada titik jemput resmi berikut sesuai jadwal yang ditentukan. Penumpang telah diinstruksikan standby sekurang-kurangnya 15 menit sebelum keberangkatan.
                </p>

                <!-- Daftar Titik Jemput & Alamat -->
                <div class="space-y-3">
                    @foreach($pickupPoints as $idx => $pt)
                        @php
                            $passengersAtThisPoint = collect($manifestPassengers)->where('pickup_point', $pt->name)->count();
                        @endphp
                        <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-200/80 space-y-1.5 {{ $passengersAtThisPoint > 0 ? 'ring-1 ring-blue-500/30 bg-blue-50/20' : '' }}">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xs text-slate-800">{{ $pt->name }}</span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded {{ $passengersAtThisPoint > 0 ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $passengersAtThisPoint }} Penumpang
                                </span>
                            </div>
                            <p class="text-[10px] text-slate-500 leading-snug">{{ $pt->address }}</p>
                            <p class="text-[10px] text-blue-600 font-semibold flex items-center gap-1">
                                <svg class="w-3 h-3 text-blue-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <span>{{ $pt->time_description }}</span>
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Petunjuk Pengemudi -->
            <div class="bg-gradient-to-br from-[#0B132B] to-slate-900 text-white rounded-3xl p-6 shadow-md text-xs space-y-3">
                <span class="text-[10px] font-bold uppercase tracking-wider text-blue-400 block">SOP PENGEMUDI MITRA TRAVEL</span>
                <h4 class="font-bold text-sm text-white">Panduan Layanan Berkendara</h4>
                <ul class="space-y-1.5 text-[11px] text-slate-300 list-disc list-inside leading-relaxed">
                    <li>Validasi tiket penumpang dengan mencocokkan kode booking / nama.</li>
                    <li>Pastikan seluruh 15 kursi bersih, ber-AC dingin, dan air mineral tersedia.</li>
                    <li>Tekan tombol "Konfirmasi Naik" untuk setiap penumpang yang sudah naik.</li>
                    <li>Perbarui status trip menjadi "Dalam Perjalanan" saat mulai bergerak.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
