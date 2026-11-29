<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Route;
use App\Models\Vehicle;
use App\Models\Promo;

class BookingController extends Controller
{
    public function routesCatalog(Request $request)
    {
        $query = Route::query();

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
                'status' => $booking->status,
                'price' => 'Rp ' . number_format($booking->total_price, 0, ',', '.'),
                'payment_method' => $booking->payment_method,
            ]
        ]);
    }

    public function seatSelection(Route $route, Request $request)
    {
        $scheduleTime = $request->query('time', '08:00 WIB');
        $scheduleDate = $request->query('date', 'Sabtu, 22 Nov 2025');
        $occupiedSeats = ['2A', '5A', '5B'];

        return view('passenger.seat_selection', compact('route', 'scheduleTime', 'scheduleDate', 'occupiedSeats'));
    }

    public function bookingSummary(Request $request)
    {
        $routeId = $request->input('route_id');
        $route = Route::findOrFail($routeId);
        
        $seatsInput = $request->input('seats', '1A,1B');
        $seats = is_array($seatsInput) ? $seatsInput : explode(',', $seatsInput);
        $scheduleTime = $request->input('schedule_time', '08:00 WIB');
        $scheduleDate = $request->input('schedule_date', 'Sabtu, 22 Nov 2025');

        $basePrice = $route->price;
        $subtotal = count($seats) * $basePrice;

        // Ambil promo yang sedang aktif
        $activePromos = Promo::where('is_active', true)->get();

        // Cek promo awal (dari query/form atau default 'DISKONHEMAT' jika memenuhi syarat)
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
            'scheduleTime',
            'scheduleDate',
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
        $seats = is_array($request->input('seats')) ? $request->input('seats') : explode(',', $request->input('seats'));
        
        $passengerNames = $request->input('passenger_names', []);
        $passengers = [];
        foreach ($seats as $seat) {
            $name = $passengerNames[$seat] ?? (Auth::user()?->name ?? 'Farah Nabila');
            $passengers[] = [
                'seat' => $seat,
                'name' => $name,
                'type' => str_starts_with($seat, '1') ? 'Dewasa (Baris Depan)' : 'Dewasa (Reguler)',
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

        $bookingCode = 'SG' . date('Y') . substr(time(), -6);

        $booking = Booking::create([
            'booking_code' => $bookingCode,
            'user_id' => Auth::id(),
            'user_name' => Auth::user()?->name ?? $passengers[0]['name'],
            'user_phone' => Auth::user()?->phone ?? '+62 812-3456-7890',
            'user_email' => Auth::user()?->email ?? 'farah@gmail.com',
            'route_id' => $route->id,
            'route_name' => $route->name,
            'origin' => $route->origin,
            'destination' => $route->destination,
            'date' => $request->input('schedule_date', 'Sabtu, 22 Nov 2025'),
            'time' => $request->input('schedule_time', '08:00 WIB'),
            'vehicle_type' => $route->vehicle_type,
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
            $query->where('user_id', $user->id)->orWhere('user_email', $user->email);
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
}
