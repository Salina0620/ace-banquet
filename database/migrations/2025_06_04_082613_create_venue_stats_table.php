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
        Schema::create('venue_stats', function (Blueprint $table) {
            $table->id();
            $table->string('total_area')->nullable();       // e.g. "28,000+"
            $table->string('vehicle_parking')->nullable();  // e.g. "300+"
            $table->string('star_chefs')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venue_stats');
    }
};
