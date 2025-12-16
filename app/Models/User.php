<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\TripRequest;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $primaryKey = 'user_id'; // tells laravel to use user_id as the primary key

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'driver_license_num'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast. in other words, type conversions.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Returns trip requests created by this user (staff_id => users.user_id)
    public function tripsRequested(): HasMany
    {
        return $this->hasMany(TripRequest::class, 'staff_id', 'user_id');
    }

    // Returns trips where this user is the assigned driver
    public function tripsDriving(): HasMany
    {
        return $this->hasMany(TripRequest::class, 'driver_id', 'user_id');
    }

    // Returns trips where this user approved/rejected the request
    public function tripsApproved(): HasMany
    {
        return $this->hasMany(TripRequest::class, 'approved_by', 'user_id');
    }
}
