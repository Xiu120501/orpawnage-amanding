<?php

namespace App\Observers;

use App\Models\AdoptionApplication;
use App\Services\NotificationService;

class AdoptionApplicationObserver
{
  /**
   * Handle the AdoptionApplication "updated" event.
   */
  public function updated(AdoptionApplication $application): void
  {
    // Only create notification if status changed
    if ($application->isDirty('status') || $application->isDirty('pet_card_path')) {
      NotificationService::notifyAdoptionUpdate($application);
    }
  }
}
