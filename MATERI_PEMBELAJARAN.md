# Materi Pembelajaran & Bedah Arsitektur Kode Aplikasi ShuttleGO
**Mata Pelajaran:** MK-3 (Pemrograman Web) — Kelas XI PPLG  
**Project:** Sistem Reservasi & Manajemen Shuttle Antarkota Berbasis Laravel

---

## 📑 Daftar Pembahasan
1. [Pengantar & Arsitektur MVC Laravel](#1-pengantar--arsitektur-mvc-laravel)
2. [Bedah Khusus Fitur Diskon & Kupon Promo (Dimana Kodenya & Cara Kerjanya)](#2-bedah-khusus-fitur-diskon--kupon-promo)
   - [A. Struktur Database & Migrasi](#a-struktur-database--migrasi-diskon)
   - [B. Model Eloquent & Metode Perhitungan](#b-model-eloquent--metode-perhitungan-diskon)
   - [C. Routing & Endpoint API](#c-routing--endpoint-api-diskon)
   - [D. Logika Controller & Proteksi Server-Side](#d-logika-controller--proteksi-server-side)
   - [E. Antarmuka Frontend (Blade & AJAX Real-Time)](#e-antarmuka-frontend-blade--ajax-real-time)
   - [F. Integrasi ke Pembayaran QRIS & E-Tiket](#f-integrasi-ke-pembayaran-qris--e-tiket)
   - [G. Admin CRUD Kelola Promo](#g-admin-crud-kelola-promo)
3. [Bedah Seluruh Fitur Aplikasi ShuttleGO](#3-bedah-seluruh-fitur-aplikasi-shuttlego)
   - [A. Sistem Autentikasi & Middleware Multi-Role](#a-sistem-autentikasi--middleware-multi-role)
   - [B. Katalog Rute, Filter, & Sorting](#b-katalog-rute-filter--sorting)
   - [C. Pemilihan Kursi Interaktif (Seat Selection)](#c-pemilihan-kursi-interaktif-seat-selection)
   - [D. Pembayaran Mandiri QRIS Bank Indonesia](#d-pembayaran-mandiri-qris-bank-indonesia)
   - [E. E-Tiket, Status Pemesanan, & Pembatalan](#e-e-tiket-status-pemesanan--pembatalan)
   - [F. API Pengecekan Tiket Cepat](#f-api-pengecekan-tiket-cepat)
   - [G. Admin Dashboard & Visualisasi Chart.js](#g-admin-dashboard--visualisasi-chartjs)
   - [H. Admin CRUD: Armada Kendaraan, Rute, Jadwal](#h-admin-crud-armada-kendaraan-rute-jadwal)
   - [I. Laporan & Ekspor Data Excel](#i-laporan--ekspor-data-excel)
   - [J. Pengaturan Sistem & Gateway](#j-pengaturan-sistem--gateway)
4. [Alur Siklus Hidup Data (Data Lifecycle Overview)](#4-alur-siklus-hidup-data-data-lifecycle-overview)
5. [Tanya Jawab (Q&A) Kisi-Kisi Ujian / Sidang PSAS](#5-tanya-jawab-qa-kisi-kisi-ujian--sidang-psas)

---

## 1. Pengantar & Arsitektur MVC Laravel

Aplikasi **ShuttleGO** dibangun menggunakan pola desain **MVC (Model - View - Controller)** yang merupakan standar industri dalam rekayasa perangkat lunak modern:

```
[ Web Browser / Client ]
         │
         ▼
   [ routes/web.php ]  ────────► Menentukan Controller & method mana yang dituju
         │
         ▼
   [ Controller ]      ────────► Otak aplikasi (memproses logika bisnis & validasi)
     ├── Membaca/Tulis data ──► [ Model (Eloquent) ] ──► [ Database / SQLite / MySQL ]
     └── Mengirim hasil    ──► [ View (Blade Template) ] ──► Ditampilkan ke Browser
```

### Komponen Utama:
1. **Model (`app/Models/`)**: Representasi tabel basis data dalam bentuk objek (OOP). Berisi relasi antar tabel, casting tipe data, dan method kalkulasi.
2. **View (`resources/views/`)**: Berkas antarmuka pengguna (`.blade.php`) yang menyajikan HTML, CSS (Tailwind), dan JavaScript ke browser.
3. **Controller (`app/Http/Controllers/`)**: Jembatan yang menerima permintaan pengguna dari route, memanggil Model untuk mengambil data, melakukan komputasi, dan mengirimkan hasilnya ke View.
4. **Migration (`database/migrations/`)**: Skrip PHP berversi untuk membuat dan memodifikasi struktur tabel basis data secara otomatis dan konsisten.
5. **Middleware (`app/Http/Middleware/`)**: Satpam penyaring request sebelum mencapai Controller (misalnya memastikan user sudah login dan memiliki role admin).

---

## 2. Bedah Khusus Fitur Diskon & Kupon Promo

Fitur diskon dirancang untuk meniru sistem e-commerce profesional di mana pengguna dapat memasukkan voucher promo (seperti `DISKONHEMAT`, `GOFIRST20`, `SHUTTLEAYO`, `WEEKEND25`, `MUDIKHEMAT`), mendapatkan validasi seketika, dan menikmati potongan harga otomatis pada tiketnya.

Berikut adalah rincian letak kode dan cara kerjanya secara mendalam:

---

### A. Struktur Database & Migrasi Diskon

#### 1. Tabel Kupon Promo (`promos`)
- **Lokasi File:** [database/migrations/2026_01_01_000005_create_promos_table.php](file:///d:/shuttlego/database/migrations/2026_01_01_000005_create_promos_table.php)
- **Kode:**
```php
Schema::create('promos', function (Blueprint $table) {
    $table->id();
    $table->string('code')->unique();         // Kode kupon unik, misal: DISKONHEMAT
    $table->string('title');                  // Judul promo, misal: Promosi Pengguna Baru
    $table->text('description')->nullable();  // Keterangan promo
    $table->string('type')->default('percentage'); // 'percentage' (%) atau 'fixed' (Rp)
    $table->integer('discount_value');        // 20 untuk 20%, atau 50000 untuk Rp 50.000
    $table->integer('min_spend')->default(0); // Syarat minimal subtotal pembelian
    $table->integer('max_discount')->nullable(); // Batas maksimal potongan (cap diskon)
    $table->boolean('is_active')->default(true); // Status aktif/tidaknya kupon
    $table->timestamps();
});
```

#### 2. Penambahan Kolom Diskon pada Tabel Pemesanan (`bookings`)
- **Lokasi File:** [database/migrations/2026_01_01_000006_add_discount_to_bookings_table.php](file:///d:/shuttlego/database/migrations/2026_01_01_000006_add_discount_to_bookings_table.php)
- **Kode:**
```php
Schema::table('bookings', function (Blueprint $table) {
    $table->integer('subtotal')->nullable()->after('price_per_seat');
    $table->string('discount_code')->nullable()->after('subtotal');
    $table->integer('discount_amount')->default(0)->after('discount_code');
});
```
*Tujuan:* Menyimpan harga awal sebelum diskon (`subtotal`), kode voucher yang digunakan (`discount_code`), dan nominal pemotongan (`discount_amount`) agar data transaksi tercatat transparan dan tidak berubah di kemudian hari.

---

### B. Model Eloquent & Metode Perhitungan Diskon

- **Lokasi File:** [app/Models/Promo.php](file:///d:/shuttlego/app/Models/Promo.php)
- **Fungsi Utama:** Model ini memiliki method khusus bernama `calculateDiscount(int $subtotal)` yang membungkus seluruh aturan matematika diskon.
- **Potongan Kode:**
```php
public function calculateDiscount(int $subtotal): int
{
    // 1. Cek status aktif dan syarat minimal belanja
    if (!$this->is_active || $subtotal < $this->min_spend) {
        return 0;
    }

    // 2. Jika tipe diskon berupa persentase (%)
    if ($this->type === 'percentage') {
        $discount = (int) round(($this->discount_value / 100) * $subtotal);
        // Terapkan batas maksimal potongan jika ada (contoh maks Rp 60.000)
        if ($this->max_discount !== null && $this->max_discount > 0 && $discount > $this->max_discount) {
            $discount = $this->max_discount;
        }
        return $discount;
    }

    // 3. Jika tipe diskon berupa nominal tetap (fixed Rp)
    return min($this->discount_value, $subtotal);
}
```

- **Contoh Kasus Perhitungan:**
  - Penumpang memesan 2 kursi @ Rp 150.000 $\rightarrow$ `Subtotal = Rp 300.000`.
  - Menggunakan kode `DISKONHEMAT` (Diskon 20%, Maksimal Rp 60.000):
    $$\text{Potongan} = 20\% \times 300.000 = 60.000$$
    Karena $60.000 \le \text{Maksimal } (60.000)$, maka diskon yang didapat adalah **Rp 60.000**.
    $$\text{Total Akhir} = 300.000 - 60.000 = \mathbf{Rp\ 240.000}$$

---

### C. Routing & Endpoint API Diskon

- **Lokasi File:** [routes/web.php](file:///d:/shuttlego/routes/web.php)
- **Baris Kode Relevan:**
```php
// 1. Endpoint AJAX untuk memvalidasi voucher dari halaman browser tanpa refresh:
Route::post('/api/apply-promo', [BookingController::class, 'applyPromo'])->name('booking.apply_promo');

// 2. Resource route untuk Panel Admin mengelola Promo (CRUD):
Route::resource('promo', PromoController::class)->names([...]);
Route::patch('/promo/{promo}/toggle', [PromoController::class, 'toggleStatus'])->name('admin.promos.toggle');
```

---

### D. Logika Controller & Proteksi Server-Side

Di dalam controller, terdapat dua tahap penerapan diskon:
1. **Validasi AJAX saat pengguna mengetik kupon** (`applyPromo`)
2. **Validasi Ulang di Server saat data disimpan ke database** (`processBooking`)

- **Lokasi File:** [app/Http/Controllers/BookingController.php](file:///d:/shuttlego/app/Http/Controllers/BookingController.php)

#### 1. Method `applyPromo(Request $request)` (Baris ~145)
Menerima request POST yang membawa `code` dan `subtotal`:
```php
public function applyPromo(Request $request)
{
    $code = strtoupper(trim($request->input('code', '')));
    $subtotal = (int) $request->input('subtotal', 0);

    if (empty($code)) {
        return response()->json(['success' => false, 'message' => 'Silakan masukkan kode voucher / promo.'], 422);
    }

    $promo = Promo::where('code', $code)->first();

    // Validasi 1: Apakah voucher ada di database?
    if (!$promo) {
        return response()->json(['success' => false, 'message' => "Kode voucher '{$code}' tidak valid."], 404);
    }

    // Validasi 2: Apakah status voucher aktif?
    if (!$promo->is_active) {
        return response()->json(['success' => false, 'message' => "Kode voucher '{$code}' sedang tidak aktif."], 422);
    }

    // Validasi 3: Apakah subtotal memenuhi syarat minimal belanja?
    if ($subtotal < $promo->min_spend) {
        return response()->json(['success' => false, 'message' => "Kode '{$code}' memerlukan minimal belanja Rp " . number_format($promo->min_spend, 0, ',', '.') . "."], 422);
    }

    // Hitung diskon menggunakan method pada Model Promo
    $discount = $promo->calculateDiscount($subtotal);
    $newTotal = max(0, $subtotal - $discount);

    return response()->json([
        'success' => true,
        'message' => "Voucher {$promo->code} berhasil diterapkan! Hemat Rp " . number_format($discount, 0, ',', '.'),
        'promo' => [
            'code' => $promo->code,
            'title' => $promo->title,
            'discount' => $discount,
            'discount_formatted' => '- Rp ' . number_format($discount, 0, ',', '.'),
            'total' => $newTotal,
            'total_formatted' => 'Rp ' . number_format($newTotal, 0, ',', '.'),
        ]
    ]);
}
```

#### 2. Proteksi Server-Side pada Method `processBooking(Request $request)` (Baris ~200)
> **Penting untuk Keamanan (Security Best Practice):**  
> Jangan pernah mempercayai input harga atau diskon yang dikirim langsung dari browser pengguna, karena dapat dimanipulasi melalui inspect element / Postman. Di method ini, backend menghitung ulang diskon secara independen:

```php
// Hitung subtotal asli dari jumlah kursi x tarif rute
$pricePerSeat = $route->price;
$subtotal = count($seats) * $pricePerSeat;

// Validasi ulang voucher di server
$discountCode = strtoupper(trim($request->input('discount_code', '')));
$discountAmount = 0;

if (!empty($discountCode)) {
    $promo = Promo::where('code', $discountCode)->where('is_active', true)->first();
    if ($promo && $subtotal >= $promo->min_spend) {
        $discountAmount = $promo->calculateDiscount($subtotal);
    }
}

$totalPrice = max(0, $subtotal - $discountAmount);

// Simpan ke database
Booking::create([
    'booking_code' => $bookingCode,
    ...
    'subtotal' => $subtotal,
    'discount_code' => $discountAmount > 0 ? $discountCode : null,
    'discount_amount' => $discountAmount,
    'total_price' => $totalPrice,
    ...
]);
```

---

### E. Antarmuka Frontend (Blade & AJAX Real-Time)

- **Lokasi File:** [resources/views/passenger/booking_summary.blade.php](file:///d:/shuttlego/resources/views/passenger/booking_summary.blade.php)

#### 1. Form Input & Pilihan Kupon Cepat
Di kolom sebelah kanan, terdapat kotak input kupon promo dan tombol chip:
```html
<div class="flex items-center gap-2">
    <input type="text" id="voucher_code_input" value="{{ $appliedPromo?->code ?? 'DISKONHEMAT' }}" placeholder="Contoh: DISKONHEMAT" class="...">
    <button type="button" onclick="applyVoucher()" id="btn_apply_voucher" class="px-4 py-2.5 bg-blue-600 text-white rounded-xl">
        Terapkan
    </button>
</div>

<!-- Tombol Chip Kupon Cepat -->
@foreach($activePromos as $p)
    <button type="button" onclick="selectPromo('{{ $p->code }}')" class="...">
        % {{ $p->code }}
    </button>
@endforeach
```

#### 2. Baris Tampilan Potongan Diskon
```html
<div id="discount_row" class="{{ $discountAmount > 0 ? 'flex' : 'hidden' }} items-center justify-between text-emerald-600 pt-2 border-t border-dashed">
    <div class="flex items-center gap-1.5">
        <span class="px-1.5 py-0.5 bg-emerald-100 text-emerald-800 rounded text-[10px] font-black uppercase">PROMO</span>
        <span id="discount_title" class="font-bold">{{ $appliedPromo?->title ?? 'Promosi Pengguna Baru' }}</span>
    </div>
    <span class="font-black text-sm" id="discount_display">
        - Rp {{ number_format($discountAmount, 0, ',', '.') }}
    </span>
</div>
```

#### 3. Logika JavaScript Asinkron (AJAX Fetch API)
Di bagian bawah template Blade, terdapat skrip JavaScript modern yang bertugas:
1. Mengambil teks kode dari input `#voucher_code_input`.
2. Mengirimkan HTTP POST ke URL `/api/apply-promo` dengan menyertakan CSRF Token Laravel (`X-CSRF-TOKEN`).
3. Menerima respon JSON dari controller.
4. Memperbarui elemen teks total pembayaran (`#total_display`), baris diskon (`#discount_display`), serta field tersembunyi (`#input_discount_code` dan `#input_discount`) secara instan tanpa merefresh halaman web.

---

### F. Integrasi ke Pembayaran QRIS & E-Tiket

1. **Halaman Pembayaran QRIS** ([resources/views/passenger/payment_qris.blade.php](file:///d:/shuttlego/resources/views/passenger/payment_qris.blade.php)):
   Menampilkan rincian tiket lengkap:
   - Tarif Tiket: `Rp 300.000`
   - Potongan Promo: `- Rp 60.000 [DISKONHEMAT]`
   - Total Tagihan: `Rp 240.000`
   - Tombol bayar instan mengeksekusi konfirmasi lunas dengan nominal yang sudah didiskon.
2. **Halaman E-Tiket Pengguna** ([resources/views/passenger/bookings.blade.php](file:///d:/shuttlego/resources/views/passenger/bookings.blade.php)):
   Menampilkan badge penghematan biaya pada kartu tiket pengguna:
   `Hemat Rp 60.000 (DISKONHEMAT)`.

---

### G. Admin CRUD Kelola Promo

Untuk memenuhi ketentuan modul CRUD Tugas PSAS MK-3, fitur kelola promo dibuat lengkap dengan Controller dan View tersendiri:
- **Controller:** [app/Http/Controllers/PromoController.php](file:///d:/shuttlego/app/Http/Controllers/PromoController.php)
- **View:** [resources/views/admin/promos/index.blade.php](file:///d:/shuttlego/resources/views/admin/promos/index.blade.php)

#### Operasi CRUD yang Disediakan:
1. **Create (Tambah Promo)**: Modal dialog untuk menambah kode voucher baru, menentukan tipe (persentase / fixed), nilai diskon, syarat belanja, batas maksimal, dan status aktif.
2. **Read (Daftar & Filter Promo)**: Menampilkan tabel daftar semua promo, ringkasan 4 kartu statistik (Total Promo, Promo Aktif, Total Penggunaan, Total Penghematan Pengguna), dan pencarian real-time.
3. **Update (Ubah & Toggle Status)**: Mengubah rincian promo yang sudah ada, atau mengklik tombol status (*Aktif / Nonaktif*) untuk menyalakan/mematikan kupon seketika.
4. **Delete (Hapus Promo)**: Tombol hapus kupon dengan konfirmasi dialog untuk mencegah penghapusan yang tidak disengaja.

---

## 3. Bedah Seluruh Fitur Aplikasi ShuttleGO

Selain fitur kupon dan diskon, berikut adalah penjelasan teknis untuk seluruh fitur lain yang ada pada aplikasi ShuttleGO:

---

### A. Sistem Autentikasi & Middleware Multi-Role

- **Controller:** [app/Http/Controllers/AuthController.php](file:///d:/shuttlego/app/Http/Controllers/AuthController.php)
- **Middleware:** [app/Http/Middleware/AdminMiddleware.php](file:///d:/shuttlego/app/Http/Middleware/AdminMiddleware.php)

#### Cara Kerja:
1. **Pendaftaran (Register)**: Menerima input nama, email, nomor HP, dan kata sandi. Kata sandi dienkripsi secara aman menggunakan fungsi `Hash::make()` (algoritma Bcrypt). Secara default, akun baru terdaftar sebagai role `passenger`.
2. **Autentikasi (Login)**: Memeriksa kecocokan kredensial via `Auth::attempt()`. Jika berhasil, session login dibuat.
3. **Penyaringan Role (Middleware)**:
   - Route berawalan `/admin` dilindungi oleh middleware ganda: `['auth', 'admin']`.
   - `AdminMiddleware` mengecek: `if (Auth::user()->role !== 'admin') { abort(403); }`. Jika pengguna dengan role penumpang mencoba membuka halaman admin, akses langsung ditolak dengan pesan error 403 Forbidden.
4. **Logout**: Memanggil `Auth::logout()`, menghapus session token via `session()->invalidate()`, dan me-regenerate CSRF token via `session()->regenerateToken()`.

---

### B. Katalog Rute, Filter, & Sorting

- **Controller:** [app/Http/Controllers/BookingController.php](file:///d:/shuttlego/app/Http/Controllers/BookingController.php) (method `routesCatalog`)
- **View:** [resources/views/passenger/routes.blade.php](file:///d:/shuttlego/resources/views/passenger/routes.blade.php)

#### Cara Kerja:
Menggunakan **Query Builder** Eloquent yang dinamis:
- Jika parameter pencarian asal (`origin`) atau tujuan (`destination`) diisi, sistem menyaring menggunakan operator SQL `LIKE %kata_kunci%`.
- Jika filter wilayah (`region`) dipilih (misal: *Jawa Tengah, D.I. Yogyakarta, Jawa Timur*), ditambahkan klausul `where('region', $region)`.
- Jika parameter pengurutan (`sortBy`) dipilih:
  - `termurah` $\rightarrow$ `orderBy('price', 'asc')`
  - `tercepat` $\rightarrow$ `orderBy('distance_km', 'asc')`
  - `populer` $\rightarrow$ `orderBy('popular', 'desc')`

---

### C. Pemilihan Kursi Interaktif (Seat Selection)

- **Controller:** [app/Http/Controllers/BookingController.php](file:///d:/shuttlego/app/Http/Controllers/BookingController.php) (method `seatSelection`)
- **View:** [resources/views/passenger/seat_selection.blade.php](file:///d:/shuttlego/resources/views/passenger/seat_selection.blade.php)

#### Cara Kerja:
- Menampilkan denah kursi kabin Toyota HiAce (kursi `1A`, `1B`, `2A`, `3A`, `3B`, `4A`, `4B`, `5A`, `5B`).
- Kursi yang sudah dibeli penumpang lain ditandai dalam array `$occupiedSeats` dan dirender dengan warna abu-abu (tidak dapat diklik).
- Penumpang dapat memilih maksimal 4 kursi. Setiap kursi yang diklik akan mengubah warna menjadi biru aktif, menambah nama pada daftar pemesanan, dan mengkalkulasi total tarif secara interaktif.

---

### D. Pembayaran Mandiri QRIS Bank Indonesia

- **Controller:** [app/Http/Controllers/BookingController.php](file:///d:/shuttlego/app/Http/Controllers/BookingController.php) (method `paymentQris` & `confirmPayment`)
- **View:** [resources/views/passenger/payment_qris.blade.php](file:///d:/shuttlego/resources/views/passenger/payment_qris.blade.php)

#### Cara Kerja:
- Menampilkan visual QR Code QRIS standar Bank Indonesia lengkap dengan **NMID Merchant**, countdown timer 15 menit (`00:14:48`), dan daftar aplikasi perbankan/e-wallet yang didukung.
- Terdapat tombol **"Simulasi / Bayar Sekarang (Instan)"** yang mengirimkan request POST ke `/booking/bayar/{booking}/confirm`.
- Method `confirmPayment` memperbarui status tiket dari `'Menunggu'` menjadi `'Dibayar'`, mencatat metode `'QRIS Bank Indonesia (Lunas)'`, dan mengarahkan pengguna ke halaman tiket aktif.

---

### E. E-Tiket, Status Pemesanan, & Pembatalan

- **Controller:** [app/Http/Controllers/BookingController.php](file:///d:/shuttlego/app/Http/Controllers/BookingController.php) (method `myBookings` & `cancelBooking`)
- **View:** [resources/views/passenger/bookings.blade.php](file:///d:/shuttlego/resources/views/passenger/bookings.blade.php)

#### Cara Kerja:
- Menampilkan daftar tiket milik pengguna yang sedang login (`user_id = Auth::id()`).
- Menyediakan tab filter tiket: *Semua Tiket*, *Tiket Aktif* (status Dibayar/Menunggu), dan *Riwayat Tiket* (status Selesai/Dibatalkan).
- Fitur **Cetak E-Tiket**: Menggunakan fungsi JavaScript `window.print()` yang sudah diformat rapi untuk dicetak fisik atau disimpan sebagai PDF.
- Fitur **Batalkan Pesanan**: Penumpang dapat membatalkan pesanan yang belum berangkat via `POST /pemesanan/{booking}/cancel`. Status otomatis berubah menjadi `'Dibatalkan'`.

---

### F. API Pengecekan Tiket Cepat

- **Endpoint:** `GET /api/cek-tiket?code=KODE_BOOKING`
- **Controller:** [app/Http/Controllers/BookingController.php](file:///d:/shuttlego/app/Http/Controllers/BookingController.php) (method `checkTicket`)

#### Cara Kerja:
- Pengguna yang belum login dapat memeriksa keaslian tiket dari landing page utama dengan memasukkan kode reservasi (contoh: `SG20251122001`).
- Controller mencari tiket di database via `Booking::where('booking_code', $code)->first()`.
- Jika ditemukan, sistem mengembalikan respon JSON berisi data nama penumpang, nomor kontak, rute, armada, nomor kursi, status pembayaran, dan total tagihan.

---

### G. Admin Dashboard & Visualisasi Chart.js

- **Controller:** [app/Http/Controllers/DashboardController.php](file:///d:/shuttlego/app/Http/Controllers/DashboardController.php) (method `adminDashboard`)
- **View:** [resources/views/admin/dashboard.blade.php](file:///d:/shuttlego/resources/views/admin/dashboard.blade.php)

#### Cara Kerja:
- Mengagregasi metrik bisnis:
  - Total Armada via `Vehicle::count()`
  - Armada Aktif via `Vehicle::where('status', 'Aktif')->count()`
  - Total Jadwal & Total Pesanan via `Booking::count()`
- **Grafik Interaktif Chart.js**: Menggunakan elemen HTML `<canvas id="adminTicketChart">`. Admin dapat menekan tombol *Semester 1* atau *Semester 2* untuk memperbarui grafik tren volume pesanan tiket bulanan secara dinamis.

---

### H. Admin CRUD: Armada Kendaraan, Rute, Jadwal

- **Kendaraan (`VehicleController.php` & `admin/vehicles/index.blade.php`)**:
  - Menyimpan data nomor polisi (plat kendaraan), tipe mobil (*Toyota HiAce Premio, Isuzu Elf, Medium Bus*), kapasitas kursi, fasilitas (AC, WiFi, Reclining), dan status operasional (*Aktif, Tidak Aktif, Dalam Perbaikan*).
- **Rute (`RouteController.php` & `admin/routes/index.blade.php`)**:
  - Mengelola titik asal (pool berangkat), titik tujuan (pool tiba), jarak tempuh kilometer, estimasi durasi waktu, jalur yang dilalui (via Tol), dan harga tiket per kursi.
- **Jadwal Keberangkatan (`ScheduleController.php` & `admin/schedules/index.blade.php`)**:
  - Menghubungkan Rute dan Kendaraan menggunakan relasi foreign key, mengatur tanggal dan jam keberangkatan, serta status ketepatan waktu (*Tepat Waktu, Tertunda, Dibatalkan*).

---

### I. Laporan & Ekspor Data Excel

- **Controller:** [app/Http/Controllers/ReportController.php](file:///d:/shuttlego/app/Http/Controllers/ReportController.php)
- **View:** [resources/views/admin/reports/index.blade.php](file:///d:/shuttlego/resources/views/admin/reports/index.blade.php)

#### Cara Kerja:
- Merekapitulasi seluruh transaksi pemesanan tiket berdasarkan rentang tanggal.
- Menyediakan fungsi `exportExcel(Request $request)` yang menghasilkan berkas dokumen spreadsheet berbasis format CSV/Excel dengan header MIME type `text/csv`, sehingga dapat langsung diunduh dan dibuka di Microsoft Excel atau Google Sheets.

---

### J. Pengaturan Sistem & Gateway

- **Controller:** [app/Http/Controllers/PageController.php](file:///d:/shuttlego/app/Http/Controllers/PageController.php) (method `adminSettings`)
- **View:** [resources/views/admin/settings/index.blade.php](file:///d:/shuttlego/resources/views/admin/settings/index.blade.php)

#### Cara Kerja:
Menyediakan antarmuka multi-tab untuk:
1. **Profil Admin**: Ubah nama, email, nomor HP, dan foto administrator.
2. **Pengaturan Sistem**: Mengatur jam buka operasional (05:00 - 23:00), batas maksimal booking kursi, dan mode pemeliharaan (*maintenance*).
3. **Metode Pembayaran**: Mengaktifkan/menonaktifkan gateway QRIS, Virtual Account BCA, dan VA Mandiri.
4. **Notifikasi**: Preferensi pengiriman tiket via WhatsApp atau Email.
5. **Keamanan**: Pengaturan autentikasi 2 langkah (2FA) dan batas waktu session timeout.

---

## 4. Alur Siklus Hidup Data (Data Lifecycle Overview)

Berikut adalah diagram alir perjalanan data saat seorang penumpang memesan tiket hingga terbit:

```
1. PENUMPANG MELIHAT RUTE
   [GET /rute] ──► Query Rute Populer ──► Menampilkan Rute & Harga Dasar

2. MEMILIH NOMOR KURSI
   [GET /booking/pilih-kursi/{route}] ──► Cek Kursi Terisi ──► Pilih Kursi 1A & 1B

3. HALAMAN RINGKASAN & KLAIM DISKON
   [POST /booking/ringkasan]
   ├── Subtotal = 2 kursi x Rp 150.000 = Rp 300.000
   ├── User ketik "DISKONHEMAT" ──► [AJAX POST /api/apply-promo]
   ├── Server validasi promo ──► Diskon = Rp 60.000 (20%)
   └── Tampilan update seketika: Total Bayar = Rp 240.000

4. PROSES SUBMIT & VALIDASI ULANG
   [POST /booking/process]
   ├── Server verifikasi ulang promo & hitung ulang total
   ├── Generate Kode Reservasi Unik: "SG2026xxxxxx"
   └── Simpan record ke tabel 'bookings' (Status: 'Menunggu')

5. PEMBAYARAN QRIS
   [GET /booking/bayar/{id}] ──► Scan QR Code / Klik Bayar Instan
   └── [POST /booking/bayar/{id}/confirm] ──► Status berubah menjadi 'Dibayar'

6. PENERBITAN TIKET
   [GET /pemesanan] ──► E-Tiket Aktif Terbit ──► Dapat Dicetak Fisik (Print)
```

---

## 5. Tanya Jawab (Q&A) Kisi-Kisi Ujian / Sidang PSAS

Berikut adalah pertanyaan yang sering diajukan oleh guru/penguji saat presentasi dan panduan jawabannya:

### Q1: Dimana letak kode untuk menghitung diskon dan bagaimana rumus perhitungannya?
**Jawaban:**  
> "Kode perhitungan diskon terletak pada file `app/Models/Promo.php` di dalam method `calculateDiscount(int $subtotal)`.  
> Rumusnya memeriksa tipe diskon: jika tipenya *percentage* (persentase), rumusnya adalah `round(($this->discount_value / 100) * $subtotal)`. Kemudian sistem memeriksa apakah ada batasan `max_discount` (batas maksimal potongan). Jika potongan melebihi batas, nilai diskon akan dipangkas sesuai batas maksimal tersebut.  
> Selain itu, terdapat verifikasi ulang pada controller `app/Http/Controllers/BookingController.php` di dalam method `processBooking()` untuk memastikan harga yang disimpan ke database aman dari manipulasi di browser pengguna."

---

### Q2: Bagaimana cara antarmuka web menerapkan diskon tanpa merefresh halaman?
**Jawaban:**  
> "Fitur tersebut menggunakan teknologi **AJAX (Asynchronous JavaScript and XML)** dengan fungsi `fetch()` bawaan JavaScript yang berada di baris skrip pada file `resources/views/passenger/booking_summary.blade.php`.  
> Saat tombol *Terapkan* ditekan, fungsi JavaScript mengirimkan HTTP POST membawa kode promo dan subtotal ke endpoint `/api/apply-promo`. Controller mengembalikan data dalam format JSON. Jika berhasil, JavaScript langsung mengubah teks HTML pada elemen `#discount_display` dan `#total_display` secara real-time tanpa perlu me-reload seluruh halaman web."

---

### Q3: Mengapa tabel `bookings` menyimpan kolom `subtotal`, `discount_code`, dan `discount_amount` secara terpisah?
**Jawaban:**  
> "Hal ini menerapkan prinsip auditabilitas data transaksi (*Transaction History Audit Trail*). Jika di masa mendatang kode promo tersebut dihapus atau diubah besaran persentasenya oleh admin, data riwayat transaksi tiket yang sudah dibeli di masa lalu tidak akan rusak atau berubah nilainya, karena nilai potongan dan kode kupon yang digunakan pada saat transaksi terjadi sudah tersimpan permanen di record pemesanan tersebut."

---

### Q4: Bagaimana cara middleware melindungi halaman dashboard admin agar tidak bisa diakses penumpang biasa?
**Jawaban:**  
> "Melalui middleware `AdminMiddleware.php` yang dipasang pada grup route prefix `admin` di file `routes/web.php`. Middleware ini bertindak sebagai gerbang pengecekan: ketika ada permintaan ke halaman admin, middleware memeriksa `Auth::user()->role`. Jika role bukan `admin`, sistem langsung menghentikan request dengan fungsi `abort(403, 'Akses Ditolak')`."

---

### Q5: Database apa yang digunakan dalam project ini dan bagaimana jika ingin dipindah ke MySQL?
**Jawaban:**  
> "Aplikasi ini menggunakan SQLite secara bawaan (`database/database.sqlite`) agar sangat portabel dan siap dijalankan di laptop mana pun tanpa perlu menyalakan Apache/MySQL di XAMPP.  
> Namun, karena Laravel menggunakan abstraksi basis data berbasis Eloquent ORM dan Migration, jika ingin beralih ke MySQL, kita hanya perlu mengubah konfigurasi `DB_CONNECTION=mysql` pada file `.env` dan menyalakan MySQL, kemudian menjalankan `php artisan migrate --seed` tanpa perlu mengubah satupun kode program aplikasi."

---
*Materi pembelajaran ini disusun secara lengkap dan sistematis untuk mendukung penguasaan kompetensi Rekayasa Perangkat Lunak (PPLG).*
