<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory; // @use HasFactory<\Database\Factories\CarFactory> for factory support (if needed) 

    protected $primaryKey = 'car_id'; // tells laravel to use car_id as the primary key

    protected $fillable = [
        'license_plate',
        'nvt_asset_code',
        'car_type',
        'model',
        'is_available',
    ];

    /** 
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_available' => 'boolean', // Cast is_available to boolean type meaning true/false when accessed
    ];

    public function tripRequest(): HasMany
    {
        return $this->hasMany(TripRequest::class, 'car_id', 'car_id');
    }
}
