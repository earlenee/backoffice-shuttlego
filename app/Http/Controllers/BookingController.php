<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Route;
use App\Models\Vehicle;
use App\Models\Promo;
use App\Models\PickupPoint;
use App\Models\Schedule;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function routesCatalog(Request $request)
    {
        $query = Route::query()->where('origin', 'like', '%Purwokerto%');

        if ($request->filled('origin')) {
            $origClean = trim(explode('(', $request->origin)[0]);
            $query->where('origin', 'like', "%{$origClean}%");
        }

        if ($request->filled('destination')) {
            $destClean = trim(explode('(', $request->destination)[0]);
            $destParts = explode('/', $destClean);
            $query->where(function ($q) use ($destParts) {
                foreach ($destParts as $part) {
                    $p = trim($part);
                    if (!empty($p)) {
                        $q->orWhere('destination', 'like', "%{$p}%");
                    }
                }
            });
        }

        if ($request->filled('region') && $request->region !== 'Semua') {
            $query->where('region', $request->region);
        }

        if ($request->sortBy === 'termurah') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sortBy === 'tercepat') {
            $query->orderBy('distance_km', 'asc');
        } else {
            $query->orderBy('popular', 'desc');
        }

        $routes = $query->get();
        return view('passenger.routes', compact('routes'));
    }

    public function checkTicket(Request $request)
    {
        $code = trim($request->query('code', ''));
        if (empty($code)) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan masukkan Kode Reservasi / Booking.',
            ], 400);
        }

        $booking = Booking::where('booking_code', $code)->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => "Tiket dengan kode reservasi '{$code}' tidak ditemukan dalam sistem.",
            ], 404);
        }

        $seats = is_array($booking->seats) ? implode(', ', $booking->seats) : (is_string($booking->seats) && str_starts_with($booking->seats, '[') ? implode(', ', json_decode($booking->seats, true) ?? [$booking->seats]) : $booking->seats);

        return response()->json([
            'success' => true,
            'booking' => [
                'code' => $booking->booking_code,
                'passenger' => $booking->user_name,
                'phone' => $booking->user_phone,
                'route' => $booking->route_name,
                'origin' => $booking->origin,
                'destination' => $booking->destination,
                'date' => $booking->date,
                'time' => $booking->time,
                'vehicle_type' => $booking->vehicle_type,
                'seats' => $seats,
                'pickup_point' => $booking->pickup_point ?? 'Pool ShuttleGO Bulupitu (Pusat)',
                'status' => $booking->status,
                'price' => 'Rp ' . number_format($booking->total_price, 0, ',', '.'),
                'payment_method' => $booking->payment_method,
            ]
        ]);
    }

    public function seatSelection(Route $route, Request $request)
    {
        $schedules = Schedule::with(['vehicle', 'driver'])
            ->where('route_id', $route->id)
            ->orderBy('date', 'desc')
            ->orderBy('time', 'asc')
            ->get();

        if ($schedules->isEmpty()) {
            $schedules = collect([Schedule::ensureForBooking($route->id, date('Y-m-d'), '08:00')]);
        }

        $selectedSchedule = null;
        if ($request->filled('schedule_id')) {
            $selectedSchedule = $schedules->firstWhere('id', (int) $request->query('schedule_id'));
        }

        if ($selectedSchedule) {
            $scheduleDate = Schedule::normalizeDate($selectedSchedule->date);
            $scheduleTime = Schedule::normalizeTime($selectedSchedule->time);
        } elseif ($request->filled('date')) {
            $scheduleDate = Schedule::normalizeDate($request->query('date'));
            $requestedTime = $request->filled('time') ? Schedule::normalizeTime($request->query('time')) : null;
            $matched = $schedules->first(function (Schedule $sc) use ($scheduleDate, $requestedTime) {
                $sameDate = Schedule::normalizeDate($sc->date) === $scheduleDate;
                return $requestedTime
                    ? ($sameDate && Schedule::normalizeTime($sc->time) === $requestedTime)
                    : $sameDate;
            });
            $selectedSchedule = $matched;
            $scheduleTime = $matched
                ? Schedule::normalizeTime($matched->time)
                : ($requestedTime ?? Schedule::normalizeTime($schedules->first()?->time));
        } else {
            $selectedSchedule = $schedules->first();
            $scheduleDate = Schedule::normalizeDate($selectedSchedule?->date);
            $scheduleTime = Schedule::normalizeTime($selectedSchedule?->time);
        }

        // Hitung kursi terisi secara akurat dari semua booking aktif pada rute, tanggal, dan jam ini
        $occupiedSeats = Booking::where('route_id', $route->id)
            ->whereIn('status', ['Dibayar', 'Menunggu'])
            ->get()
            ->filter(function (Booking $eb) use ($scheduleDate, $scheduleTime) {
                return Schedule::normalizeDate($eb->date) === $scheduleDate
                    && Schedule::normalizeTime($eb->time) === $scheduleTime;
            })
            ->flatMap(fn (Booking $eb) => $eb->parsedSeats())
            ->unique()
            ->values()
            ->all();

        // Hitung jumlah terisi per jadwal untuk dropdown pilihan jadwal
        foreach ($schedules as $sc) {
            $sc->occupied_count = count($sc->occupiedSeatsWithBooking(['Dibayar', 'Menunggu']));
        }

        $pickupPoints = PickupPoint::where('is_active', true)->get();
        $selectedPickupPoint = $request->query('pickup_point', $pickupPoints->first()?->name ?? 'Pool ShuttleGO Bulupitu (Pusat)');

        return view('passenger.seat_selection', compact(
            'route',
            'schedules',
            'selectedSchedule',
            'scheduleTime',
            'scheduleDate',
            'occupiedSeats',
            'pickupPoints',
            'selectedPickupPoint'
        ));
    }

    public function bookingSummary(Request $request)
    {
        $routeId = $request->input('route_id');
        $route = Route::findOrFail($routeId);

        $seatsInput = $request->input('seats', '01');
        $rawSeats = is_array($seatsInput) ? $seatsInput : explode(',', (string) $seatsInput);
        $seats = collect($rawSeats)
            ->map(fn ($s) => trim((string) $s))
            ->filter(fn ($s) => $s !== '')
            ->map(fn ($s) => Booking::normalizeSeatCode($s))
            ->unique()
            ->take(4)
            ->values()
            ->all();

        if (empty($seats)) {
            return redirect()->route('passenger.seat_selection', $route->id)
                ->with('error', 'Silakan pilih minimal 1 kursi penumpang.');
        }

        $scheduleId = $request->input('schedule_id');
        $scheduleDate = Schedule::normalizeDate($request->input('schedule_date'));
        $scheduleTime = Schedule::normalizeTime($request->input('schedule_time'));
        $selectedPickupPoint = $request->input('pickup_point', $request->query('pickup_point', 'Pool ShuttleGO Bulupitu (Pusat)'));
        $pickupPoints = PickupPoint::where('is_active', true)->get();

        $basePrice = $route->price;
        $subtotal = count($seats) * $basePrice;

        // Ambil promo yang sedang aktif
        $activePromos = Promo::where('is_active', true)->get();

        // Cek promo awal
        $requestedPromoCode = strtoupper(trim($request->input('promo_code', $request->query('promo', 'DISKONHEMAT'))));
        $appliedPromo = null;
        $discountAmount = 0;

        if (!empty($requestedPromoCode)) {
            $promo = Promo::where('code', $requestedPromoCode)->where('is_active', true)->first();
            if ($promo && $subtotal >= $promo->min_spend) {
                $appliedPromo = $promo;
                $discountAmount = $promo->calculateDiscount($subtotal);
            }
        }

        $totalPrice = max(0, $subtotal - $discountAmount);

        return view('passenger.booking_summary', compact(
            'route',
            'seats',
            'scheduleId',
            'scheduleTime',
            'scheduleDate',
            'pickupPoints',
            'selectedPickupPoint',
            'subtotal',
            'activePromos',
            'appliedPromo',
            'discountAmount',
            'totalPrice'
        ));
    }

    public function applyPromo(Request $request)
    {
        $code = strtoupper(trim($request->input('code', '')));
        $subtotal = (int) $request->input('subtotal', 0);

        if (empty($code)) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan masukkan kode voucher / promo.',
            ], 422);
        }

        $promo = Promo::where('code', $code)->first();

        if (!$promo) {
            return response()->json([
                'success' => false,
                'message' => "Kode voucher '{$code}' tidak ditemukan atau tidak valid.",
            ], 404);
        }

        if (!$promo->is_active) {
            return response()->json([
                'success' => false,
                'message' => "Kode voucher '{$code}' saat ini sedang tidak aktif.",
            ], 422);
        }

        if ($subtotal < $promo->min_spend) {
            return response()->json([
                'success' => false,
                'message' => "Kode '{$code}' memerlukan minimal transaksi Rp " . number_format($promo->min_spend, 0, ',', '.') . ".",
            ], 422);
        }

        $discount = $promo->calculateDiscount($subtotal);
        $newTotal = max(0, $subtotal - $discount);

        return response()->json([
            'success' => true,
            'message' => "Voucher {$promo->code} berhasil diterapkan! Hemat Rp " . number_format($discount, 0, ',', '.'),
            'promo' => [
                'code' => $promo->code,
                'title' => $promo->title,
                'description' => $promo->description,
                'type' => $promo->type,
                'discount_value' => $promo->discount_value,
                'discount' => $discount,
                'discount_formatted' => '- Rp ' . number_format($discount, 0, ',', '.'),
                'subtotal' => $subtotal,
                'subtotal_formatted' => 'Rp ' . number_format($subtotal, 0, ',', '.'),
                'total' => $newTotal,
                'total_formatted' => 'Rp ' . number_format($newTotal, 0, ',', '.'),
            ]
        ]);
    }

    public function processBooking(Request $request)
    {
        $route = Route::findOrFail($request->input('route_id'));
        $rawSeats = is_array($request->input('seats'))
            ? $request->input('seats')
            : explode(',', (string) $request->input('seats'));

        $seats = collect($rawSeats)
            ->map(fn ($s) => trim((string) $s))
            ->filter(fn ($s) => $s !== '')
            ->map(fn ($s) => Booking::normalizeSeatCode($s))
            ->unique()
            ->values()
            ->all();

        if (empty($seats)) {
            return redirect()->route('passenger.seat_selection', $route->id)
                ->with('error', 'Minimal harus memilih 1 kursi penumpang.');
        }

        $scheduleDate = Schedule::normalizeDate($request->input('schedule_date'));
        $scheduleTime = Schedule::normalizeTime($request->input('schedule_time'));

        // Pastikan jadwal keberangkatan tersedia di tabel schedules agar langsung sinkron dengan Admin & Driver
        $schedule = $request->filled('schedule_id')
            ? Schedule::find($request->input('schedule_id'))
            : null;

        if (!$schedule) {
            $schedule = Schedule::ensureForBooking($route->id, $scheduleDate, $scheduleTime);
        } else {
            $scheduleDate = Schedule::normalizeDate($schedule->date);
            $scheduleTime = Schedule::normalizeTime($schedule->time);
        }

        // Validasi bentrok kursi dengan pemesanan lain pada jadwal yang sama
        $alreadyOccupied = array_keys($schedule->occupiedSeatsWithBooking(['Dibayar', 'Menunggu']));
        $conflicts = array_values(array_intersect($seats, $alreadyOccupied));
        if (!empty($conflicts)) {
            return redirect()->route('passenger.seat_selection', [
                'route' => $route->id,
                'schedule_id' => $schedule->id,
            ])->with('error', 'Kursi ' . implode(', ', $conflicts) . ' baru saja dipesan penumpang lain. Silakan pilih kursi lain.');
        }

        $passengerNames = $request->input('passenger_names', []);
        $passengers = [];
        foreach ($seats as $seat) {
            $rawName = trim((string) ($passengerNames[$seat] ?? ($passengerNames[ltrim($seat, '0')] ?? '')));
            $name = $rawName !== '' ? $rawName : (Auth::user()?->name ?? 'Penumpang');
            $passengers[] = [
                'seat' => $seat,
                'name' => $name,
                'type' => in_array($seat, ['01', '02'], true) ? 'Dewasa (Baris Depan)' : 'Dewasa (Reguler)',
            ];
        }

        $pricePerSeat = $route->price;
        $subtotal = count($seats) * $pricePerSeat;

        // Validasi voucher diskon di sisi server
        $discountCode = strtoupper(trim($request->input('discount_code', '')));
        $discountAmount = 0;

        if (!empty($discountCode)) {
            $promo = Promo::where('code', $discountCode)->where('is_active', true)->first();
            if ($promo && $subtotal >= $promo->min_spend) {
                $discountAmount = $promo->calculateDiscount($subtotal);
            }
        }

        $totalPrice = max(0, $subtotal - $discountAmount);
        $bookingCode = 'SG' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $booking = Booking::create([
            'booking_code' => $bookingCode,
            'user_id' => Auth::id(),
            'user_name' => Auth::user()?->name ?? $passengers[0]['name'],
            'user_phone' => Auth::user()?->phone ?? '+62 812-3456-7890',
            'user_email' => Auth::user()?->email ?? 'passenger@shuttlego.id',
            'route_id' => $route->id,
            'route_name' => $route->name,
            'origin' => $route->origin,
            'destination' => $route->destination,
            'pickup_point' => $request->input('pickup_point', 'Pool ShuttleGO Bulupitu (Pusat)'),
            'date' => $scheduleDate,
            'time' => $scheduleTime,
            'vehicle_type' => $schedule->vehicle?->type ?? $route->vehicle_type,
            'seats' => $seats,
            'passengers' => $passengers,
            'price_per_seat' => $pricePerSeat,
            'subtotal' => $subtotal,
            'discount_code' => $discountAmount > 0 ? $discountCode : null,
            'discount_amount' => $discountAmount,
            'total_price' => $totalPrice,
            'status' => 'Menunggu',
            'payment_method' => 'QRIS Bank Indonesia',
            'booking_date' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->route('passenger.payment_qris', $booking->id);
    }

    public function paymentQris(Booking $booking)
    {
        return view('passenger.payment_qris', compact('booking'));
    }

    public function confirmPayment(Booking $booking)
    {
        $booking->update([
            'status' => 'Dibayar',
            'payment_method' => 'QRIS Bank Indonesia (Lunas)',
        ]);

        return redirect()->route('passenger.bookings')->with('success', 'Pembayaran QRIS Berhasil! Tiket Anda telah diterbitkan.');
    }

    public function myBookings(Request $request)
    {
        $user = Auth::user();
        $query = Booking::query();

        if ($user && $user->role !== 'admin') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('user_email', $user->email);
            });
        }

        if ($request->status === 'aktif') {
            $query->whereIn('status', ['Dibayar', 'Menunggu']);
        } elseif ($request->status === 'riwayat') {
            $query->whereIn('status', ['Selesai', 'Dibatalkan']);
        }

        $bookings = $query->latest()->get();
        return view('passenger.bookings', compact('bookings'));
    }

    public function cancelBooking(Booking $booking)
    {
        $booking->update(['status' => 'Dibatalkan']);
        return back()->with('success', "Pesanan {$booking->booking_code} berhasil dibatalkan.");
    }

    public function adminIndex(Request $request)
    {
        $query = Booking::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('booking_code', 'like', "%{$s}%")
                  ->orWhere('user_name', 'like', "%{$s}%")
                  ->orWhere('route_name', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->paginate(10)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function adminUpdateStatus(Request $request, Booking $booking)
    {
        $request->validate(['status' => 'required|in:Dibayar,Menunggu,Selesai,Dibatalkan']);
        $booking->update(['status' => $request->status]);

        return back()->with('success', "Status pesanan {$booking->booking_code} diperbarui menjadi {$request->status}.");
    }

    public function adminDestroy(Booking $booking)
    {
        $booking->delete();
        return back()->with('success', 'Data pemesanan berhasil dihapus.');
    }

    public function adminSeatMonitoring(Request $request)
    {
        $schedules = Schedule::with(['route', 'vehicle', 'driver'])
            ->orderBy('date', 'desc')
            ->orderBy('time', 'asc')
            ->get();

        foreach ($schedules as $sc) {
            $sc->occupied_map = $sc->occupiedSeatsWithBooking(['Dibayar', 'Menunggu']);
            $sc->occupied_count = count($sc->occupied_map);
        }

        if ($request->filled('schedule_id')) {
            $selectedSchedule = $schedules->firstWhere('id', (int) $request->input('schedule_id'))
                ?? $schedules->first();
        } else {
            $selectedSchedule = $schedules->firstWhere('occupied_count', '>', 0)
                ?? $schedules->first();
        }

        $occupiedSeatsMap = $selectedSchedule ? $selectedSchedule->occupied_map : [];

        return view('admin.seats.index', compact('schedules', 'selectedSchedule', 'occupiedSeatsMap'));
    }

    public function trackFleet(Booking $booking, Request $request)
    {
        $booking->load('route');
        $route = $booking->route;

        $schedule = \App\Models\Schedule::with(['vehicle', 'driver'])
            ->where('route_id', $booking->route_id)
            ->when($booking->time, fn ($q) => $q->where('time', $booking->time))
            ->latest()
            ->first()
            ?? \App\Models\Schedule::with(['vehicle', 'driver'])
                ->where('route_id', $booking->route_id)
                ->latest()
                ->first();

        $cityCoords = [
            'Purwokerto' => [-7.4243, 109.2396],
            'Jakarta'    => [-6.2215, 106.8140],
            'Bandung'    => [-6.9175, 107.6191],
            'Semarang'   => [-6.9932, 110.4203],
            'Yogyakarta' => [-7.7956, 110.3695],
            'Surabaya'   => [-7.2575, 112.7521],
            'Malang'     => [-7.9666, 112.6326],
            'Solo'       => [-7.5755, 110.8243],
        ];

        $resolveCoords = function (string $place, array $fallback) use ($cityCoords): array {
            foreach ($cityCoords as $city => $coords) {
                if (stripos($place, $city) !== false) {
                    return $coords;
                }
            }
            return $fallback;
        };

        $origCoords = $resolveCoords($booking->origin ?? 'Purwokerto', [-7.4243, 109.2396]);
        $destCoords = $resolveCoords($booking->destination ?? 'Jakarta', [-6.2215, 106.8140]);

        $totalDistance = (int) ($route?->distance_km ?: 360);

        // Hitung progres perjalanan real-time (bergerak halus tiap polling berdasarkan tick / waktu saat ini)
        $tick = (int) $request->query('tick', 0);
        $baseProgress = 52 + ((int) floor(time() / 4) % 18) * 0.6 + ($tick * 1.4);
        $progress = round(min(94, max(18, fmod($baseProgress, 76) + 18)), 1);

        $tripStatus = 'Dalam Perjalanan';
        if ($booking->status === 'Selesai' || $schedule?->status === 'Selesai') {
            $progress = 100.0;
            $tripStatus = 'Tiba di Tujuan';
        }

        $ratio = $progress / 100.0;
        $lat = round($origCoords[0] + ($destCoords[0] - $origCoords[0]) * $ratio, 5);
        $lng = round($origCoords[1] + ($destCoords[1] - $origCoords[1]) * $ratio, 5);

        $speed = $progress >= 100 ? 0 : (79 + ((int) floor(time() / 3) + $tick * 3) % 11);
        $remainingKm = max(0, (int) round($totalDistance * (1 - $ratio)));
        $etaMinutes = $speed > 0 ? max(5, (int) round(($remainingKm / max(60, $speed)) * 60)) : 0;
        $etaHours = intdiv($etaMinutes, 60);
        $etaMins = $etaMinutes % 60;
        $etaText = $etaMinutes === 0
            ? 'Sudah Tiba'
            : ($etaHours > 0 ? "{$etaHours} jam {$etaMins} mnt" : "{$etaMins} menit");

        $origCity = trim(explode('(', $booking->origin ?? 'Purwokerto')[0]);
        $destCity = trim(explode('(', $booking->destination ?? 'Jakarta')[0]);
        $viaText = $route?->route_via ?? 'Jalur Tol Trans-Jawa';
        $kmCovered = (int) round($totalDistance * $ratio);

        $segments = [
            "Keluar {$origCity} — KM " . max(12, min(45, $kmCovered)),
            "{$viaText} — KM " . max(50, $kmCovered),
            "Mendekati Exit Tol {$destCity} — KM " . max(100, $kmCovered),
            "Area Drop-off {$destCity}",
        ];
        $segIndex = $progress < 30 ? 0 : ($progress < 75 ? 1 : ($progress < 96 ? 2 : 3));

        $checkpoints = [
            [
                'label' => $booking->pickup_point ?? "Pool {$origCity}",
                'detail' => 'Keberangkatan armada sesuai jadwal',
                'time' => $booking->time ?? '08:00 WIB',
                'state' => 'done',
            ],
            [
                'label' => "Gerbang Tol & {$viaText}",
                'detail' => 'Armada melintas jalur bebas hambatan',
                'time' => '+45 mnt',
                'state' => $progress >= 30 ? 'done' : 'active',
            ],
            [
                'label' => $segments[1],
                'detail' => "Kecepatan stabil {$speed} km/jam",
                'time' => 'Live Saat Ini',
                'state' => $progress >= 75 ? 'done' : ($progress >= 30 ? 'active' : 'pending'),
            ],
            [
                'label' => $booking->destination ?? $destCity,
                'detail' => $etaMinutes > 0 ? "Estimasi tiba dalam {$etaText}" : 'Armada telah tiba di pool tujuan',
                'time' => $etaMinutes > 0 ? "ETA {$etaText}" : 'Tiba',
                'state' => $progress >= 100 ? 'done' : ($progress >= 75 ? 'active' : 'pending'),
            ],
        ];

        $plate = $schedule?->vehicle?->plate_number ?? 'R 7788 AB';
        $vehicleType = $booking->vehicle_type ?: ($schedule?->vehicle?->type ?? 'Toyota HiAce Premio');
        $driverName = $schedule?->driver?->name ?? 'Hendra Wijaya';
        $driverPhone = $schedule?->driver?->phone ?? '+62 812-2345-6789';

        return response()->json([
            'success' => true,
            'booking_code' => $booking->booking_code,
            'origin' => $booking->origin,
            'destination' => $booking->destination,
            'origin_city' => $origCity,
            'destination_city' => $destCity,
            'pickup_point' => $booking->pickup_point ?? 'Pool ShuttleGO Bulupitu (Pusat)',
            'vehicle_type' => $vehicleType,
            'plate_number' => $plate,
            'driver_name' => $driverName,
            'driver_phone' => $driverPhone,
            'trip_status' => $tripStatus,
            'progress_percent' => $progress,
            'speed_kmh' => $speed,
            'distance_total_km' => $totalDistance,
            'distance_covered_km' => $kmCovered,
            'distance_remaining_km' => $remainingKm,
            'eta_text' => $etaText,
            'current_location' => $segments[$segIndex],
            'lat' => $lat,
            'lng' => $lng,
            'checkpoints' => $checkpoints,
            'updated_at' => now()->format('H:i:s') . ' WIB',
        ]);
    }
}
