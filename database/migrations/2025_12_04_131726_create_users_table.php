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
        Schema::create('users', function (Blueprint $table) {
            // Primary Key and Timestamps
            $table->id('user_id');
            $table->timestamps();

            // User Identification
            $table->string('name', 100);
            $table->string('username', 8)->unique();
            $table->string('email', 150)->nullable();
            $table->string('password'); // Storing hashed passwords

            // Role and Status
            $table->enum('role', ['Staff', 'Stakeholder', 'Driver', 'Admin'])->default('Staff');

            // Driver-specific field (nullable for Staff/Stakeholder)
            $table->string('driver_license_num', 50)->nullable();
            $table->date('driver_license_expiry')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
