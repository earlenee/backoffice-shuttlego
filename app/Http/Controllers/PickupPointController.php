<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PickupPoint;

class PickupPointController extends Controller
{
    public function index(Request $request)
    {
        $query = PickupPoint::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('city', 'like', "%{$s}%")
                  ->orWhere('address', 'like', "%{$s}%");
            });
        }

        if ($request->filled('city') && $request->city !== 'Semua') {
            $query->where('city', $request->city);
        }

        $pickupPoints = $query->paginate(10)->withQueryString();

        $totalPoints = PickupPoint::count();
        $activePoints = PickupPoint::where('is_active', true)->count();
        $citiesCount = PickupPoint::distinct('city')->count('city');

        $cities = PickupPoint::select('city')->distinct()->pluck('city');

        return view('admin.pickup_points.index', compact(
            'pickupPoints',
            'totalPoints',
            'activePoints',
            'citiesCount',
            'cities'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'address' => 'required|string',
            'time_description' => 'required|string',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        PickupPoint::create($validated);

        return redirect()->route('admin.pickup_points.index')->with('success', 'Titik jemput tetap mitra travel berhasil ditambahkan.');
    }

    public function update(Request $request, PickupPoint $pickupPoint)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'address' => 'required|string',
            'time_description' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $pickupPoint->update($validated);

        return redirect()->route('admin.pickup_points.index')->with('success', 'Data titik jemput berhasil diperbarui.');
    }

    public function destroy(PickupPoint $pickupPoint)
    {
        $pickupPoint->delete();
        return redirect()->route('admin.pickup_points.index')->with('success', 'Titik jemput berhasil dihapus dari sistem.');
    }

    public function toggleStatus(PickupPoint $pickupPoint)
    {
        $pickupPoint->update(['is_active' => !$pickupPoint->is_active]);
        $statusText = $pickupPoint->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Titik jemput {$pickupPoint->name} berhasil {$statusText}.");
    }
}
