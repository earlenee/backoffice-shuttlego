@extends('layouts.app')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-8">
    
    <div class="bg-gradient-to-r from-blue-700 via-blue-600 to-indigo-700 rounded-3xl p-8 text-white text-center relative overflow-hidden shadow-md">
        <span class="text-[10px] font-black uppercase tracking-widest bg-white/20 px-3 py-1 rounded-full text-blue-100">
            PUSAT LAYANAN BANTUAN & PANDUAN
        </span>
        <h1 class="text-3xl font-black mt-2 tracking-tight">Pusat Bantuan ShuttleGO</h1>
        <p class="text-xs sm:text-sm text-blue-100 mt-2 max-w-2xl mx-auto">
            Ada yang bisa kami bantu seputar perjalanan shuttle antarkota, pemesanan tiket, hingga refund saldo Anda?
        </p>

        <div class="mt-6 max-w-xl mx-auto relative">
            <input type="text" placeholder="Ketik kata kunci atau kendala Anda (contoh: refund tiket, reschedule)..." class="w-full pl-6 pr-24 py-3.5 bg-white text-slate-800 rounded-2xl text-xs sm:text-sm font-semibold shadow-lg focus:outline-none">
            <button class="absolute right-2 top-1/2 -translate-y-1/2 px-5 py-2 bg-blue-600 text-white font-bold text-xs rounded-xl">
                Cari
            </button>
        </div>
    </div>

    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 bg-white rounded-3xl border border-slate-200 shadow-sm">
            <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">12 Artikel Panduan</span>
            <h4 class="text-sm font-bold text-slate-900 mt-3">Pemesanan Tiket</h4>
            <p class="text-xs text-slate-500 mt-1">Booking armada, e-ticket, pilih kursi favorit, & konfirmasi kode booking instan.</p>
        </div>
        <div class="p-5 bg-white rounded-3xl border border-slate-200 shadow-sm">
            <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">8 Artikel Panduan</span>
            <h4 class="text-sm font-bold text-slate-900 mt-3">Pembayaran & Refund</h4>
            <p class="text-xs text-slate-500 mt-1">Proses pengembalian dana, batas QRIS, transfer bank, hingga status saldo refund.</p>
        </div>
        <div class="p-5 bg-white rounded-3xl border border-slate-200 shadow-sm">
            <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">15 Artikel Panduan</span>
            <h4 class="text-sm font-bold text-slate-900 mt-3">Jadwal & Rute</h4>
            <p class="text-xs text-slate-500 mt-1">Titik temu pool transit, estimasi perjalanan tol, rute eksekutif, & jadwal keberangkatan.</p>
        </div>
        <div class="p-5 bg-white rounded-3xl border border-slate-200 shadow-sm">
            <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">6 Artikel Panduan</span>
            <h4 class="text-sm font-bold text-slate-900 mt-3">Akun & Member</h4>
            <p class="text-xs text-slate-500 mt-1">Ubah nomor WhatsApp, proteksi verifikasi 2FA, poin loyalitas ShuttlePoints, & profil.</p>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-4">
            <h3 class="text-base font-black text-slate-900 pb-3 border-b border-slate-100">Pertanyaan Populer</h3>

            <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50 space-y-2">
                <h5 class="text-xs font-bold text-slate-800">Bagaimana cara membatalkan atau refund tiket ShuttleGO?</h5>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Pembatalan tiket dapat dilakukan secara mandiri langsung melalui menu <strong>Pemesanan &gt; Detail Tiket</strong> minimal 2 jam sebelum jam keberangkatan terjadwal. Dana refund diproses otomatis 1x24 jam dengan potongan administrasi 10%.
                </p>
            </div>

            <div class="border border-slate-200 rounded-2xl p-4 space-y-2">
                <h5 class="text-xs font-bold text-slate-800">Berapa menit sebelum keberangkatan penumpang harus tiba di pool?</h5>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Penumpang wajib tiba di lokasi pool penjemputan sekurang-kurangnya 15 menit sebelum jam keberangkatan untuk proses validasi QR e-tiket dan bagasi.
                </p>
            </div>

            <div class="border border-slate-200 rounded-2xl p-4 space-y-2">
                <h5 class="text-xs font-bold text-slate-800">Metode pembayaran apa saja yang didukung oleh ShuttleGO?</h5>
                <p class="text-xs text-slate-600 leading-relaxed">
                    ShuttleGO mendukung QRIS Standar Bank Indonesia (BCA, Mandiri Livin, GoPay, OVO, ShopeePay, DANA) dan transfer Virtual Account.
                </p>
            </div>
        </div>

        
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm space-y-4">
                <div>
                    <span class="text-[10px] font-black uppercase text-blue-600">CS Online 24/7</span>
                    <h4 class="text-base font-black text-slate-900 mt-0.5">Hubungi Tim Kami Langsung</h4>
                </div>

                <div class="p-4 bg-blue-50 rounded-2xl border border-blue-200 text-xs">
                    <p class="font-bold text-blue-900 mb-1">Live Chat Interaktif</p>
                    <p class="text-slate-600 text-[11px] mb-3">Terhubung langsung dengan agen operasional resmi stasiun dan terminal.</p>
                    <button type="button" onclick="showCenterPopup({ title: 'Live Chat Operator', message: 'Operator CS ShuttleGO siap melayani Anda 24/7 melalui WhatsApp +62 812-3456-7890.', type: 'info' })" class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs">
                        Mulai Live Chat Sekarang
                    </button>
                </div>

                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 text-xs flex items-center justify-between">
                    <div>
                        <span class="font-bold text-slate-800 block">WhatsApp ShuttleGO</span>
                        <span class="font-mono text-slate-500 text-[11px]">+62 812-3456-7890</span>
                    </div>
                    <button type="button" onclick="showCenterPopup({ title: 'WhatsApp ShuttleGO', message: 'Silakan hubungi nomor WhatsApp resmi ShuttleGO di +62 812-3456-7890.', type: 'info' })" class="px-3 py-1.5 bg-emerald-600 text-white font-bold text-xs rounded-xl">
                        Hubungi
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
