<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::table('vendors', function (Blueprint $table) {
            $table->boolean('offers_express')->default(false)->after('delivery_fee_per_km');
            $table->decimal('express_fee', 10, 2)->default(0)->after('offers_express');
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('is_express')->default(false)->after('starch_level');
            $table->decimal('express_amount', 10, 2)->default(0)->after('is_express');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendors_and_orders', function (Blueprint $table) {
            //
        });
    }
};
