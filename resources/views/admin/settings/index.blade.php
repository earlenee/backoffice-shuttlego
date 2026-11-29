@extends('layouts.admin')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-6">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 pb-4">
        <div>
            <div class="flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                <span>ShuttleGO</span>
                <span>/</span>
                <span class="text-blue-600 font-semibold">Sistem Kontrol Shuttle</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight mt-1">Pengaturan</h1>
            <p class="text-xs text-slate-500">Kelola preferensi akun admin, konfigurasi sistem operasional, gerbang pembayaran, dan keamanan</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl text-xs font-bold flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Sistem Operasional Normal</span>
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex items-center justify-between text-xs font-semibold shadow-sm">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs font-semibold shadow-sm space-y-1">
            <div class="font-bold">Terjadi kesalahan validasi:</div>
            <ul class="list-disc pl-5 font-normal">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <div class="lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-3 shadow-sm space-y-1 text-xs font-semibold">
            <button type="button" id="tab-btn-profil" onclick="switchSettingTab('profil')" class="setting-tab-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all text-left bg-blue-600 text-white font-bold shadow-sm">
                <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span>Profil Admin</span>
            </button>
            <button type="button" id="tab-btn-sistem" onclick="switchSettingTab('sistem')" class="setting-tab-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all text-left text-slate-600 hover:bg-slate-50">
                <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                <span>Pengaturan Sistem</span>
            </button>
            <button type="button" id="tab-btn-pembayaran" onclick="switchSettingTab('pembayaran')" class="setting-tab-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all text-left text-slate-600 hover:bg-slate-50">
                <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                <span>Metode Pembayaran</span>
            </button>
            <button type="button" id="tab-btn-notifikasi" onclick="switchSettingTab('notifikasi')" class="setting-tab-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all text-left text-slate-600 hover:bg-slate-50">
                <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                <span>Notifikasi & Pengingat</span>
            </button>
            <button type="button" id="tab-btn-keamanan" onclick="switchSettingTab('keamanan')" class="setting-tab-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all text-left text-slate-600 hover:bg-slate-50">
                <svg class="w-4 h-4 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>Keamanan & Autentikasi</span>
            </button>
        </div>

        
        <div class="lg:col-span-9 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            
            <div id="tab-panel-profil" class="setting-tab-panel space-y-6">
                <div class="pb-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-black text-slate-900">Profil Administrator</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Kelola identitas akun dan kontak operasional</p>
                    </div>
                    <span class="px-3 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs font-bold">Skor Aman 98%</span>
                </div>

                <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5 text-xs max-w-xl">
                    @csrf
                    <input type="hidden" name="tab" value="profil">

                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white font-black text-xl shadow-md">
                            {{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
                        </div>
                        <div>
                            <label class="px-3.5 py-1.5 border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold rounded-xl cursor-pointer transition-colors inline-block">
                                Ubah Foto Profil
                                <input type="file" class="hidden" accept="image/*" onchange="showCenterPopup({ title: 'Foto Dipilih', message: 'Foto profil administrator berhasil dipilih.', type: 'success' })">
                            </label>
                            <p class="text-[10px] text-slate-400 mt-1">Format: JPG, PNG atau WebP (Maksimal 2MB)</p>
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase tracking-wider">NAMA LENGKAP</label>
                        <input type="text" name="name" required value="{{ old('name', $admin->name ?? 'Admin Operasional') }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase tracking-wider">EMAIL RESMI</label>
                        <input type="email" name="email" required value="{{ old('email', $admin->email ?? 'admin@shuttlego.id') }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase tracking-wider">NOMOR WHATSAPP / OPERASIONAL</label>
                        <input type="text" name="phone" value="{{ old('phone', $admin->phone ?? '0812-3456-7890') }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase tracking-wider">ROLE SISTEM</label>
                        <input type="text" disabled value="Administrator Eksekutif (Full Access)" class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl font-bold text-slate-500 cursor-not-allowed">
                    </div>

                    <div class="p-4 bg-blue-50/80 rounded-2xl border border-blue-200/80 text-blue-900 space-y-1">
                        <span class="font-bold text-[11px] block flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            Hak Akses Penuh Sistem
                        </span>
                        <p class="text-[11px] text-blue-800/80 leading-relaxed">
                            Akun ini memiliki otoritas tertinggi untuk mengubah rute trayek, menambah armada bus, mengatur jadwal keberangkatan, serta mengaudit laporan transaksi.
                        </p>
                    </div>

                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md text-xs transition-all">
                        Simpan Profil
                    </button>
                </form>
            </div>

            
            <div id="tab-panel-sistem" class="setting-tab-panel space-y-6" style="display: none;">
                <div class="pb-4 border-b border-slate-100">
                    <h2 class="text-lg font-black text-slate-900">Pengaturan Sistem & Operasional</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Konfigurasi batas waktu reservasi, jam operasional armada, dan kuota tiket</p>
                </div>

                <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5 text-xs max-w-xl">
                    @csrf
                    <input type="hidden" name="tab" value="sistem">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase tracking-wider">JAM MULAI OPERASIONAL</label>
                            <input type="time" name="operating_hours_start" value="{{ $sysSettings['operating_hours_start'] ?? '05:00' }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase tracking-wider">JAM AKHIR OPERASIONAL</label>
                            <input type="time" name="operating_hours_end" value="{{ $sysSettings['operating_hours_end'] ?? '23:00' }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase tracking-wider">BATAS MINIMAL BOOKING (MENIT)</label>
                            <input type="number" name="booking_deadline_minutes" value="{{ $sysSettings['booking_deadline_minutes'] ?? 30 }}" min="15" max="180" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800">
                            <span class="text-[10px] text-slate-400 mt-1 block">Sebelum waktu jadwal keberangkatan</span>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase tracking-wider">MAKS. BOOKING DI AWAL (HARI)</label>
                            <input type="number" name="max_advance_days" value="{{ $sysSettings['max_advance_days'] ?? 30 }}" min="7" max="90" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800">
                            <span class="text-[10px] text-slate-400 mt-1 block">Hari sebelum tanggal keberangkatan</span>
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase tracking-wider">MAKS. KURSI PER TRANSAKSI</label>
                        <select name="max_seats_per_booking" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800">
                            @foreach([2, 4, 6, 8, 10] as $seats)
                                <option value="{{ $seats }}" {{ ($sysSettings['max_seats_per_booking'] ?? 4) == $seats ? 'selected' : '' }}>{{ $seats }} Kursi Penumpang</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between">
                        <div>
                            <div class="font-bold text-slate-900 text-xs">Mode Pemeliharaan (Maintenance Mode)</div>
                            <div class="text-[11px] text-slate-500">Tutup reservasi publik sementara untuk pemeliharaan server</div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="maintenance_mode" value="1" {{ ($sysSettings['maintenance_mode'] ?? '0') === '1' ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md text-xs transition-all">
                        Simpan Pengaturan Sistem
                    </button>
                </form>
            </div>

            
            <div id="tab-panel-pembayaran" class="setting-tab-panel space-y-6" style="display: none;">
                <div class="pb-4 border-b border-slate-100">
                    <h2 class="text-lg font-black text-slate-900">Metode Pembayaran & Transaksi</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Kelola saluran pembayaran gerbang digital QRIS dan Virtual Account</p>
                </div>

                <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5 text-xs max-w-xl">
                    @csrf
                    <input type="hidden" name="tab" value="pembayaran">

                    <div class="space-y-3">
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-black text-xs border border-rose-200">
                                    QRIS
                                </div>
                                <div>
                                    <div class="font-bold text-slate-900 text-xs">QRIS Dinamis (Bank Indonesia / ASPI)</div>
                                    <div class="text-[11px] text-slate-500">Mendukung GoPay, OVO, Dana, BCA, Mandiri, ShopeePay</div>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="qris_active" value="1" {{ ($paySettings['qris_active'] ?? '1') === '1' ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>

                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black text-xs border border-blue-200">
                                    BCA
                                </div>
                                <div>
                                    <div class="font-bold text-slate-900 text-xs">BCA Virtual Account</div>
                                    <div class="text-[11px] text-slate-500">Konfirmasi transfer otomatis via API BCA KlikPay</div>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="va_bca" value="1" {{ ($paySettings['va_bca'] ?? '1') === '1' ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>

                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-black text-xs border border-amber-200">
                                    MDR
                                </div>
                                <div>
                                    <div class="font-bold text-slate-900 text-xs">Mandiri Virtual Account (Livin')</div>
                                    <div class="text-[11px] text-slate-500">Verifikasi biller instan Bank Mandiri</div>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="va_mandiri" value="1" {{ ($paySettings['va_mandiri'] ?? '1') === '1' ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between">
                        <div>
                            <div class="font-bold text-slate-900 text-xs">Auto-Verifikasi Instan Pembayaran</div>
                            <div class="text-[11px] text-slate-500">Tiket langsung terbit dan kursi terkunci setelah notifikasi webhook QRIS sukses</div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="auto_verify" value="1" {{ ($paySettings['auto_verify'] ?? '1') === '1' ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase tracking-wider">POTONGAN BIAYA PEMBATALAN / REFUND (%)</label>
                        <input type="number" name="refund_fee_percent" value="{{ $paySettings['refund_fee_percent'] ?? 10 }}" min="0" max="50" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800">
                        <span class="text-[10px] text-slate-400 mt-1 block">Standar regulasi operasional: 10% administrasi refund tiket</span>
                    </div>

                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md text-xs transition-all">
                        Simpan Metode Pembayaran
                    </button>
                </form>
            </div>

            
            <div id="tab-panel-notifikasi" class="setting-tab-panel space-y-6" style="display: none;">
                <div class="pb-4 border-b border-slate-100">
                    <h2 class="text-lg font-black text-slate-900">Notifikasi & Pengingat</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Atur saluran dan jenis pesan otomatis yang ingin dikirimkan ke staf dan penumpang</p>
                </div>

                <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5 text-xs max-w-xl">
                    @csrf
                    <input type="hidden" name="tab" value="notifikasi">

                    <div class="space-y-3">
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between">
                            <div>
                                <div class="font-bold text-slate-900 text-xs">Pesanan & Tiket</div>
                                <div class="text-[11px] text-slate-500">Update jadwal keberangkatan dan status armada transit real-time</div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="notify_ticket" value="1" {{ ($notifSettings['notify_ticket'] ?? '1') === '1' ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>

                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between">
                            <div>
                                <div class="font-bold text-slate-900 text-xs">Promo & Diskon Khusus</div>
                                <div class="text-[11px] text-slate-500">Diskon rute mudik, flash sale tiket, & cashback ShuttlePoints</div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="notify_promo" value="1" {{ ($notifSettings['notify_promo'] ?? '1') === '1' ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>

                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between">
                            <div>
                                <div class="font-bold text-slate-900 text-xs">Pesan WhatsApp & SMS Gateway</div>
                                <div class="text-[11px] text-slate-500">Pengingat tiket otomatis & kontak nomor pengemudi pool</div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="notify_whatsapp" value="1" {{ ($notifSettings['notify_whatsapp'] ?? '1') === '1' ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>

                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between">
                            <div>
                                <div class="font-bold text-slate-900 text-xs">Email Newsletter</div>
                                <div class="text-[11px] text-slate-500">Info penambahan rute baru dan destinasi wisata antarkota</div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="notify_email" value="1" {{ ($notifSettings['notify_email'] ?? '0') === '1' ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </div>

                    <div class="p-4 bg-amber-50 rounded-2xl border border-amber-200 text-amber-900 text-[11px] leading-relaxed flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        <span>Pemberitahuan perubahan jam keberangkatan mendesak akan tetap dikirimkan otomatis melalui SMS darurat ke nomor penumpang terdaftar.</span>
                    </div>

                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md text-xs transition-all">
                        Simpan Notifikasi
                    </button>
                </form>
            </div>

            
            <div id="tab-panel-keamanan" class="setting-tab-panel space-y-6" style="display: none;">
                <div class="pb-4 border-b border-slate-100">
                    <h2 class="text-lg font-black text-slate-900">Keamanan & Autentikasi</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Lindungi kredensial akses dan kelola sesi aktif perangkat masuk Anda</p>
                </div>

                <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5 text-xs max-w-xl">
                    @csrf
                    <input type="hidden" name="tab" value="keamanan">

                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 flex items-center justify-between">
                        <div>
                            <div class="font-bold text-slate-900 text-xs">Verifikasi Dua Langkah (2FA)</div>
                            <div class="text-[11px] text-slate-500">Proteksi login via SMS OTP & Google Authenticator</div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="two_factor_auth" value="1" {{ ($secSettings['two_factor_auth'] ?? '1') === '1' ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase tracking-wider">TIMEOUT SESI OTOMATIS (MENIT)</label>
                        <select name="session_timeout" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-bold text-slate-800">
                            <option value="30" {{ ($secSettings['session_timeout'] ?? 120) == 30 ? 'selected' : '' }}>30 Menit Tidak Aktif</option>
                            <option value="60" {{ ($secSettings['session_timeout'] ?? 120) == 60 ? 'selected' : '' }}>60 Menit (1 Jam)</option>
                            <option value="120" {{ ($secSettings['session_timeout'] ?? 120) == 120 ? 'selected' : '' }}>120 Menit (2 Jam - Default)</option>
                            <option value="240" {{ ($secSettings['session_timeout'] ?? 120) == 240 ? 'selected' : '' }}>240 Menit (4 Jam)</option>
                        </select>
                    </div>

                    <div class="pt-4 border-t border-slate-100 space-y-3">
                        <div class="font-bold text-slate-900 text-xs">Ganti Kata Sandi Administrator</div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase tracking-wider">KATA SANDI BARU</label>
                            <input type="password" name="new_password" placeholder="Kosongkan jika tidak ingin mengubah sandi" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-medium text-slate-800">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-400 block mb-1 uppercase tracking-wider">KONFIRMASI KATA SANDI BARU</label>
                            <input type="password" name="new_password_confirmation" placeholder="Ulangi kata sandi baru" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl font-medium text-slate-800">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-900 text-xs">Perangkat Terhubung</span>
                            <span class="text-[10px] text-slate-400 font-semibold">2 sesi aktif saat ini</span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-2 text-[11px]">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span class="font-bold text-slate-800">Chrome on Windows 11</span>
                                    <span class="text-[10px] text-slate-400">• Jakarta (Sesi Ini)</span>
                                </div>
                                <span class="text-emerald-600 font-bold text-[10px]">Sedang Aktif</span>
                            </div>
                            <div class="flex items-center justify-between border-t border-slate-200/60 pt-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                    <span class="font-bold text-slate-700">Safari on iPhone 14 Pro</span>
                                    <span class="text-[10px] text-slate-400">• Jakarta</span>
                                </div>
                                <span class="text-slate-400 text-[10px]">2 jam lalu</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 flex items-center justify-between gap-3">
                        <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md text-xs transition-all">
                            Simpan Keamanan
                        </button>
                        <button type="button" onclick="showCenterPopup({ title: 'Sesi Diputuskan', message: 'Semua sesi perangkat lain berhasil diputuskan.', type: 'success' })" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-colors">
                            Keluar Semua Sesi Lain
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function switchSettingTab(tab) {
        const tabs = ['profil', 'sistem', 'pembayaran', 'notifikasi', 'keamanan'];
        const targetTab = tabs.includes(tab) ? tab : 'profil';

        tabs.forEach(function(t) {
            const panel = document.getElementById('tab-panel-' + t);
            const btn = document.getElementById('tab-btn-' + t);

            if (panel) {
                if (t === targetTab) {
                    panel.style.display = 'block';
                } else {
                    panel.style.display = 'none';
                }
            }

            if (btn) {
                if (t === targetTab) {
                    btn.className = 'setting-tab-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all text-left bg-blue-600 text-white font-bold shadow-sm';
                } else {
                    btn.className = 'setting-tab-btn w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all text-left text-slate-600 hover:bg-slate-50';
                }
            }
        });

        // Update URL query string without reloading page
        try {
            const url = new URL(window.location);
            url.searchParams.set('tab', targetTab);
            window.history.replaceState({}, '', url);
        } catch(e) {}
    }

    // Initialize tab immediately and on DOMContentLoaded
    (function() {
        const urlParams = new URLSearchParams(window.location.search);
        const initialTab = urlParams.get('tab') || '{{ session('active_tab', 'profil') }}';
        switchSettingTab(initialTab);
    })();

    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const initialTab = urlParams.get('tab') || '{{ session('active_tab', 'profil') }}';
        switchSettingTab(initialTab);
    });
</script>
@endsection
