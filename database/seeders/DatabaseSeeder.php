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

        $driver = User::firstOrCreate(
            ['email' => 'driver@shuttlego.id'],
            [
                'name' => 'Bambang Wijaya (Driver Senior)',
                'phone' => '+62 813-9876-5432',
                'password' => Hash::make('password'),
                'role' => 'driver',
                'membership_tier' => 'Driver Captain',
                'points' => 0,
                'avatar_url' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=150&auto=format&fit=crop&q=80',
            ]
        );

        $vehiclesData = [
            ['plate_number' => 'R 1234 KZ', 'type' => 'Toyota HiAce Premio', 'capacity' => 12, 'status' => 'Aktif', 'facility' => ['Full AC', 'Reclining Seat', 'USB Port']],
            ['plate_number' => 'R 5678 PQ', 'type' => 'Toyota HiAce Premio VIP', 'capacity' => 10, 'status' => 'Aktif', 'facility' => ['Captain Seat 135°', 'Free WiFi', 'USB Type-C', 'Full AC']],
            ['plate_number' => 'R 9101 LM', 'type' => 'Toyota HiAce Commuter', 'capacity' => 15, 'status' => 'Aktif', 'facility' => ['Full AC', 'Reclining Seat', 'USB Port']],
            ['plate_number' => 'R 1122 NV', 'type' => 'Toyota HiAce Commuter', 'capacity' => 15, 'status' => 'Tidak Aktif', 'facility' => ['Full AC', 'Reclining Seat']],
            ['plate_number' => 'R 3344 TR', 'type' => 'Toyota HiAce Executive', 'capacity' => 15, 'status' => 'Aktif', 'facility' => ['Full AC', 'Reclining Seat', 'USB Port']],
            ['plate_number' => 'R 7788 AB', 'type' => 'Toyota HiAce Premio VIP', 'capacity' => 10, 'status' => 'Aktif', 'facility' => ['Captain Seat', 'Free WiFi', 'USB Type-C', 'Air Mineral']],
            ['plate_number' => 'R 1290 CD', 'type' => 'Toyota HiAce Premio', 'capacity' => 12, 'status' => 'Aktif', 'facility' => ['Captain Seat', 'Free WiFi', 'USB Type-C', 'Air Mineral']],
            ['plate_number' => 'R 8899 KJ', 'type' => 'Toyota HiAce Executive', 'capacity' => 15, 'status' => 'Aktif', 'facility' => ['Full AC', 'Snack & Mineral', 'Reclining Seat']],
            ['plate_number' => 'R 4455 XY', 'type' => 'Toyota HiAce Commuter', 'capacity' => 15, 'status' => 'Aktif', 'facility' => ['Full AC', 'USB Port', 'Bagasi Lega']],
            ['plate_number' => 'R 9988 ZK', 'type' => 'Toyota HiAce Commuter', 'capacity' => 15, 'status' => 'Dalam Perbaikan', 'facility' => ['Full AC', 'Reclining Seat']],
            ['plate_number' => 'R 1234 PO', 'type' => 'Toyota HiAce Luxury', 'capacity' => 10, 'status' => 'Aktif', 'facility' => ['Captain Seat 135°', 'Free WiFi', 'Air Mineral']],
            ['plate_number' => 'R 7890 QW', 'type' => 'Toyota HiAce Premio', 'capacity' => 12, 'status' => 'Aktif', 'facility' => ['Captain Seat', 'Free WiFi', 'Air Mineral']],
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
                'vehicle_type' => 'Toyota HiAce Premio VIP',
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
                'price' => 85000,
                'vehicle_type' => 'Toyota HiAce Commuter',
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
                'vehicle_type' => 'Toyota HiAce Executive',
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
                'price' => 140000,
                'vehicle_type' => 'Toyota HiAce Luxury',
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
                'vehicle_type' => 'Toyota HiAce Premio',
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
                'vehicle_type' => 'Toyota HiAce Commuter',
                'frequency' => 'Tiap Sore & Malam',
                'tag' => 'Pemandangan Indah',
                'region' => 'Jawa Timur',
                'popular' => true,
            ],
            [
                'name' => 'Purwokerto → Solo',
                'origin' => 'Purwokerto (Terminal Bulupitu)',
                'destination' => 'Solo (Tirtonadi)',
                'distance_km' => 225,
                'duration' => '± 3.5 jam',
                'route_via' => 'Via Tol Solo - Yogyakarta',
                'price' => 90000,
                'vehicle_type' => 'Toyota HiAce Premio',
                'frequency' => 'Tiap 2 Jam',
                'tag' => 'Reguler',
                'region' => 'Jawa Tengah',
                'popular' => false,
            ]
        ];

        $createdRoutes = [];
        foreach ($routesData as $r) {
            $createdRoutes[] = Route::create($r);
        }

        $todayDate = date('Y-m-d');
        $tomorrowDate = date('Y-m-d', strtotime('+1 day'));

        $schedulesData = [
            ['route_id' => $createdRoutes[0]->id, 'vehicle_id' => $createdVehicles[5]->id, 'driver_id' => $driver->id, 'date' => $todayDate, 'time' => '08:00', 'status' => 'Dalam Perjalanan'],
            ['route_id' => $createdRoutes[1]->id, 'vehicle_id' => $createdVehicles[7]->id, 'driver_id' => $driver->id, 'date' => $todayDate, 'time' => '09:00', 'status' => 'Tepat Waktu'],
            ['route_id' => $createdRoutes[2]->id, 'vehicle_id' => $createdVehicles[8]->id, 'driver_id' => $driver->id, 'date' => $todayDate, 'time' => '11:00', 'status' => 'Tepat Waktu'],
            ['route_id' => $createdRoutes[3]->id, 'vehicle_id' => $createdVehicles[6]->id, 'driver_id' => $driver->id, 'date' => $todayDate, 'time' => '13:00', 'status' => 'Tepat Waktu'],
            ['route_id' => $createdRoutes[4]->id, 'vehicle_id' => $createdVehicles[10]->id, 'driver_id' => $driver->id, 'date' => $todayDate, 'time' => '19:00', 'status' => 'Tepat Waktu'],
            ['route_id' => $createdRoutes[5]->id, 'vehicle_id' => $createdVehicles[11]->id, 'driver_id' => $driver->id, 'date' => $tomorrowDate, 'time' => '16:00', 'status' => 'Tepat Waktu'],
            ['route_id' => $createdRoutes[6]->id, 'vehicle_id' => $createdVehicles[0]->id, 'driver_id' => $driver->id, 'date' => $tomorrowDate, 'time' => '15:00', 'status' => 'Tepat Waktu'],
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
                'route_name' => 'Purwokerto → Jakarta',
                'origin' => 'Purwokerto (Terminal Bulupitu)',
                'destination' => 'Jakarta (Semanggi / Blok M)',
                'date' => $todayDate,
                'time' => '08:00',
                'vehicle_type' => 'Toyota HiAce Premio VIP',
                'seats' => ['01', '02'],
                'passengers' => [
                    ['name' => 'Farah Salsabila', 'seat' => '01'],
                    ['name' => 'Siti Nurhaliza', 'seat' => '02']
                ],
                'price_per_seat' => 150000,
                'total_price' => 300000,
                'status' => 'Dibayar',
                'payment_method' => 'QRIS Bank Indonesia',
                'booking_date' => date('Y-m-d H:i:s'),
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
                'date' => $todayDate,
                'time' => '08:00',
                'vehicle_type' => 'Toyota HiAce Premio VIP',
                'seats' => ['04'],
                'passengers' => [
                    ['name' => 'Farah Salsabila', 'seat' => '04']
                ],
                'price_per_seat' => 150000,
                'total_price' => 150000,
                'status' => 'Dibayar',
                'payment_method' => 'QRIS Bank Indonesia',
                'booking_date' => date('Y-m-d H:i:s'),
            ],
            [
                'booking_code' => 'BK-20261120-002',
                'user_id' => null,
                'user_name' => 'Rizky',
                'user_phone' => '+62 813-8899-0011',
                'user_email' => 'rizky@gmail.com',
                'route_id' => $createdRoutes[3]->id,
                'route_name' => 'Purwokerto → Bandung',
                'origin' => 'Purwokerto (Terminal Bulupitu)',
                'destination' => 'Bandung (Dipatiukur / Pasteur)',
                'date' => $todayDate,
                'time' => '13:00',
                'vehicle_type' => 'Toyota HiAce Luxury',
                'seats' => ['05', '06'],
                'passengers' => [
                    ['name' => 'Rizky', 'seat' => '05'],
                    ['name' => 'Dimas', 'seat' => '06']
                ],
                'price_per_seat' => 140000,
                'total_price' => 280000,
                'status' => 'Menunggu',
                'payment_method' => 'Transfer Bank Mandiri',
                'booking_date' => date('Y-m-d H:i:s'),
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
                'destination' => 'Yogyakarta (Jombor / Giwangan)',
                'date' => $todayDate,
                'time' => '09:00',
                'vehicle_type' => 'Toyota HiAce Commuter',
                'seats' => ['03'],
                'passengers' => [
                    ['name' => 'Dewi Lestari', 'seat' => '03']
                ],
                'price_per_seat' => 85000,
                'total_price' => 85000,
                'status' => 'Dibayar',
                'payment_method' => 'QRIS Bank Indonesia',
                'booking_date' => date('Y-m-d H:i:s'),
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
                'destination' => 'Semarang (Simpang Lima / Kalibanteng)',
                'date' => $todayDate,
                'time' => '11:00',
                'vehicle_type' => 'Toyota HiAce Executive',
                'seats' => ['08'],
                'passengers' => [
                    ['name' => 'Budi Santoso', 'seat' => '08']
                ],
                'price_per_seat' => 95000,
                'total_price' => 95000,
                'status' => 'Dibatalkan',
                'payment_method' => 'BCA Virtual Account',
                'booking_date' => date('Y-m-d H:i:s'),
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
                'destination' => 'Surabaya (Bungurasih / Juanda)',
                'date' => $todayDate,
                'time' => '19:00',
                'vehicle_type' => 'Toyota HiAce Premio',
                'seats' => ['09'],
                'passengers' => [
                    ['name' => 'Siti Nurhaliza', 'seat' => '09']
                ],
                'price_per_seat' => 150000,
                'total_price' => 150000,
                'status' => 'Selesai',
                'payment_method' => 'QRIS Bank Indonesia',
                'booking_date' => date('Y-m-d H:i:s'),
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

        $this->call(PickupPointSeeder::class);
    }
}
