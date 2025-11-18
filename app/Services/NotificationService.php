<?php

namespace App\Services;

use App\Models\UserNotification;
use App\Models\AdoptionApplication;
use App\Models\SurrenderApplication;
use App\Models\MissingPetReport;
use App\Models\AnimalAbuseReport;
use Illuminate\Support\Facades\Log;

class NotificationService
{
  /**
   * Create a notification for a transaction update
   */
  public static function createNotification(
    int $userId,
    string $type,
    int $recordId,
    string $transactionNumber,
    string $status,
    $updatedAt,
    array $extra = []
  ): ?UserNotification {
    try {
      // Generate title based on type and status
      $title = self::generateTitle($type, $transactionNumber, $status, $extra);

      // Check if similar notification already exists (prevent duplicates)
      $existing = UserNotification::where('user_id', $userId)
        ->where('type', $type)
        ->where('record_id', $recordId)
        ->where('status', $status)
        ->where('record_updated_at', $updatedAt)
        ->first();

      if ($existing) {
        return $existing;
      }

      // Create notification
      return UserNotification::create([
        'user_id' => $userId,
        'type' => $type,
        'record_id' => $recordId,
        'transaction_number' => $transactionNumber,
        'status' => $status,
        'title' => $title,
        'record_updated_at' => $updatedAt,
        'read' => false,
        'pet_card_available' => $extra['pet_card_available'] ?? false,
        'pet_card_url' => $extra['pet_card_url'] ?? null,
      ]);
    } catch (\Exception $e) {
      Log::error('Failed to create notification', [
        'error' => $e->getMessage(),
        'user_id' => $userId,
        'type' => $type,
        'record_id' => $recordId,
      ]);
      return null;
    }
  }

  /**
   * Generate notification title
   */
  private static function generateTitle(string $type, string $number, string $status, array $extra): string
  {
    if (!empty($extra['pet_card_available'])) {
      return "Pet card attached to application {$number}";
    }

    $typeLabel = ucfirst($type);
    $statusLabel = str_replace('_', ' ', $status);

    return "{$typeLabel} {$number} updated: {$statusLabel}";
  }

  /**
   * Create notification from adoption application
   */
  public static function notifyAdoptionUpdate(AdoptionApplication $application): ?UserNotification
  {
    $extra = [
      'pet_card_available' => (bool) $application->pet_card_path,
      'pet_card_url' => $application->pet_card_path
        ? asset('storage/' . ltrim($application->pet_card_path, '/'))
        : null,
    ];

    return self::createNotification(
      $application->user_id,
      'adoption',
      $application->id,
      $application->transaction_number,
      $application->status,
      $application->updated_at,
      $extra
    );
  }

  /**
   * Create notification from surrender application
   */
  public static function notifySurrenderUpdate(SurrenderApplication $application): ?UserNotification
  {
    return self::createNotification(
      $application->user_id,
      'surrender',
      $application->id,
      $application->transaction_number,
      $application->status,
      $application->updated_at
    );
  }

  /**
   * Create notification from missing pet report
   */
  public static function notifyMissingUpdate(MissingPetReport $report): ?UserNotification
  {
    return self::createNotification(
      $report->user_id,
      'missing',
      $report->id,
      $report->report_number,
      $report->status,
      $report->updated_at
    );
  }

  /**
   * Create notification from abuse report
   */
  public static function notifyAbuseUpdate(AnimalAbuseReport $report): ?UserNotification
  {
    return self::createNotification(
      $report->user_id,
      'abuse',
      $report->id,
      $report->report_number,
      $report->status,
      $report->updated_at
    );
  }

  /**
   * Mark all notifications as read for a user
   */
  public static function markAllAsRead(int $userId): int
  {
    return UserNotification::where('user_id', $userId)
      ->where('read', false)
      ->update(['read' => true]);
  }

  /**
   * Delete old read notifications (cleanup)
   */
  public static function cleanupOldNotifications(int $daysOld = 30): int
  {
    return UserNotification::where('read', true)
      ->where('created_at', '<', now()->subDays($daysOld))
      ->delete();
  }

  /**
   * Get unread count for user
   */
  public static function getUnreadCount(int $userId): int
  {
    return UserNotification::where('user_id', $userId)
      ->where('read', false)
      ->count();
  }
}
