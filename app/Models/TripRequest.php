<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripRequest extends Model
{
    use HasFactory; // @use HasFactory<\Database\Factories\TripRequestFactory> for factory support (if needed)

    protected $table = 'trip_requests'; // specifies the table name
    protected $primaryKey = 'request_id'; // tells laravel to use request_id as the primary key
    public $incrementing = true; // indicates if the IDs are auto-incrementing
    protected $keyType = 'int'; // specifies the data type of the primary key

    protected $fillable = [
        'staff_id',
        'driver_id',
        'approved_by',
        'car_id',
        'start_date_time',
        'end_date_time',
        'reason',
        'destination_from',
        'destination_to',
        'maps_direction_url',
        'additional_notes',
        'stakeholder_approval_status',
        'rejection_reason',
        'trip_status',
    ];

    protected $casts = [
        'start_date_time' => 'datetime',
        'end_date_time' => 'datetime',
    ];

    // Relationships

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id', 'user_id');
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class, 'car_id', 'car_id');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id', 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'user_id');
    }
}
