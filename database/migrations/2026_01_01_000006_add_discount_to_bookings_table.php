<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->integer('subtotal')->nullable()->after('price_per_seat');
            $table->string('discount_code')->nullable()->after('subtotal');
            $table->integer('discount_amount')->default(0)->after('discount_code');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'discount_code', 'discount_amount']);
        });
    }
};
