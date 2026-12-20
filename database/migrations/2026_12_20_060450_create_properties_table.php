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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('location')->index(); // Indexed for fast AI search queries
            $table->unsignedTinyInteger('bhk');
            $table->unsignedBigInteger('price'); // Stored in INR (e.g., 15000000 for 1.5 Cr)
            $table->enum('status', ['available', 'sold', 'rented'])->default('available');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
