<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PickupPoint;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PickupPointSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan akun driver tersedia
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

        $pickupPoints = [
            // Purwokerto (Pusat Keberangkatan Tunggal Mitra Travel)
            [
                'name' => 'Pool ShuttleGO Bulupitu (Pusat)',
                'city' => 'Purwokerto',
                'address' => 'Jl. Suwatio No. 8, Teluk, Purwokerto Selatan (Samping Terminal)',
                'time_description' => 'Standby 15 menit sebelum jam keberangkatan',
                'is_active' => true,
            ],
            [
                'name' => 'SPBU Pabuaran Unsoed',
                'city' => 'Purwokerto',
                'address' => 'Jl. HR. Boenyamin No. 45, Grendeng, Purwokerto Utara',
                'time_description' => 'Standby 20 menit sebelum jadwal perjalanan',
                'is_active' => true,
            ],
            [
                'name' => 'Halte Dukuhwaluh (Depan UMP)',
                'city' => 'Purwokerto',
                'address' => 'Jl. KH. Ahmad Dahlan, Dukuhwaluh, Kembaran',
                'time_description' => 'Standby 20 menit sebelum jadwal perjalanan',
                'is_active' => true,
            ],
            [
                'name' => 'Pool Berkoh (RSUD Margono)',
                'city' => 'Purwokerto',
                'address' => 'Jl. Dr. Gumbreg No. 1, Berkoh, Purwokerto Timur',
                'time_description' => 'Standby 15 menit sebelum jadwal perjalanan',
                'is_active' => true,
            ],
            [
                'name' => 'Stasiun Purwokerto (Area Drop-off)',
                'city' => 'Purwokerto',
                'address' => 'Jl. Stasiun No. 1, Bantarsoka, Purwokerto Barat',
                'time_description' => 'Standby 20 menit sebelum jadwal perjalanan',
                'is_active' => true,
            ],
            [
                'name' => 'Alun-Alun Purwokerto (Pendopo)',
                'city' => 'Purwokerto',
                'address' => 'Jl. Jend. Sudirman, Sokanegara, Purwokerto Timur',
                'time_description' => 'Standby 20 menit sebelum jadwal perjalanan',
                'is_active' => true,
            ],
        ];

        foreach ($pickupPoints as $p) {
            PickupPoint::updateOrCreate(
                ['name' => $p['name'], 'city' => $p['city']],
                $p
            );
        }
    }
}
