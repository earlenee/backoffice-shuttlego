@extends('layouts.app')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-6">
    
    <!-- Step Tracker -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-sm flex items-center justify-between max-w-2xl mx-auto">
        <div class="flex items-center gap-2 text-slate-400 text-xs font-semibold">
            <span class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center font-bold">1</span>
            <span>Jadwal</span>
        </div>
        <div class="w-8 h-0.5 bg-slate-200"></div>
        <div class="flex items-center gap-2 text-blue-600 text-xs font-bold">
            <span class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">2</span>
            <span>Pilih Kursi (15 Kursi)</span>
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

    <!-- Header Section -->
    <div class="text-center max-w-2xl mx-auto">
        <span class="px-3 py-1 bg-blue-50 text-blue-700 border border-blue-200 rounded-full text-[10px] font-black uppercase tracking-wider">
            Total Kapasitas: 15 Kursi Eksekutif
        </span>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-2">
            Pilih Kursi & Titik Jemput Penumpang
        </h1>
        <p class="text-xs text-slate-500 mt-1 font-medium">
            Executive Shuttle Travel • {{ explode(' ', $route->origin)[0] }} → {{ explode(' ', $route->destination)[0] }} • {{ $scheduleDate }} • {{ $scheduleTime }}
        </p>
    </div>

    <!-- Form Seat Selection & Pickup Point -->
    <form action="{{ route('passenger.booking_summary') }}" method="POST" id="seatForm" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        @csrf
        <input type="hidden" name="route_id" value="{{ $route->id }}">
        <input type="hidden" name="schedule_id" value="{{ $selectedSchedule?->id ?? '' }}">
        <input type="hidden" name="schedule_time" value="{{ $scheduleTime }}">
        <input type="hidden" name="schedule_date" value="{{ $scheduleDate }}">
        <input type="hidden" name="seats" id="seatsInput" value="">

        <!-- Sisi Kiri: Jadwal, Denah 15 Kursi & Titik Jemput -->
        <div class="lg:col-span-7 space-y-6">

            <!-- Pilihan Jadwal Keberangkatan Tersedia -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Jadwal Keberangkatan Armada</h3>
                        <p class="text-[11px] text-slate-400">Pilih jadwal perjalanan HiAce yang tersedia untuk rute ini</p>
                    </div>
                    <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full border border-blue-200">
                        {{ $schedules->count() }} Jadwal
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($schedules as $sc)
                        @php
                            $isActiveSchedule = ($selectedSchedule && $selectedSchedule->id === $sc->id);
                            $scOcc = $sc->occupied_count ?? 0;
                            $scAvail = max(0, 15 - $scOcc);
                        @endphp
                        <a href="{{ route('passenger.seat_selection', ['route' => $route->id, 'schedule_id' => $sc->id]) }}" class="p-3 rounded-2xl border-2 transition-all flex items-center justify-between gap-2 {{ $isActiveSchedule ? 'border-blue-600 bg-blue-50/70 shadow-sm' : 'border-slate-200 bg-slate-50/60 hover:border-blue-300' }}">
                            <div>
                                <div class="text-xs font-black {{ $isActiveSchedule ? 'text-blue-700' : 'text-slate-800' }}">
                                    {{ \Carbon\Carbon::parse($sc->date)->format('d M Y') }} • {{ \App\Models\Schedule::normalizeTime($sc->time) }} WIB
                                </div>
                                <div class="text-[10px] text-slate-500 mt-0.5 font-medium">
                                    {{ $sc->vehicle->plate_number ?? 'HiAce' }} • {{ $sc->driver->name ?? 'Driver ShuttleGO' }}
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded-lg text-[10px] font-extrabold shrink-0 {{ $scAvail > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                Sisa {{ $scAvail }}/15
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
            
            <!-- Pilihan Titik Jemput Tetap Mitra Travel -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-slate-900">Titik Jemput Tetap Mitra Travel</h3>
                            <p class="text-[11px] text-slate-400">Pilih salah satu lokasi penjemputan resmi yang telah ditentukan</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                        Terorganisir
                    </span>
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-700 block">LOKASI PENJEMPUTAN RESMI:</label>
                    <select name="pickup_point" id="pickupPointSelect" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach($pickupPoints as $pt)
                            <option value="{{ $pt->name }}" {{ (old('pickup_point', $selectedPickupPoint) == $pt->name) ? 'selected' : '' }} data-address="{{ $pt->address }}" data-time="{{ $pt->time_description }}">
                                {{ $pt->name }} ({{ $pt->city }})
                            </option>
                        @endforeach
                    </select>
                    <div id="pickupInfoBox" class="mt-2 p-3 bg-blue-50/60 rounded-xl border border-blue-100 text-[11px] text-blue-900 flex items-start gap-2">
                        <svg class="w-4 h-4 text-blue-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                        <div>
                            <p class="font-bold" id="pickupAddressText">Pool ShuttleGO Bulupitu (Pusat Keberangkatan)</p>
                            <p class="text-[10px] text-blue-700 mt-0.5" id="pickupTimeText">Harap standby 15 menit sebelum keberangkatan untuk validasi tiket.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Denah Kabin 15 Kursi -->
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                
                <!-- Indikator Keterangan Kursi -->
                <div class="flex items-center justify-center gap-6 pb-6 border-b border-slate-100 text-xs font-semibold">
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-lg bg-blue-600 text-white flex items-center justify-center font-black">✓</div>
                        <span class="text-slate-800 font-bold">Terpilih</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-lg border-2 border-slate-300 bg-white"></div>
                        <span class="text-slate-600 font-bold">Tersedia (<span id="availableSeatCount">13</span>)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-lg bg-slate-200 flex items-center justify-center text-slate-400 font-black">✕</div>
                        <span class="text-slate-400 font-bold">Terisi (<span id="occupiedSeatCount">{{ count($occupiedSeats) }}</span>)</span>
                    </div>
                </div>

                <!-- Visual Kabin Shuttle (15 Kursi) -->
                <div class="mt-8 max-w-md mx-auto bg-slate-50/80 border-2 border-dashed border-slate-300 rounded-[40px] p-6 relative shadow-inner">
                    
                    <!-- Bagian Depan Kabin: Sopir & Pintu Masuk -->
                    <div class="flex items-center justify-between pb-4 border-b-2 border-slate-200 mb-6 px-2">
                        <div class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 text-[10px] font-bold uppercase tracking-wider border border-emerald-200 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Pintu Masuk
                        </div>
                        <div class="text-xs font-bold text-slate-600 bg-slate-200/90 px-3.5 py-1.5 rounded-lg flex items-center gap-1.5 shadow-sm">
                            <svg class="w-3.5 h-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m4.93 4.93 4.24 4.24"/><path d="m14.83 9.17 4.24-4.24"/><path d="m14.83 14.83 4.24 4.24"/><path d="m9.17 14.83-4.24 4.24"/><circle cx="12" cy="12" r="4"/></svg>
                            <span>Sopir (Driver)</span>
                        </div>
                    </div>

                    <!-- Label Kolom -->
                    <div class="flex justify-between text-[10px] font-extrabold uppercase tracking-wider text-slate-400 mb-4 px-2">
                        <span>KIRI (JENDELA)</span>
                        <span>LORONG KABIN</span>
                        <span>KANAN (JENDELA)</span>
                    </div>

                    <!-- Layout 15 Kursi Travel HiAce -->
                    @php
                        // Tata letak 15 kursi Toyota HiAce Travel:
                        // Baris 1 (Depan): 01, 02 (samping sopir)
                        // Baris 2: 03, 04, 05
                        // Baris 3: 06, 07, 08
                        // Baris 4: 09, 10, 11
                        // Baris 5 (Belakang): 12, 13, 14, 15
                        $seatRows = [
                            ['title' => 'Baris 1 (Depan)', 'seats' => ['01', '02'], 'type' => 'front'],
                            ['title' => 'Baris 2 (Tengah)', 'seats' => ['03', '04', '05'], 'type' => 'triple'],
                            ['title' => 'Baris 3 (Tengah)', 'seats' => ['06', '07', '08'], 'type' => 'triple'],
                            ['title' => 'Baris 4 (Tengah)', 'seats' => ['09', '10', '11'], 'type' => 'triple'],
                            ['title' => 'Baris 5 (Belakang)', 'seats' => ['12', '13', '14', '15'], 'type' => 'back'],
                        ];
                    @endphp

                    <div class="space-y-4">
                        @foreach($seatRows as $row)
                            <div class="p-2.5 bg-white/70 rounded-2xl border border-slate-200/80">
                                <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 mb-2 flex items-center justify-between px-1">
                                    <span>{{ $row['title'] }}</span>
                                    <span class="text-[9px] text-slate-400 font-semibold">{{ count($row['seats']) }} Kursi</span>
                                </div>

                                <div class="grid {{ count($row['seats']) === 2 ? 'grid-cols-2 max-w-[240px]' : (count($row['seats']) === 3 ? 'grid-cols-3' : 'grid-cols-4') }} gap-3">
                                    @foreach($row['seats'] as $seatId)
                                        @php
                                            $isOccupied = in_array($seatId, $occupiedSeats) || in_array(ltrim($seatId, '0'), $occupiedSeats) || in_array($seatId.'A', $occupiedSeats);
                                        @endphp

                                        @if($isOccupied)
                                            <div class="h-16 rounded-2xl bg-slate-200/90 border border-slate-300 flex flex-col items-center justify-center text-slate-400 select-none cursor-not-allowed shadow-inner">
                                                <span class="text-xs font-black">{{ $seatId }}</span>
                                                <span class="text-[9px] uppercase font-bold text-slate-400">Terisi</span>
                                            </div>
                                        @else
                                            <button type="button" onclick="toggleSeat('{{ $seatId }}')" id="seat-btn-{{ $seatId }}" class="seat-btn h-16 rounded-2xl border-2 transition-all flex flex-col items-center justify-center text-slate-700 bg-white border-slate-200 hover:border-blue-400 hover:shadow-sm">
                                                <span class="text-xs font-black">{{ $seatId }}</span>
                                                <span class="text-[9px] text-slate-400 font-bold">Tersedia</span>
                                            </button>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Bagasi Belakang -->
                    <div class="mt-6 pt-4 border-t-2 border-slate-200 text-center">
                        <div class="py-2 px-4 bg-slate-200/70 rounded-xl text-[11px] font-black text-slate-600 uppercase tracking-wider flex items-center justify-center gap-2">
                            <svg class="w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 20h12a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-3V4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v2H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2Z"/></svg>
                            <span>Bagasi Belakang Armada • Kapasitas 15 Koper</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sisi Kanan: Ringkasan Pemesanan Kursi -->
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm sticky top-24">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h3 class="text-base font-black text-slate-900">Ringkasan Kursi</h3>
                    <span class="text-[10px] font-black uppercase tracking-wider bg-blue-50 text-blue-700 px-2.5 py-1 rounded-md border border-blue-200">
                        MAKS. 4 KURSI
                    </span>
                </div>

                <div class="mt-4">
                    <span class="text-xs text-slate-400 font-bold block mb-2">KURSI YANG DIPILIH:</span>
                    <div id="selectedChips" class="flex flex-wrap gap-2"></div>
                </div>

                <div class="mt-5 space-y-3 pt-4 border-t border-slate-100 text-xs">
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Titik Jemput</span>
                        <span id="selectedPickupSummary" class="font-bold text-blue-600 text-right truncate max-w-[200px]">
                            Pool Bulupitu
                        </span>
                    </div>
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
                        <span class="font-bold text-emerald-600">Gratis (Rp 0)</span>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-400 block font-medium">TOTAL BIAYA TIKET</span>
                            <span id="totalPriceText" class="text-2xl font-black text-blue-600">
                                Rp {{ number_format($route->price * 2, 0, ',', '.') }}
                            </span>
                        </div>
                        <span class="text-[10px] text-slate-400 font-semibold">Sudah Termasuk Pajak</span>
                    </div>
                </div>

                <button type="submit" class="mt-6 w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/25 flex items-center justify-center gap-2 transition-all text-xs">
                    <span>Lanjutkan ke Ringkasan Pesanan</span>
                    <span>→</span>
                </button>

                <p class="text-[11px] text-slate-400 text-center mt-3">
                    Transparan: Kursi Anda dikunci langsung dalam sistem saat proses pemesanan.
                </p>
            </div>

            <!-- Kartu Keunggulan & Layanan -->
            <div class="bg-gradient-to-br from-slate-900 to-[#0B132B] text-white rounded-3xl p-6 shadow-md text-xs space-y-3">
                <div class="flex items-center gap-2 text-blue-400 font-bold uppercase tracking-wider text-[10px]">
                    <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                    <span>Keunggulan ShuttleGO</span>
                </div>
                <h4 class="font-extrabold text-sm text-white">Standar Eksekutif 15 Kursi Nyaman</h4>
                <p class="text-slate-300 text-[11px] leading-relaxed">
                    Setiap unit armada dibatasi maksimal 15 kursi agar ruang kaki lega, reclining seat nyaman, charger Type-C di setiap deret, dan ketepatan waktu keberangkatan terjamin.
                </p>
            </div>
        </div>
    </form>
</div>

<script>
    const pricePerSeat = {{ $route->price }};
    const totalSeats = 15;
    const occupiedSeatsList = @json($occupiedSeats);
    const allSeatIds = ['01','02','03','04','05','06','07','08','09','10','11','12','13','14','15'];
    const firstAvailableSeat = allSeatIds.find(s => !occupiedSeatsList.includes(s));
    let selectedSeats = firstAvailableSeat ? [firstAvailableSeat] : [];

    function updateUI() {
        document.querySelectorAll('.seat-btn').forEach(btn => {
            const id = btn.id.replace('seat-btn-', '');
            if (selectedSeats.includes(id)) {
                btn.className = 'seat-btn h-16 rounded-2xl border-2 transition-all flex flex-col items-center justify-center text-white bg-blue-600 border-blue-600 shadow-md scale-105';
                btn.innerHTML = `<span class="text-xs font-black">${id}</span><span class="text-[9px] font-bold text-white/90">Dipilih</span>`;
            } else {
                btn.className = 'seat-btn h-16 rounded-2xl border-2 transition-all flex flex-col items-center justify-center text-slate-700 bg-white border-slate-200 hover:border-blue-400 hover:shadow-sm';
                btn.innerHTML = `<span class="text-xs font-black">${id}</span><span class="text-[9px] text-slate-400 font-bold">Tersedia</span>`;
            }
        });

        const chipsDiv = document.getElementById('selectedChips');
        chipsDiv.innerHTML = selectedSeats.map(s => 
            `<span class="px-3 py-1.5 bg-blue-600 text-white font-extrabold text-xs rounded-xl shadow-sm flex items-center gap-1">
                <span>Kursi ${s}</span>
                <button type="button" onclick="toggleSeat('${s}')" class="hover:text-rose-200 ml-1">✕</button>
            </span>`
        ).join('');

        document.getElementById('seatsInput').value = selectedSeats.join(',');
        document.getElementById('passengerCountText').innerText = `${selectedSeats.length} Orang`;
        document.getElementById('totalPriceText').innerText = 'Rp ' + (selectedSeats.length * pricePerSeat).toLocaleString('id-ID');

        // Hitung kursi tersedia
        const availableCount = Math.max(0, totalSeats - occupiedSeatsList.length - selectedSeats.length);
        const availElem = document.getElementById('availableSeatCount');
        if (availElem) availElem.innerText = availableCount;
    }

    function toggleSeat(seat) {
        if (selectedSeats.includes(seat)) {
            if (selectedSeats.length === 1) {
                showCenterPopup({ title: 'Pilihan Kursi', message: 'Minimal memilih 1 kursi penumpang.', type: 'warning' });
                return;
            }
            selectedSeats = selectedSeats.filter(s => s !== seat);
        } else {
            if (selectedSeats.length >= 4) {
                showCenterPopup({ title: 'Batas Maksimal Kursi', message: 'Maksimal pemesanan dalam 1 transaksi adalah 4 kursi.', type: 'warning' });
                return;
            }
            selectedSeats.push(seat);
        }
        updateUI();
    }

    // Update Titik Jemput Info
    const pickupSelect = document.getElementById('pickupPointSelect');
    function updatePickupInfo() {
        if (!pickupSelect) return;
        const opt = pickupSelect.options[pickupSelect.selectedIndex];
        if (opt) {
            const addr = opt.getAttribute('data-address');
            const time = opt.getAttribute('data-time');
            if (addr) document.getElementById('pickupAddressText').innerText = addr;
            if (time) document.getElementById('pickupTimeText').innerText = time;
            document.getElementById('selectedPickupSummary').innerText = opt.value;
        }
    }

    if (pickupSelect) {
        pickupSelect.addEventListener('change', updatePickupInfo);
    }

    const seatForm = document.getElementById('seatForm');
    if (seatForm) {
        seatForm.addEventListener('submit', function(e) {
            if (selectedSeats.length === 0) {
                e.preventDefault();
                showCenterPopup({
                    title: 'Kursi Belum Dipilih',
                    message: 'Jadwal ini sudah penuh atau Anda belum memilih kursi yang tersedia.',
                    type: 'warning'
                });
                return false;
            }
            document.getElementById('seatsInput').value = selectedSeats.join(',');
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateUI();
        updatePickupInfo();
    });
</script>
@endsection
