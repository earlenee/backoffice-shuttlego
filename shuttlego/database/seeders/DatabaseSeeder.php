<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\Booking;
use App\Models\Promo;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Operasional',
            'email' => 'admin@shuttlego.id',
            'phone' => '+62 811-9988-7766',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'membership_tier' => 'Dispatcher Desk',
            'points' => 0,
            'avatar_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80',
        ]);

        $passenger = User::create([
            'name' => 'Farah Salsabila',
            'email' => 'farah@gmail.com',
            'phone' => '+62 812-3456-7890',
            'password' => Hash::make('password'),
            'role' => 'passenger',
            'membership_tier' => 'Gold Tier',
            'points' => 1450,
            'avatar_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&auto=format&fit=crop&q=80',
        ]);

        $passenger2 = User::create([
            'name' => 'Andi Pratama',
            'email' => 'andi@gmail.com',
            'phone' => '+62 812-9876-5432',
            'password' => Hash::make('password'),
            'role' => 'passenger',
            'membership_tier' => 'Gold Tier',
            'points' => 500,
            'avatar_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80',
        ]);

        $vehiclesData = [
            ['plate_number' => 'B 1234 KZ', 'type' => 'Medium Bus', 'capacity' => 30, 'status' => 'Aktif', 'facility' => ['Full AC', 'Reclining Seat', 'USB Port']],
            ['plate_number' => 'B 5678 PQ', 'type' => 'Big Bus', 'capacity' => 45, 'status' => 'Aktif', 'facility' => ['Full AC', 'Toilet', 'Reclining Seat', 'Free WiFi']],
            ['plate_number' => 'B 9101 LM', 'type' => 'Medium Bus', 'capacity' => 30, 'status' => 'Aktif', 'facility' => ['Full AC', 'Reclining Seat', 'USB Port']],
            ['plate_number' => 'B 1122 NV', 'type' => 'Big Bus', 'capacity' => 45, 'status' => 'Tidak Aktif', 'facility' => ['Full AC', 'Toilet', 'Reclining Seat']],
            ['plate_number' => 'B 3344 TR', 'type' => 'Medium Bus', 'capacity' => 30, 'status' => 'Aktif', 'facility' => ['Full AC', 'Reclining Seat', 'USB Port']],
            ['plate_number' => 'R 7788 AB', 'type' => 'Toyota HiAce Premio', 'capacity' => 10, 'status' => 'Aktif', 'facility' => ['Captain Seat', 'Free WiFi', 'USB Type-C', 'Air Mineral']],
            ['plate_number' => 'R 1290 CD', 'type' => 'Toyota HiAce Premio', 'capacity' => 10, 'status' => 'Aktif', 'facility' => ['Captain Seat', 'Free WiFi', 'USB Type-C', 'Air Mineral']],
            ['plate_number' => 'B 8899 KJ', 'type' => 'Isuzu Elf Executive', 'capacity' => 14, 'status' => 'Aktif', 'facility' => ['Full AC', 'Snack & Mineral', 'Reclining Seat']],
            ['plate_number' => 'D 4455 XY', 'type' => 'Toyota HiAce Commuter', 'capacity' => 12, 'status' => 'Aktif', 'facility' => ['Full AC', 'USB Port', 'Bagasi Lega']],
            ['plate_number' => 'H 9988 ZK', 'type' => 'Toyota HiAce Commuter', 'capacity' => 12, 'status' => 'Dalam Perbaikan', 'facility' => ['Full AC', 'Reclining Seat']],
            ['plate_number' => 'L 1234 PO', 'type' => 'Sleeper Cabin Bus', 'capacity' => 18, 'status' => 'Aktif', 'facility' => ['Sleeper Cabin', 'Personal TV', '1x Makan Rest Area']],
            ['plate_number' => 'N 7890 QW', 'type' => 'Toyota HiAce Premio', 'capacity' => 10, 'status' => 'Aktif', 'facility' => ['Captain Seat', 'Free WiFi', 'Air Mineral']],
        ];

        $createdVehicles = [];
        foreach ($vehiclesData as $v) {
            $createdVehicles[] = Vehicle::create($v);
        }

        $routesData = [
            [
                'name' => 'Purwokerto → Jakarta',
                'origin' => 'Purwokerto (Terminal Bulupitu)',
                'destination' => 'Jakarta (Semanggi / Blok M)',
                'distance_km' => 360,
                'duration' => '± 4 jam',
                'route_via' => 'Via Tol Cipali',
                'price' => 150000,
                'vehicle_type' => 'Toyota HiAce Premio',
                'frequency' => 'Tiap 2 Jam',
                'tag' => 'Terfavorit',
                'region' => 'Jawa Barat & DKI',
                'popular' => true,
            ],
            [
                'name' => 'Purwokerto → Yogyakarta',
                'origin' => 'Purwokerto (Terminal Bulupitu)',
                'destination' => 'Yogyakarta (Jombor / Giwangan)',
                'distance_km' => 170,
                'duration' => '± 2 jam',
                'route_via' => 'Jalur Selatan Cepat',
                'price' => 80000,
                'vehicle_type' => 'Isuzu Elf Executive',
                'frequency' => 'Tiap Jam',
                'tag' => 'Express',
                'region' => 'D.I. Yogyakarta',
                'popular' => true,
            ],
            [
                'name' => 'Purwokerto → Semarang',
                'origin' => 'Purwokerto (Terminal Bulupitu)',
                'destination' => 'Semarang (Simpang Lima / Kalibanteng)',
                'distance_km' => 210,
                'duration' => '± 2 jam',
                'route_via' => 'Via Tol Bawen',
                'price' => 95000,
                'vehicle_type' => 'Toyota HiAce Commuter',
                'frequency' => 'Tiap 90 Menit',
                'tag' => 'Reguler',
                'region' => 'Jawa Tengah',
                'popular' => true,
            ],
            [
                'name' => 'Purwokerto → Bandung',
                'origin' => 'Purwokerto (Terminal Bulupitu)',
                'destination' => 'Bandung (Dipatiukur / Pasteur)',
                'distance_km' => 280,
                'duration' => '± 6 jam',
                'route_via' => 'Via Tasikmalaya / Tol Cisumdawu',
                'price' => 110000,
                'vehicle_type' => 'HiAce Luxury Captain Seat',
                'frequency' => 'Tiap 3 Jam',
                'tag' => 'Nyaman',
                'region' => 'Jawa Barat & DKI',
                'popular' => true,
            ],
            [
                'name' => 'Purwokerto → Surabaya',
                'origin' => 'Purwokerto (Terminal Bulupitu)',
                'destination' => 'Surabaya (Bungurasih / Juanda)',
                'distance_km' => 520,
                'duration' => '± 10 jam',
                'route_via' => 'Via Full Tol Trans Jawa',
                'price' => 150000,
                'vehicle_type' => 'Sleeper Cabin Seat',
                'frequency' => 'Malam (19.00 & 21.00)',
                'tag' => 'Rute Panjang',
                'region' => 'Jawa Timur',
                'popular' => true,
            ],
            [
                'name' => 'Purwokerto → Malang',
                'origin' => 'Purwokerto (Terminal Bulupitu)',
                'destination' => 'Malang (Arjosari / Stasiun Kota)',
                'distance_km' => 570,
                'duration' => '± 8 jam',
                'route_via' => 'Via Tol Pandaan',
                'price' => 140000,
                'vehicle_type' => 'HiAce Commuter Executive',
                'frequency' => 'Tiap Sore & Malam',
                'tag' => 'Pemandangan Indah',
                'region' => 'Jawa Timur',
                'popular' => true,
            ],
            [
                'name' => 'Jakarta → Bandung',
                'origin' => 'Jakarta (FX Sudirman)',
                'destination' => 'Bandung (Pasteur / Dipatiukur)',
                'distance_km' => 150,
                'duration' => '± 2.5 jam',
                'route_via' => 'Via Tol Layang MBZ & Cipularang',
                'price' => 120000,
                'vehicle_type' => 'Toyota HiAce Premio',
                'frequency' => 'Tiap 30 Menit',
                'tag' => 'Terfavorit',
                'region' => 'Jawa Barat & DKI',
                'popular' => true,
            ],
            [
                'name' => 'Jakarta → Solo',
                'origin' => 'Jakarta (Pancoran)',
                'destination' => 'Solo (Tirtonadi)',
                'distance_km' => 570,
                'duration' => '± 7 jam',
                'route_via' => 'Via Full Tol Trans Jawa',
                'price' => 210000,
                'vehicle_type' => 'Big Bus Executive',
                'frequency' => 'Tiap 2 Jam',
                'tag' => 'Jarak Jauh',
                'region' => 'Jawa Tengah',
                'popular' => false,
            ]
        ];

        $createdRoutes = [];
        foreach ($routesData as $r) {
            $createdRoutes[] = Route::create($r);
        }

        $schedulesData = [
            ['route_id' => $createdRoutes[6]->id, 'vehicle_id' => $createdVehicles[0]->id, 'date' => '2026-11-20', 'time' => '08:00', 'status' => 'Tepat Waktu'],
            ['route_id' => $createdRoutes[0]->id, 'vehicle_id' => $createdVehicles[1]->id, 'date' => '2026-11-20', 'time' => '10:00', 'status' => 'Tepat Waktu'],
            ['route_id' => $createdRoutes[3]->id, 'vehicle_id' => $createdVehicles[2]->id, 'date' => '2026-11-20', 'time' => '12:00', 'status' => 'Tepat Waktu'],
            ['route_id' => $createdRoutes[4]->id, 'vehicle_id' => $createdVehicles[3]->id, 'date' => '2026-11-20', 'time' => '14:00', 'status' => 'Tertunda'],
            ['route_id' => $createdRoutes[7]->id, 'vehicle_id' => $createdVehicles[4]->id, 'date' => '2026-11-20', 'time' => '16:00', 'status' => 'Tepat Waktu'],
            ['route_id' => $createdRoutes[0]->id, 'vehicle_id' => $createdVehicles[5]->id, 'date' => '2026-11-22', 'time' => '08:00', 'status' => 'Tepat Waktu'],
            ['route_id' => $createdRoutes[1]->id, 'vehicle_id' => $createdVehicles[7]->id, 'date' => '2026-11-22', 'time' => '09:00', 'status' => 'Tepat Waktu'],
            ['route_id' => $createdRoutes[2]->id, 'vehicle_id' => $createdVehicles[8]->id, 'date' => '2026-11-22', 'time' => '11:00', 'status' => 'Tepat Waktu'],
            ['route_id' => $createdRoutes[3]->id, 'vehicle_id' => $createdVehicles[6]->id, 'date' => '2026-11-22', 'time' => '13:00', 'status' => 'Tepat Waktu'],
            ['route_id' => $createdRoutes[4]->id, 'vehicle_id' => $createdVehicles[10]->id, 'date' => '2026-11-22', 'time' => '19:00', 'status' => 'Tepat Waktu'],
        ];

        foreach ($schedulesData as $s) {
            Schedule::create($s);
        }

        $bookingsData = [
            [
                'booking_code' => 'SG20251122001',
                'user_id' => $passenger->id,
                'user_name' => 'Farah Salsabila',
                'user_phone' => '+62 812-3456-7890',
                'user_email' => 'farah@gmail.com',
                'route_id' => $createdRoutes[0]->id,
                'route_name' => 'Jakarta (Semanggi) → Purwokerto (Pusat)',
                'origin' => 'Jakarta (Pool Senayan / Sahardjo)',
                'destination' => 'Purwokerto (Terminal Bulupitu)',
                'date' => 'Sabtu, 22 Nov 2025',
                'time' => '08:00 WIB',
                'vehicle_type' => 'Toyota HiAce Premio',
                'seats' => ['1A', '1B'],
                'passengers' => [
                    ['name' => 'Farah Salsabila', 'seat' => '1A'],
                    ['name' => 'Siti Nurhaliza', 'seat' => '1B']
                ],
                'price_per_seat' => 150000,
                'total_price' => 300000,
                'status' => 'Dibayar',
                'payment_method' => 'QRIS Bank Indonesia',
                'booking_date' => '2025-11-21 14:30:00',
            ],
            [
                'booking_code' => 'BK-20261120-001',
                'user_id' => $passenger->id,
                'user_name' => 'Farah Salsabila',
                'user_phone' => '+62 812-3456-7890',
                'user_email' => 'farah@gmail.com',
                'route_id' => $createdRoutes[0]->id,
                'route_name' => 'Purwokerto → Jakarta',
                'origin' => 'Purwokerto (Terminal Bulupitu)',
                'destination' => 'Jakarta (Semanggi / Blok M)',
                'date' => '20 Nov 2026',
                'time' => '10:00 WIB',
                'vehicle_type' => 'Toyota HiAce Premio',
                'seats' => ['2A'],
                'passengers' => [
                    ['name' => 'Farah Salsabila', 'seat' => '2A']
                ],
                'price_per_seat' => 150000,
                'total_price' => 150000,
                'status' => 'Dibayar',
                'payment_method' => 'QRIS Bank Indonesia',
                'booking_date' => '2026-11-19 09:12:00',
            ],
            [
                'booking_code' => 'BK-20261120-002',
                'user_id' => null,
                'user_name' => 'Rizky',
                'user_phone' => '+62 813-8899-0011',
                'user_email' => 'rizky@gmail.com',
                'route_id' => $createdRoutes[3]->id,
                'route_name' => 'Bandung → Yogyakarta',
                'origin' => 'Bandung (Pasteur)',
                'destination' => 'Yogyakarta (Jombor)',
                'date' => '20 Nov 2026',
                'time' => '12:00 WIB',
                'vehicle_type' => 'Medium Bus',
                'seats' => ['4A', '4B'],
                'passengers' => [
                    ['name' => 'Rizky', 'seat' => '4A'],
                    ['name' => 'Dimas', 'seat' => '4B']
                ],
                'price_per_seat' => 110000,
                'total_price' => 220000,
                'status' => 'Menunggu',
                'payment_method' => 'Transfer Bank Mandiri',
                'booking_date' => '2026-11-20 07:45:00',
            ],
            [
                'booking_code' => 'BK-20261120-003',
                'user_id' => null,
                'user_name' => 'Dewi Lestari',
                'user_phone' => '+62 856-7788-9900',
                'user_email' => 'dewi@gmail.com',
                'route_id' => $createdRoutes[1]->id,
                'route_name' => 'Purwokerto → Yogyakarta',
                'origin' => 'Purwokerto (Terminal Bulupitu)',
                'destination' => 'Yogyakarta (Jombor)',
                'date' => '20 Nov 2026',
                'time' => '14:00 WIB',
                'vehicle_type' => 'Isuzu Elf Executive',
                'seats' => ['3A'],
                'passengers' => [
                    ['name' => 'Dewi Lestari', 'seat' => '3A']
                ],
                'price_per_seat' => 80000,
                'total_price' => 80000,
                'status' => 'Dibayar',
                'payment_method' => 'QRIS Bank Indonesia',
                'booking_date' => '2026-11-19 20:10:00',
            ],
            [
                'booking_code' => 'BK-20261120-004',
                'user_id' => null,
                'user_name' => 'Budi Santoso',
                'user_phone' => '+62 878-1122-3344',
                'user_email' => 'budi@gmail.com',
                'route_id' => $createdRoutes[2]->id,
                'route_name' => 'Purwokerto → Semarang',
                'origin' => 'Purwokerto (Terminal Bulupitu)',
                'destination' => 'Semarang (Simpang Lima)',
                'date' => '20 Nov 2026',
                'time' => '11:00 WIB',
                'vehicle_type' => 'Toyota HiAce Commuter',
                'seats' => ['1B'],
                'passengers' => [
                    ['name' => 'Budi Santoso', 'seat' => '1B']
                ],
                'price_per_seat' => 95000,
                'total_price' => 95000,
                'status' => 'Dibatalkan',
                'payment_method' => 'BCA Virtual Account',
                'booking_date' => '2026-11-18 16:00:00',
            ],
            [
                'booking_code' => 'BK-20261119-005',
                'user_id' => null,
                'user_name' => 'Siti Nurhaliza',
                'user_phone' => '+62 821-4455-6677',
                'user_email' => 'siti@gmail.com',
                'route_id' => $createdRoutes[4]->id,
                'route_name' => 'Purwokerto → Surabaya',
                'origin' => 'Purwokerto (Terminal Bulupitu)',
                'destination' => 'Surabaya (Bungurasih)',
                'date' => '19 Nov 2026',
                'time' => '19:00 WIB',
                'vehicle_type' => 'Sleeper Cabin Seat',
                'seats' => ['S1'],
                'passengers' => [
                    ['name' => 'Siti Nurhaliza', 'seat' => 'S1']
                ],
                'price_per_seat' => 150000,
                'total_price' => 150000,
                'status' => 'Selesai',
                'payment_method' => 'QRIS Bank Indonesia',
                'booking_date' => '2026-11-17 11:20:00',
            ],
        ];

        foreach ($bookingsData as $b) {
            $b['subtotal'] = $b['total_price'];
            $b['discount_code'] = null;
            $b['discount_amount'] = 0;
            Booking::create($b);
        }

        $promosData = [
            [
                'code' => 'DISKONHEMAT',
                'title' => 'Promosi Pengguna Baru',
                'description' => 'Diskon 20% hemat untuk semua rute shuttle eksekutif antar-kota.',
                'type' => 'percentage',
                'discount_value' => 20,
                'min_spend' => 100000,
                'max_discount' => 60000,
                'is_active' => true,
            ],
            [
                'code' => 'GOFIRST20',
                'title' => 'Promo Pengguna Baru (GoFirst)',
                'description' => 'Diskon 20% untuk perjalanan pertamamu bersama armada eksekutif ShuttleGO!',
                'type' => 'percentage',
                'discount_value' => 20,
                'min_spend' => 80000,
                'max_discount' => 60000,
                'is_active' => true,
            ],
            [
                'code' => 'SHUTTLEAYO',
                'title' => 'Promo Spesial Rute Baru',
                'description' => 'Diskon 20% reservasi kursi rute baru dan favorit Trans-Jawa.',
                'type' => 'percentage',
                'discount_value' => 20,
                'min_spend' => 80000,
                'max_discount' => 60000,
                'is_active' => true,
            ],
            [
                'code' => 'WEEKEND25',
                'title' => 'Weekend Deal Hemat',
                'description' => 'Diskon 25% spesial liburan akhir pekan seluruh armada HiAce.',
                'type' => 'percentage',
                'discount_value' => 25,
                'min_spend' => 120000,
                'max_discount' => 75000,
                'is_active' => true,
            ],
            [
                'code' => 'MUDIKHEMAT',
                'title' => 'Flash Sale Rute Mudik',
                'description' => 'Potongan langsung Rp 50.000 untuk perjalanan jarak jauh antar provinsi.',
                'type' => 'fixed',
                'discount_value' => 50000,
                'min_spend' => 150000,
                'max_discount' => null,
                'is_active' => true,
            ],
        ];

        foreach ($promosData as $p) {
            Promo::updateOrCreate(['code' => $p['code']], $p);
        }
    }
}
