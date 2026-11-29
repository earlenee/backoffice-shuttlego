@extends('layouts.admin')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 pb-4">
        <div>
            <div class="flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                <span>ShuttleGO</span>
                <span>/</span>
                <span class="text-blue-600 font-semibold">Sistem Kontrol Shuttle</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Kelola Jadwal Keberangkatan</h1>
            <p class="text-xs text-slate-500">Atur jadwal keberangkatan kendaraan, rute, armada 15 kursi, dan penugasan sopir</p>
        </div>

        <button onclick="document.getElementById('modalTambahJadwal').classList.remove('hidden')" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md flex items-center gap-2 transition-all self-start sm:self-auto">
            <span>+</span>
            <span>Tambah Jadwal</span>
        </button>
    </div>

    <!-- Table Jadwal -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-400 font-black uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">NO.</th>
                        <th class="py-3.5 px-4">RUTE</th>
                        <th class="py-3.5 px-4">ARMADA (15 SEAT)</th>
                        <th class="py-3.5 px-4">SOPIR (DRIVER)</th>
                        <th class="py-3.5 px-4">TANGGAL</th>
                        <th class="py-3.5 px-4">WAKTU</th>
                        <th class="py-3.5 px-4">STATUS</th>
                        <th class="py-3.5 px-4 text-center w-28">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($schedules as $idx => $s)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 text-center text-slate-400 font-bold">{{ $schedules->firstItem() + $idx }}</td>
                            <td class="py-3.5 px-4 font-bold text-slate-800">{{ $s->route->name ?? '-' }}</td>
                            <td class="py-3.5 px-4 font-mono font-bold text-blue-600">
                                {{ $s->vehicle->plate_number ?? '-' }}
                                <span class="block text-[10px] text-slate-400 font-normal font-sans">{{ $s->vehicle->type ?? '' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-700">{{ $s->driver->name ?? 'Belum Ditugaskan' }}</span>
                                @if($s->driver)
                                    <span class="block text-[10px] text-emerald-600 font-mono">{{ $s->driver->phone }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $s->date }}</td>
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-700">{{ $s->time }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider badge-status-aktif">
                                    {{ $s->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.seats.index', ['schedule_id' => $s->id]) }}" class="p-1.5 text-emerald-600 hover:bg-emerald-50 rounded-lg" title="Pantau 15 Kursi">
                                        <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 8h10"/><path d="M7 12h10"/><path d="M7 16h10"/></svg>
                                    </a>
                                    <button onclick="openEditScheduleModal({{ $s->id }}, {{ $s->route_id }}, {{ $s->vehicle_id }}, '{{ $s->driver_id ?? '' }}', '{{ $s->date }}', '{{ $s->time }}', '{{ $s->status }}')" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg" title="Edit Jadwal">
                                        <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"/></svg>
                                    </button>
                                    <form action="{{ route('admin.schedules.destroy', $s->id) }}" method="POST" onsubmit="return confirmFormSubmit(event, 'Hapus jadwal ini?', 'Konfirmasi Hapus Jadwal', 'Ya, Hapus')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg" title="Hapus">
                                            <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">Tidak ada jadwal ditemukan.</td>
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

<!-- Modal Tambah Jadwal -->
<div id="modalTambahJadwal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative">
        <h3 class="text-base font-black text-slate-900 pb-3 border-b border-slate-100">Tambah Jadwal Baru</h3>
        <form action="{{ route('admin.schedules.store') }}" method="POST" class="mt-4 space-y-4 text-xs">
            @csrf
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">PILIH RUTE</label>
                <select name="route_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    @foreach($routes as $r)
                        <option value="{{ $r->id }}">{{ $r->name }} (Rp {{ number_format($r->price, 0, ',', '.') }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">PILIH ARMADA (15 KURSI)</label>
                <select name="vehicle_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold">
                    @foreach($vehicles as $v)
                        <option value="{{ $v->id }}">{{ $v->plate_number }} — {{ $v->type }} ({{ $v->capacity }} Kursi)</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">TUGASKAN SOPIR (DRIVER)</label>
                <select name="driver_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                    <option value="">-- Pilih Sopir Ditugaskan --</option>
                    @foreach($drivers as $d)
                        <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->phone }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">TANGGAL</label>
                    <input type="date" name="date" required value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">WAKTU (WIB)</label>
                    <input type="text" name="time" required value="08:00 WIB" placeholder="Contoh: 08:00 WIB" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambahJadwal').classList.add('hidden')" class="px-4 py-2 border border-slate-200 rounded-xl text-slate-600 font-bold hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow">
                    Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Jadwal -->
<div id="modalEditJadwal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative">
        <h3 class="text-base font-black text-slate-900 pb-3 border-b border-slate-100">Edit Jadwal Keberangkatan</h3>
        <form id="formEditSchedule" method="POST" class="mt-4 space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">PILIH RUTE</label>
                <select name="route_id" id="edit_route_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    @foreach($routes as $r)
                        <option value="{{ $r->id }}">{{ $r->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">PILIH ARMADA</label>
                <select name="vehicle_id" id="edit_vehicle_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold">
                    @foreach($vehicles as $v)
                        <option value="{{ $v->id }}">{{ $v->plate_number }} — {{ $v->type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">TUGASKAN SOPIR</label>
                <select name="driver_id" id="edit_driver_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                    <option value="">-- Tanpa Sopir Ditugaskan --</option>
                    @foreach($drivers as $d)
                        <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->phone }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">TANGGAL</label>
                    <input type="text" name="date" id="edit_date" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">WAKTU (WIB)</label>
                    <input type="text" name="time" id="edit_time" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                </div>
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">STATUS KEBERANGKATAN</label>
                <select name="status" id="edit_status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                    <option value="Tepat Waktu">Tepat Waktu</option>
                    <option value="Tertunda">Tertunda</option>
                    <option value="Dalam Perjalanan">Dalam Perjalanan</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                </select>
            </div>
            <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalEditJadwal').classList.add('hidden')" class="px-4 py-2 border border-slate-200 rounded-xl text-slate-600 font-bold hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow">
                    Perbarui Jadwal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditScheduleModal(id, routeId, vehicleId, driverId, date, time, status) {
        const form = document.getElementById('formEditSchedule');
        form.action = `/admin/jadwal/${id}`;
        document.getElementById('edit_route_id').value = routeId;
        document.getElementById('edit_vehicle_id').value = vehicleId;
        document.getElementById('edit_driver_id').value = driverId || '';
        document.getElementById('edit_date').value = date;
        document.getElementById('edit_time').value = time;
        document.getElementById('edit_status').value = status;
        document.getElementById('modalEditJadwal').classList.remove('hidden');
    }
</script>
@endsection
