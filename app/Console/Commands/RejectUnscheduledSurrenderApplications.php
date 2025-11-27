<?php

namespace App\Console\Commands;

use App\Models\SurrenderApplication;
use App\Notifications\SurrenderStatusNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;

class RejectUnscheduledSurrenderApplications extends Command
{
  protected $signature = 'applications:reject-unscheduled-surrender';
  protected $description = 'Automatically reject surrender applications that were not scheduled within 48 hours';

  public function handle()
  {
    $cutoff = Carbon::now()->subHours(48);

    $applications = SurrenderApplication::with('user')
      ->where('status', 'to be scheduled')
      ->where('updated_at', '<=', $cutoff)
      ->get();

    foreach ($applications as $app) {
      $app->update([
        'status' => 'rejected',
        'reject_reason' => 'Surrender schedule not set within 48 hours'
      ]);

      $app->user->notify(new SurrenderStatusNotification($app->id));
    }

    $this->info("Auto-rejected {$applications->count()} unscheduled surrender applications");
    return 0;
  }
}
