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
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Kelola Titik Jemput Tetap</h1>
            <p class="text-xs text-slate-500">Atur lokasi penjemputan resmi mitra travel yang dapat dipilih oleh penumpang</p>
        </div>

        <button onclick="document.getElementById('modalTambahTitikJemput').classList.remove('hidden')" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md flex items-center gap-2 transition-all self-start sm:self-auto">
            <span>+</span>
            <span>Tambah Titik Jemput</span>
        </button>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">TOTAL TITIK JEMPUT</span>
            <span class="text-3xl font-black text-blue-600 mt-1 block">{{ $totalPoints }} Titik</span>
            <p class="text-[11px] text-slate-400 mt-1">Titik penjemputan terdaftar resmi mitra travel</p>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">TITIK JEMPUT AKTIF</span>
            <span class="text-3xl font-black text-emerald-600 mt-1 block">{{ $activePoints }} Titik</span>
            <p class="text-[11px] text-slate-400 mt-1">Siap dipilih saat pemesanan tiket online</p>
        </div>
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">KOTA / HUB TERHUBUNG</span>
            <span class="text-3xl font-black text-slate-900 mt-1 block">{{ $citiesCount }} Wilayah</span>
            <p class="text-[11px] text-slate-400 mt-1">Purwokerto Hub (Bulupitu, Unsoed, UMP, Berkoh)</p>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 rounded-3xl border border-slate-200 shadow-sm">
        <form method="GET" class="relative w-full sm:w-80">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama titik jemput, kota, alamat..." class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                <svg class="w-4 h-4 inline-block text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            </span>
        </form>

        <form method="GET" class="flex items-center gap-2 text-xs">
            <span class="text-slate-500 font-medium">Kota:</span>
            <select name="city" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold text-slate-700">
                <option value="Semua">Semua Kota</option>
                @foreach($cities as $c)
                    <option value="{{ $c }}" {{ request('city') == $c ? 'selected' : '' }}>{{ $c }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-400 font-black uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">NO.</th>
                        <th class="py-3.5 px-4">NAMA TITIK JEMPUT</th>
                        <th class="py-3.5 px-4">KOTA</th>
                        <th class="py-3.5 px-4">ALAMAT LENGKAP</th>
                        <th class="py-3.5 px-4">WAKTU STANDBY</th>
                        <th class="py-3.5 px-4 text-center">STATUS</th>
                        <th class="py-3.5 px-4 text-center w-28">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($pickupPoints as $idx => $pt)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 text-center text-slate-400 font-bold">{{ $pickupPoints->firstItem() + $idx }}</td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                                    </div>
                                    <span>{{ $pt->name }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $pt->city }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 max-w-xs truncate" title="{{ $pt->address }}">
                                {{ $pt->address }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-500 text-[11px]">
                                {{ $pt->time_description }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <form action="{{ route('admin.pickup_points.toggle', $pt->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $pt->is_active ? 'badge-status-aktif' : 'badge-status-tidak-aktif' }}" title="Klik untuk ubah status">
                                        {{ $pt->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="openEditPointModal({{ $pt->id }}, '{{ addslashes($pt->name) }}', '{{ addslashes($pt->city) }}', '{{ addslashes($pt->address) }}', '{{ addslashes($pt->time_description) }}', {{ $pt->is_active ? 'true' : 'false' }})" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg" title="Edit">
                                        <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z"/></svg>
                                    </button>
                                    <form action="{{ route('admin.pickup_points.destroy', $pt->id) }}" method="POST" onsubmit="return confirmFormSubmit(event, 'Hapus titik jemput {{ addslashes($pt->name) }}?', 'Konfirmasi Hapus Titik Jemput', 'Ya, Hapus')">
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
                            <td colspan="7" class="py-8 text-center text-slate-400">Tidak ada data titik jemput ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
            <span>Menampilkan {{ $pickupPoints->firstItem() ?? 0 }}–{{ $pickupPoints->lastItem() ?? 0 }} dari {{ $pickupPoints->total() }} titik</span>
            {{ $pickupPoints->links() }}
        </div>
    </div>
</div>

<!-- Modal Tambah Titik Jemput -->
<div id="modalTambahTitikJemput" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl relative">
        <h3 class="text-base font-black text-slate-900 pb-3 border-b border-slate-100">Tambah Titik Jemput Tetap Mitra Travel</h3>
        <form action="{{ route('admin.pickup_points.store') }}" method="POST" class="mt-4 space-y-4 text-xs">
            @csrf
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">NAMA TITIK JEMPUT</label>
                <input type="text" name="name" required placeholder="Contoh: Pool ShuttleGO Bulupitu (Pusat)" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">KOTA / WILAYAH</label>
                <input type="text" name="city" required placeholder="Contoh: Purwokerto" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">ALAMAT LENGKAP PENJEMPUTAN</label>
                <textarea name="address" required rows="2" placeholder="Jl. Suwatio No. 8, Teluk, Purwokerto Selatan" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-medium text-slate-800"></textarea>
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">INSTRUKSI / WAKTU STANDBY</label>
                <input type="text" name="time_description" required value="Standby 15 menit sebelum jam keberangkatan" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold text-slate-800">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="checkActive" value="1" checked class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <label for="checkActive" class="text-xs font-bold text-slate-700">Aktifkan langsung untuk pemesanan tiket</label>
            </div>

            <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambahTitikJemput').classList.add('hidden')" class="px-4 py-2 border border-slate-200 rounded-xl text-slate-600 font-bold hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow">
                    Simpan Titik Jemput
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Titik Jemput -->
<div id="modalEditTitikJemput" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl relative">
        <h3 class="text-base font-black text-slate-900 pb-3 border-b border-slate-100">Edit Titik Jemput</h3>
        <form id="formEditPoint" method="POST" class="mt-4 space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">NAMA TITIK JEMPUT</label>
                <input type="text" name="name" id="edit_name" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">KOTA / WILAYAH</label>
                <input type="text" name="city" id="edit_city" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">ALAMAT LENGKAP PENJEMPUTAN</label>
                <textarea name="address" id="edit_address" required rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-medium text-slate-800"></textarea>
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">INSTRUKSI / WAKTU STANDBY</label>
                <input type="text" name="time_description" id="edit_time_description" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-semibold text-slate-800">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <label for="edit_is_active" class="text-xs font-bold text-slate-700">Status Aktif</label>
            </div>

            <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalEditTitikJemput').classList.add('hidden')" class="px-4 py-2 border border-slate-200 rounded-xl text-slate-600 font-bold hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow">
                    Perbarui Titik Jemput
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditPointModal(id, name, city, address, timeDesc, isActive) {
        const form = document.getElementById('formEditPoint');
        form.action = `/admin/titik-jemput/${id}`;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_city').value = city;
        document.getElementById('edit_address').value = address;
        document.getElementById('edit_time_description').value = timeDesc;
        document.getElementById('edit_is_active').checked = isActive;
        document.getElementById('modalEditTitikJemput').classList.remove('hidden');
    }
</script>
@endsection
