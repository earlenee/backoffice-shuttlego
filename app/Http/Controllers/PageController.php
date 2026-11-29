<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Route;
use App\Models\Vehicle;
use App\Models\Booking;

class PageController extends Controller
{
    public function landing()
    {
        $routes = Route::where('origin', 'like', '%Purwokerto%')
            ->where('popular', true)
            ->take(4)
            ->get();
        return view('landing', compact('routes'));
    }

    public function help()
    {
        return view('passenger.help');
    }

    public function about()
    {
        return view('passenger.about');
    }

    public function profile()
    {
        $user = Auth::user();
        $activeCount = Booking::where('status', 'Dibayar')->count();
        return view('passenger.profile', compact('user', 'activeCount'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email,'.$user->id,
        ]);

        $user->update($validated);
        return back()->with('success', 'Profil pengguna berhasil diperbarui.');
    }

    public function adminSettings()
    {
        $admin = Auth::user();
        $sysSettings = session('shuttle_settings_sistem', [
            'operating_hours_start' => '05:00',
            'operating_hours_end' => '23:00',
            'booking_deadline_minutes' => 30,
            'max_advance_days' => 30,
            'maintenance_mode' => '0',
            'max_seats_per_booking' => 4,
        ]);
        $paySettings = session('shuttle_settings_pembayaran', [
            'qris_active' => '1',
            'va_bca' => '1',
            'va_mandiri' => '1',
            'auto_verify' => '1',
            'refund_fee_percent' => 10,
        ]);
        $notifSettings = session('shuttle_settings_notifikasi', [
            'notify_ticket' => '1',
            'notify_promo' => '1',
            'notify_whatsapp' => '1',
            'notify_email' => '0',
        ]);
        $secSettings = session('shuttle_settings_keamanan', [
            'two_factor_auth' => '1',
            'session_timeout' => 120,
        ]);

        return view('admin.settings.index', compact('admin', 'sysSettings', 'paySettings', 'notifSettings', 'secSettings'));
    }

    public function updateAdminSettings(Request $request)
    {
        $admin = Auth::user();
        $tab = $request->input('tab', 'profil');

        if ($tab === 'profil') {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,'.$admin->id,
                'phone' => 'nullable|string|max:30',
            ]);
            $admin->update($validated);
            return back()->with('success', 'Konfigurasi profil administrator berhasil disimpan.')->with('active_tab', 'profil');
        }

        if ($tab === 'sistem') {
            session([
                'shuttle_settings_sistem' => [
                    'operating_hours_start' => $request->input('operating_hours_start', '05:00'),
                    'operating_hours_end' => $request->input('operating_hours_end', '23:00'),
                    'booking_deadline_minutes' => (int) $request->input('booking_deadline_minutes', 30),
                    'max_advance_days' => (int) $request->input('max_advance_days', 30),
                    'maintenance_mode' => $request->has('maintenance_mode') ? '1' : '0',
                    'max_seats_per_booking' => (int) $request->input('max_seats_per_booking', 4),
                ]
            ]);
            return back()->with('success', 'Pengaturan operasional sistem berhasil disimpan.')->with('active_tab', 'sistem');
        }

        if ($tab === 'pembayaran') {
            session([
                'shuttle_settings_pembayaran' => [
                    'qris_active' => $request->has('qris_active') ? '1' : '0',
                    'va_bca' => $request->has('va_bca') ? '1' : '0',
                    'va_mandiri' => $request->has('va_mandiri') ? '1' : '0',
                    'auto_verify' => $request->has('auto_verify') ? '1' : '0',
                    'refund_fee_percent' => (int) $request->input('refund_fee_percent', 10),
                ]
            ]);
            return back()->with('success', 'Pengaturan metode pembayaran berhasil diperbarui.')->with('active_tab', 'pembayaran');
        }

        if ($tab === 'notifikasi') {
            session([
                'shuttle_settings_notifikasi' => [
                    'notify_ticket' => $request->has('notify_ticket') ? '1' : '0',
                    'notify_promo' => $request->has('notify_promo') ? '1' : '0',
                    'notify_whatsapp' => $request->has('notify_whatsapp') ? '1' : '0',
                    'notify_email' => $request->has('notify_email') ? '1' : '0',
                ]
            ]);
            return back()->with('success', 'Preferensi notifikasi berhasil disimpan.')->with('active_tab', 'notifikasi');
        }

        if ($tab === 'keamanan') {
            if ($request->filled('new_password')) {
                $request->validate([
                    'new_password' => 'required|string|min:6|confirmed',
                ]);
                $admin->update(['password' => bcrypt($request->new_password)]);
            }
            session([
                'shuttle_settings_keamanan' => [
                    'two_factor_auth' => $request->has('two_factor_auth') ? '1' : '0',
                    'session_timeout' => (int) $request->input('session_timeout', 120),
                ]
            ]);
            return back()->with('success', 'Kredensial dan pengaturan keamanan berhasil disimpan.')->with('active_tab', 'keamanan');
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
