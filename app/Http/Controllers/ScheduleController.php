<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Route;
use App\Models\Vehicle;
use App\Models\User;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Schedule::with(['route', 'vehicle']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('route', function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%");
            })->orWhereHas('vehicle', function($q) use ($s) {
                $q->where('plate_number', 'like', "%{$s}%");
            });
        }

        $schedules = $query->paginate(10)->withQueryString();
        $routes = Route::all();
        $vehicles = Vehicle::where('status', 'Aktif')->get();
        $drivers = User::where('role', 'driver')->get();

        return view('admin.schedules.index', compact('schedules', 'routes', 'vehicles', 'drivers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'route_id' => 'required|exists:routes,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'nullable|exists:users,id',
            'date' => 'required|date',
            'time' => 'required|string',
            'status' => 'nullable|string',
        ]);

        $validated['status'] = $validated['status'] ?? 'Tepat Waktu';
        Schedule::create($validated);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal keberangkatan berhasil ditambahkan.');
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'route_id' => 'required|exists:routes,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'nullable|exists:users,id',
            'date' => 'required|date',
            'time' => 'required|string',
            'status' => 'required|string',
        ]);

        $schedule->update($validated);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
