@extends('layouts.app')

@section('content')
<div class="p-6 max-w-5xl mx-auto space-y-6">
    <div>
        <span class="text-[10px] font-black uppercase tracking-wider text-slate-400">Akun Pengguna</span>
        <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-0.5">Profil Saya & Pengaturan Akun</h1>
        <p class="text-xs text-slate-500 mt-1">Kelola informasi identitas diri, preferensi pembayaran, dan keamanan perjalanan Anda bersama ShuttleGO.</p>
    </div>

    
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 pb-6 border-b border-slate-100">
            <div class="flex items-center gap-4">
                <img src="{{ $user->avatar_url ?? 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&auto=format&fit=crop&q=80' }}" class="w-16 h-16 rounded-2xl object-cover ring-4 ring-blue-500/20 shadow-sm">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-lg font-black text-slate-900">{{ $user->name }}</h2>
                        <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 text-[10px] font-bold rounded-full border border-emerald-200">
                            Akun Terverifikasi
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 font-mono mt-0.5">{{ $user->phone }} • {{ $user->email }}</p>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 text-[10px] font-extrabold rounded-md">Status Akun: Aktif</span>
                        <span class="text-[10px] text-slate-400">ID Member: SG-99824</span>
                    </div>
                </div>
            </div>

            <button onclick="document.getElementById('editForm').classList.toggle('hidden')" class="px-4 py-2 border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl transition-colors self-start sm:self-auto">
                Ubah Biodata
            </button>
        </div>

        
        <form id="editForm" action="{{ route('passenger.update_profile') }}" method="POST" class="hidden py-6 border-b border-slate-100 space-y-4">
            @csrf
            <h4 class="text-xs font-bold text-slate-800">Edit Biodata:</h4>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1">NAMA LENGKAP</label>
                    <input type="text" name="name" value="{{ $user->name }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1">NO. WHATSAPP</label>
                    <input type="text" name="phone" value="{{ $user->phone }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold font-mono">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-slate-400 block mb-1">EMAIL</label>
                    <input type="email" name="email" value="{{ $user->email }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold">
                </div>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition-colors">
                Simpan Perubahan
            </button>
        </form>

        
        <div class="mt-6 bg-gradient-to-r from-amber-500 via-amber-600 to-yellow-600 rounded-2xl p-5 text-white flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm">
            <div>
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m8 21 8 0"/><path d="M12 17v4"/><path d="M7 4h10"/><path d="M18 4v7a6 6 0 0 1-12 0V4Z"/></svg>
                    <span class="font-black text-sm uppercase tracking-wider">SHUTTLEGO CLUB • Gold Tier</span>
                </div>
                <h3 class="text-lg font-black mt-1">Hemat s.d 20% tiap weekend</h3>
                <p class="text-xs text-amber-100 mt-0.5">Gunakan poin reward Anda untuk penukaran tiket rute Jawa Tengah & Jawa Barat.</p>
            </div>
            <div class="text-right shrink-0">
                <span class="text-[10px] uppercase font-bold text-amber-100 block">Poin Reward</span>
                <span class="text-2xl font-black">{{ $user->points }}</span>
                <span class="text-xs ml-1">Pts</span>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <a href="{{ route('passenger.bookings') }}" class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-all flex items-center justify-between group">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 font-bold text-lg">
                    <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h4 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Pesanan Saya</h4>
                        <span class="px-2 py-0.5 bg-blue-600 text-white text-[10px] font-black rounded-full">{{ $activeCount }} Aktif</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Riwayat tiket keberangkatan, e-tiket aktif, dan cetak invoice perjalanan.</p>
                </div>
            </div>
            <span class="text-slate-400 group-hover:text-blue-600 transition-colors">→</span>
        </a>

        <div onclick="showCenterPopup({ title: 'Metode Pembayaran', message: 'Metode pembayaran utama: QRIS Bank Indonesia & Virtual Account aktif.', type: 'info' })" class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-all cursor-pointer flex items-center justify-between group">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 font-bold text-lg">
                    <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 group-hover:text-emerald-600 transition-colors">Metode Pembayaran</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Kartu kredit, E-Wallet terhubung (GoPay, OVO), QRIS, & Virtual Account.</p>
                </div>
            </div>
            <span class="text-slate-400 group-hover:text-emerald-600 transition-colors">→</span>
        </div>

        <a href="{{ route('help') }}" class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-all flex items-center justify-between group">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 font-bold text-lg">
                    <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 group-hover:text-sky-600 transition-colors">Bantuan & FAQ</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Bantuan pemesanan tiket, reschedule rute, & WhatsApp CS 24/7.</p>
                </div>
            </div>
            <span class="text-slate-400 group-hover:text-sky-600 transition-colors">→</span>
        </a>

        <a href="{{ route('about') }}" class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-all flex items-center justify-between group">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="12 16v-4"/><path d="12 8h.01"/></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">Tentang Aplikasi ShuttleGO</h4>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Syarat ketentuan perjalanan, legalitas Kemenhub, & kebijakan privasi v2.4.0.</p>
                </div>
            </div>
            <span class="text-slate-400 group-hover:text-blue-600 transition-colors">→</span>
        </a>
    </div>

    
    <div class="bg-white rounded-3xl border border-slate-200 p-5 flex items-center justify-between">
        <div>
            <h4 class="text-sm font-bold text-slate-900">Keluar Akun</h4>
            <p class="text-xs text-slate-500">Akhiri sesi aktif Anda di perangkat komputer ini</p>
        </div>
        <a href="{{ route('logout') }}" class="px-5 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs rounded-xl transition-colors border border-rose-200">
            Keluar Sesi
        </a>
    </div>
</div>
@endsection
