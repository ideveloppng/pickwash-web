<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->json('items');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('service_fee', 10, 2)->default(500.00);
            $table->decimal('total_amount', 10, 2);
            $table->string('pickup_date');
            $table->string('pickup_time');
            $table->string('starch_level')->default('Medium');
            $table->string('status')->default('pending');
            $table->string('payment_status')->default('unpaid');
            
            // --- ADD THIS LINE HERE ---
            $table->string('payment_method')->default('paystack'); 
            $table->string('proof_of_payment')->nullable(); 
            // --------------------------

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
