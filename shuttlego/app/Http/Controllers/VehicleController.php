<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('plate_number', 'like', "%{$s}%")
                  ->orWhere('type', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }

        $vehicles = $query->paginate(10)->withQueryString();

        $totalArmada = Vehicle::count();
        $armadaAktif = Vehicle::where('status', 'Aktif')->count();
        $dalamPerbaikan = Vehicle::where('status', '!=', 'Aktif')->count();
        $totalSeat = Vehicle::sum('capacity');

        return view('admin.vehicles.index', compact(
            'vehicles',
            'totalArmada',
            'armadaAktif',
            'dalamPerbaikan',
            'totalSeat'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plate_number' => 'required|string|unique:vehicles,plate_number',
            'type' => 'required|string',
            'capacity' => 'required|integer|min:5|max:60',
            'status' => 'required|in:Aktif,Tidak Aktif,Dalam Perbaikan',
        ]);

        $validated['plate_number'] = strtoupper($validated['plate_number']);
        $validated['facility'] = ['Full AC', 'Reclining Seat', 'USB Port'];

        Vehicle::create($validated);

        return redirect()->route('admin.vehicles.index')->with('success', 'Armada berhasil ditambahkan.');
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'plate_number' => 'required|string|unique:vehicles,plate_number,'.$vehicle->id,
            'type' => 'required|string',
            'capacity' => 'required|integer|min:5|max:60',
            'status' => 'required|in:Aktif,Tidak Aktif,Dalam Perbaikan',
        ]);

        $validated['plate_number'] = strtoupper($validated['plate_number']);
        $vehicle->update($validated);

        return redirect()->route('admin.vehicles.index')->with('success', 'Data armada berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('admin.vehicles.index')->with('success', 'Armada berhasil dihapus dari sistem.');
    }
}
