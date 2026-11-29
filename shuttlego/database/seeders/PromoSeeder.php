<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Promo;
use App\Models\Booking;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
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

        Booking::whereNull('subtotal')->each(function ($b) {
            $b->update([
                'subtotal' => $b->total_price,
                'discount_amount' => 0,
            ]);
        });
    }
}
