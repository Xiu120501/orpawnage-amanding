<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\AnimalAbuseReport;
use App\Models\MissingPetReport;
use App\Models\SurrenderApplication;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function adoption(Request $request)
    {
        $status = $request->get('status');
        $userId = Auth::id();
        $search = $request->get('search');

        $query = AdoptionApplication::with('pet')->where('user_id', $userId);

        if ($status && in_array($status, ['to be confirmed', 'confirmed', 'to be scheduled', 'adoption on-going', 'picked up', 'rejected', 'cancelled'])) {
            $query->where(function ($q) use ($status) {
                $q->where('status', $status)
                    ->orWhere(function ($subQ) use ($status) {
                        $subQ->where('status', 'archived')->where('previous_status', $status);
                    });
            });
        } else if (!$status) {
            $query->where('status', 'to be confirmed');
            $status = 'to be confirmed';
        } else {
            $query->where('status', '!=', 'archived');
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_number', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('full_name', 'like', "%$search%");
            });
        }

        $direction = $request->get('direction', 'desc');
        $query->orderBy('created_at', $direction === 'asc' ? 'asc' : 'desc');

        $perPage = request()->get('per_page', 12);
        $applications = $query->paginate($perPage)->appends($request->query());

        return view('transactions.adoptions', [
            'adoptionApplications' => $applications,
            'status' => $status,
        ]);
    }

    public function surrender(Request $request)
    {
        $status = $request->get('status');
        $userId = Auth::id();
        $search = $request->get('search');

        $query = SurrenderApplication::where('user_id', $userId);

        if ($status && in_array($status, ['to be confirmed', 'confirmed', 'to be scheduled', 'surrender on-going', 'completed', 'rejected'])) {
            $query->where(function ($q) use ($status) {
                $q->where('status', $status)
                    ->orWhere(function ($subQ) use ($status) {
                        $subQ->where('status', 'archived')->where('previous_status', $status);
                    });
            });
        } else if (!$status) {
            $query->where('status', 'to be confirmed');
            $status = 'to be confirmed';
        } else {
            $query->where('status', '!=', 'archived');
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_number', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('full_name', 'like', "%$search%");
            });
        }

        $direction = $request->get('direction', 'desc');
        $query->orderBy('created_at', $direction === 'asc' ? 'asc' : 'desc');

        $perPage = request()->get('per_page', 12);
        $applications = $query->paginate($perPage)->appends($request->query());

        return view('transactions.surrender', [
            'applications' => $applications,
            'status' => $status,
        ]);
    }

    public function missing(Request $request)
    {
        $userId = Auth::id();
        $status = $request->get('status');
        $search = $request->get('search');

        $query = MissingPetReport::where('user_id', $userId);

        if ($status && in_array($status, ['pending', 'approved', 'rejected', 'found'])) {
            $query->where(function ($q) use ($status) {
                $q->where('status', $status)
                    ->orWhere(function ($subQ) use ($status) {
                        $subQ->where('status', 'archived')->where('previous_status', $status);
                    });
            });
        } else if (!$status) {
            $query->where('status', 'pending');
            $status = 'pending';
        } else {
            $query->where('status', '!=', 'archived');
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('report_number', 'like', "%$search%")
                    ->orWhere('pet_name', 'like', "%$search%")
                    ->orWhere('contact_no', 'like', "%$search%");
            });
        }

        $direction = $request->get('direction', 'desc');
        $query->orderBy('created_at', $direction === 'asc' ? 'asc' : 'desc');

        $perPage = request()->get('per_page', 12);
        $reports = $query->paginate($perPage)->appends($request->query());

        return view('transactions.missing', [
            'missingReports' => $reports,
            'status' => $status,
        ]);
    }

    public function abused(Request $request)
    {
        $userId = Auth::id();
        $status = $request->get('status');
        $search = $request->get('search');

        $query = AnimalAbuseReport::where('user_id', $userId);

        if ($status && in_array($status, ['pending', 'action taken', 'rejected'])) {
            $query->where('status', $status);
        } else if (!$status || $status === 'pending') {
            $query->where('status', 'pending');
            $status = 'pending';
        } else if ($status === 'all') {
            // Show all reports
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('report_number', 'like', "%$search%")
                    ->orWhere('full_name', 'like', "%$search%")
                    ->orWhere('contact_no', 'like', "%$search%");
            });
        }

        $direction = $request->get('direction', 'desc');
        $query->orderBy('created_at', $direction === 'asc' ? 'asc' : 'desc');

        $perPage = request()->get('per_page', 12);
        $reports = $query->paginate($perPage)->appends($request->query());

        return view('transactions.abused', [
            'abusedReports' => $reports,
            'status' => $status,
        ]);
    }

    /**
     * Poll updates for user's transactions (1s polling)
     */
    public function pollUpdates(Request $request)
    {
        $userId = Auth::id();

        $sinceParam = $request->query('since');
        try {
            $since = $sinceParam ? Carbon::parse($sinceParam) : Carbon::now()->subSeconds(5);
        } catch (\Exception $e) {
            $since = Carbon::now()->subSeconds(5);
        }

        $updates = [];

        // Adoption Applications
        $adoptions = AdoptionApplication::where('user_id', $userId)
            ->where('updated_at', '>', $since)
            ->orderBy('updated_at', 'asc')
            ->limit(50)
            ->get(['id', 'transaction_number', 'status', 'updated_at', 'pet_card_path', 'user_id']);

        foreach ($adoptions as $a) {
            $updates[] = [
                'type' => 'adoption',
                'id' => $a->id,
                'number' => $a->transaction_number,
                'status' => $a->status,
                'updated_at' => $a->updated_at->toIso8601String(),
                'updated_at_ms' => $a->updated_at->timestamp * 1000,
                'user_id' => $a->user_id,
                'pet_card_available' => (bool) $a->pet_card_path,
                'pet_card_url' => $a->pet_card_path ? asset('storage/' . ltrim($a->pet_card_path, '/')) : null,
            ];
        }

        // Surrender Applications
        $surrenders = SurrenderApplication::where('user_id', $userId)
            ->where('updated_at', '>', $since)
            ->orderBy('updated_at', 'asc')
            ->limit(50)
            ->get(['id', 'transaction_number', 'status', 'updated_at', 'user_id']);

        foreach ($surrenders as $s) {
            $updates[] = [
                'type' => 'surrender',
                'id' => $s->id,
                'number' => $s->transaction_number,
                'status' => $s->status,
                'updated_at' => $s->updated_at->toIso8601String(),
                'updated_at_ms' => $s->updated_at->timestamp * 1000,
                'user_id' => $s->user_id,
            ];
        }

        // Missing Pet Reports - also check for reposts
        $missing = MissingPetReport::where('user_id', $userId)
            ->where(function ($query) use ($since) {
                $query->where('updated_at', '>', $since)
                    ->orWhere('last_reposted_at', '>', $since);
            })
            ->orderBy('updated_at', 'asc')
            ->limit(50)
            ->get(['id', 'report_number', 'status', 'created_at', 'updated_at', 'last_reposted_at', 'user_id']);

        foreach ($missing as $m) {
            // Determine if this is a repost notification
            // A repost should have last_reposted_at AFTER created_at and greater than $since
            $isRepost = $m->last_reposted_at &&
                $m->last_reposted_at->gt($since) &&
                $m->last_reposted_at->gt($m->created_at->addSeconds(5)); // Allow 5 second buffer for initial creation

            $updates[] = [
                'type' => 'missing',
                'id' => $m->id,
                'number' => $m->report_number,
                'status' => $m->status,
                'updated_at' => $m->updated_at->toIso8601String(),
                'updated_at_ms' => $m->updated_at->timestamp * 1000,
                'user_id' => $m->user_id,
                'is_repost' => $isRepost,
                'last_reposted_at' => $m->last_reposted_at ? $m->last_reposted_at->toIso8601String() : null,
                'last_reposted_at_ms' => $m->last_reposted_at ? $m->last_reposted_at->timestamp * 1000 : null,
            ];
        }

        // Animal Abuse Reports
        $abuse = AnimalAbuseReport::where('user_id', $userId)
            ->where('updated_at', '>', $since)
            ->orderBy('updated_at', 'asc')
            ->limit(50)
            ->get(['id', 'report_number', 'status', 'updated_at', 'user_id']);

        foreach ($abuse as $r) {
            $updates[] = [
                'type' => 'abuse',
                'id' => $r->id,
                'number' => $r->report_number,
                'status' => $r->status,
                'updated_at' => $r->updated_at->toIso8601String(),
                'updated_at_ms' => $r->updated_at->timestamp * 1000,
                'user_id' => $r->user_id,
            ];
        }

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
     * Get user's notifications from database
     */
    public function getNotifications(Request $request)
    {
        $userId = Auth::id();

        $notifications = UserNotification::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get();

        $formatted = $notifications->map(function ($n) {
            return [
                'notification_id' => $n->id,
                'type' => $n->type,
                'record_id' => $n->record_id,
                'number' => $n->transaction_number,
                'status' => $n->status,
                'title' => $n->title,
                'created_at' => $n->record_updated_at->toIso8601String(),
                'created_at_ms' => $n->record_updated_at->timestamp * 1000,
                'read' => $n->read,
                'pet_card_available' => $n->pet_card_available,
                'pet_card_url' => $n->pet_card_url,
                'is_repost' => $n->is_repost ?? false,
            ];
        });

        return response()->json([
            'notifications' => $formatted,
        ]);
    }

    /**
     * Mark notification as read
     */
    public function markNotificationRead(Request $request, $id)
    {
        $userId = Auth::id();

        $notification = UserNotification::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllNotificationsRead(Request $request)
    {
        $userId = Auth::id();

        $count = UserNotification::where('user_id', $userId)
            ->where('read', false)
            ->update(['read' => true]);

        return response()->json([
            'success' => true,
            'count' => $count,
        ]);
    }

    /**
     * Delete a notification
     */
    public function deleteNotification(Request $request, $id)
    {
        $userId = Auth::id();

        $notification = UserNotification::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        $notification->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Clear all notifications
     */
    public function clearAllNotifications(Request $request)
    {
        $userId = Auth::id();

        $count = UserNotification::where('user_id', $userId)->delete();

        return response()->json([
            'success' => true,
            'count' => $count,
        ]);
    }
}
