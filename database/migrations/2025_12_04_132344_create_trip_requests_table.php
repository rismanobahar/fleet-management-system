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
        Schema::create('trip_requests', function (Blueprint $table) {
            $table->id('request_id');
            $table->timestamps();

            // --- Foreign Keys (Links to Users and Vehicles tables) ---
            // Staff ID (The Requester)
            $table->foreignId('staff_id')
                  ->comment('The ID of the Staff member making the request.')
                  ->constrained('users', 'user_id');

            // The Approver that will tracks who clicked "Approve" or "Reject" on the request
            $table->foreignId('approved_by')
                  ->nullable() // Nullable until actioned
                  ->comment('The ID of the Approver or Admin who approved/rejected the request.')
                  ->constrained('users', 'user_id');
            
            // Assigned Vehicle ID (Nullable initially, populated after approval/availability check)
            $table->foreignId('vehicle_id')
                  ->nullable() // Vehicle may not be assigned at request time
                  ->comment('The ID of the assigned vehicle.')
                  ->constrained('vehicles', 'vehicle_id');
            
            // Assigned Driver ID (Nullable initially, populated after assignment)
            $table->foreignId('driver_id')
                  ->nullable() // Driver may not be assigned at request time
                  ->comment('The ID of the assigned Driver.')
                  ->constrained('users', 'user_id');
            // --- End Foreign Keys ---

            // --- Request Details (From Flowchart Step 1) ---
            $table->dateTime('start_date_time');
            $table->dateTime('end_date_time');
            $table->text('reason'); // Reason for vehicle use
            $table->string('destination_from', 255);
            $table->string('destination_to', 255);
            $table->text('maps_direction_url')->nullable(); // Link to directions
            $table->text('additional_notes')->nullable();

            // --- Workflow Status Tracking --- 
            $table->enum('approver_approval_status', ['PENDING', 'APPROVED', 'REJECTED',])
                  ->default('PENDING');
            $table->text('rejection_reason')->nullable();
            $table->enum('trip_status', ['WAITING', 'SCHEDULED', 'STARTED', 'COMPLETED', 'CANCELLED'])
                  ->default('WAITING')
                  ->comment('Tracks the trip\'s progress from scheduling to completion.');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_requests');
    }
};
