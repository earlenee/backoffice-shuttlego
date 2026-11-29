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
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Kelola Promo & Diskon Khusus</h1>
            <p class="text-xs text-slate-500">Kelola voucher promo, diskon rute baru, flash sale tiket, dan batas potongan harga</p>
        </div>
        <button onclick="openCreateModal()" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-500/20 transition-all flex items-center gap-2 self-start sm:self-auto">
            <span>+</span>
            <span>Tambah Promo Baru</span>
        </button>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex items-center justify-between text-xs font-semibold shadow-sm">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">&times;</button>
        </div>
    @endif

    
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">TOTAL VOUCHER PROMO</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-3xl font-black text-slate-900">{{ $totalPromo }}</span>
                <span class="text-xs text-slate-500 font-bold">Kupon</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Semua voucher tersimpan di database</p>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">PROMO AKTIF SEKARANG</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-3xl font-black text-emerald-600">{{ $promoAktif }}</span>
                <span class="text-xs text-emerald-600 font-bold">Siap Pakai</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Dapat diklaim oleh penumpang</p>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">TOTAL TRANSAKSI PROMO</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-3xl font-black text-blue-600">{{ $totalPenggunaan }}</span>
                <span class="text-xs text-blue-600 font-bold">Pemesanan</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Tiket yang menggunakan kode promo</p>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">TOTAL PENGHEMATAN USER</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-2xl font-black text-amber-600">Rp {{ number_format($totalHemat, 0, ',', '.') }}</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Akumulasi diskon yang dinikmati user</p>
        </div>
    </div>

    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 rounded-3xl border border-slate-200 shadow-sm">
        <form method="GET" class="relative w-full sm:w-80">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode promo atau judul..." class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><svg class="w-4 h-4 inline-block text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></span>
        </form>

        <form method="GET" class="flex items-center gap-2 text-xs">
            <span class="text-slate-500 font-medium">Filter Status:</span>
            <select name="status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold text-slate-700">
                <option value="Semua">Semua Status</option>
                <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Nonaktif" {{ request('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </form>
    </div>

    
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-400 font-black uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">NO.</th>
                        <th class="py-3.5 px-4">KODE VOUCHER</th>
                        <th class="py-3.5 px-4">JUDUL & DESKRIPSI</th>
                        <th class="py-3.5 px-4">BESARAN DISKON</th>
                        <th class="py-3.5 px-4">SYARAT & KETENTUAN</th>
                        <th class="py-3.5 px-4 text-center">STATUS</th>
                        <th class="py-3.5 px-4 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($promos as $idx => $p)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 text-center text-slate-400 font-bold">{{ $promos->firstItem() + $idx }}</td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-black text-blue-600 bg-blue-50 px-2.5 py-1 rounded-lg border border-blue-200 text-xs">
                                        {{ $p->code }}
                                    </span>
                                    <button type="button" onclick="navigator.clipboard.writeText('{{ $p->code }}'); showCenterPopup({ title: 'Kode Disalin', message: 'Kode promo {{ addslashes($p->code) }} berhasil disalin ke clipboard.', type: 'success' })" title="Salin Kode" class="text-slate-400 hover:text-blue-600">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                                    </button>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $p->title }}</div>
                                <p class="text-[11px] text-slate-400 mt-0.5 line-clamp-1">{{ $p->description }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-black text-emerald-600 text-xs">
                                    {{ $p->type === 'percentage' ? $p->discount_value . '% OFF' : 'Rp ' . number_format($p->discount_value, 0, ',', '.') }}
                                </span>
                                @if($p->max_discount)
                                    <span class="block text-[10px] text-slate-400">Maks. Rp {{ number_format($p->max_discount, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 text-[11px]">
                                <div>Min. Belanja: <strong>Rp {{ number_format($p->min_spend, 0, ',', '.') }}</strong></div>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <form action="{{ route('admin.promos.toggle', $p->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $p->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border border-slate-200 hover:bg-slate-200' }}">
                                        {{ $p->is_active ? '● Aktif' : '○ Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <button onclick="openEditModal({{ json_encode($p) }})" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit Promo">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                                    </button>
                                    <form action="{{ route('admin.promos.destroy', $p->id) }}" method="POST" onsubmit="return confirmFormSubmit(event, 'Yakin ingin menghapus promo {{ addslashes($p->code) }}?', 'Konfirmasi Hapus Promo', 'Ya, Hapus')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Promo">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Belum ada promo terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
            <span>Menampilkan {{ $promos->firstItem() ?? 0 }}–{{ $promos->lastItem() ?? 0 }} dari {{ $promos->total() }} promo</span>
            {{ $promos->links() }}
        </div>
    </div>
</div>


<div id="createModal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
            <h3 class="text-base font-black text-slate-900">Tambah Promo & Diskon Baru</h3>
            <button onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-700 text-lg">&times;</button>
        </div>

        <form action="{{ route('admin.promos.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-700 block mb-1">Kode Promo / Voucher *</label>
                <input type="text" name="code" placeholder="Contoh: PROMOLEBARAN" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none uppercase font-mono font-bold">
            </div>

            <div>
                <label class="font-bold text-slate-700 block mb-1">Judul Promo *</label>
                <input type="text" name="title" placeholder="Contoh: Diskon Mudik Hari Raya" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none font-bold">
            </div>

            <div>
                <label class="font-bold text-slate-700 block mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="2" placeholder="Keterangan singkat manfaat promo ini" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Tipe Diskon *</label>
                    <select name="type" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none font-bold">
                        <option value="percentage">Persentase (%)</option>
                        <option value="fixed">Nominal Tetap (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Nilai Diskon *</label>
                    <input type="number" name="discount_value" placeholder="Contoh: 20 atau 30000" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none font-bold">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Min. Belanja (Rp)</label>
                    <input type="number" name="min_spend" value="0" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Maks. Potongan (Rp)</label>
                    <input type="number" name="max_discount" placeholder="Contoh: 60000" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
                </div>
            </div>

            <div class="pt-2 flex items-center gap-2">
                <input type="checkbox" name="is_active" id="create_is_active" checked value="1" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <label for="create_is_active" class="text-xs font-bold text-slate-700">Aktifkan Voucher Seketika</label>
            </div>

            <div class="pt-4 flex items-center justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeCreateModal()" class="px-4 py-2.5 text-slate-600 hover:bg-slate-100 rounded-xl font-bold">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-md shadow-blue-500/20">Simpan Promo</button>
            </div>
        </form>
    </div>
</div>


<div id="editModal" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
            <h3 class="text-base font-black text-slate-900">Ubah Data Promo</h3>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 text-lg">&times;</button>
        </div>

        <form id="editForm" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="font-bold text-slate-700 block mb-1">Kode Promo / Voucher *</label>
                <input type="text" name="code" id="edit_code" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none uppercase font-mono font-bold">
            </div>

            <div>
                <label class="font-bold text-slate-700 block mb-1">Judul Promo *</label>
                <input type="text" name="title" id="edit_title" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none font-bold">
            </div>

            <div>
                <label class="font-bold text-slate-700 block mb-1">Deskripsi Singkat</label>
                <textarea name="description" id="edit_description" rows="2" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Tipe Diskon *</label>
                    <select name="type" id="edit_type" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none font-bold">
                        <option value="percentage">Persentase (%)</option>
                        <option value="fixed">Nominal Tetap (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Nilai Diskon *</label>
                    <input type="number" name="discount_value" id="edit_discount_value" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none font-bold">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Min. Belanja (Rp)</label>
                    <input type="number" name="min_spend" id="edit_min_spend" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
                </div>
                <div>
                    <label class="font-bold text-slate-700 block mb-1">Maks. Potongan (Rp)</label>
                    <input type="number" name="max_discount" id="edit_max_discount" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
                </div>
            </div>

            <div class="pt-2 flex items-center gap-2">
                <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <label for="edit_is_active" class="text-xs font-bold text-slate-700">Status Promo Aktif</label>
            </div>

            <div class="pt-4 flex items-center justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2.5 text-slate-600 hover:bg-slate-100 rounded-xl font-bold">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-md shadow-blue-500/20">Perbarui Promo</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCreateModal() {
        const m = document.getElementById('createModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closeCreateModal() {
        const m = document.getElementById('createModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
    function openEditModal(promo) {
        document.getElementById('editForm').action = `/admin/promo/${promo.id}`;
        document.getElementById('edit_code').value = promo.code;
        document.getElementById('edit_title').value = promo.title;
        document.getElementById('edit_description').value = promo.description || '';
        document.getElementById('edit_type').value = promo.type;
        document.getElementById('edit_discount_value').value = promo.discount_value;
        document.getElementById('edit_min_spend').value = promo.min_spend || 0;
        document.getElementById('edit_max_discount').value = promo.max_discount || '';
        document.getElementById('edit_is_active').checked = promo.is_active;

        const m = document.getElementById('editModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closeEditModal() {
        const m = document.getElementById('editModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
</script>
@endsection
