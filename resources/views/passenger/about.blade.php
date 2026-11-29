@extends('layouts.app')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-8">
    
    <!-- Hero Brand Card -->
    <div class="bg-gradient-to-br from-[#0B132B] via-blue-950 to-slate-900 text-white rounded-3xl p-8 sm:p-12 shadow-xl border border-slate-800 text-center relative overflow-hidden">
        <div class="w-16 h-16 mx-auto rounded-3xl bg-blue-600 text-white flex items-center justify-center shadow-lg shadow-blue-500/25 mb-4 text-3xl font-black">
            <svg class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M8 6v6"/><path d="M15 6v6"/><path d="M2 12h19.6"/><path d="M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3"/><circle cx="7" cy="18" r="2"/><path d="M9 18h5"/><circle cx="16" cy="18" r="2"/>
            </svg>
        </div>

        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">
            Shuttle<span class="text-blue-500">GO</span>
        </h1>
        <p class="text-xs font-extrabold text-blue-400 uppercase tracking-widest mt-1">
            Platform Pemesanan Tiket & Manajemen Operasional Shuttle Travel
        </p>

        <div class="mt-4 flex flex-wrap items-center justify-center gap-2 text-xs font-medium">
            <span class="px-3 py-1 bg-white/10 rounded-full font-mono text-[11px] text-slate-300 border border-white/10">Satu Mitra Travel Terfokus</span>
            <span class="px-3 py-1 bg-white/10 rounded-full text-[11px] text-slate-300 border border-white/10">Armada 15 Kursi Eksekutif</span>
            <span class="px-3 py-1 bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 rounded-full text-[11px] font-bold">Titik Jemput Terorganisir</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-3xl mx-auto mt-10 pt-8 border-t border-slate-800">
            <div>
                <span class="text-3xl font-black text-white">100%</span>
                <p class="text-xs text-slate-400 mt-1 font-semibold">Online & Praktis</p>
            </div>
            <div>
                <span class="text-3xl font-black text-blue-400">15 Kursi</span>
                <p class="text-xs text-slate-400 mt-1 font-semibold">Kapasitas Nyaman Terpantau</p>
            </div>
            <div>
                <span class="text-3xl font-black text-emerald-400">12+ Titik</span>
                <p class="text-xs text-slate-400 mt-1 font-semibold">Titik Jemput Resmi Tetap</p>
            </div>
        </div>
    </div>

    <!-- 12. Visi Produk & 13. Misi Produk -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
        
        <!-- Visi Produk -->
        <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200 p-8 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600 animate-pulse"></span>
                    <span class="text-[10px] font-black uppercase tracking-wider text-blue-600">POKOK VISI PRODUK</span>
                </div>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Visi Produk</h2>
                <div class="mt-4 p-5 bg-blue-50/70 rounded-2xl border border-blue-100/80">
                    <p class="text-sm font-bold text-slate-800 leading-relaxed italic">
                        "Menjadi platform pemesanan tiket travel online yang memberikan kemudahan, kenyamanan, dan informasi perjalanan yang jelas melalui layanan satu mitra travel."
                    </p>
                </div>
            </div>
            <p class="text-xs text-slate-500 mt-6 leading-relaxed">
                ShuttleGO mendedikasikan seluruh ekosistem digital untuk satu mitra travel agar standar pelayanan armada, ketepatan waktu, dan kepuasan penumpang selalu terjaga pada level tertinggi.
            </p>
        </div>

        <!-- Misi Produk -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 p-8 shadow-sm space-y-4">
            <div class="flex items-center gap-2 mb-1">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                <span class="text-[10px] font-black uppercase tracking-wider text-emerald-600">LANGKAH OPERASIONAL</span>
            </div>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Misi Produk</h2>
            <p class="text-xs text-slate-500 mb-4">Enam pilar utama pelaksanaan layanan ShuttleGO:</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-100 flex items-start gap-3">
                    <span class="w-6 h-6 rounded-lg bg-blue-600 text-white font-black text-xs flex items-center justify-center shrink-0">1</span>
                    <p class="font-bold text-slate-800 leading-snug">Menyediakan layanan pemesanan tiket travel secara online.</p>
                </div>
                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-100 flex items-start gap-3">
                    <span class="w-6 h-6 rounded-lg bg-blue-600 text-white font-black text-xs flex items-center justify-center shrink-0">2</span>
                    <p class="font-bold text-slate-800 leading-snug">Memberikan informasi jadwal dan tujuan perjalanan secara jelas.</p>
                </div>
                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-100 flex items-start gap-3">
                    <span class="w-6 h-6 rounded-lg bg-blue-600 text-white font-black text-xs flex items-center justify-center shrink-0">3</span>
                    <p class="font-bold text-slate-800 leading-snug">Menyediakan sistem pemilihan titik jemput yang telah ditentukan.</p>
                </div>
                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-100 flex items-start gap-3">
                    <span class="w-6 h-6 rounded-lg bg-blue-600 text-white font-black text-xs flex items-center justify-center shrink-0">4</span>
                    <p class="font-bold text-slate-800 leading-snug">Mempermudah proses pemesanan dan pengelolaan ketersediaan kursi.</p>
                </div>
                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-100 flex items-start gap-3">
                    <span class="w-6 h-6 rounded-lg bg-blue-600 text-white font-black text-xs flex items-center justify-center shrink-0">5</span>
                    <p class="font-bold text-slate-800 leading-snug">Mengembangkan sistem pemesanan yang praktis dan terorganisir.</p>
                </div>
                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-100 flex items-start gap-3">
                    <span class="w-6 h-6 rounded-lg bg-blue-600 text-white font-black text-xs flex items-center justify-center shrink-0">6</span>
                    <p class="font-bold text-slate-800 leading-snug">Membantu meningkatkan kualitas pelayanan mitra travel melalui teknologi digital.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 10. Keunggulan Produk -->
    <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-10 shadow-sm space-y-6">
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-[10px] font-black uppercase tracking-wider text-blue-600 bg-blue-50 px-3 py-1 rounded-full border border-blue-200">
                NILAI UTAMA PENGGUNA
            </span>
            <h2 class="text-2xl font-black text-slate-900 tracking-tight mt-2">6 Keunggulan Produk ShuttleGO</h2>
            <p class="text-xs text-slate-500 mt-1">Dirancang untuk kenyamanan penumpang dan efisiensi mitra travel</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <!-- 1. Praktis -->
            <div class="p-6 bg-slate-50/80 rounded-2xl border border-slate-200/80 space-y-2 hover:bg-white hover:shadow-md transition-all">
                <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-black">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="m9 12 2 2 4-4"/></svg>
                </div>
                <h3 class="text-base font-black text-slate-900">Praktis</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Pengguna dapat melakukan pemesanan tiket secara online kapan saja dan di mana saja tanpa harus datang langsung ke tempat travel.
                </p>
            </div>

            <!-- 2. Terfokus -->
            <div class="p-6 bg-slate-50/80 rounded-2xl border border-slate-200/80 space-y-2 hover:bg-white hover:shadow-md transition-all">
                <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-black">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                </div>
                <h3 class="text-base font-black text-slate-900">Terfokus</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Sistem hanya melayani satu mitra travel sehingga pengelolaan layanan, kontrol kualitas armada, dan jadwal perjalanan lebih terarah.
                </p>
            </div>

            <!-- 3. Terorganisir -->
            <div class="p-6 bg-slate-50/80 rounded-2xl border border-slate-200/80 space-y-2 hover:bg-white hover:shadow-md transition-all">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-black">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <h3 class="text-base font-black text-slate-900">Terorganisir</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Titik jemput telah ditentukan secara pasti sehingga informasi penjemputan penumpang dan rute singgah pengemudi lebih jelas dan tepat waktu.
                </p>
            </div>

            <!-- 4. Informatif -->
            <div class="p-6 bg-slate-50/80 rounded-2xl border border-slate-200/80 space-y-2 hover:bg-white hover:shadow-md transition-all">
                <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center font-black">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                </div>
                <h3 class="text-base font-black text-slate-900">Informatif</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Pengguna dapat melihat jadwal keberangkatan, kota tujuan, estimasi waktu tempuh, dan rincian biaya perjalanan secara transparan.
                </p>
            </div>

            <!-- 5. Transparan -->
            <div class="p-6 bg-slate-50/80 rounded-2xl border border-slate-200/80 space-y-2 hover:bg-white hover:shadow-md transition-all">
                <div class="w-10 h-10 rounded-xl bg-cyan-600 text-white flex items-center justify-center font-black">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                </div>
                <h3 class="text-base font-black text-slate-900">Transparan</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Ketersediaan kursi dapat diketahui langsung secara real-time sebelum melakukan pemesanan, sehingga tidak ada kekeliruan nomor kursi.
                </p>
            </div>

            <!-- 6. Efisien -->
            <div class="p-6 bg-slate-50/80 rounded-2xl border border-slate-200/80 space-y-2 hover:bg-white hover:shadow-md transition-all">
                <div class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center font-black">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 8h10"/><path d="M7 12h10"/><path d="M7 16h10"/></svg>
                </div>
                <h3 class="text-base font-black text-slate-900">Efisien</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Kapasitas kendaraan sebanyak 15 kursi dapat dipantau langsung melalui sistem oleh penumpang, pengemudi, maupun admin operasional.
                </p>
            </div>
        </div>
    </div>

    <!-- 11. Identitas Visual -->
    <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-10 shadow-sm space-y-6">
        <div class="flex items-center gap-2 mb-1">
            <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
            <span class="text-[10px] font-black uppercase tracking-wider text-blue-600">PANDUAN VISUAL BRANDING</span>
        </div>
        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Identitas Visual ShuttleGO</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <!-- Warna Utama -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-2">
                <div class="flex gap-2">
                    <div class="w-8 h-8 rounded-xl bg-[#0B132B] shadow-sm" title="Navy Blue #0B132B"></div>
                    <div class="w-8 h-8 rounded-xl bg-[#2563EB] shadow-sm" title="Biru #2563EB"></div>
                </div>
                <span class="text-[10px] font-bold text-slate-400 uppercase block">WARNA UTAMA</span>
                <p class="font-extrabold text-slate-800">Navy Blue & Biru</p>
                <p class="text-[11px] text-slate-500">Mencerminkan profesionalisme, stabilitas, dan keamanan mobilitas antarkota.</p>
            </div>

            <!-- Warna Pendukung -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-2">
                <div class="flex gap-2">
                    <div class="w-8 h-8 rounded-xl bg-white border border-slate-300 shadow-sm" title="Putih #FFFFFF"></div>
                    <div class="w-8 h-8 rounded-xl bg-[#F8FAFC] border border-slate-300 shadow-sm" title="Abu-abu Muda #F8FAFC"></div>
                </div>
                <span class="text-[10px] font-bold text-slate-400 uppercase block">WARNA PENDUKUNG</span>
                <p class="font-extrabold text-slate-800">Putih & Abu-abu Muda</p>
                <p class="text-[11px] text-slate-500">Memberikan kesan bersih, lapang, kontras yang tajam, dan mudah dibaca.</p>
            </div>

            <!-- Gaya Desain & Logo -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-2">
                <div class="w-8 h-8 rounded-xl bg-blue-600 text-white flex items-center justify-center font-black">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6v6"/><path d="M15 6v6"/><path d="M2 12h19.6"/><path d="M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3"/><circle cx="7" cy="18" r="2"/><path d="M9 18h5"/><circle cx="16" cy="18" r="2"/></svg>
                </div>
                <span class="text-[10px] font-bold text-slate-400 uppercase block">LOGO & GAYA DESAIN</span>
                <p class="font-extrabold text-slate-800">Modern & Minimalis</p>
                <p class="text-[11px] text-slate-500">Simbol kendaraan travel berpadu elemen panah perjalanan yang dinamis dan efisien.</p>
            </div>

            <!-- Tipografi -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-2">
                <div class="w-8 h-8 rounded-xl bg-slate-900 text-white flex items-center justify-center font-black text-sm">
                    Aa
                </div>
                <span class="text-[10px] font-bold text-slate-400 uppercase block">TIPOGRAFI</span>
                <p class="font-extrabold text-slate-800">Plus Jakarta Sans</p>
                <p class="text-[11px] text-slate-500">Font sans-serif kontemporer berkarakter tegas, mudah dibaca di mobile dan desktop.</p>
            </div>
        </div>
    </div>
</div>
@endsection
