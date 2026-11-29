# ShuttleGO — Sistem Pemesanan Tiket & Manajemen Operasional Shuttle Bus

[![Laravel](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)](https://php.net)
[![Database](https://img.shields.io/badge/Database-SQLite%20%2F%20MySQL-orange.svg)](https://sqlite.org)
[![Tailwind CSS](https://img.shields.io/badge/TailwindCSS-v3.4-38bdf8.svg)](https://tailwindcss.com)
[![Project](https://img.shields.io/badge/Project-PSAS%20MK--3%20PPLG-emerald.svg)]()

> **ShuttleGO** adalah aplikasi web berbasis framework **Laravel** yang dirancang sebagai solusi digital terpadu untuk reservasi tiket transportasi shuttle antarkota (Purwokerto Hub, Jakarta, Bandung, Yogyakarta, Semarang, Surabaya, Malang) dilengkapi sistem **Kupon & Diskon Otomatis**, **Autentikasi Multi-Role**, **Pemilihan Kursi Interaktif**, **Pembayaran QRIS Standar Bank Indonesia**, serta **Admin Control Dashboard (CRUD Lengkap)**.

---

## 📋 Daftar Isi
1. [Tentang Project & Spesifikasi Tugas](#-tentang-project--spesifikasi-tugas)
2. [Fitur Utama Aplikasi](#-fitur-utama-aplikasi)
3. [Fitur Kupon & Diskon (Promo System)](#-fitur-kupon--diskon-promo-system)
4. [Akun Demo & Hak Akses](#-akun-demo--hak-akses)
5. [Prasyarat Sistem](#-prasyarat-sistem)
6. [Panduan Instalasi & Menjalankan di Komputer Lokal](#-panduan-instalasi--menjalankan-di-komputer-lokal)
7. [Struktur Direktori Project](#-struktur-direktori-project)
8. [Dokumentasi Tambahan](#-dokumentasi-tambahan)

---

## 🎯 Tentang Project & Spesifikasi Tugas

Project ini dikembangkan untuk memenuhi ketentuan **Tugas Project PSAS Mata Pelajaran MK-3 (Pemrograman Web) Kelas XI PPLG**, mencakup:
- **Autentikasi Pengguna**: Login, Register, Logout, serta Middleware Proteksi Role (`admin` dan `passenger`).
- **Admin Dashboard**: Visualisasi statistik armada, total jadwal keberangkatan, total pemesanan, grafik tren bulanan menggunakan Chart.js.
- **CRUD (Create, Read, Update, Delete)**: Terhubung ke basis data pada tabel Kendaraan, Rute, Jadwal Keberangkatan, Pemesanan, serta Promo & Diskon Khusus.
- **Arsitektur MVC (Model-View-Controller)**: Pemisahan logika bisnis yang rapi menggunakan fitur bawaan Laravel (Routing, Controller, Eloquent Model, Migration, Seeder, dan Blade Templating).

---

## 🚀 Fitur Utama Aplikasi

### 1. Sisi Penumpang (Passenger Portal)
- **Halaman Utama (Landing Page)**: Hero banner interaktif, pencarian rute cepat, promo pengguna baru, dan statistik keunggulan armada.
- **Katalog Rute & Jadwal**: Filter rute berdasarkan wilayah (Jawa Barat & DKI, Jawa Tengah, D.I. Yogyakarta, Jawa Timur), serta pengurutan berdasarkan harga termurah, terpopuler, dan durasi tercepat.
- **Pemilihan Kursi Interaktif (Seat Selection)**: Tampilan visual tata letak kabin Toyota HiAce Premio / Medium Bus, status kursi tersedia vs terisi, pemilihan kursi real-time (maks. 4 kursi per pesanan).
- **Ringkasan Pemesanan (Booking Summary)**: Rincian keberangkatan, titik jemput/turun, data nama penumpang tiap nomor kursi, klaim voucher promo diskon, serta kalkulasi otomatis rincian biaya.
- **Pembayaran QRIS Mandiri**: Generate kode pembayaran QRIS Bank Indonesia instan dengan timer batas waktu 15 menit, panduan pembayaran dompet digital (GoPay, OVO, ShopeePay, DANA, BCA, Mandiri), dan tombol simulasi bayar instan.
- **E-Tiket & Riwayat Pesanan**: Melihat e-tiket digital aktif lengkap dengan kode reservasi unik (contoh: `SG20251122001`), cetak tiket via browser print, serta pembatalan tiket mandiri.
- **Cek Status Tiket Cepat (API)**: Pengecekan keabsahan kode reservasi tiket langsung dari halaman muka tanpa harus login terlebih dahulu.

### 2. Sisi Administrator (Admin Control System)
- **Dashboard Operasional**: Ringkasan Total Armada (Aktif/Perbaikan), Total Jadwal Harian, Total Pesanan, Total Pendapatan, dan Grafik Interaktif Reservasi (Chart.js Semester 1 vs 2).
- **Kelola Kendaraan (CRUD)**: Kelola armada travel eksekutif (kapasitas standar 15 kursi), nomor polisi, tipe kendaraan, status aktif/bengkel, dan fasilitas armada.
- **Kelola Rute & Tujuan Perjalanan (CRUD)**: Tambah rute baru, edit jarak tempuh, durasi perjalanan, via tol, tujuan perjalanan, dan kategori wilayah.
- **Kelola Titik Jemput Tetap (CRUD)**: Kelola lokasi penjemputan resmi mitra travel (nama titik kumpul, kota, alamat lengkap, waktu standby armada, dan toggle status aktif).
- **Kelola Jadwal Keberangkatan (CRUD)**: Penjadwalan unit armada 15 kursi, penugasan sopir (driver), tanggal, jam keberangkatan, dan status perjalanan (*Tepat Waktu / Dalam Perjalanan / Selesai / Tertunda*).
- **Kelola Tarif Perjalanan (CRUD)**: Pengaturan tarif dasar tiket per kursi untuk seluruh koridor rute perjalanan.
- **Memantau Ketersediaan 15 Kursi (Visual Cabin)**: Pemantauan denah visual 15 kursi per jadwal keberangkatan secara real-time, status kursi kosong/terisi, nama penumpang, kode booking, dan titik jemput.
- **Kelola Pemesanan Tiket**: Memantau daftar seluruh transaksi masuk, rincian kursi, diskon yang dipakai, titik jemput, filter status (*Dibayar, Menunggu, Selesai, Dibatalkan*), serta pembaruan status manual.
- **Laporan & Ekspor Data**: Rekapitulasi laporan operasional dan ekspor format CSV/Excel untuk pelaporan keuangan.
- **Pengaturan Sistem**: Konfigurasi jam operasional shuttle, toleransi keterlambatan, gerbang pembayaran, dan keamanan 2FA.

### 3. Sisi Pengemudi (Driver Partner Portal)
- **Login Khusus Driver**: Autentikasi pengemudi mitra travel dan diarahkan langsung ke portal driver (`/driver`).
- **Melihat Jadwal Perjalanan**: Daftar trip keberangkatan yang ditugaskan, informasi armada 15 kursi, waktu dan tanggal perjalanan, serta status trip (*Tepat Waktu / Dalam Perjalanan / Selesai*).
- **Melihat Informasi Titik Jemput**: Informasi lengkap seluruh titik penjemputan resmi mitra travel, alamat detail, waktu standby armada, dan jumlah penumpang di setiap titik.
- **Melihat Manifes Penumpang**: Daftar nama seluruh penumpang yang telah memesan tiket, nomor kursi (1-15), kontak WhatsApp (direct link), status pembayaran (Lunas), dan tombol konfirmasi kehadiran (*Boarding Check-in*).

---

## 🏷️ Fitur Kupon & Diskon (Promo System)

Fitur diskon dirancang mengikuti acuan dokumen **Ver Desktop.pdf** dan **Bagian Pengaturan.pdf**.

### Kode Promo Bawaan yang Siap Digunakan:
| Kode Voucher | Judul Promo | Tipe Diskon | Nilai Potongan | Syarat Min. Belanja | Maks. Diskon |
| :--- | :--- | :---: | :---: | :---: | :---: |
| **`DISKONHEMAT`** | Promosi Pengguna Baru | Persentase | **20% OFF** | Rp 100.000 | Rp 60.000 |
| **`GOFIRST20`** | Promo Pengguna Baru (GoFirst) | Persentase | **20% OFF** | Rp 80.000 | Rp 60.000 |
| **`SHUTTLEAYO`** | Promo Spesial Rute Baru | Persentase | **20% OFF** | Rp 80.000 | Rp 60.000 |
| **`WEEKEND25`** | Weekend Deal Hemat | Persentase | **25% OFF** | Rp 120.000 | Rp 75.000 |
| **`MUDIKHEMAT`** | Flash Sale Rute Mudik | Nominal Tetap | **Rp 50.000** | Rp 150.000 | Tanpa batas |

### Cara Kerja Sistem Diskon:
1. **Frontend (Input & Interaktivitas)**: Pengguna mengetik kode voucher di halaman Ringkasan Pemesanan atau mengklik salah satu tombol promo yang tersedia.
2. **AJAX API Verification (`POST /api/apply-promo`)**: Kode dikirim ke backend tanpa refresh halaman. Controller mengecek keberadaan kode, status aktif, dan syarat minimal pembelian.
3. **Kalkulasi & Tampilan Real-time**: Jika valid, rincian biaya menampilkan baris **PROMO** berwarna hijau dengan nominal potongan (misal: `- Rp 60.000`) dan total pembayaran otomatis berkurang (contoh: dari Rp 300.000 menjadi Rp 240.000).
4. **Proteksi Server-Side (`processBooking`)**: Saat formulir disubmit, backend memvalidasi ulang kode promo sebelum data disimpan ke tabel `bookings` untuk mencegah manipulasi data harga di sisi client.
5. **Transparansi Transaksi**: Potongan diskon dan kode kupon tersimpan permanen di database dan ditampilkan pada rincian QRIS, e-tiket riwayat pesanan, serta tabel admin pemesanan.

---

## 👥 Akun Demo & Hak Akses

Aplikasi sudah dilengkapi seeder akun untuk pengujian:

| Role | Email Login | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@shuttlego.id` | `password` | Mengakses seluruh panel admin (`/admin`) dan semua fitur CRUD |
| **Driver (Pengemudi)** | `driver@shuttlego.id` | `password` | Mengakses portal driver (`/driver`), jadwal trip, titik jemput & manifes penumpang |
| **Penumpang (Passenger)** | `farah@gmail.com` | `password` | Akun penumpang utama (Gold Tier, terdapat riwayat tiket aktif) |
| **Penumpang 2** | `andi@gmail.com` | `password` | Akun penumpang alternatif untuk simulasi pemesanan baru |

---

## 💻 Prasyarat Sistem
- **PHP**: Versi **8.2** atau lebih tinggi
- **Ekstensi PHP Wajib**: `pdo_sqlite` (atau `pdo_mysql` jika menggunakan MySQL), `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`
- **Composer**: Dependency Manager untuk PHP (Versi 2.x)
- **Web Browser**: Google Chrome, Microsoft Edge, Firefox, atau browser modern lainnya

---

## 🛠️ Panduan Instalasi & Menjalankan di Komputer Lokal

Ikuti langkah-langkah di bawah ini untuk menjalankan project pertama kali di laptop Anda:

### 1. Buka Terminal / PowerShell di Folder Project
Pastikan terminal berada di direktori project:
```bash
cd d:\shuttlego
```

### 2. Install Dependensi PHP (Composer)
*(Jika folder `vendor/` belum ada)*
```bash
composer install
```

### 3. Konfigurasi File Lingkungan (`.env`)
Salin file `.env.example` ke `.env` (jika belum ada) dan generate Application Key:
```bash
copy .env.example .env
php artisan key:generate
```

> **Catatan Database (SQLite Default):**  
> Secara bawaan, project ini menggunakan SQLite (`database/database.sqlite`) sehingga **tidak memerlukan XAMPP/MySQL aktif**. Anda bisa langsung menjalankan migrasi tanpa perlu konfigurasi tambahan.

### 4. Jalankan Migrasi & Seeder Database
Jalankan perintah ini untuk membuat seluruh tabel dan mengisi data awal (akun, armada, rute, jadwal, pemesanan, dan promo diskon):
```bash
php artisan migrate:fresh --seed
```

### 5. Jalankan Web Server Laravel
```bash
php artisan serve
```
Setelah server berjalan, buka peramban web dan akses URL:
```
http://127.0.0.1:8000
```

---

## 📂 Struktur Direktori Project

```text
shuttlego/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php       # Autentikasi Login, Register, Logout
│   │   │   ├── BookingController.php    # Alur Booking, Kursi, Diskon Promo, QRIS
│   │   │   ├── DashboardController.php  # Dashboard Penumpang & Admin
│   │   │   ├── PageController.php       # Landing page, Tentang, Bantuan, Profil
│   │   │   ├── PromoController.php      # CRUD Kelola Promo & Diskon (Admin)
│   │   │   ├── ReportController.php     # Laporan & Ekspor Excel
│   │   │   ├── RouteController.php      # CRUD Rute Perjalanan (Admin)
│   │   │   ├── ScheduleController.php   # CRUD Jadwal Keberangkatan (Admin)
│   │   │   └── VehicleController.php    # CRUD Armada Kendaraan (Admin)
│   │   └── Middleware/
│   │       └── AdminMiddleware.php      # Proteksi Hak Akses Administrator
│   └── Models/
│       ├── Booking.php                  # Model Pemesanan & Kolom Diskon
│       ├── Promo.php                    # Model Promo & Formula Perhitungan Diskon
│       ├── Route.php                    # Model Rute Shuttle
│       ├── Schedule.php                 # Model Jadwal Keberangkatan
│       ├── User.php                     # Model Pengguna & Role
│       └── Vehicle.php                  # Model Unit Kendaraan Armada
├── database/
│   ├── migrations/                      # Skema Tabel Basis Data
│   │   ├── ..._create_users_table.php
│   │   ├── ..._create_vehicles_table.php
│   │   ├── ..._create_routes_table.php
│   │   ├── ..._create_schedules_table.php
│   │   ├── ..._create_bookings_table.php
│   │   ├── ..._create_promos_table.php
│   │   └── ..._add_discount_to_bookings_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php           # Seeder Master Data Awal
│       └── PromoSeeder.php              # Seeder Kode Promo Bawaan
├── resources/
│   └── views/
│       ├── admin/                       # Halaman Panel Administrator (CRUD)
│       │   ├── dashboard.blade.php
│       │   ├── bookings/index.blade.php
│       │   ├── pickup_points/index.blade.php # Antarmuka Kelola Titik Jemput
│       │   ├── promos/index.blade.php   # Antarmuka Kelola Promo
│       │   ├── routes/index.blade.php   # Antarmuka Kelola Rute & Tarif
│       │   ├── schedules/index.blade.php# Antarmuka Kelola Jadwal & Penugasan Driver
│       │   ├── seats/index.blade.php    # Monitoring 15 Kursi Kendaraan
│       │   ├── settings/index.blade.php
│       │   └── vehicles/index.blade.php # Antarmuka Kelola Armada 15 Kursi
│       ├── auth/                        # Halaman Login & Register
│       ├── driver/                      # Portal Pengemudi (Driver)
│       │   ├── dashboard.blade.php      # Beranda Tugas Pengemudi
│       │   ├── schedules.blade.php      # Daftar Trip & Status Perjalanan
│       │   └── schedule_detail.blade.php# Info Titik Jemput & Manifes Penumpang
│       ├── layouts/                     # Master Layout (App, Admin, Driver, Guest)
│       └── passenger/                   # Halaman Pengguna / Penumpang
│           ├── booking_summary.blade.php# Ringkasan Booking & Terapkan Voucher
│           ├── bookings.blade.php       # Riwayat & Cetak E-Tiket
│           ├── dashboard.blade.php      # Dashboard & Banner Promo
│           ├── payment_qris.blade.php   # Pembayaran QRIS & Rincian Diskon
│           ├── routes.blade.php         # Katalog Rute & Kupon Promo
│           └── seat_selection.blade.php # Pemilihan Kursi
├── routes/
│   └── web.php                          # Deklarasi Seluruh URL & Endpoint API
└── README.md
```

---

## 🌟 10. Keunggulan Produk
1. **Praktis**: Pengguna dapat melakukan pemesanan tiket secara online tanpa harus datang langsung ke tempat travel.
2. **Terfokus**: Sistem hanya melayani satu mitra travel sehingga pengelolaan layanan lebih terarah.
3. **Terorganisir**: Titik jemput telah ditentukan sehingga informasi penjemputan lebih jelas.
4. **Informatif**: Pengguna dapat melihat jadwal, tujuan, dan biaya perjalanan.
5. **Transparan**: Ketersediaan kursi dapat diketahui sebelum melakukan pemesanan.
6. **Efisien**: Kapasitas kendaraan sebanyak 15 kursi dapat dipantau melalui sistem.

---

## 🎨 11. Identitas Visual
- **Warna Utama**: Navy Blue (`#0B132B`, `#1E3A8A`) dan Biru (`#2563EB`).
- **Warna Pendukung**: Putih (`#FFFFFF`) dan Abu-abu Muda (`#F8FAFC`).
- **Gaya Desain**: Modern, minimalis, profesional, dan mudah digunakan.
- **Logo**: Menggabungkan simbol kendaraan travel dengan elemen perjalanan atau arah panah dinamis.
- **Tipografi**: Menggunakan jenis huruf modern yang jelas dan mudah dibaca (**Plus Jakarta Sans**).

---

## 🎯 12. Visi Produk
> *"Menjadi platform pemesanan tiket travel online yang memberikan kemudahan, kenyamanan, dan informasi perjalanan yang jelas melalui layanan satu mitra travel."*

---

## 🚀 13. Misi Produk
1. Menyediakan layanan pemesanan tiket travel secara online.
2. Memberikan informasi jadwal dan tujuan perjalanan secara jelas.
3. Menyediakan sistem pemilihan titik jemput yang telah ditentukan.
4. Mempermudah proses pemesanan dan pengelolaan ketersediaan kursi.
5. Mengembangkan sistem pemesanan yang praktis dan terorganisir.
6. Membantu meningkatkan kualitas pelayanan mitra travel melalui teknologi digital.

---

## 📚 Dokumentasi Tambahan

Untuk materi pembelajaran lengkap dan panduan migrasi laptop, silakan baca berkas berikut:
- 📖 [MATERI_PEMBELAJARAN.md](file:///d:/shuttlego/MATERI_PEMBELAJARAN.md) — Bedah tuntas struktur kode, alur logika fitur diskon dari database hingga antarmuka, serta penjelasan menyeluruh seluruh modul aplikasi.
- 💻 [PANDUAN_PINDAH_LAPTOP.md](file:///d:/shuttlego/PANDUAN_PINDAH_LAPTOP.md) — Panduan praktis langkah demi langkah memindahkan dan menjalankan project ini di komputer/laptop penguji tanpa kendala.

---
*Dibuat dengan dedikasi untuk Tugas Project PSAS MK-3 Pemrograman Web — Kelas XI PPLG.*
#   s h u t t l e g o  
 #   s h u t t l e g o  
 