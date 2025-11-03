<?php

namespace App\Console\Commands;

use App\Models\Pet;
use Carbon\Carbon;
use Illuminate\Console\Command;

class AutoHideArchivedPets extends Command
{
  protected $signature = 'pets:auto-hide-archived';
  protected $description = 'Automatically hide archived pets from listing after 3 days';

  public function handle()
  {
    $cutoff = Carbon::now()->subDays(3);

    $pets = Pet::whereNotNull('archived_at')
      ->where('archived_at', '<=', $cutoff)
      ->where('is_hidden', false)
      ->get();

    foreach ($pets as $pet) {
      $pet->update([
        'is_hidden' => true
      ]);

      $this->line("Auto-hidden pet: {$pet->pet_name} (ID: {$pet->id})");
    }

    $this->info("Auto-hidden {$pets->count()} archived pets");
    return 0;
  }
}
