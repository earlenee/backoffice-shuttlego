@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-[#F6F9FD] via-[#EFF5FB] to-[#E5EFF9] flex flex-col justify-between selection:bg-blue-600 selection:text-white">
    <header class="w-full max-w-7xl mx-auto px-6 sm:px-12 py-5 flex items-center justify-between">
        <a href="{{ route('landing') }}" class="flex items-center gap-2.5 group">
            <div class="w-9 h-9 rounded-xl bg-[#0052cc] flex items-center justify-center text-white shadow-md shadow-blue-500/25 group-hover:scale-105 transition-transform">
                <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="15" rx="3"></rect>
                    <path d="M3 9h18"></path>
                    <circle cx="7.5" cy="14.5" r="1.5"></circle>
                    <circle cx="16.5" cy="14.5" r="1.5"></circle>
                    <path d="M6 18v2"></path>
                    <path d="M18 18v2"></path>
                </svg>
            </div>
            <span class="font-extrabold text-xl tracking-tight text-[#0A2540]">
                shuttle<span class="text-[#0052cc]">GO</span>
            </span>
        </a>

        <div class="text-xs sm:text-sm text-slate-500">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:text-blue-700 inline-flex items-center gap-1 transition-colors">
                <span>Masuk di sini</span>
                <span>→</span>
            </a>
        </div>
    </header>

    <main class="w-full max-w-lg mx-auto my-auto px-4 py-6">
        <div class="bg-white rounded-[28px] shadow-xl shadow-blue-900/5 border border-slate-100 p-8 sm:p-9 text-left">
            <div class="text-center mb-6">
                <div class="w-14 h-14 bg-blue-50/90 rounded-2xl flex items-center justify-center mx-auto mb-4 text-blue-600 border border-blue-100/60 shadow-sm">
                    <svg class="w-7 h-7 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-1.1 0-2 .9-2 2v7c0 .6.4 1 1 1h2"></path>
                        <circle cx="7" cy="17" r="2"></circle>
                        <path d="M9 17h6"></path>
                        <circle cx="17" cy="17" r="2"></circle>
                    </svg>
                </div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                    Daftar Akun Baru
                </h1>
                <p class="text-xs text-slate-500 font-medium mt-1 max-w-sm mx-auto">
                    Bergabung bersama ShuttleGO dan nikmati perjalanan nyaman & praktis
                </p>
            </div>

            <form action="{{ route('register') }}" method="POST" class="space-y-3.5">
                @csrf

                <div>
                    <label class="text-[11px] font-bold text-slate-700 block mb-1">
                        Nama Lengkap
                    </label>
                    <input type="text" name="name" required value="{{ old('name') }}" placeholder="Contoh: Andi Pratama" class="w-full px-4 py-2.5 rounded-xl border @error('name') border-rose-400 bg-rose-50/20 @else border-slate-200 bg-white @enderror text-xs font-semibold placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all">
                    @error('name')
                        <p class="text-rose-600 text-[11px] font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-[11px] font-bold text-slate-700">
                            Nomor WhatsApp / HP
                        </label>
                        <span class="flex items-center gap-1 text-[10px] font-bold text-slate-800">
                            <svg class="w-3.5 h-3.5 text-slate-800" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Verifikasi SMS/WA</span>
                        </span>
                    </div>
                    <div class="flex items-center rounded-xl border @error('phone') border-rose-400 bg-rose-50/20 @else border-slate-200 bg-white @enderror focus-within:border-blue-600 focus-within:ring-2 focus-within:ring-blue-100 overflow-hidden transition-all">
                        <div class="px-3 py-2.5 bg-slate-50 border-r border-slate-200 flex items-center gap-1 text-xs font-bold text-slate-700 select-none">
                            <svg class="w-3.5 h-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                            <span>+62</span>
                        </div>
                        <input type="text" name="phone" required value="{{ old('phone') }}" placeholder="81234567890" class="w-full px-3 py-2.5 text-xs font-semibold focus:outline-none bg-transparent placeholder:text-slate-400">
                    </div>
                    @error('phone')
                        <p class="text-rose-600 text-[11px] font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-[11px] font-bold text-slate-700 block mb-1">
                        Email
                    </label>
                    <input type="email" name="email" required value="{{ old('email') }}" placeholder="nama@email.com" class="w-full px-4 py-2.5 rounded-xl border @error('email') border-rose-400 bg-rose-50/20 @else border-slate-200 bg-white @enderror text-xs font-semibold placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all">
                    @error('email')
                        <p class="text-rose-600 text-[11px] font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-[11px] font-bold text-slate-700 block mb-1">
                        Kata Sandi
                    </label>
                    <input type="password" name="password" required placeholder="Minimal 8 karakter" class="w-full px-4 py-2.5 rounded-xl border @error('password') border-rose-400 bg-rose-50/20 @else border-slate-200 bg-white @enderror text-xs font-semibold placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all">
                    <p class="flex items-center gap-1.5 text-[10px] text-slate-400 mt-1">
                        <svg class="w-3 h-3 text-slate-400 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                        <span>Kombinasi huruf besar, kecil, angka dan simbol</span>
                    </p>
                    @error('password')
                        <p class="text-rose-600 text-[11px] font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-[11px] font-bold text-slate-700 block mb-1">
                        Konfirmasi Kata Sandi
                    </label>
                    <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi Anda" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-xs font-semibold placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all">
                </div>

                <div class="flex items-start gap-2 pt-1">
                    <input type="checkbox" name="agree" id="agree" required checked class="mt-0.5 w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300 cursor-pointer">
                    <label for="agree" class="text-[11px] text-slate-600 leading-tight select-none cursor-pointer">
                        Saya menyetujui <span class="font-bold text-slate-800">Syarat & Ketentuan</span> serta <span class="font-bold text-slate-800">Kebijakan Privasi</span> ShuttleGO
                    </label>
                </div>

                <button type="submit" class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-600/25 flex items-center justify-center gap-2 transition-all active:scale-[0.98] text-sm mt-4">
                    <span>Daftar Sekarang</span>
                    <span>→</span>
                </button>
            </form>

            <div class="my-5 relative flex items-center justify-center">
                <div class="border-t border-slate-200 w-full"></div>
                <span class="bg-white px-3 text-[10px] text-slate-400 tracking-wider absolute">
                    atau daftar lebih cepat dengan
                </span>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button type="button" onclick="showCenterPopup({ title: 'Daftar Google', message: 'Pendaftaran dengan Google siap diintegrasikan.', type: 'info' })" class="w-full py-2.5 px-4 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 flex items-center justify-center gap-2 text-xs font-bold text-slate-700 transition-colors shadow-sm">
                    <svg class="w-4 h-4" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" />
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" />
                    </svg>
                    <span>Google</span>
                </button>

                <button type="button" onclick="showCenterPopup({ title: 'Daftar Apple ID', message: 'Pendaftaran dengan Apple ID siap diintegrasikan.', type: 'info' })" class="w-full py-2.5 px-4 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 flex items-center justify-center gap-2 text-xs font-bold text-slate-700 transition-colors shadow-sm">
                    <svg class="w-4 h-4 fill-current text-slate-900" viewBox="0 0 170 170">
                        <path d="M150.37 130.25c-2.45 5.66-5.35 10.87-8.71 15.66-4.58 6.53-8.33 11.05-11.22 13.56-4.48 4.12-9.28 6.23-14.42 6.35-3.69 0-8.14-1.05-13.32-3.18-5.19-2.12-9.97-3.17-14.34-3.17-4.58 0-9.49 1.05-14.75 3.17-5.26 2.13-9.5 3.24-12.74 3.35-4.35.13-9.16-1.9-14.42-6.08-3.7-3.04-7.59-7.71-11.66-14.01-6.72-10.4-11.97-21.65-15.74-33.74-3.78-12.09-5.67-23.77-5.67-35.04 0-13.62 3.3-25.07 9.91-34.35 6.6-9.28 15.11-13.98 25.53-14.1 4.79 0 10.03 1.25 15.74 3.75 5.71 2.5 9.77 3.8 12.18 3.9 1.95 0 6.09-1.35 12.41-4.05 6.33-2.7 11.77-3.9 16.33-3.6 12.28.63 21.99 5.09 29.13 13.38-10.74 6.5-16.03 15.53-15.86 27.09.18 9.07 3.65 16.74 10.42 23 6.77 6.27 14.88 9.87 24.33 10.81-2.12 6.53-4.63 12.79-7.54 18.78zM119.22 31.84c0-7.39 2.65-14.43 7.95-21.12 5.3-6.7 11.83-10.72 19.59-12.06.33 1.13.5 2.19.5 3.18 0 7.39-2.79 14.62-8.37 21.69-5.58 7.07-12.18 11.02-19.8 11.85-.22-1.12-.33-2.18-.33-3.18z"/>
                    </svg>
                    <span>Apple</span>
                </button>
            </div>

            <div class="mt-5 text-xs text-slate-500 text-center">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline">
                    Masuk di sini
                </a>
            </div>
        </div>
    </main>

    <footer class="w-full max-w-7xl mx-auto px-6 sm:px-12 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500 border-t border-slate-200/60">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-500 inline-block"></span>
            <span>Sistem Pemesanan Online ShuttleGO Desktop • Aktif</span>
        </div>
        <div class="text-slate-400 font-medium">
            Versi 2.4
        </div>
    </footer>
</div>
@endsection
