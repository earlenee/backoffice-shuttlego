@extends('layouts.app')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-6">
    
    <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between max-w-2xl mx-auto">
        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
            <span class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center font-bold">1</span>
            <span>Jadwal</span>
        </div>
        <div class="w-8 h-0.5 bg-slate-200"></div>
        <div class="flex items-center gap-2 text-blue-600 text-xs font-bold">
            <span class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">2</span>
            <span>Pilih Kursi</span>
        </div>
        <div class="w-8 h-0.5 bg-slate-200"></div>
        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
            <span class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center font-bold">3</span>
            <span>Ringkasan</span>
        </div>
        <div class="w-8 h-0.5 bg-slate-200"></div>
        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
            <span class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center font-bold">4</span>
            <span>Bayar</span>
        </div>
    </div>

    
    <div class="text-center max-w-2xl mx-auto">
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">
            Pilih Kursi Penumpang
        </h1>
        <p class="text-xs text-slate-500 mt-1 font-medium">
            Executive Shuttle HiAce Premier • {{ explode(' ', $route->origin)[0] }} → {{ explode(' ', $route->destination)[0] }} • {{ $scheduleDate }} • {{ $scheduleTime }}
        </p>
    </div>

    
    <form action="{{ route('passenger.booking_summary') }}" method="POST" id="seatForm" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        @csrf
        <input type="hidden" name="route_id" value="{{ $route->id }}">
        <input type="hidden" name="schedule_time" value="{{ $scheduleTime }}">
        <input type="hidden" name="schedule_date" value="{{ $scheduleDate }}">
        <input type="hidden" name="seats" id="seatsInput" value="1A,1B">

        
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            
            <div class="flex items-center justify-center gap-6 pb-6 border-b border-slate-100 text-xs font-semibold">
                <div class="flex items-center gap-2">
                    <div class="w-5 h-5 rounded-lg bg-blue-600 text-white flex items-center justify-center"><svg class="w-3.5 h-3.5 inline-block text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>
                    <span class="text-slate-800">Terpilih (Dipilih)</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-5 h-5 rounded-lg border-2 border-slate-300 bg-white"></div>
                    <span class="text-slate-600">Tersedia</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-5 h-5 rounded-lg bg-slate-200 flex items-center justify-center"><svg class="w-3 h-3 inline-block text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></div>
                    <span class="text-slate-400">Terisi</span>
                </div>
            </div>

            
            <div class="mt-8 max-w-md mx-auto bg-slate-50/70 border-2 border-dashed border-slate-300 rounded-[40px] p-6 relative">
                
                <div class="flex items-center justify-between pb-4 border-b-2 border-slate-200 mb-6 px-2">
                    <div class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 text-[10px] font-bold uppercase tracking-wider border border-emerald-200 flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Pintu Masuk
                    </div>
                    <div class="text-xs font-bold text-slate-500 bg-slate-200/80 px-3 py-1.5 rounded-lg">
                        Sopir (Driver)
                    </div>
                </div>

                <div class="flex justify-between text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-4 px-2">
                    <span>SISI JENDELA (A)</span>
                    <span>LORONG TENGAH</span>
                    <span>SISI JENDELA (B)</span>
                </div>

                
                <div class="space-y-4">
                    @php
                        $rows = [
                            ['1A', '1B', 'Baris 1 (Depan)'],
                            ['2A', null, 'Baris 2'],
                            ['3A', '3B', 'Baris 3'],
                            ['4A', null, 'Baris 4'],
                            ['5A', '5B', 'Baris 5'],
                            ['6A', null, 'Baris 6'],
                            ['7A', '7B', 'Baris 7'],
                            ['8A', null, 'Baris 8'],
                            ['9A', '9B', 'Baris 9'],
                            ['10A', '10B', 'Baris 10'],
                        ];
                    @endphp

                    @foreach($rows as $r)
                        <div class="flex items-center justify-between">
                            
                            @php $seatA = $r[0]; $isOccupiedA = in_array($seatA, $occupiedSeats); @endphp
                            @if($isOccupiedA)
                                <div class="w-20 h-16 rounded-2xl bg-slate-200/90 border border-slate-300 flex flex-col items-center justify-center text-slate-400 select-none">
                                    <span class="text-xs font-bold">{{ $seatA }}</span>
                                    <span class="text-[9px] uppercase font-semibold">Terisi</span>
                                </div>
                            @else
                                <button type="button" onclick="toggleSeat('{{ $seatA }}')" id="seat-btn-{{ $seatA }}" class="seat-btn w-20 h-16 rounded-2xl border-2 transition-all flex flex-col items-center justify-center text-slate-700 bg-white border-slate-200 hover:border-blue-400">
                                    <span class="text-xs font-bold">{{ $seatA }}</span>
                                    <span class="text-[10px] text-slate-400 font-medium">Rp 150k</span>
                                </button>
                            @endif

                            <div class="text-[10px] font-bold text-slate-300">{{ $r[2] }}</div>

                            
                            @php $seatB = $r[1]; @endphp
                            @if($seatB)
                                @php $isOccupiedB = in_array($seatB, $occupiedSeats); @endphp
                                @if($isOccupiedB)
                                    <div class="w-20 h-16 rounded-2xl bg-slate-200/90 border border-slate-300 flex flex-col items-center justify-center text-slate-400 select-none">
                                        <span class="text-xs font-bold">{{ $seatB }}</span>
                                        <span class="text-[9px] uppercase font-semibold">Terisi</span>
                                    </div>
                                @else
                                    <button type="button" onclick="toggleSeat('{{ $seatB }}')" id="seat-btn-{{ $seatB }}" class="seat-btn w-20 h-16 rounded-2xl border-2 transition-all flex flex-col items-center justify-center text-slate-700 bg-white border-slate-200 hover:border-blue-400">
                                        <span class="text-xs font-bold">{{ $seatB }}</span>
                                        <span class="text-[10px] text-slate-400 font-medium">Rp 150k</span>
                                    </button>
                                @endif
                            @else
                                <div class="w-20"></div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-8 pt-4 border-t-2 border-slate-200 text-center">
                    <div class="py-2.5 px-4 bg-slate-200/60 rounded-xl text-xs font-bold text-slate-500 uppercase tracking-wider">
                        Bagasi Belakang • Kapasitas 12 Koper
                    </div>
                </div>
            </div>
        </div>

        
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h3 class="text-base font-black text-slate-900">Ringkasan Kursi</h3>
                    <span class="text-[10px] font-black uppercase tracking-wider bg-blue-50 text-blue-700 px-2 py-0.5 rounded">
                        MAKS. 4 KURSI
                    </span>
                </div>

                <div class="mt-4">
                    <span class="text-xs text-slate-400 font-medium block mb-2">Kursi Dipilih:</span>
                    <div id="selectedChips" class="flex flex-wrap gap-2"></div>
                </div>

                <div class="mt-5 space-y-3 pt-4 border-t border-slate-100 text-xs">
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Jumlah Penumpang</span>
                        <span id="passengerCountText" class="font-bold text-slate-800">2 Orang</span>
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Tarif per Kursi</span>
                        <span class="font-bold text-slate-800">Rp {{ number_format($route->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Biaya Layanan & Asuransi</span>
                        <span class="font-bold text-emerald-600">Gratis</span>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-400 block font-medium">TOTAL PEMBAYARAN</span>
                            <span id="totalPriceText" class="text-xl font-black text-blue-600">
                                Rp {{ number_format($route->price * 2, 0, ',', '.') }}
                            </span>
                        </div>
                        <span class="text-[10px] text-slate-400">Termasuk Pajak</span>
                    </div>
                </div>

                <button type="submit" class="mt-6 w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/25 flex items-center justify-center gap-2 transition-all text-xs">
                    <span>Lanjutkan ke Pembayaran</span>
                    <span>→</span>
                </button>

                <p class="text-[11px] text-slate-400 text-center mt-3">
                    Kursi Anda diamankan selama 15 menit setelah tombol ditekan.
                </p>
            </div>

            
            <div class="bg-slate-50 rounded-2xl border border-slate-200 p-5 text-xs">
                <h4 class="font-bold text-slate-900 mb-1">Fasilitas Unit Armada:</h4>
                <p class="text-slate-500 text-[11px] leading-relaxed">
                    Captain Seat Reclining 135°, Port USB Type-C per kursi, Mineral Water botol, & Layanan Bagasi 20kg.
                </p>
            </div>
        </div>
    </form>
</div>

<script>
    let selectedSeats = ['1A', '1B'];
    const pricePerSeat = {{ $route->price }};

    function updateUI() {
        document.querySelectorAll('.seat-btn').forEach(btn => {
            const id = btn.id.replace('seat-btn-', '');
            if (selectedSeats.includes(id)) {
                btn.className = 'seat-btn w-20 h-16 rounded-2xl border-2 transition-all flex flex-col items-center justify-center text-white bg-blue-600 border-blue-600 shadow-md scale-105';
            } else {
                btn.className = 'seat-btn w-20 h-16 rounded-2xl border-2 transition-all flex flex-col items-center justify-center text-slate-700 bg-white border-slate-200 hover:border-blue-400';
            }
        });

        const chipsDiv = document.getElementById('selectedChips');
        chipsDiv.innerHTML = selectedSeats.map(s => 
            `<span class="px-3 py-1.5 bg-blue-600 text-white font-extrabold text-xs rounded-xl shadow-sm">Kursi ${s}</span>`
        ).join('');

        document.getElementById('seatsInput').value = selectedSeats.join(',');
        document.getElementById('passengerCountText').innerText = `${selectedSeats.length} Orang`;
        document.getElementById('totalPriceText').innerText = 'Rp ' + (selectedSeats.length * pricePerSeat).toLocaleString('id-ID');
    }

    function toggleSeat(seat) {
        if (selectedSeats.includes(seat)) {
            if (selectedSeats.length === 1) {
                alert('Minimal memilih 1 kursi penumpang.');
                return;
            }
            selectedSeats = selectedSeats.filter(s => s !== seat);
        } else {
            if (selectedSeats.length >= 4) {
                alert('Maksimal pemesanan dalam 1 transaksi adalah 4 kursi.');
                return;
            }
            selectedSeats.push(seat);
        }
        updateUI();
    }

    document.addEventListener('DOMContentLoaded', updateUI);
</script>
@endsection
