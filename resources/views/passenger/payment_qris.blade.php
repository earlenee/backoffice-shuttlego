@extends('layouts.app')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-6">
    
    <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between max-w-2xl mx-auto">
        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
            <span class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center font-bold">1</span>
            <span>Jadwal</span>
        </div>
        <div class="w-8 h-0.5 bg-slate-200"></div>
        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
            <span class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center font-bold">2</span>
            <span>Pilih Kursi</span>
        </div>
        <div class="w-8 h-0.5 bg-slate-200"></div>
        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
            <span class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center font-bold">3</span>
            <span>Ringkasan</span>
        </div>
        <div class="w-8 h-0.5 bg-slate-200"></div>
        <div class="flex items-center gap-2 text-blue-600 text-xs font-bold">
            <span class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">4</span>
            <span>Bayar</span>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm text-center">
            <div class="mb-6">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Pemesanan</span>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Pembayaran Tiket</h1>
                <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                    Scan QRIS untuk menyelesaikan pembayaran. Buka aplikasi dompet digital atau m-banking Anda, arahkan kamera ke kode QR berikut.
                </p>
            </div>

            
            <div class="max-w-sm mx-auto p-6 bg-slate-50 rounded-3xl border border-slate-200 shadow-inner">
                <div class="flex items-center justify-between pb-3 border-b border-slate-200 text-xs">
                    <span class="font-black text-slate-800 tracking-wider">QRIS</span>
                    <span class="text-[10px] text-slate-400 font-mono">NMID: ID1020039281</span>
                </div>

                
                <div class="my-5 flex justify-center">
                    <div class="p-4 bg-white rounded-2xl shadow-md border border-slate-200">
                        <svg class="w-52 h-52" viewBox="0 0 200 200" fill="none">
                            <rect x="10" y="10" width="50" height="50" rx="8" stroke="#0F172A" stroke-width="8"/>
                            <rect x="25" y="25" width="20" height="20" rx="4" fill="#0F172A"/>
                            <rect x="140" y="10" width="50" height="50" rx="8" stroke="#0F172A" stroke-width="8"/>
                            <rect x="155" y="25" width="20" height="20" rx="4" fill="#0F172A"/>
                            <rect x="10" y="140" width="50" height="50" rx="8" stroke="#0F172A" stroke-width="8"/>
                            <rect x="25" y="155" width="20" height="20" rx="4" fill="#0F172A"/>

                            <rect x="70" y="20" width="10" height="10" fill="#0F172A"/>
                            <rect x="90" y="20" width="20" height="10" fill="#0F172A"/>
                            <rect x="120" y="20" width="10" height="10" fill="#0F172A"/>
                            <rect x="70" y="40" width="20" height="10" fill="#0F172A"/>
                            <rect x="100" y="40" width="30" height="10" fill="#0F172A"/>
                            <rect x="20" y="70" width="20" height="10" fill="#0F172A"/>
                            <rect x="50" y="70" width="10" height="20" fill="#0F172A"/>
                            <rect x="70" y="70" width="20" height="20" fill="#0F172A"/>
                            <rect x="110" y="70" width="20" height="10" fill="#0F172A"/>
                            <rect x="140" y="70" width="20" height="20" fill="#0F172A"/>
                            <rect x="170" y="70" width="20" height="10" fill="#0F172A"/>
                            <rect x="20" y="100" width="30" height="10" fill="#0F172A"/>
                            <rect x="150" y="100" width="40" height="10" fill="#0F172A"/>
                            <rect x="70" y="120" width="10" height="30" fill="#0F172A"/>
                            <rect x="90" y="130" width="30" height="10" fill="#0F172A"/>
                            <rect x="130" y="120" width="20" height="20" fill="#0F172A"/>
                            <rect x="160" y="120" width="30" height="10" fill="#0F172A"/>

                            <rect x="75" y="75" width="50" height="50" rx="12" fill="#2563EB"/>
                            <text x="100" y="105" fill="white" font-size="11" font-weight="bold" text-anchor="middle">GO</text>
                        </svg>
                    </div>
                </div>

                
                <div class="py-2 px-4 bg-rose-50 text-rose-700 rounded-xl text-xs font-bold inline-flex items-center gap-2 border border-rose-200">
                    <svg class="w-4 h-4 text-rose-600 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span>Batas waktu pembayaran:</span>
                    <span id="countdown" class="font-mono text-sm font-black">00:14:48</span>
                </div>

                
                <div class="mt-5 pt-4 border-t border-slate-200">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block mb-2 tracking-wider">
                        DUKUNGAN DOMPET DIGITAL & MOBILE BANKING
                    </span>
                    <div class="flex flex-wrap items-center justify-center gap-2 text-xs font-bold text-slate-700">
                        <span class="px-2 py-1 bg-white rounded border border-slate-200">BCA</span>
                        <span class="px-2 py-1 bg-white rounded border border-slate-200">Livin' Mandiri</span>
                        <span class="px-2 py-1 bg-white rounded border border-slate-200 text-emerald-600">GoPay</span>
                        <span class="px-2 py-1 bg-white rounded border border-slate-200 text-purple-600">OVO</span>
                        <span class="px-2 py-1 bg-white rounded border border-slate-200 text-orange-600">ShopeePay</span>
                        <span class="px-2 py-1 bg-white rounded border border-slate-200 text-blue-500">DANA</span>
                    </div>
                </div>
            </div>

            
            <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
                <form action="{{ route('passenger.confirm_payment', $booking->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-6 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-lg shadow-emerald-600/25 flex items-center gap-2 transition-all">
                        <svg class="w-3.5 h-3.5 inline-block text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Simulasi / Bayar Sekarang (Instan)</span>
                    </button>
                </form>
                <button type="button" onclick="showCenterPopup({ title: 'QRIS Diunduh', message: 'Kode QRIS pembayaran berhasil disiapkan.', type: 'success' })" class="px-5 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors">
                    Unduh Kode QR
                </button>
            </div>
        </div>

        
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                    <h3 class="text-base font-black text-slate-900">Rincian Tiket</h3>
                    <span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-black uppercase rounded-lg">
                        {{ $booking->status }}
                    </span>
                </div>

                <div class="space-y-3 text-xs">
                    <div>
                        <p class="font-extrabold text-slate-800">{{ $booking->origin }} → {{ $booking->destination }}</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $booking->date }} • {{ $booking->time }}</p>
                    </div>

                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 space-y-1.5">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Titik Jemput:</span>
                            <span class="font-bold text-blue-700 text-right truncate max-w-[200px]" title="{{ $booking->pickup_point ?? 'Pool ShuttleGO Bulupitu (Pusat)' }}">{{ $booking->pickup_point ?? 'Pool ShuttleGO Bulupitu (Pusat)' }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Armada:</span>
                            <span class="font-bold text-slate-800">{{ $booking->vehicle_type }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Nomor Kursi:</span>
                            <span class="font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-200">
                                {{ implode(', ', (array) $booking->seats) }} ({{ count((array) $booking->seats) }} Penumpang)
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Tarif Tiket:</span>
                            <span class="font-bold text-slate-800">Rp {{ number_format($booking->subtotal ?: ($booking->price_per_seat * count((array) $booking->seats)), 0, ',', '.') }}</span>
                        </div>
                        @if($booking->discount_amount > 0)
                            <div class="flex items-center justify-between text-emerald-600 font-bold pt-1 border-t border-dashed border-slate-200">
                                <span class="flex items-center gap-1">
                                    <span class="px-1.5 py-0.5 bg-emerald-100 text-emerald-800 rounded text-[9px] font-black uppercase">PROMO</span>
                                    <span>Voucher {{ $booking->discount_code }}:</span>
                                </span>
                                <span>- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-3 bg-slate-100 rounded-xl flex items-center justify-between">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-slate-400 block">KODE PESANAN</span>
                            <span class="font-mono font-black text-sm text-slate-800">{{ $booking->booking_code }}</span>
                        </div>
                        <button type="button" onclick="navigator.clipboard.writeText('{{ $booking->booking_code }}'); showCenterPopup({ title: 'Berhasil Disalin', message: 'Kode pesanan {{ $booking->booking_code }} telah disalin ke clipboard.', type: 'success' })" class="p-1.5 bg-white text-slate-600 hover:text-blue-600 rounded-lg shadow-sm border border-slate-200 text-xs">
                            Salin
                        </button>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-700">Total Tagihan:</span>
                        <span class="text-xl font-black text-blue-600">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            
            <div class="bg-slate-50 rounded-3xl border border-slate-200 p-5 text-xs space-y-2">
                <h4 class="font-bold text-slate-900">Cara Pembayaran QRIS:</h4>
                <ol class="space-y-1.5 text-slate-600 list-decimal pl-4 text-[11px]">
                    <li>Buka aplikasi m-Banking atau e-Wallet pilihan Anda.</li>
                    <li>Pilih menu <strong>Bayar</strong> atau ikon <strong>Scan QR</strong>.</li>
                    <li>Arahkan kamera smartphone ke kode QR di layar.</li>
                    <li>Konfirmasi PIN, tiket akan terbit otomatis seketika.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<script>
    let timer = 888;
    setInterval(() => {
        if (timer <= 0) return;
        timer--;
        const m = Math.floor(timer / 60).toString().padStart(2, '0');
        const s = (timer % 60).toString().padStart(2, '0');
        document.getElementById('countdown').innerText = `00:${m}:${s}`;
    }, 1000);
</script>
@endsection
