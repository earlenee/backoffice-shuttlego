<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('vehicles')) {
            DB::table('vehicles')
                ->whereIn('type', ['Medium Bus', 'Big Bus', 'Big Bus Executive', 'Sleeper Cabin Bus', 'Sleeper Cabin Seat', 'Isuzu Elf Executive'])
                ->orWhere('type', 'like', '%Bus%')
                ->orWhere('type', 'like', '%Elf%')
                ->update([
                    'type' => 'Toyota HiAce Premio',
                    'capacity' => 15,
                ]);

            DB::table('vehicles')
                ->where('capacity', '>', 15)
                ->update(['capacity' => 15]);
        }

        if (Schema::hasTable('routes')) {
            $nonPwtRouteIds = DB::table('routes')
                ->where('origin', 'not like', '%Purwokerto%')
                ->pluck('id');

            if ($nonPwtRouteIds->isNotEmpty() && Schema::hasTable('schedules')) {
                DB::table('schedules')->whereIn('route_id', $nonPwtRouteIds)->delete();
            }

            if ($nonPwtRouteIds->isNotEmpty()) {
                $firstPwtRouteId = DB::table('routes')->where('origin', 'like', '%Purwokerto%')->value('id');
                if ($firstPwtRouteId && Schema::hasTable('bookings')) {
                    DB::table('bookings')->whereIn('route_id', $nonPwtRouteIds)->update([
                        'route_id' => $firstPwtRouteId,
                    ]);
                }
                DB::table('routes')->whereIn('id', $nonPwtRouteIds)->delete();
            }

            DB::table('routes')
                ->where('vehicle_type', 'not like', '%HiAce%')
                ->update(['vehicle_type' => 'Toyota HiAce Premio']);
        }

        if (Schema::hasTable('bookings')) {
            DB::table('bookings')
                ->where('vehicle_type', 'not like', '%HiAce%')
                ->update(['vehicle_type' => 'Toyota HiAce Premio']);

            DB::table('bookings')
                ->where('origin', 'not like', '%Purwokerto%')
                ->update([
                    'origin' => 'Purwokerto (Terminal Bulupitu)',
                    'destination' => 'Jakarta (Semanggi / Blok M)',
                    'route_name' => 'Purwokerto → Jakarta',
                ]);
        }

        if (Schema::hasTable('pickup_points')) {
            DB::table('pickup_points')
                ->where('city', '!=', 'Purwokerto')
                ->delete();
        }
    }

    public function down(): void
    {
        // Pembersihan data tidak perlu di-rollback ke data bus/rute non-Purwokerto.
    }
};
