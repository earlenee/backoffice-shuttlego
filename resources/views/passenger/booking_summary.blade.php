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
        <div class="flex items-center gap-2 text-blue-600 text-xs font-bold">
            <span class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">3</span>
            <span>Ringkasan</span>
        </div>
        <div class="w-8 h-0.5 bg-slate-200"></div>
        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
            <span class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center font-bold">4</span>
            <span>Bayar</span>
        </div>
    </div>

    
    <form action="{{ route('passenger.booking_process') }}" method="POST" id="bookingForm" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        @csrf
        <input type="hidden" name="route_id" value="{{ $route->id }}">
        <input type="hidden" name="schedule_id" value="{{ $scheduleId ?? '' }}">
        <input type="hidden" name="schedule_time" value="{{ $scheduleTime }}">
        <input type="hidden" name="schedule_date" value="{{ $scheduleDate }}">
        <input type="hidden" name="seats" value="{{ implode(',', $seats) }}">
        <input type="hidden" name="pickup_point" id="input_pickup_point" value="{{ $selectedPickupPoint }}">
        <input type="hidden" name="discount_code" id="input_discount_code" value="{{ $appliedPromo?->code ?? 'DISKONHEMAT' }}">
        <input type="hidden" name="discount" id="input_discount" value="{{ $discountAmount }}">

        
        <div class="lg:col-span-8 space-y-6">
            
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pemesanan</span>
                        <h2 class="text-xl font-black text-slate-900">Ringkasan Pesanan</h2>
                    </div>
                    <div class="flex items-center gap-2 text-xs font-bold">
                        <span class="px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 border border-blue-200">EXECUTIVE</span>
                        <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">Tersedia Tepat Waktu</span>
                    </div>
                </div>

                
                <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-blue-200">
                    <div class="relative">
                        <span class="w-4 h-4 rounded-full bg-blue-600 border-4 border-white shadow absolute -left-6 top-1"></span>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <div>
                                <span class="text-xs font-bold text-blue-600">{{ $scheduleTime }}</span>
                                <h3 class="text-base font-extrabold text-slate-900">{{ $route->origin }}</h3>
                                <div class="mt-1 flex items-center gap-1.5 text-xs text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg border border-blue-100 font-bold">
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span>Titik Jemput: {{ $selectedPickupPoint }}</span>
                                </div>
                            </div>
                            <span class="text-[11px] font-semibold text-slate-400 bg-slate-100 px-2.5 py-1 rounded-md self-start sm:self-auto">Titik Berangkat</span>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/80 text-xs space-y-2">
                        <div class="flex items-center justify-between font-bold text-slate-800">
                            <span>Shuttle Executive Class</span>
                            <span class="text-blue-600">{{ $route->vehicle_type }} • Kapasitas 15 Kursi</span>
                        </div>
                        <p class="text-[11px] text-slate-500">
                            Fasilitas: Full AC, Reclining Seat, USB Port Charger, Free WiFi, Air Mineral
                        </p>
                        <div class="text-[11px] font-semibold text-blue-600 flex items-center gap-1.5 pt-1">
                            <svg class="w-3.5 h-3.5 text-blue-600 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>Estimasi perjalanan {{ $route->duration }} {{ $route->route_via }}</span>
                        </div>
                    </div>

                    <div class="relative">
                        <span class="w-4 h-4 rounded-full bg-slate-900 border-4 border-white shadow absolute -left-6 top-1"></span>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <div>
                                <span class="text-xs font-bold text-slate-900">Estimasi {{ $route->duration }}</span>
                                <h3 class="text-base font-extrabold text-slate-900">{{ $route->destination }}</h3>
                                <p class="text-xs text-slate-500">Pool &amp; Titik Turun Resmi {{ $route->destination }}</p>
                            </div>
                            <span class="text-[11px] font-semibold text-slate-400 bg-slate-100 px-2.5 py-1 rounded-md self-start sm:self-auto">Titik Tiba</span>
                        </div>
                    </div>
                </div>

                <div class="mt-8 p-4 bg-amber-50 rounded-2xl border border-amber-200/80 flex items-start gap-3 text-xs text-amber-900">
                    <svg class="w-4 h-4 inline-block text-amber-500 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" x2="12" y1="9" y2="13"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg>
                    <div>
                        <span class="font-bold">Harap Hadir Lebih Awal:</span> Pastikan sudah berada di lokasi penjemputan sekurang-kurangnya 15 menit sebelum keberangkatan untuk proses validasi e-tiket.
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                    <h3 class="text-base font-black text-slate-900">Penumpang & Alokasi Kursi</h3>
                    <span class="text-xs text-blue-600 font-bold bg-blue-50 px-2.5 py-1 rounded-lg">
                        {{ count($seats) }} Penumpang Terpilih
                    </span>
                </div>

                <div class="space-y-4">
                    @foreach($seats as $idx => $seat)
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-blue-600 text-white font-black flex items-center justify-center text-sm shadow-sm">
                                    {{ $seat }}
                                </div>
                                <div>
                                    <input type="text" name="passenger_names[{{ $seat }}]" value="{{ $idx == 0 ? (Auth::user()->name ?? 'Penumpang') : (Auth::user()->name ?? 'Penumpang') . ' (Rekan ' . ($idx + 1) . ')' }}" class="text-sm font-bold text-slate-800 bg-transparent border-b border-slate-300 focus:border-blue-600 focus:outline-none">
                                    <p class="text-[11px] text-slate-400 mt-0.5">
                                        {{ in_array($seat, ['01', '02']) ? 'Dewasa (Baris Depan)' : 'Dewasa (Kursi Eksekutif)' }}
                                    </p>
                                </div>
                            </div>
                            <span class="text-xs font-semibold text-slate-500">E-Tiket Mandiri</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        
        <div class="lg:col-span-4 space-y-5">
            
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                        <h3 class="text-sm font-black text-slate-900">Voucher & Kode Promo</h3>
                    </div>
                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">Hemat s/d 25%</span>
                </div>

                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="relative flex-1">
                            <input type="text" id="voucher_code_input" value="{{ $appliedPromo?->code ?? 'DISKONHEMAT' }}" placeholder="Contoh: DISKONHEMAT" class="w-full px-3.5 py-2.5 text-xs font-mono font-bold uppercase tracking-wider bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:border-blue-600 focus:outline-none transition-all">
                        </div>
                        <button type="button" onclick="applyVoucher()" id="btn_apply_voucher" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-500/20 transition-all shrink-0">
                            Terapkan
                        </button>
                    </div>

                    
                    <div id="voucher_alert" class="p-3 rounded-xl text-xs {{ $appliedPromo ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'hidden' }}">
                        <div class="flex items-center justify-between">
                            <span class="font-bold flex items-center gap-1.5" id="voucher_alert_title">
                                <svg class="w-3.5 h-3.5 text-emerald-600 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                <span id="voucher_alert_text">Voucher {{ $appliedPromo?->code ?? 'DISKONHEMAT' }} aktif (Hemat {{ $appliedPromo?->discount_value ?? 20 }}%)</span>
                            </span>
                            <button type="button" onclick="removeVoucher()" class="text-slate-400 hover:text-rose-600 font-bold ml-2 text-xs" title="Hapus Voucher">&times;</button>
                        </div>
                    </div>

                    
                    <div class="pt-2">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block mb-1.5 tracking-wider">PILIH PROMO TERSEDIA:</span>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($activePromos as $p)
                                <button type="button" onclick="selectPromo('{{ $p->code }}')" class="px-2.5 py-1 text-[11px] font-bold font-mono rounded-lg transition-all border {{ ($appliedPromo && $appliedPromo->code === $p->code) ? 'bg-blue-50 text-blue-700 border-blue-300 ring-1 ring-blue-400' : 'bg-slate-50 text-slate-600 hover:bg-slate-100 border-slate-200' }}" title="{{ $p->title }} - {{ $p->description }}">
                                    % {{ $p->code }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-base font-black text-slate-900 pb-4 border-b border-slate-100">
                    Rincian Pembayaran
                </h3>

                <div class="mt-4 space-y-3 text-xs">
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Tiket Eksekutif (x{{ count($seats) }})</span>
                        <span class="font-bold text-slate-800" id="subtotal_display">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="text-[11px] text-slate-400 -mt-2">
                        Kursi {{ implode(', ', $seats) }} @ Rp {{ number_format($route->price, 0, ',', '.') }}
                    </div>

                    <div class="flex items-center justify-between text-slate-600">
                        <span>Biaya Layanan & Pemesanan</span>
                        <span class="font-bold text-emerald-600 flex items-center gap-1">
                            <span class="line-through text-slate-400 font-normal">Rp 10.000</span>
                            <span>GRATIS</span>
                        </span>
                    </div>

                    <div class="flex items-center justify-between text-slate-600">
                        <span>Asuransi Perjalanan Jasa Raharja</span>
                        <span class="font-bold text-slate-800">Termasuk</span>
                    </div>

                    
                    <div id="discount_row" class="{{ $discountAmount > 0 ? 'flex' : 'hidden' }} items-center justify-between text-emerald-600 pt-2 border-t border-dashed border-slate-200">
                        <div class="flex items-center gap-1.5">
                            <span class="px-1.5 py-0.5 bg-emerald-100 text-emerald-800 rounded text-[10px] font-black uppercase">PROMO</span>
                            <span id="discount_title" class="font-bold">{{ $appliedPromo?->title ?? 'Promosi Pengguna Baru' }}</span>
                        </div>
                        <span class="font-black text-sm" id="discount_display">
                            - Rp {{ number_format($discountAmount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                
                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-slate-400 block font-bold uppercase tracking-wider">TOTAL PEMBAYARAN</span>
                        <span class="text-2xl font-black text-blue-600" id="total_display">
                            Rp {{ number_format($totalPrice, 0, ',', '.') }}
                        </span>
                    </div>
                    <span class="text-[10px] text-slate-400">Sudah termasuk PPN</span>
                </div>

                <button type="submit" class="mt-6 w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-black text-xs rounded-xl shadow-lg shadow-blue-500/25 flex items-center justify-center gap-2 transition-all hover:scale-[1.01] active:scale-95">
                    <span>Pilih Pembayaran</span>
                    <span>→</span>
                </button>

                <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
                    <a href="{{ route('passenger.seat_selection', array_filter(['route' => $route->id, 'schedule_id' => $scheduleId ?? null, 'date' => $scheduleDate, 'time' => $scheduleTime])) }}" class="hover:text-blue-600 font-semibold">
                        ← Ubah Pilihan Kursi
                    </a>
                    <a href="{{ route('passenger.dashboard') }}" class="text-rose-600 hover:underline font-semibold">
                        Batalkan
                    </a>
                </div>
            </div>

            <div class="bg-slate-50 rounded-2xl border border-slate-200 p-4 text-xs flex items-center gap-3">
                <svg class="w-4 h-4 inline-block text-blue-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/></svg>
                <div>
                    <p class="font-bold text-slate-800">Butuh bantuan reservasi?</p>
                    <p class="text-[11px] text-slate-500">Customer Care 24/7 di <strong class="text-blue-600">0800-1-SHUTTLE</strong></p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    const subtotal = {{ $subtotal }};

    function selectPromo(code) {
        document.getElementById('voucher_code_input').value = code;
        applyVoucher();
    }

    async function applyVoucher() {
        const input = document.getElementById('voucher_code_input');
        const code = input.value.trim().toUpperCase();
        const alertBox = document.getElementById('voucher_alert');
        const alertTitle = document.getElementById('voucher_alert_title');
        const discountRow = document.getElementById('discount_row');
        const discountTitle = document.getElementById('discount_title');
        const discountDisplay = document.getElementById('discount_display');
        const totalDisplay = document.getElementById('total_display');
        const inputDiscountCode = document.getElementById('input_discount_code');
        const inputDiscount = document.getElementById('input_discount');

        if (!code) {
            showCenterPopup({ title: 'Kode Voucher Kosong', message: 'Silakan masukkan kode voucher / diskon terlebih dahulu.', type: 'warning' });
            return;
        }

        const btn = document.getElementById('btn_apply_voucher');
        btn.disabled = true;
        btn.innerText = 'Cek...';

        try {
            const response = await fetch("{{ route('booking.apply_promo') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    code: code,
                    subtotal: subtotal
                })
            });

            const data = await response.json();

            if (data.success) {
                // Update hidden inputs
                inputDiscountCode.value = data.promo.code;
                inputDiscount.value = data.promo.discount;

                // Update UI Alert
                alertBox.className = "p-3 rounded-xl text-xs bg-emerald-50 text-emerald-800 border border-emerald-200 block";
                alertTitle.innerHTML = `<svg class="w-3.5 h-3.5 text-emerald-600 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg> <span>${data.message}</span>`;

                // Update Price Breakdown
                discountRow.classList.remove('hidden');
                discountRow.classList.add('flex');
                discountTitle.innerText = data.promo.title;
                discountDisplay.innerText = data.promo.discount_formatted;
                totalDisplay.innerText = data.promo.total_formatted;

            } else {
                alertBox.className = "p-3 rounded-xl text-xs bg-rose-50 text-rose-800 border border-rose-200 block";
                alertTitle.innerHTML = `<svg class="w-3.5 h-3.5 text-rose-600 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg> <span>${data.message}</span>`;
            }
        } catch (err) {
            console.error(err);
            showCenterPopup({ title: 'Koneksi Gagal', message: 'Gagal menghubungi server untuk verifikasi promo.', type: 'error' });
        } finally {
            btn.disabled = false;
            btn.innerText = 'Terapkan';
        }
    }

    function removeVoucher() {
        document.getElementById('voucher_code_input').value = '';
        document.getElementById('input_discount_code').value = '';
        document.getElementById('input_discount').value = '0';

        document.getElementById('voucher_alert').className = 'hidden';
        const discountRow = document.getElementById('discount_row');
        discountRow.classList.add('hidden');
        discountRow.classList.remove('flex');

        // Reset total
        const formatter = new Intl.NumberFormat('id-ID');
        document.getElementById('total_display').innerText = 'Rp ' + formatter.format(subtotal);
    }
</script>
@endsection
