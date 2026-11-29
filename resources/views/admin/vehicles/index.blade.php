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
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Kelola Kendaraan</h1>
            <p class="text-xs text-slate-500">Atur data kendaraan operasional ShuttleGO</p>
        </div>

        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md flex items-center gap-2 transition-all self-start sm:self-auto">
            <span>+</span>
            <span>Tambah Kendaraan</span>
        </button>
    </div>

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">TOTAL ARMADA</span>
            <span class="text-2xl font-black text-slate-900 mt-1 block">{{ $totalArmada }} Unit</span>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">ARMADA AKTIF</span>
            <span class="text-2xl font-black text-emerald-600 mt-1 block">{{ $armadaAktif }} Siap Jalan</span>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">DALAM PERBAIKAN</span>
            <span class="text-2xl font-black text-amber-600 mt-1 block">{{ $dalamPerbaikan }} Bengkel</span>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">KAPASITAS KURSI</span>
            <span class="text-2xl font-black text-blue-600 mt-1 block">{{ $totalSeat }} Total Seat</span>
        </div>
    </div>

    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 rounded-3xl border border-slate-200 shadow-sm">
        <form method="GET" class="relative w-full sm:w-80">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor polisi atau tipe kendaraan..." class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><svg class="w-4 h-4 inline-block text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></span>
        </form>

        <form method="GET" class="flex items-center gap-2 text-xs">
            <span class="text-slate-500 font-medium">Status:</span>
            <select name="status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold text-slate-700">
                <option value="Semua">Semua</option>
                <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Tidak Aktif" {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                <option value="Dalam Perbaikan" {{ request('status') == 'Dalam Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
            </select>
        </form>
    </div>

    
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-400 font-black uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">NO.</th>
                        <th class="py-3.5 px-4">NOMOR POLISI</th>
                        <th class="py-3.5 px-4">TIPE KENDARAAN</th>
                        <th class="py-3.5 px-4">KAPASITAS</th>
                        <th class="py-3.5 px-4">STATUS</th>
                        <th class="py-3.5 px-4 text-center w-24">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($vehicles as $idx => $v)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 text-center font-bold text-slate-400">{{ $vehicles->firstItem() + $idx }}</td>
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-800">{{ $v->plate_number }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-700">{{ $v->type }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-600">{{ $v->capacity }} Kursi</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider badge-status-{{ strtolower(str_replace(' ', '-', $v->status)) }}">
                                    {{ $v->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="openEditModal({{ $v->id }}, '{{ $v->plate_number }}', '{{ $v->type }}', {{ $v->capacity }}, '{{ $v->status }}')" class="p-1 text-blue-600 hover:bg-blue-50 rounded" title="Edit">
                                        <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"/></svg>
                                    </button>
                                    <form action="{{ route('admin.vehicles.destroy', $v->id) }}" method="POST" onsubmit="return confirmFormSubmit(event, 'Hapus armada {{ addslashes($v->plate_number) }}?', 'Konfirmasi Hapus Armada', 'Ya, Hapus')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 text-rose-600 hover:bg-rose-50 rounded" title="Hapus">
                                            <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Tidak ada armada ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
            <span>Menampilkan {{ $vehicles->firstItem() ?? 0 }}–{{ $vehicles->lastItem() ?? 0 }} dari {{ $vehicles->total() }} data</span>
            {{ $vehicles->links() }}
        </div>
    </div>
</div>


<div id="modalTambah" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative">
        <h3 class="text-base font-black text-slate-900 pb-3 border-b border-slate-100">Tambah Kendaraan Baru</h3>
        <form action="{{ route('admin.vehicles.store') }}" method="POST" class="mt-4 space-y-4 text-xs">
            @csrf
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">NOMOR POLISI</label>
                <input type="text" name="plate_number" required placeholder="B 1234 KZ" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">TIPE KENDARAAN</label>
                <select name="type" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    <option value="Toyota HiAce Premio">Toyota HiAce Premio (12 Kursi)</option>
                    <option value="Toyota HiAce Premio VIP">Toyota HiAce Premio VIP (10 Kursi)</option>
                    <option value="Toyota HiAce Commuter">Toyota HiAce Commuter (15 Kursi)</option>
                    <option value="Toyota HiAce Executive">Toyota HiAce Executive (15 Kursi)</option>
                    <option value="Toyota HiAce Luxury">Toyota HiAce Luxury (10 Kursi)</option>
                </select>
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">KAPASITAS KURSI</label>
                <input type="number" name="capacity" required min="5" max="15" value="15" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">STATUS OPERASIONAL</label>
                <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                    <option value="Dalam Perbaikan">Dalam Perbaikan</option>
                </select>
            </div>
            <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-4 py-2 border border-slate-200 rounded-xl text-slate-600 font-bold">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-600 text-white font-bold rounded-xl shadow">
                    Simpan Armada
                </button>
            </div>
        </form>
    </div>
</div>


<div id="modalEdit" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative">
        <h3 class="text-base font-black text-slate-900 pb-3 border-b border-slate-100">Edit Kendaraan</h3>
        <form id="editVehicleForm" method="POST" class="mt-4 space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">NOMOR POLISI</label>
                <input type="text" name="plate_number" id="editPlate" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-mono font-bold">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">TIPE KENDARAAN</label>
                <select name="type" id="editType" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold">
                    <option value="Toyota HiAce Premio">Toyota HiAce Premio</option>
                    <option value="Toyota HiAce Premio VIP">Toyota HiAce Premio VIP</option>
                    <option value="Toyota HiAce Commuter">Toyota HiAce Commuter</option>
                    <option value="Toyota HiAce Executive">Toyota HiAce Executive</option>
                    <option value="Toyota HiAce Luxury">Toyota HiAce Luxury</option>
                </select>
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">KAPASITAS KURSI</label>
                <input type="number" name="capacity" id="editCapacity" min="5" max="15" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">STATUS OPERASIONAL</label>
                <select name="status" id="editStatus" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                    <option value="Dalam Perbaikan">Dalam Perbaikan</option>
                </select>
            </div>
            <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-4 py-2 border border-slate-200 rounded-xl text-slate-600 font-bold">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-600 text-white font-bold rounded-xl shadow">
                    Perbarui Armada
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, plate, type, capacity, status) {
        document.getElementById('editVehicleForm').action = '/admin/kendaraan/' + id;
        document.getElementById('editPlate').value = plate;
        const typeSelect = document.getElementById('editType');
        if (typeSelect) {
            const exists = Array.from(typeSelect.options).some(opt => opt.value === type);
            if (!exists && type) {
                const opt = document.createElement('option');
                opt.value = type;
                opt.text = type;
                typeSelect.appendChild(opt);
            }
            typeSelect.value = type;
        }
        document.getElementById('editCapacity').value = capacity;
        document.getElementById('editStatus').value = status;
        document.getElementById('modalEdit').classList.remove('hidden');
    }
</script>
@endsection
