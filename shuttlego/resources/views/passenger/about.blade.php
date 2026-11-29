@extends('layouts.app')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-8">
    
    <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 shadow-sm text-center relative overflow-hidden">
        <div class="w-16 h-16 mx-auto rounded-3xl bg-blue-600 text-white flex items-center justify-center shadow-lg shadow-blue-500/25 mb-4 text-3xl font-black">
            <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6v6"/><path d="M15 6v6"/><path d="M2 12h19.6"/><path d="M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3"/><circle cx="7" cy="18" r="2"/><path d="M9 18h5"/><circle cx="16" cy="18" r="2"/></svg>
        </div>

        <h1 class="text-3xl font-black text-slate-900 tracking-tight">
            Shuttle<span class="text-blue-600">GO</span>
        </h1>
        <p class="text-xs font-extrabold text-blue-600 uppercase tracking-widest mt-1">
            Pesan Shuttle Cepat, Nyaman, dan Terpercaya
        </p>

        <div class="mt-4 flex flex-wrap items-center justify-center gap-2 text-xs text-slate-500 font-medium">
            <span class="px-3 py-1 bg-slate-100 rounded-full font-mono text-[11px]">Versi 2.4.0 (Build 2026.11)</span>
            <span class="px-3 py-1 bg-slate-100 rounded-full text-[11px]">Desktop Edition</span>
            <span class="px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full text-[11px] font-bold">Terdaftar Kemenhub RI</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-3xl mx-auto mt-10 pt-8 border-t border-slate-100">
            <div>
                <span class="text-3xl font-black text-slate-900">50.000+</span>
                <p class="text-xs text-slate-500 mt-1 font-semibold">Penumpang Puas</p>
            </div>
            <div>
                <span class="text-3xl font-black text-blue-600">120+</span>
                <p class="text-xs text-slate-500 mt-1 font-semibold">Rute Antarkota</p>
            </div>
            <div>
                <span class="text-3xl font-black text-emerald-600">99.8%</span>
                <p class="text-xs text-slate-500 mt-1 font-semibold">Ketepatan Waktu</p>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-4">
            <span class="text-[10px] font-black uppercase tracking-wider text-blue-600">SEKILAS SHUTTLEGO</span>
            <h2 class="text-xl font-black text-slate-900 tracking-tight">Revolusi Mobilitas Antarkota di Indonesia</h2>
            <p class="text-xs text-slate-600 leading-relaxed">
                ShuttleGO adalah platform teknologi transportasi antarkota modern yang menghubungkan berbagai kota utama di Pulau Jawa dan sekitarnya (seperti Purwokerto, Jakarta, Bandung, Semarang, Yogyakarta, Surabaya, dan Malang) dengan standar kenyamanan eksekutif, armada Toyota HiAce Premio & bus sleeper premium, serta kemudahan reservasi dan pembayaran serba instan.
            </p>
            <p class="text-xs text-slate-600 leading-relaxed">
                Dikelola dengan integrasi IoT telematika kecepatan, pemantauan CCTV kabin 24 jam, serta asuransi perjalanan Jasa Raharja pada setiap lembar tiket digital untuk kenyamanan maksimal penumpang di setiap perjalanan.
            </p>
        </div>

        <div class="lg:col-span-5 bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-950 text-white rounded-3xl p-6 sm:p-8 shadow-md space-y-4">
            <span class="text-[10px] font-black uppercase tracking-wider text-blue-300">KOMITMEN LAYANAN</span>
            <h3 class="text-lg font-black tracking-tight">Standar Eksekutif Di Setiap Kursi</h3>
            <p class="text-xs text-blue-100 leading-relaxed">
                Setiap perjalanan dilengkapi penyejuk udara individu, port charger Type-C, air mineral higienis, serta sandaran kaki ergonomis untuk perjalanan jauh tanpa rasa lelah.
            </p>
        </div>
    </div>
</div>
@endsection
