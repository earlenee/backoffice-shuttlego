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
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Kelola Rute & Tarif Perjalanan</h1>
            <p class="text-xs text-slate-500">Atur rute tujuan perjalanan, jarak tempuh, durasi, dan tarif tiket resmi mitra travel</p>
        </div>

        <button onclick="document.getElementById('modalTambahRute').classList.remove('hidden')" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md flex items-center gap-2 transition-all self-start sm:self-auto">
            <span>+</span>
            <span>Tambah Rute Baru</span>
        </button>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">TOTAL RUTE AKTIF</span>
            <span class="text-3xl font-black text-blue-600 mt-1 block">{{ $totalRute }} Rute</span>
            <p class="text-[11px] text-slate-400 mt-1">Koridor antar provinsi terhubung</p>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">RATA-RATA JARAK TEMPUH</span>
            <span class="text-3xl font-black text-slate-900 mt-1 block">{{ $avgDistance }} km</span>
            <p class="text-[11px] text-slate-400 mt-1">Estimasi jarak rata-rata trayek</p>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">RUTE TERPANJANG</span>
            <span class="text-3xl font-black text-emerald-600 mt-1 block">{{ $maxDistance }} km</span>
            <p class="text-[11px] text-slate-400 mt-1">Purwokerto → Surabaya &amp; Malang via Trans Jawa</p>
        </div>
    </div>

    <!-- Table Rute & Tarif -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-400 font-black uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">NO.</th>
                        <th class="py-3.5 px-4">NAMA RUTE</th>
                        <th class="py-3.5 px-4">ASAL → TUJUAN PERJALANAN</th>
                        <th class="py-3.5 px-4">JARAK & DURASI</th>
                        <th class="py-3.5 px-4">TARIF PERJALANAN</th>
                        <th class="py-3.5 px-4">TIPE ARMADA</th>
                        <th class="py-3.5 px-4 text-center w-28">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($routes as $idx => $r)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 text-center text-slate-400 font-bold">{{ $routes->firstItem() + $idx }}</td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                <span>{{ $r->name }}</span>
                                <span class="block text-[10px] text-slate-400 font-normal">{{ $r->region }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                <span class="font-semibold text-slate-800">{{ $r->origin }}</span>
                                <span class="text-blue-600 font-bold">→</span>
                                <span class="font-semibold text-slate-800">{{ $r->destination }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-mono font-bold text-slate-700 block">{{ $r->distance_km }} km</span>
                                <span class="text-[10px] text-slate-400">{{ $r->duration }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-black text-blue-600 text-sm block">Rp {{ number_format($r->price, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-slate-400 font-semibold">per kursi / penumpang</span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                <span class="font-semibold text-slate-800 block">{{ $r->vehicle_type }}</span>
                                <span class="text-[10px] text-emerald-600 font-bold">15 Seat Executive</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button onclick="openEditRouteModal({{ $r->id }}, '{{ addslashes($r->name) }}', '{{ addslashes($r->origin) }}', '{{ addslashes($r->destination) }}', {{ $r->distance_km }}, '{{ addslashes($r->duration) }}', {{ $r->price }}, '{{ addslashes($r->vehicle_type) }}', '{{ addslashes($r->region) }}', '{{ addslashes($r->route_via ?? '') }}')" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg" title="Edit Rute & Tarif">
                                        <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"/></svg>
                                    </button>
                                    <form action="{{ route('admin.routes.destroy', $r->id) }}" method="POST" onsubmit="return confirmFormSubmit(event, 'Hapus rute {{ addslashes($r->name) }}?', 'Konfirmasi Hapus Rute', 'Ya, Hapus')">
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
                            <td colspan="7" class="py-8 text-center text-slate-400">Tidak ada rute ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
            <span>Menampilkan {{ $routes->firstItem() ?? 0 }}–{{ $routes->lastItem() ?? 0 }} dari {{ $routes->total() }} data</span>
            {{ $routes->links() }}
        </div>
    </div>
</div>

<!-- Modal Tambah Rute -->
<div id="modalTambahRute" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl relative">
        <h3 class="text-base font-black text-slate-900 pb-3 border-b border-slate-100">Tambah Rute & Tarif Baru</h3>
        <form action="{{ route('admin.routes.store') }}" method="POST" class="mt-4 space-y-4 text-xs">
            @csrf
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">NAMA RUTE</label>
                <input type="text" name="name" required placeholder="Purwokerto → Jakarta" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">KOTA ASAL</label>
                    <input type="text" name="origin" required value="Purwokerto (Terminal Bulupitu)" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">TUJUAN PERJALANAN</label>
                    <input type="text" name="destination" required placeholder="Jakarta (Semanggi)" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">JARAK (KM)</label>
                    <input type="number" name="distance_km" required value="360" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">DURASI ESTIMASI</label>
                    <input type="text" name="duration" required value="± 4 jam" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">TARIF PERJALANAN (RP)</label>
                    <input type="number" name="price" required value="150000" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold text-blue-600">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">TIPE ARMADA</label>
                    <select name="vehicle_type" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                        <option value="Toyota HiAce Premio">Toyota HiAce Premio</option>
                        <option value="Toyota HiAce Premio VIP">Toyota HiAce Premio VIP</option>
                        <option value="Toyota HiAce Commuter">Toyota HiAce Commuter</option>
                        <option value="Toyota HiAce Executive">Toyota HiAce Executive</option>
                        <option value="Toyota HiAce Luxury">Toyota HiAce Luxury</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">WILAYAH</label>
                    <select name="region" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                        <option value="Jawa Barat & DKI">Jawa Barat & DKI</option>
                        <option value="Jawa Tengah">Jawa Tengah</option>
                        <option value="D.I. Yogyakarta">D.I. Yogyakarta</option>
                        <option value="Jawa Timur">Jawa Timur</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">JALUR / VIA</label>
                <input type="text" name="route_via" placeholder="Contoh: Via Tol Cipali" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
            </div>
            <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambahRute').classList.add('hidden')" class="px-4 py-2 border border-slate-200 rounded-xl text-slate-600 font-bold hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow">
                    Simpan Rute & Tarif
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Rute & Tarif -->
<div id="modalEditRute" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl relative">
        <h3 class="text-base font-black text-slate-900 pb-3 border-b border-slate-100">Edit Rute, Tujuan & Tarif Perjalanan</h3>
        <form id="formEditRoute" method="POST" class="mt-4 space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">NAMA RUTE</label>
                <input type="text" name="name" id="edit_route_name" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">KOTA ASAL</label>
                    <input type="text" name="origin" id="edit_route_origin" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">TUJUAN PERJALANAN</label>
                    <input type="text" name="destination" id="edit_route_destination" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">JARAK (KM)</label>
                    <input type="number" name="distance_km" id="edit_route_distance" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">DURASI</label>
                    <input type="text" name="duration" id="edit_route_duration" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">TARIF PERJALANAN (RP)</label>
                    <input type="number" name="price" id="edit_route_price" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold text-blue-600">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">TIPE ARMADA</label>
                    <select name="vehicle_type" id="edit_route_vehicle_type" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                        <option value="Toyota HiAce Premio">Toyota HiAce Premio</option>
                        <option value="Toyota HiAce Premio VIP">Toyota HiAce Premio VIP</option>
                        <option value="Toyota HiAce Commuter">Toyota HiAce Commuter</option>
                        <option value="Toyota HiAce Executive">Toyota HiAce Executive</option>
                        <option value="Toyota HiAce Luxury">Toyota HiAce Luxury</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">WILAYAH</label>
                    <select name="region" id="edit_route_region" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                        <option value="Jawa Barat & DKI">Jawa Barat & DKI</option>
                        <option value="Jawa Tengah">Jawa Tengah</option>
                        <option value="D.I. Yogyakarta">D.I. Yogyakarta</option>
                        <option value="Jawa Timur">Jawa Timur</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">JALUR / VIA</label>
                <input type="text" name="route_via" id="edit_route_via" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
            </div>
            <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalEditRute').classList.add('hidden')" class="px-4 py-2 border border-slate-200 rounded-xl text-slate-600 font-bold hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow">
                    Perbarui Rute & Tarif
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditRouteModal(id, name, origin, destination, distance, duration, price, vehicleType, region, routeVia) {
        const form = document.getElementById('formEditRoute');
        form.action = `/admin/rute/${id}`;
        document.getElementById('edit_route_name').value = name;
        document.getElementById('edit_route_origin').value = origin;
        document.getElementById('edit_route_destination').value = destination;
        document.getElementById('edit_route_distance').value = distance;
        document.getElementById('edit_route_duration').value = duration;
        document.getElementById('edit_route_price').value = price;
        const vtSelect = document.getElementById('edit_route_vehicle_type');
        if (vtSelect) {
            const exists = Array.from(vtSelect.options).some(opt => opt.value === vehicleType);
            if (!exists && vehicleType) {
                const opt = document.createElement('option');
                opt.value = vehicleType;
                opt.text = vehicleType;
                vtSelect.appendChild(opt);
            }
            vtSelect.value = vehicleType;
        }
        document.getElementById('edit_route_region').value = region;
        document.getElementById('edit_route_via').value = routeVia || '';
        document.getElementById('modalEditRute').classList.remove('hidden');
    }
</script>
@endsection
