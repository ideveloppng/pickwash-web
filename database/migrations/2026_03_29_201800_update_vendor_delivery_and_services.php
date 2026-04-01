<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('vendors', function (Blueprint $table) {
            $table->decimal('delivery_base_fee', 10, 2)->default(500.00);
            $table->decimal('delivery_fee_per_km', 10, 2)->default(100.00);
        });

        Schema::create('service_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->string('clothing_type'); // Shirt, Trousers, Native
            $table->decimal('price_colored', 10, 2)->default(0);
            $table->decimal('price_white', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('service_items');
    }
};