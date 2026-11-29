<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'origin',
        'destination',
        'distance_km',
        'duration',
        'route_via',
        'price',
        'vehicle_type',
        'frequency',
        'tag',
        'region',
        'popular',
    ];

    protected $casts = [
        'popular' => 'boolean',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
