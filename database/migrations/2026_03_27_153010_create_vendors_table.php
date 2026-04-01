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
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // The owner
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->string('address');
            $table->string('location_district')->default('Lagos');
            $table->decimal('rating', 3, 2)->default(4.5);
            $table->string('opening_hours')->default('09:00 AM - 09:00 PM');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
