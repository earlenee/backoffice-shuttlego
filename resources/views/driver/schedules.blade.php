@extends('layouts.driver')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
        <div>
            <div class="flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                <span>ShuttleGO</span>
                <span>/</span>
                <span class="text-blue-600 font-semibold">Portal Pengemudi</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Jadwal Perjalanan</h1>
            <p class="text-xs text-slate-500">Lihat seluruh jadwal perjalanan yang ditugaskan, informasi armada, dan manifes penumpang</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 rounded-3xl border border-slate-200 shadow-sm">
        <form method="GET" class="flex flex-wrap items-center gap-3 text-xs w-full sm:w-auto">
            <div class="flex items-center gap-2">
                <span class="text-slate-500 font-medium">Status:</span>
                <select name="status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 font-bold text-slate-700">
                    <option value="Semua">Semua Status</option>
                    <option value="Tepat Waktu" {{ request('status') == 'Tepat Waktu' ? 'selected' : '' }}>Tepat Waktu</option>
                    <option value="Dalam Perjalanan" {{ request('status') == 'Dalam Perjalanan' ? 'selected' : '' }}>Dalam Perjalanan</option>
                    <option value="Tertunda" {{ request('status') == 'Tertunda' ? 'selected' : '' }}>Tertunda</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <span class="text-slate-500 font-medium">Tanggal:</span>
                <input type="date" name="date" value="{{ request('date') }}" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 font-bold text-slate-700">
            </div>

            @if(request('status') || request('date'))
                <a href="{{ route('driver.schedules') }}" class="text-xs font-bold text-rose-600 hover:underline">
                    Reset Filter
                </a>
            @endif
        </form>
    </div>

    <!-- Table Jadwal -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-400 font-black uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">NO.</th>
                        <th class="py-3.5 px-4">RUTE PERJALANAN</th>
                        <th class="py-3.5 px-4">ARMADA</th>
                        <th class="py-3.5 px-4">TANGGAL & WAKTU</th>
                        <th class="py-3.5 px-4">OKUPANSI 15 KURSI</th>
                        <th class="py-3.5 px-4">STATUS</th>
                        <th class="py-3.5 px-4 text-center w-36">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($schedules as $idx => $sc)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 text-center text-slate-400 font-bold">{{ $schedules->firstItem() + $idx }}</td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-900 block text-sm">{{ $sc->route->name ?? '-' }}</span>
                                <span class="text-slate-500 text-[11px]">{{ $sc->route->origin }} → {{ $sc->route->destination }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-mono font-bold text-blue-600 block">{{ $sc->vehicle->plate_number ?? '-' }}</span>
                                <span class="text-[10px] text-slate-400">{{ $sc->vehicle->type ?? 'Toyota HiAce' }} (15 Kursi)</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-800 block">{{ $sc->date }}</span>
                                <span class="font-mono text-blue-600 font-bold">{{ $sc->time }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-slate-800">{{ $sc->booked_count ?? 0 }} / 15</span>
                                    <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ min(100, round((($sc->booked_count ?? 0) / 15) * 100)) }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider badge-status-aktif">
                                    {{ $sc->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('driver.schedule_detail', $sc->id) }}" class="px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm inline-flex items-center gap-1.5 transition-all">
                                    <span>Lihat Manifes</span>
                                    <span>→</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Tidak ada jadwal perjalanan ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
            <span>Menampilkan {{ $schedules->firstItem() ?? 0 }}–{{ $schedules->lastItem() ?? 0 }} dari {{ $schedules->total() }} data</span>
            {{ $schedules->links() }}
        </div>
    </div>
</div>
@endsection
