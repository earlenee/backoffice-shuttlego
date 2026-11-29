<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            if (Auth::user()->role === 'driver') {
                return redirect()->route('driver.dashboard');
            }
            return redirect()->route('passenger.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $input = $request->validate([
            'login_id' => 'required|string',
            'password' => 'required|string',
        ], [
            'login_id.required' => 'Email atau Nomor HP wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');
        $rawId = trim($input['login_id']);

        $user = User::where('email', $rawId)->first();

        if (!$user) {
            $digits = preg_replace('/[^0-9]/', '', $rawId);
            if (strlen($digits) >= 8) {
                $coreDigits = str_starts_with($digits, '62') ? substr($digits, 2) : (str_starts_with($digits, '0') ? substr($digits, 1) : $digits);
                $user = User::whereRaw("REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '+', '') LIKE ?", ["%{$coreDigits}"])->first();
            }
        }

        if ($user && Hash::check($input['password'], $user->password)) {
            Auth::login($user, $remember);
            $request->session()->regenerate();

            if ($user->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang di Panel Admin ShuttleGO.');
            }
            if ($user->role === 'driver') {
                return redirect()->intended(route('driver.dashboard'))->with('success', 'Selamat datang di Portal Driver ShuttleGO, ' . $user->name . '!');
            }
            return redirect()->intended(route('passenger.dashboard'))->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return back()->withErrors([
            'login_id' => 'Email, Nomor HP, atau kata sandi tidak sesuai.',
        ])->withInput($request->only('login_id', 'remember'));
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('passenger.dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:25',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain atau masuk.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $formattedPhone = $validated['phone'];
        if (!str_starts_with($formattedPhone, '+') && !str_starts_with($formattedPhone, '0')) {
            $formattedPhone = '+62 ' . $formattedPhone;
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'phone' => $formattedPhone,
            'password' => Hash::make($validated['password']),
            'role' => 'passenger',
            'membership_tier' => 'Gold Tier',
            'points' => 500,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('passenger.dashboard')->with('success', 'Pendaftaran akun berhasil! Selamat datang di ShuttleGO.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('landing')->with('success', 'Anda telah berhasil keluar.');
    }
}
