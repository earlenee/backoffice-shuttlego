<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('user_name');
            $table->string('user_phone');
            $table->string('user_email');
            $table->foreignId('route_id')->nullable()->constrained('routes')->onDelete('set null');
            $table->string('route_name');
            $table->string('origin');
            $table->string('destination');
            $table->string('date');
            $table->string('time');
            $table->string('vehicle_type');
            $table->text('seats');
            $table->text('passengers');
            $table->integer('price_per_seat');
            $table->integer('total_price');
            $table->string('status')->default('Dibayar');
            $table->string('payment_method')->default('QRIS Bank Indonesia');
            $table->string('booking_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
