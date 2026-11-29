<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promo;
use App\Models\Booking;

class PromoController extends Controller
{
    public function index(Request $request)
    {
        $query = Promo::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('code', 'like', "%{$s}%")
                  ->orWhere('title', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'Semua') {
            $isActive = $request->status === 'Aktif';
            $query->where('is_active', $isActive);
        }

        $promos = $query->latest()->paginate(10)->withQueryString();

        $totalPromo = Promo::count();
        $promoAktif = Promo::where('is_active', true)->count();
        $totalPenggunaan = Booking::whereNotNull('discount_code')->count();
        $totalHemat = Booking::sum('discount_amount');

        return view('admin.promos.index', compact(
            'promos',
            'totalPromo',
            'promoAktif',
            'totalPenggunaan',
            'totalHemat'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:promos,code',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|integer|min:1',
            'min_spend' => 'nullable|integer|min:0',
            'max_discount' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['min_spend'] = $validated['min_spend'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        Promo::create($validated);

        return redirect()->route('admin.promos.index')->with('success', "Kode promo '{$validated['code']}' berhasil ditambahkan.");
    }

    public function update(Request $request, Promo $promo)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:promos,code,' . $promo->id,
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|integer|min:1',
            'min_spend' => 'nullable|integer|min:0',
            'max_discount' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['min_spend'] = $validated['min_spend'] ?? 0;
        $validated['is_active'] = $request->has('is_active');

        $promo->update($validated);

        return redirect()->route('admin.promos.index')->with('success', "Promo '{$promo->code}' berhasil diperbarui.");
    }

    public function toggleStatus(Promo $promo)
    {
        $promo->update(['is_active' => !$promo->is_active]);
        $statusStr = $promo->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Status promo {$promo->code} berhasil {$statusStr}.");
    }

    public function destroy(Promo $promo)
    {
        $code = $promo->code;
        $promo->delete();

        return redirect()->route('admin.promos.index')->with('success', "Kode promo '{$code}' berhasil dihapus.");
    }
}
