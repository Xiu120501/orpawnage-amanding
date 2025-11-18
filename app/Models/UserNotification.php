<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotification extends Model
{
  use HasFactory;

  protected $fillable = [
    'user_id',
    'type',
    'record_id',
    'transaction_number',
    'status',
    'title',
    'record_updated_at',
    'read',
    'pet_card_available',
    'pet_card_url',
  ];

  protected $casts = [
    'record_updated_at' => 'datetime',
    'read' => 'boolean',
    'pet_card_available' => 'boolean',
  ];

  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  /**
   * Scope to get unread notifications
   */
  public function scopeUnread($query)
  {
    return $query->where('read', false);
  }

  /**
   * Scope to get read notifications
   */
  public function scopeRead($query)
  {
    return $query->where('read', true);
  }

  /**
   * Scope to get notifications for a specific type
   */
  public function scopeOfType($query, string $type)
  {
    return $query->where('type', $type);
  }

  /**
   * Mark notification as read
   */
  public function markAsRead(): bool
  {
    return $this->update(['read' => true]);
  }

  /**
   * Mark notification as unread
   */
  public function markAsUnread(): bool
  {
    return $this->update(['read' => false]);
  }
}
