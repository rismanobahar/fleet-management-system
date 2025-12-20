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
        Schema::create('vehicles', function (Blueprint $table) {
            // Primary Key and Timestamps
            $table->id('vehicle_id');
            $table->timestamps();
            
            // Vehicle Details
            $table->string('license_plate', 20)->unique();
            $table->string('nvt_asset_code')->unique(); // NVT Asset Code
            $table->string('car_type', 50); // e.g SUV, Sedan
            $table->string('model', 100); // e.g Toyota Camry

            // Availability Status
            $table->boolean('is_available')->default(true)
            ->comment('General availability for checks, but scheduling uses date/time checks on trip_requests.');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
