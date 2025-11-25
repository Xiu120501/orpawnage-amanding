<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AnimalAbuseReport extends Model
{
    use SoftDeletes;

    protected $casts = [
        'pickup_date' => 'date:Y-m-d', // Ensures it's treated as a Carbon instance
        'incident_date' => 'date:Y-m-d'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getIsUserDeletedAttribute(): bool
    {
        return $this->user && $this->user->trashed();
    }

    public function getUserDeletedBadgeAttribute(): string
    {
        return $this->isUserDeleted ? 'bg-red-100 text-red-800 border-red-200' : '';
    }

    public function getCardStyleAttribute(): string
    {
        return $this->isUserDeleted ? 'border-red-200 bg-red-50/20' : 'border-gray-200';
    }
}
