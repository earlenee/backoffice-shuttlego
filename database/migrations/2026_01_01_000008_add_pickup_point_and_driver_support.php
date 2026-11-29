<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'pickup_point')) {
                $table->string('pickup_point')->nullable()->after('destination');
            }
            if (!Schema::hasColumn('bookings', 'is_boarded')) {
                $table->boolean('is_boarded')->default(false)->after('status');
            }
        });

        Schema::table('schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('schedules', 'driver_id')) {
                $table->foreignId('driver_id')->nullable()->after('vehicle_id')->constrained('users')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'pickup_point')) {
                $table->dropColumn('pickup_point');
            }
            if (Schema::hasColumn('bookings', 'is_boarded')) {
                $table->dropColumn('is_boarded');
            }
        });

        Schema::table('schedules', function (Blueprint $table) {
            if (Schema::hasColumn('schedules', 'driver_id')) {
                $table->dropForeign(['driver_id']);
                $table->dropColumn('driver_id');
            }
        });
    }
};
