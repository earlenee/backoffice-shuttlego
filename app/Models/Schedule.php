<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'route_id',
        'vehicle_id',
        'driver_id',
        'date',
        'time',
        'status',
    ];

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public static function normalizeDate(?string $rawDate, ?string $fallback = null): string
    {
        $default = $fallback ?? date('Y-m-d');
        $str = trim((string) $rawDate);
        if ($str === '') {
            return $default;
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $str)) {
            return $str;
        }

        $lower = mb_strtolower($str);
        if (str_contains($lower, 'hari ini')) {
            return date('Y-m-d');
        }
        if (str_contains($lower, 'besok')) {
            return date('Y-m-d', strtotime('+1 day'));
        }
        if (str_contains($lower, 'lusa')) {
            return date('Y-m-d', strtotime('+2 days'));
        }

        $cleaned = preg_replace('/^(senin|selasa|rabu|kamis|jumat|sabtu|minggu)\s*,\s*/i', '', $str);
        $replacements = [
            'Januari' => 'January', 'Februari' => 'February', 'Maret' => 'March',
            'Mei' => 'May', 'Juni' => 'June', 'Juli' => 'July',
            'Agustus' => 'August', 'Agu' => 'Aug', 'Oktober' => 'October', 'Okt' => 'Oct',
            'Desember' => 'December', 'Des' => 'Dec',
        ];
        $cleaned = strtr($cleaned, $replacements);

        try {
            return Carbon::parse($cleaned)->format('Y-m-d');
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function normalizeTime(?string $rawTime, string $fallback = '08:00'): string
    {
        $str = trim((string) $rawTime);
        if (preg_match('/(\d{1,2}):(\d{2})/', $str, $m)) {
            return sprintf('%02d:%02d', (int) $m[1], (int) $m[2]);
        }

        return $fallback;
    }

    public function matchingBookings(array $statuses = ['Dibayar', 'Menunggu']): Collection
    {
        $targetDate = self::normalizeDate($this->date);
        $targetTime = self::normalizeTime($this->time);

        return Booking::where('route_id', $this->route_id)
            ->whereIn('status', $statuses)
            ->orderBy('created_at', 'desc')
            ->get()
            ->filter(function (Booking $b) use ($targetDate, $targetTime) {
                return self::normalizeDate($b->date) === $targetDate
                    && self::normalizeTime($b->time) === $targetTime;
            })
            ->values();
    }

    public function occupiedSeatsWithBooking(array $statuses = ['Dibayar', 'Menunggu']): array
    {
        $map = [];
        foreach ($this->matchingBookings($statuses) as $b) {
            $seats = $b->parsedSeats();
            $passengers = is_array($b->passengers)
                ? $b->passengers
                : (json_decode((string) $b->passengers, true) ?? []);

            foreach ($seats as $idx => $seatCode) {
                $pName = $passengers[$idx]['name'] ?? ($b->user_name ?? 'Penumpang');
                $map[$seatCode] = [
                    'booking_id' => $b->id,
                    'booking_code' => $b->booking_code,
                    'seat' => $seatCode,
                    'name' => $pName,
                    'passenger' => $pName,
                    'phone' => $b->user_phone,
                    'pickup_point' => $b->pickup_point ?? 'Pool ShuttleGO Bulupitu (Pusat)',
                    'status' => $b->status,
                    'is_boarded' => (bool) ($b->is_boarded ?? false),
                    'total_price' => $b->total_price,
                    'price_per_seat' => $b->price_per_seat ?: ($b->total_price / max(1, count($seats))),
                ];
            }
        }

        ksort($map);
        return $map;
    }

    public static function ensureForBooking(int $routeId, string $date, string $time): self
    {
        $normDate = self::normalizeDate($date);
        $normTime = self::normalizeTime($time);

        $existing = self::where('route_id', $routeId)
            ->where('date', $normDate)
            ->get()
            ->first(fn (self $s) => self::normalizeTime($s->time) === $normTime);

        if ($existing) {
            return $existing;
        }

        $vehicle = Vehicle::where('status', 'Aktif')->first() ?? Vehicle::first();
        $driver = User::where('role', 'driver')->first();

        return self::create([
            'route_id' => $routeId,
            'vehicle_id' => $vehicle?->id ?? 1,
            'driver_id' => $driver?->id,
            'date' => $normDate,
            'time' => $normTime,
            'status' => 'Tepat Waktu',
        ]);
    }
}
