<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BugReport extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'email',
        'description',
        'screenshot_path',
        'page_url',
        'user_agent',
        'status',
        'admin_notes',
        'resolved_at'
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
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
