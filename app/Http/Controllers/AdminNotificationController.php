<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\AnimalAbuseReport;
use App\Models\MissingPetReport;
use App\Models\SurrenderApplication;
use App\Models\BugReport;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
  /**
   * Poll updates for admin dashboard (1s polling)
   * Returns new/updated applications and reports
   */
  public function pollUpdates(Request $request)
  {
    $sinceParam = $request->query('since');
    try {
      $since = $sinceParam ? Carbon::parse($sinceParam) : Carbon::now()->subSeconds(5);
    } catch (\Exception $e) {
      $since = Carbon::now()->subSeconds(5);
    }

    $updates = [];

    // Adoption Applications - New & Status Changes (excluding pet card updates)
    $adoptions = AdoptionApplication::withTrashed()
      ->with(['user' => function ($q) {
        $q->withTrashed();
      }])
      ->where('status', '!=', 'archived')
      ->where(function ($query) use ($since) {
        $query->where('created_at', '>', $since)
          ->orWhere(function ($q) use ($since) {
            // Only include updates where status actually changed
            // Exclude updates that only changed pet_card_path
            $q->where('updated_at', '>', $since)
              ->whereRaw('updated_at != created_at');
          });
      })
      ->orderBy('updated_at', 'asc')
      ->limit(50)
      ->get(['id', 'transaction_number', 'status', 'created_at', 'updated_at', 'user_id', 'pet_card_path']);

    foreach ($adoptions as $a) {
      $isNew = $a->created_at->gt($since);

      // Skip if this is just a pet card update (status is 'picked up' and was recently updated)
      // This helps filter out pet card attach/delete/email operations
      if (!$isNew && $a->status === 'picked up') {
        // Check if this might be just a pet card update by seeing if
        // the update happened very recently (within last 2 seconds)
        // This is a heuristic to catch pet card operations
        $timeSinceUpdate = Carbon::now()->diffInSeconds($a->updated_at);
        if ($timeSinceUpdate < 2) {
          continue; // Skip this update as it's likely a pet card operation
        }
      }

      $updates[] = [
        'type' => 'adoption',
        'id' => $a->id,
        'number' => $a->transaction_number,
        'status' => $a->status,
        'action' => $isNew ? 'new' : 'updated',
        'created_at' => $a->created_at->toIso8601String(),
        'updated_at' => $a->updated_at->toIso8601String(),
        'updated_at_ms' => $a->updated_at->timestamp * 1000,
        'user_id' => $a->user_id,
      ];
    }

    // Surrender Applications - New & Status Changes
    $surrenders = SurrenderApplication::withTrashed()
      ->with(['user' => function ($q) {
        $q->withTrashed();
      }])
      ->where('status', '!=', 'archived')
      ->where(function ($query) use ($since) {
        $query->where('created_at', '>', $since)
          ->orWhere('updated_at', '>', $since);
      })
      ->orderBy('updated_at', 'asc')
      ->limit(50)
      ->get(['id', 'transaction_number', 'status', 'created_at', 'updated_at', 'user_id']);

    foreach ($surrenders as $s) {
      $isNew = $s->created_at->gt($since);
      $updates[] = [
        'type' => 'surrender',
        'id' => $s->id,
        'number' => $s->transaction_number,
        'status' => $s->status,
        'action' => $isNew ? 'new' : 'updated',
        'created_at' => $s->created_at->toIso8601String(),
        'updated_at' => $s->updated_at->toIso8601String(),
        'updated_at_ms' => $s->updated_at->timestamp * 1000,
        'user_id' => $s->user_id,
      ];
    }

    // Missing Pet Reports - New & Status Changes
    $missing = MissingPetReport::withTrashed()
      ->with(['user' => function ($q) {
        $q->withTrashed();
      }])
      ->where('status', '!=', 'archived')
      ->where(function ($query) use ($since) {
        $query->where('created_at', '>', $since)
          ->orWhere('updated_at', '>', $since);
      })
      ->orderBy('updated_at', 'asc')
      ->limit(50)
      ->get(['id', 'report_number', 'status', 'created_at', 'updated_at', 'user_id']);

    foreach ($missing as $m) {
      $isNew = $m->created_at->gt($since);
      $updates[] = [
        'type' => 'missing',
        'id' => $m->id,
        'number' => $m->report_number,
        'status' => $m->status,
        'action' => $isNew ? 'new' : 'updated',
        'created_at' => $m->created_at->toIso8601String(),
        'updated_at' => $m->updated_at->toIso8601String(),
        'updated_at_ms' => $m->updated_at->timestamp * 1000,
        'user_id' => $m->user_id,
      ];
    }

    // Animal Abuse Reports - New & Status Changes
    $abuse = AnimalAbuseReport::withTrashed()
      ->with(['user' => function ($q) {
        $q->withTrashed();
      }])
      ->where('status', '!=', 'archived')
      ->where(function ($query) use ($since) {
        $query->where('created_at', '>', $since)
          ->orWhere('updated_at', '>', $since);
      })
      ->orderBy('updated_at', 'asc')
      ->limit(50)
      ->get(['id', 'report_number', 'status', 'created_at', 'updated_at', 'user_id']);

    foreach ($abuse as $r) {
      $isNew = $r->created_at->gt($since);
      $updates[] = [
        'type' => 'abuse',
        'id' => $r->id,
        'number' => $r->report_number,
        'status' => $r->status,
        'action' => $isNew ? 'new' : 'updated',
        'created_at' => $r->created_at->toIso8601String(),
        'updated_at' => $r->updated_at->toIso8601String(),
        'updated_at_ms' => $r->updated_at->timestamp * 1000,
        'user_id' => $r->user_id,
      ];
    }

    // Bug Reports - New submissions only
    $bugs = BugReport::withTrashed()
      ->with(['user' => function ($q) {
        $q->withTrashed();
      }])
      ->where('created_at', '>', $since)
      ->orderBy('created_at', 'asc')
      ->limit(50)
      ->get(['id', 'status', 'created_at', 'user_id']);

    foreach ($bugs as $b) {
      $updates[] = [
        'type' => 'bug',
        'id' => $b->id,
        'number' => 'BR-' . $b->id,
        'status' => $b->status,
        'action' => 'new',
        'created_at' => $b->created_at->toIso8601String(),
        'updated_at' => $b->created_at->toIso8601String(),
        'updated_at_ms' => $b->created_at->timestamp * 1000,
        'user_id' => $b->user_id,
      ];
    }

    // Sort by timestamp
    usort($updates, function ($a, $b) {
      $ta = $a['updated_at_ms'] ?? strtotime($a['updated_at']) * 1000;
      $tb = $b['updated_at_ms'] ?? strtotime($b['updated_at']) * 1000;
      return $ta <=> $tb;
    });

    $serverNow = Carbon::now();

    return response()->json([
      'server_time' => $serverNow->toIso8601String(),
      'server_time_ms' => $serverNow->timestamp * 1000,
      'updates' => $updates,
    ]);
  }

  /**
   * Get counts for dashboard badges
   */
  public function getCounts()
  {
    return response()->json([
      'adoption_pending' => AdoptionApplication::where('status', 'to be confirmed')->count(),
      'adoption_confirmed' => AdoptionApplication::where('status', 'confirmed')->count(),
      'surrender_pending' => SurrenderApplication::where('status', 'to be confirmed')->count(),
      'surrender_confirmed' => SurrenderApplication::where('status', 'confirmed')->count(),
      'missing_pending' => MissingPetReport::where('status', 'pending')->count(),
      'abuse_pending' => AnimalAbuseReport::where('status', 'pending')->count(),
      'bug_pending' => BugReport::where('status', 'pending')->count(),
    ]);
  }
}
