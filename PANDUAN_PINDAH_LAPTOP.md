# Panduan Lengkap Cara Memindahkan Project ShuttleGO ke Laptop Lain

Panduan ini disusun khusus untuk mempermudah Anda memindahkan project **ShuttleGO** ke laptop teman, laptop guru penguji, atau laptop baru agar dapat langsung berjalan lancar 100% tanpa kendala saat presentasi tugas PSAS.

---

## 📋 Daftar Isi
1. [Prasyarat di Laptop Baru (Wajib Diinstal Dulu)](#1-prasyarat-di-laptop-baru-wajib-diinstal-dulu)
2. [Metode 1: Pindah Menggunakan Flashdisk / Google Drive / ZIP (Paling Cepat & Mudah)](#2-metode-1-pindah-menggunakan-flashdisk--zip-paling-direkomendasikan)
3. [Metode 2: Pindah Menggunakan Git / GitHub](#3-metode-2-pindah-menggunakan-git--github)
4. [Langkah Konfigurasi & Menjalankan Aplikasi](#4-langkah-konfigurasi--menjalankan-aplikasi)
5. [Keuntungan Database SQLite & Cara Ganti ke MySQL (Jika Diminta Guru)](#5-keuntungan-database-sqlite--opsi-mysql)
6. [Solusi Mengatasi Masalah (Troubleshooting Error Umum)](#6-solusi-mengatasi-masalah-troubleshooting-error-umum)
7. [Checklist Akhir Sebelum Presentasi di Depan Guru](#7-checklist-akhir-sebelum-presentasi-di-depan-guru)

---

## 1. Prasyarat di Laptop Baru (Wajib Diinstal Dulu)

Sebelum membuka project di laptop baru, pastikan laptop tujuan sudah memiliki perangkat lunak berikut:

1. **PHP (Minimal Versi 8.2 ke atas)**
   - Cara cek di Terminal/CMD:
     ```bash
     php -v
     ```
   - Jika belum ada, Anda bisa menginstal **XAMPP versi terbaru** (yang sudah menyertakan PHP 8.2+) atau mengunduh PHP mandiri dari [windows.php.net](https://windows.php.net).
2. **Composer (PHP Dependency Manager)**
   - Cara cek di Terminal/CMD:
     ```bash
     composer -v
     ```
   - Jika belum ada, unduh dan install dari [getcomposer.org](https://getcomposer.org/Composer-Setup.exe).
3. **Web Browser Modern** (Google Chrome, Microsoft Edge, atau Mozilla Firefox).
4. **Code Editor** (Visual Studio Code — opsional namun sangat direkomendasikan).

---

## 2. Metode 1: Pindah Menggunakan Flashdisk / ZIP (Paling Direkomendasikan)

Metode ini paling praktis dan tidak membutuhkan koneksi internet untuk mengunduh ulang dependensi jika Anda menyertakan folder `vendor`.

### Langkah-langkah:
1. **Di Laptop Asal:**
   - Masuk ke folder project `d:\shuttlego`.
   - **Trik Cepat (Bawa Folder Vendor):** Jika laptop baru tidak memiliki koneksi internet yang kencang, **sertakan folder `vendor/`** ke dalam Flashdisk atau arsip ZIP. Ini membuat project langsung bisa jalan tanpa harus `composer install`.
   - Salin seluruh folder `shuttlego` ke dalam Flashdisk, atau klik kanan folder `shuttlego` $\rightarrow$ **Compress to ZIP file**.
2. **Di Laptop Baru:**
   - Tancapkan Flashdisk, lalu ekstrak / salin folder `shuttlego` ke lokasi yang diinginkan, misalnya di `C:\shuttlego` atau `D:\shuttlego`.

---

## 3. Metode 2: Pindah Menggunakan Git / GitHub

Jika Anda terbiasa menggunakan Git:
1. **Di Laptop Baru**, buka Terminal/Git Bash:
   ```bash
   git clone <URL_REPOSITORY_ANDA>
   cd shuttlego
   ```
2. Jalankan instalasi dependensi:
   ```bash
   composer install
   ```

---

## 4. Langkah Konfigurasi & Menjalankan Aplikasi

Setelah folder project berada di laptop baru, buka **Command Prompt (CMD)** atau **PowerShell**, lalu ikuti urutan perintah berikut:

### Langkah 1: Masuk ke Direktori Project
```bash
cd D:\shuttlego
```
*(Sesuaikan huruf drive dan letak folder Anda).*

---

### Langkah 2: Install Dependensi Composer (Jika Belum Ada Folder `vendor`)
Jika saat meng-copy Anda **tidak** menyertakan folder `vendor`, jalankan:
```bash
composer install
```
> *Jika folder `vendor` sudah ikut ter-copy dari laptop lama, lewati langkah ini.*

---

### Langkah 3: Siapkan File Konfigurasi `.env`
Di dalam project Laravel, file `.env` mengatur konfigurasi lokal.
1. Cek apakah file `.env` sudah ada. Jika belum ada, copy dari file contoh `.env.example`:
   - Di Windows (CMD / PowerShell):
     ```bash
     copy .env.example .env
     ```
2. Generate Application Key (Kunci Enkripsi Aplikasi):
   ```bash
   php artisan key:generate
   ```
   *Perintah ini akan mengisi nilai `APP_KEY` pada file `.env` secara otomatis.*

---

### Langkah 4: Siapkan Database & Jalankan Seeder
Project **ShuttleGO** secara default menggunakan **SQLite**. Ini adalah keunggulan besar karena Anda **tidak perlu menyalakan Apache/MySQL di XAMPP**!

1. Pastikan file database SQLite ada di `database/database.sqlite`. Jika belum ada, buat file kosong:
   - Di PowerShell:
     ```powershell
     New-Item -ItemType File -Path database\database.sqlite -Force
     ```
   - Atau di CMD:
     ```cmd
     type nul > database\database.sqlite
     ```
2. Jalankan perintah migrasi dan isi data awal otomatis (Seeder):
   ```bash
   php artisan migrate:fresh --seed
   ```
   *Perintah ini akan membuat semua tabel (users, vehicles, routes, schedules, promos, bookings) dan langsung mengisikan akun admin, akun penumpang, rute bus, armada, serta kode promo diskon.*

---

### Langkah 5: Jalankan Server Lokal Laravel
Ketik perintah:
```bash
php artisan serve
```
Output terminal akan menampilkan:
```
INFO  Server running on [http://127.0.0.1:8000].
Press Ctrl+C to stop the server.
```

---

### Langkah 6: Buka Aplikasi di Browser
Buka Google Chrome atau Edge, lalu akses alamat:
👉 **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

Silakan login menggunakan akun berikut untuk demo:
- **Akun Admin:** Email: `admin@shuttlego.id` | Password: `password`
- **Akun Penumpang:** Email: `farah@gmail.com` | Password: `password`

---

## 5. Keuntungan Database SQLite & Opsi MySQL

### Mengapa Menggunakan SQLite Sangat Menguntungkan Saat Ujian/Presentasi?
- **Zero Configuration**: Tidak perlu repot menyalakan MySQL service di XAMPP, tidak perlu membuka `localhost/phpmyadmin`, dan tidak perlu membuat database manual.
- **Portabilitas Tinggi**: Seluruh database tersimpan dalam satu file tunggal di `database/database.sqlite`.

### Bagaimana Jika Guru Penguji Wajib Menggunakan MySQL (XAMPP)?
Tenang! Anda dapat beralih ke MySQL dalam waktu 1 menit tanpa mengubah satu baris pun kode PHP:
1. Buka aplikasi **XAMPP Control Panel**, lalu klik **Start** pada modul **Apache** dan **MySQL**.
2. Buka browser ke `http://localhost/phpmyadmin`, lalu buat database baru bernama `shuttlego`.
3. Buka file `.env` di folder project, cari baris berikut:
   ```ini
   DB_CONNECTION=sqlite
   ```
   Ubah menjadi:
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=shuttlego
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Jalankan migrasi di terminal:
   ```bash
   php artisan migrate:fresh --seed
   ```
   *Selesai! Seluruh data otomatis berpindah dan tersimpan di MySQL phpMyAdmin Anda.*

---

## 6. Solusi Mengatasi Masalah (Troubleshooting Error Umum)

Berikut adalah beberapa kendala yang terkadang muncul di laptop baru dan cara mengatasinya seketika:

### 1. Error: `could not find driver (SQLSTATE[HY000])`
- **Penyebab:** Ekstensi SQLite pada PHP di laptop baru belum diaktifkan.
- **Solusi:**
  1. Buka file konfigurasi `php.ini` (jika pakai XAMPP, klik tombol **Config** di baris Apache $\rightarrow$ pilih **PHP (php.ini)**).
  2. Cari baris berikut (gunakan Ctrl+F):
     ```ini
     ;extension=pdo_sqlite
     ;extension=sqlite3
     ```
  3. Hapus tanda titik koma (`;`) di depan baris tersebut agar menjadi:
     ```ini
     extension=pdo_sqlite
     extension=sqlite3
     ```
  4. Simpan file `php.ini`, lalu restart terminal dan coba kembali jalankan `php artisan migrate:fresh --seed`.

---

### 2. Error: `No application encryption key has been specified`
- **Penyebab:** Nilai `APP_KEY` di file `.env` masih kosong.
- **Solusi:**
  Jalankan perintah ini di terminal:
  ```bash
  php artisan key:generate
  ```

---

### 3. Error: `Failed to listen on 127.0.0.1:8000 (reason: ...)`
- **Penyebab:** Port `8000` sedang dipakai oleh aplikasi lain di laptop tersebut.
- **Solusi:**
  Jalankan Laravel di port lain, misalnya port `8080`:
  ```bash
  php artisan serve --port=8080
  ```
  Lalu buka di browser alamat: `http://127.0.0.1:8080`.

---

### 4. Error: `Target class [AuthController] does not exist` atau Cache Bermasalah
- **Solusi:**
  Bersihkan seluruh cache aplikasi Laravel dengan perintah satu baris berikut:
  ```bash
  php artisan optimize:clear
  ```

---

### 5. Tampilan Tailwind / Gambar Tidak Muncul saat Tanpa Internet
- **Solusi:**
  Template menggunakan Tailwind CSS via CDN resmi. Jika presentasi dilakukan di ruangan yang sama sekali **tanpa koneksi internet (offline murni)**, hubungkan laptop sebentar ke **Hotspot HP** Anda agar CDN stylesheet termuat, lalu halaman akan ter-cache di browser secara otomatis.

---

## 7. Checklist Akhir Sebelum Presentasi di Depan Guru

Sebelum maju ke meja penguji atau layar proyektor, pastikan:

- [x] Perintah `php artisan serve` sudah berjalan di terminal dan tidak ditutup.
- [x] Tab browser sudah membuka alamat `http://127.0.0.1:8000`.
- [x] Coba login sekali menggunakan akun admin (`admin@shuttlego.id` / `password`).
- [x] Coba simulasi pesan tiket dan terapkan kode promo `DISKONHEMAT` atau `GOFIRST20` untuk memastikan potongan harga 20% langsung muncul.
- [x] Siapkan file [MATERI_PEMBELAJARAN.md](file:///d:/shuttlego/MATERI_PEMBELAJARAN.md) sebagai panduan jika guru menanyakan detail baris kode.

Selamat mempresentasikan tugas project PSAS Anda! Semoga mendapatkan nilai terbaik! 🎉
