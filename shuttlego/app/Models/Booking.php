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
        'payment_method',
        'booking_date',
    ];

    protected $casts = [
        'seats' => 'array',
        'passengers' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function route()
    {
        return $this->belongsTo(Route::class);
    }
}
