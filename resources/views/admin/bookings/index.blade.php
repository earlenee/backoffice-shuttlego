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
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Kelola Pemesanan</h1>
            <p class="text-xs text-slate-500">Kelola pesanan tiket pengguna</p>
        </div>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">TINGKAT PEMBAYARAN SUKSES</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-3xl font-black text-slate-900">94.2%</span>
                <span class="text-xs text-emerald-600 font-bold">QRIS Instant</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Rasio transaksi selesai tanpa kendala</p>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">TOTAL KURSI TERPESAN HARI INI</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-3xl font-black text-blue-600">142</span>
                <span class="text-xs text-slate-500 font-bold">Kursi</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Dari total 24 keberangkatan harian</p>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400 block">MENUNGGU VERIFIKASI</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-3xl font-black text-amber-500">6</span>
                <span class="text-xs text-amber-600 font-bold">Pesanan</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Menunggu scan QRIS atau konfirmasi bank</p>
        </div>
    </div>

    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 rounded-3xl border border-slate-200 shadow-sm">
        <form method="GET" class="relative w-full sm:w-80">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pengguna atau kode booking..." class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"><svg class="w-4 h-4 inline-block text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></span>
        </form>

        <form method="GET" class="flex items-center gap-2 text-xs">
            <span class="text-slate-500 font-medium">Filter Status:</span>
            <select name="status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold text-slate-700">
                <option value="Semua">Semua Status</option>
                <option value="Dibayar" {{ request('status') == 'Dibayar' ? 'selected' : '' }}>Dibayar</option>
                <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </form>
    </div>

    
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-400 font-black uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">NO.</th>
                        <th class="py-3.5 px-4">KODE BOOKING</th>
                        <th class="py-3.5 px-4">PENGGUNA</th>
                        <th class="py-3.5 px-4">RUTE & TITIK JEMPUT</th>
                        <th class="py-3.5 px-4">KURSI (15 SEAT)</th>
                        <th class="py-3.5 px-4">TOTAL & DISKON</th>
                        <th class="py-3.5 px-4">TANGGAL</th>
                        <th class="py-3.5 px-4">STATUS</th>
                        <th class="py-3.5 px-4 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($bookings as $idx => $b)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 text-center text-slate-400 font-bold">{{ $bookings->firstItem() + $idx }}</td>
                            <td class="py-3.5 px-4 font-mono font-bold text-blue-600">{{ $b->booking_code }}</td>
                            <td class="py-3.5 px-4 font-bold text-slate-800">
                                <div>{{ $b->user_name }}</div>
                                <span class="text-[10px] text-slate-400 font-mono font-normal">{{ $b->user_phone }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="text-slate-800 font-bold block">{{ $b->route_name }}</span>
                                <span class="text-[10px] text-blue-600 font-bold block">📍 {{ $b->pickup_point ?? 'Pool ShuttleGO Bulupitu (Pusat)' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach((array) $b->seats as $st)
                                        <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200 font-mono font-bold text-[10px]">
                                            {{ $st }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-900 block">Rp {{ number_format($b->total_price, 0, ',', '.') }}</span>
                                @if($b->discount_amount > 0)
                                    <span class="text-[10px] text-emerald-600 font-bold block">
                                        Hemat Rp {{ number_format($b->discount_amount, 0, ',', '.') }} ({{ $b->discount_code }})
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-500">{{ $b->date }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider badge-status-{{ strtolower($b->status) }}">
                                    {{ $b->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <form action="{{ route('admin.bookings.update_status', $b->id) }}" method="POST" class="inline-flex items-center gap-1">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-lg px-2 py-1 text-[10px] font-bold text-slate-700">
                                        <option value="Dibayar" {{ $b->status == 'Dibayar' ? 'selected' : '' }}>Dibayar</option>
                                        <option value="Menunggu" {{ $b->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                        <option value="Selesai" {{ $b->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="Dibatalkan" {{ $b->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">Tidak ada pemesanan ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
            <span>Menampilkan {{ $bookings->firstItem() ?? 0 }}–{{ $bookings->lastItem() ?? 0 }} dari {{ $bookings->total() }} data</span>
            {{ $bookings->links() }}
        </div>
    </div>
</div>
@endsection
