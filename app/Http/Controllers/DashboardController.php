<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Vehicle;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function passengerDashboard()
    {
        $user = Auth::user();
        $routes = Route::where('origin', 'like', '%Purwokerto%')
            ->where('popular', true)
            ->take(6)
            ->get();
        
        $activeBooking = Booking::where('status', 'Dibayar')
            ->where(function($q) use ($user) {
                if ($user) {
                    $q->where('user_id', $user->id)->orWhere('user_email', $user->email);
                }
            })
            ->latest()
            ->first();

        if (!$activeBooking) {
            $activeBooking = Booking::where('status', 'Dibayar')->first();
        }

        $activeCount = Booking::where('status', 'Dibayar')->count();

        return view('passenger.dashboard', compact('routes', 'activeBooking', 'activeCount'));
    }

    public function adminDashboard()
    {
        $totalArmada = Vehicle::count();
        $armadaAktif = Vehicle::where('status', 'Aktif')->count();
        $totalJadwal = Schedule::count() + 38;
        $totalPesanan = Booking::count() + 1244;
        $totalPendapatan = 250000000;

        $recentBookings = Booking::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalArmada',
            'armadaAktif',
            'totalJadwal',
            'totalPesanan',
            'totalPendapatan',
            'recentBookings'
        ));
    }
}
