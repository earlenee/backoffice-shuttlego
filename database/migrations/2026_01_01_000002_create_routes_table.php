<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('origin');
            $table->string('destination');
            $table->integer('distance_km')->default(360);
            $table->string('duration')->default('± 4 jam');
            $table->string('route_via')->nullable();
            $table->integer('price')->default(150000);
            $table->string('vehicle_type')->default('Toyota HiAce Premio');
            $table->string('frequency')->default('Tiap 60 Menit');
            $table->string('tag')->nullable();
            $table->string('region')->default('Jawa Barat & DKI');
            $table->boolean('popular')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
