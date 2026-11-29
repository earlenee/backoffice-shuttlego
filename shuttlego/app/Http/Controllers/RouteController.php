<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Route;

class RouteController extends Controller
{
    public function index(Request $request)
    {
        $query = Route::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('origin', 'like', "%{$s}%")
                  ->orWhere('destination', 'like', "%{$s}%");
            });
        }

        $routes = $query->paginate(10)->withQueryString();

        $totalRute = Route::count();
        $avgDistance = Route::count() > 0 ? round(Route::avg('distance_km')) : 360;
        $maxDistance = Route::max('distance_km') ?: 570;

        return view('admin.routes.index', compact(
            'routes',
            'totalRute',
            'avgDistance',
            'maxDistance'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'origin' => 'required|string',
            'destination' => 'required|string',
            'distance_km' => 'required|integer|min:10',
            'duration' => 'required|string',
            'price' => 'required|integer|min:10000',
            'vehicle_type' => 'required|string',
            'route_via' => 'nullable|string',
            'region' => 'required|string',
        ]);

        $validated['frequency'] = $request->input('frequency', 'Tiap 60 Menit');
        $validated['popular'] = true;

        Route::create($validated);

        return redirect()->route('admin.routes.index')->with('success', 'Rute perjalanan baru berhasil dibuat.');
    }

    public function update(Request $request, Route $route)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'origin' => 'required|string',
            'destination' => 'required|string',
            'distance_km' => 'required|integer|min:10',
            'duration' => 'required|string',
            'price' => 'required|integer|min:10000',
            'vehicle_type' => 'required|string',
            'route_via' => 'nullable|string',
            'region' => 'required|string',
        ]);

        $route->update($validated);

        return redirect()->route('admin.routes.index')->with('success', 'Rute berhasil diperbarui.');
    }

    public function destroy(Route $route)
    {
        $route->delete();
        return redirect()->route('admin.routes.index')->with('success', 'Rute berhasil dihapus.');
    }
}
