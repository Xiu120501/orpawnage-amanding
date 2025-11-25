<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Events\AdoptionApplicationCreated;
use App\Events\AdoptionApplicationDeleted;
use App\Events\AdoptionStatusUpdated;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdoptionApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $casts = [
        'pickup_date' => 'date:Y-m-d', // Ensures it's treated as a Carbon instance
        'birthdate' => 'date:Y-m-d',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::updating(function ($application) {
            if ($application->isDirty('status')) {
                $application->updated_at = now();
            }
        });
    }

    protected static function booted()
    {
        // Trigger the event when a new adoption application is created
        static::created(function ($adoptionApplication) {
            event(new AdoptionApplicationCreated($adoptionApplication));
        });

        // Fire the AdoptionStatusUpdated event when a status is updated
        static::updated(function ($adoptionApplication) {
            if ($adoptionApplication->isDirty('status')) {
                event(new AdoptionStatusUpdated($adoptionApplication));
            }
        });

        // Fire the AdoptionApplicationDeleted event when an adoption application is deleted
        static::deleted(function ($application) {
            event(new AdoptionApplicationDeleted($application));
        });
    }

    /**
     * Check if the user who created this application has been deleted
     */
    public function getIsUserDeletedAttribute(): bool
    {
        return $this->user && $this->user->trashed();
    }

    /**
     * Get a badge class for styling based on user deletion status
     */
    public function getUserDeletedBadgeAttribute(): string
    {
        if ($this->isUserDeleted) {
            return 'bg-red-100 text-red-800 border-red-200';
        }
        return '';
    }

    /**
     * Get card styling class based on user deletion status
     */
    public function getCardStyleAttribute(): string
    {
        if ($this->isUserDeleted) {
            return 'border-red-200 bg-red-50/20';
        }
        return 'border-gray-200';
    }
}
