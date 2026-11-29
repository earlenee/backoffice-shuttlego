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
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Kelola Rute</h1>
            <p class="text-xs text-slate-500">Atur rute perjalanan ShuttleGO</p>
        </div>

        <button onclick="document.getElementById('modalTambahRute').classList.remove('hidden')" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md flex items-center gap-2 transition-all self-start sm:self-auto">
            <span>+</span>
            <span>Tambah Rute</span>
        </button>
    </div>

    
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
            <p class="text-[11px] text-slate-400 mt-1">Purwokerto / Solo & Surabaya via Trans Jawa</p>
        </div>
    </div>

    
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-400 font-black uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">NO.</th>
                        <th class="py-3.5 px-4">RUTE</th>
                        <th class="py-3.5 px-4">ASAL → TUJUAN</th>
                        <th class="py-3.5 px-4">JARAK</th>
                        <th class="py-3.5 px-4">TARIF</th>
                        <th class="py-3.5 px-4">ARMADA</th>
                        <th class="py-3.5 px-4 text-center w-24">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($routes as $idx => $r)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 text-center text-slate-400 font-bold">{{ $routes->firstItem() + $idx }}</td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">{{ $r->name }}</td>
                            <td class="py-3.5 px-4 text-slate-600">
                                <span class="font-semibold text-slate-800">{{ explode(' ', $r->origin)[0] }}</span> → <span class="font-semibold text-slate-800">{{ explode(' ', $r->destination)[0] }}</span>
                            </td>
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-700">{{ $r->distance_km }} km</td>
                            <td class="py-3.5 px-4 font-black text-blue-600">Rp {{ number_format($r->price, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-4 text-slate-500">{{ $r->vehicle_type }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <form action="{{ route('admin.routes.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Hapus rute {{ $r->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 text-rose-600 hover:bg-rose-50 rounded" title="Hapus">
                                        <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                    </button>
                                </form>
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


<div id="modalTambahRute" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl relative">
        <h3 class="text-base font-black text-slate-900 pb-3 border-b border-slate-100">Tambah Rute Baru</h3>
        <form action="{{ route('admin.routes.store') }}" method="POST" class="mt-4 space-y-4 text-xs">
            @csrf
            <div>
                <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">NAMA RUTE</label>
                <input type="text" name="name" required placeholder="Purwokerto → Jakarta" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">KOTA ASAL</label>
                    <input type="text" name="origin" required placeholder="Purwokerto (Terminal Bulupitu)" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">KOTA TUJUAN</label>
                    <input type="text" name="destination" required placeholder="Jakarta (Semanggi)" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">JARAK (KM)</label>
                    <input type="number" name="distance_km" required value="360" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">ESTIMASI</label>
                    <input type="text" name="duration" required value="± 4 jam" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">TARIF (RP)</label>
                    <input type="number" name="price" required value="150000" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase">TIPE ARMADA</label>
                    <input type="text" name="vehicle_type" required value="Toyota HiAce Premio" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl font-bold">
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
            <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modalTambahRute').classList.add('hidden')" class="px-4 py-2 border border-slate-200 rounded-xl text-slate-600 font-bold">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-600 text-white font-bold rounded-xl shadow">
                    Simpan Rute
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
