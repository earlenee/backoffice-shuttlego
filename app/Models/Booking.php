<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'user_id',
        'user_name',
        'user_phone',
        'user_email',
        'route_id',
        'route_name',
        'origin',
        'destination',
        'pickup_point',
        'date',
        'time',
        'vehicle_type',
        'seats',
        'passengers',
        'price_per_seat',
        'subtotal',
        'discount_code',
        'discount_amount',
        'total_price',
        'status',
        'is_boarded',
        'payment_method',
        'booking_date',
    ];

    protected $casts = [
        'seats' => 'array',
        'passengers' => 'array',
        'is_boarded' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public static function normalizeSeatCode(string $raw): string
    {
        $s = strtoupper(trim($raw));
        if (preg_match('/^\d{1,2}$/', $s)) {
            $num = max(1, min(15, (int) $s));
            return str_pad((string) $num, 2, '0', STR_PAD_LEFT);
        }

        // Fallback pemetaan kode kursi lama (mis. 1A, 1B, S1) ke 01..15
        $legacyMap = [
            '1A' => '01', '1B' => '02',
            '2A' => '03', '2B' => '04', '2C' => '05',
            '3A' => '06', '3B' => '07', '3C' => '08',
            '4A' => '09', '4B' => '10', '4C' => '11',
            '5A' => '12', '5B' => '13', '5C' => '14', '5D' => '15',
            'S1' => '09',
        ];

        return $legacyMap[$s] ?? $s;
    }

    public function parsedSeats(): array
    {
        $raw = $this->seats;
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : explode(',', $raw);
        }
        if (!is_array($raw)) {
            return [];
        }

        $seats = [];
        foreach ($raw as $item) {
            $clean = trim((string) $item);
            if ($clean !== '') {
                $seats[] = self::normalizeSeatCode($clean);
            }
        }

        return array_values(array_unique($seats));
    }
}
