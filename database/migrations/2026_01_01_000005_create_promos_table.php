<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type')->default('percentage'); // 'percentage' atau 'fixed'
            $table->integer('discount_value'); // contoh: 20 untuk 20%, atau 30000 untuk nominal Rp 30.000
            $table->integer('min_spend')->default(0);
            $table->integer('max_discount')->nullable(); // batas potongan jika persentase
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promos');
    }
};
