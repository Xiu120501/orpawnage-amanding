<?php

namespace App\Observers;

use App\Models\AnimalAbuseReport;
use App\Services\NotificationService;

class AnimalAbuseReportObserver
{
  /**
   * Handle the AnimalAbuseReport "updated" event.
   */
  public function updated(AnimalAbuseReport $report): void
  {
    if ($report->isDirty('status')) {
      NotificationService::notifyAbuseUpdate($report);
    }
  }
}
