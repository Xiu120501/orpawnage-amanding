<?php

namespace App\Observers;

use App\Models\MissingPetReport;
use App\Services\NotificationService;

class MissingPetReportObserver
{
  /**
   * Handle the MissingPetReport "updated" event.
   */
  public function updated(MissingPetReport $report): void
  {
    if ($report->isDirty('status')) {
      NotificationService::notifyMissingUpdate($report);
    }
  }
}
