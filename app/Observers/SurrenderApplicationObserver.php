<?php

namespace App\Observers;

use App\Models\SurrenderApplication;
use App\Services\NotificationService;

class SurrenderApplicationObserver
{
  /**
   * Handle the SurrenderApplication "updated" event.
   */
  public function updated(SurrenderApplication $application): void
  {
    if ($application->isDirty('status')) {
      NotificationService::notifySurrenderUpdate($application);
    }
  }
}
