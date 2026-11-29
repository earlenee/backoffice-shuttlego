@extends('layouts.app')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Pemesanan Saya</span>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-0.5">Daftar & Riwayat Tiket</h1>
            <p class="text-xs text-slate-500 mt-1">Lihat tiket aktif, unduh e-tiket digital, dan lacak status pemesanan Anda.</p>
        </div>

        <a href="{{ route('passenger.routes') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md transition-all self-start sm:self-auto">
            + Pesan Tiket Baru
        </a>
    </div>

    
    <div class="flex items-center gap-2 bg-white p-4 rounded-3xl border border-slate-200 shadow-sm text-xs font-bold">
        <a href="{{ route('passenger.bookings') }}" class="px-4 py-2 rounded-xl {{ !request('status') ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            Semua Tiket
        </a>
        <a href="{{ route('passenger.bookings', ['status' => 'aktif']) }}" class="px-4 py-2 rounded-xl {{ request('status') == 'aktif' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            Tiket Aktif
        </a>
        <a href="{{ route('passenger.bookings', ['status' => 'riwayat']) }}" class="px-4 py-2 rounded-xl {{ request('status') == 'riwayat' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            Riwayat Tiket
        </a>
    </div>

    
    <div class="space-y-4">
        @forelse($bookings as $b)
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition-all flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                
                <div class="space-y-3 flex-1">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="font-mono text-xs font-black text-blue-600 bg-blue-50 px-2.5 py-1 rounded-md border border-blue-200">
                            {{ $b->booking_code }}
                        </span>
                        <span class="px-2.5 py-0.5 text-[10px] font-black uppercase rounded-full tracking-wider badge-status-{{ strtolower($b->status) }}">
                            {{ $b->status }}
                        </span>
                        <span class="text-xs text-slate-400 font-medium">
                            Dipesan: {{ $b->booking_date }}
                        </span>
                    </div>

                    <div>
                        <h3 class="text-base font-black text-slate-900">
                            {{ $b->origin }} → {{ $b->destination }}
                        </h3>
                        <div class="mt-1">
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg border border-blue-100">
                                <svg class="w-3.5 h-3.5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>Titik Jemput: {{ $b->pickup_point ?? 'Pool ShuttleGO Bulupitu (Pusat)' }}</span>
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500 mt-1 font-medium">
                            <span class="inline-flex items-center gap-1"><svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg> {{ $b->date }}</span>
                            <span class="inline-flex items-center gap-1"><svg class="w-3.5 h-3.5 inline-block text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> {{ $b->time }}</span>
                            <span>• {{ $b->vehicle_type }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <span class="text-xs text-slate-500 font-medium">Kursi:</span>
                        <div class="flex gap-1.5">
                            @foreach((array) $b->seats as $seat)
                                <span class="px-2 py-0.5 bg-slate-100 text-slate-700 font-extrabold text-xs rounded border border-slate-200">
                                    {{ $seat }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                
                <div class="lg:text-right space-y-3 lg:border-l lg:border-slate-100 lg:pl-6 shrink-0">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 block uppercase">Total Tagihan</span>
                        <span class="text-lg font-black text-blue-600">
                            Rp {{ number_format($b->total_price, 0, ',', '.') }}
                        </span>
                        @if($b->discount_amount > 0)
                            <span class="block text-[10px] font-bold text-emerald-600">
                                Hemat Rp {{ number_format($b->discount_amount, 0, ',', '.') }} ({{ $b->discount_code }})
                            </span>
                        @endif
                        <span class="text-[11px] text-slate-400 block font-medium">via {{ $b->payment_method }}</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if($b->status == 'Menunggu')
                            <a href="{{ route('passenger.payment_qris', $b->id) }}" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow transition-colors">
                                Bayar Sekarang
                            </a>
                        @else
                            <button onclick="window.print()" class="px-3.5 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-xs rounded-xl flex items-center gap-1.5 transition-colors">
                                <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                                <span>Cetak E-Tiket</span>
                            </button>
                        @endif

                        @if($b->status == 'Dibayar' || $b->status == 'Menunggu')
                            <form action="{{ route('passenger.cancel_booking', $b->id) }}" method="POST" onsubmit="return confirmFormSubmit(event, 'Yakin ingin membatalkan pesanan {{ addslashes($b->booking_code) }}?', 'Konfirmasi Pembatalan', 'Ya, Batalkan')">
                                @csrf
                                <button type="submit" class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs rounded-xl transition-colors">
                                    Batalkan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="p-12 text-center bg-white rounded-3xl border border-slate-200">
                <span class="text-4xl block mb-2"><svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg></span>
                <h3 class="text-base font-bold text-slate-700">Tidak ada pemesanan ditemukan</h3>
                <p class="text-xs text-slate-400 mt-1">Silakan lakukan pemesanan melalui menu Rute.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
