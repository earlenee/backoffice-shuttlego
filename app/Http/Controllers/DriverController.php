<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Schedule;
use App\Models\Booking;
use App\Models\PickupPoint;
use App\Models\Vehicle;

class DriverController extends Controller
{
    public function dashboard()
    {
        $driver = Auth::user();

        // Cari jadwal yang ditugaskan ke driver ini (atau fallback seluruh jadwal aktif jika belum spesifik)
        $today = date('Y-m-d');
        $mySchedulesQuery = Schedule::with(['route', 'vehicle', 'driver']);
        if ($driver && $driver->role === 'driver') {
            $hasAssigned = Schedule::where('driver_id', $driver->id)->exists();
            if ($hasAssigned) {
                $mySchedulesQuery->where('driver_id', $driver->id);
            }
        }

        $schedules = $mySchedulesQuery->orderBy('date', 'desc')->orderBy('time', 'asc')->take(10)->get();
        $todaySchedules = $schedules->filter(fn ($s) => $s->date >= $today);

        // Hitung jumlah kursi terpesan (orang) terkait tiap jadwal driver
        $totalPassengersToday = 0;
        foreach ($schedules as $sc) {
            $seatMap = $sc->occupiedSeatsWithBooking(['Dibayar', 'Menunggu']);
            $sc->booked_count = count($seatMap);
            $totalPassengersToday += $sc->booked_count;
        }

        $pickupPoints = PickupPoint::where('is_active', true)->get();

        return view('driver.dashboard', compact(
            'driver',
            'schedules',
            'todaySchedules',
            'totalPassengersToday',
            'pickupPoints'
        ));
    }

    public function schedules(Request $request)
    {
        $driver = Auth::user();
        $query = Schedule::with(['route', 'vehicle', 'driver']);

        if ($driver && $driver->role === 'driver') {
            $hasAssigned = Schedule::where('driver_id', $driver->id)->exists();
            if ($hasAssigned) {
                $query->where('driver_id', $driver->id);
            }
        }

        if ($request->filled('date')) {
            $query->where('date', $request->date);
        }

        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }

        $schedules = $query->orderBy('date', 'desc')->orderBy('time', 'asc')->paginate(10)->withQueryString();

        foreach ($schedules as $sc) {
            $sc->booked_count = count($sc->occupiedSeatsWithBooking(['Dibayar', 'Menunggu']));
        }

        return view('driver.schedules', compact('schedules'));
    }

    public function scheduleDetail(Schedule $schedule)
    {
        $schedule->load(['route', 'vehicle', 'driver']);

        $bookings = $schedule->matchingBookings(['Dibayar', 'Menunggu', 'Selesai']);
        $manifestPassengers = array_values($schedule->occupiedSeatsWithBooking(['Dibayar', 'Menunggu', 'Selesai']));

        // Ambil informasi titik jemput rute ini
        $pickupPoints = PickupPoint::where('is_active', true)->get();

        return view('driver.schedule_detail', compact(
            'schedule',
            'bookings',
            'manifestPassengers',
            'pickupPoints'
        ));
    }

    public function updateTripStatus(Request $request, Schedule $schedule)
    {
        $request->validate([
            'status' => 'required|string|in:Tepat Waktu,Dalam Perjalanan,Selesai,Tertunda,Dibatalkan',
        ]);

        $schedule->update(['status' => $request->status]);

        return back()->with('success', "Status perjalanan berhasil diperbarui menjadi {$request->status}.");
    }

    public function confirmBoarding(Booking $booking)
    {
        $newState = !$booking->is_boarded;
        $booking->update(['is_boarded' => $newState]);

        $msg = $newState ? 'Penumpang berhasil dikonfirmasi naik (Boarded).' : 'Status naik penumpang dibatalkan.';
        return back()->with('success', $msg);
    }
}
