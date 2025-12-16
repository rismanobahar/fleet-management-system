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
        // 1. Creating a custom users table (With restored standard columns)
        Schema::create('users', function (Blueprint $table) {
            // Primary Key and Timestamps
            $table->id('user_id');
            $table->timestamps();

            // User Identification
            $table->string('name', 100);
            $table->string('username', 8)->unique();
            $table->string('email', 150)->nullable();
            $table->string('password'); // Storing hashed passwords

            // Email Verification that is needed for "Forgot Password" & "Email Verification" features
            $table->timestamp('email_verified_at')->nullable();

            $table->rememberToken(); // For "Remember Me" functionality

            // Role and Status
            $table->enum('role', ['Staff', 'Stakeholder', 'Driver', 'Admin'])->default('Staff');

            // Driver-specific field (nullable for Staff/Stakeholder)
            $table->string('driver_license_num', 50)->nullable();
            $table->date('driver_license_expiry')->nullable();
        });

        // 2. RESTORED: PASSWORD RESET TOKENS TABLE
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // 3. RESTORED: SESSIONS TABLE 
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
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
