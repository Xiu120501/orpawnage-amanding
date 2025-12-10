<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AuditTrail;
use App\Models\User;
use Illuminate\Http\Request;
use App\Notifications\UserBannedNotification;
use App\Notifications\UserUnbannedNotification;
use App\Notifications\UserTemporarilyBannedNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use App\Notifications\PasswordResetNotification;
use App\Traits\Auditable;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class UserController extends Controller
{
    use Auditable;

    public function index(Request $request)
    {
        $status = $request->status ?? 'active';
        $search = $request->search;
        $direction = $request->direction ?? 'desc';

        $query = User::query();

        // Apply status filters
        switch ($status) {
            case 'active':
                $query->where('is_banned', false)
                    ->where('is_temporarily_banned', false);
                break;
            case 'admin':
                $query->where(function ($q) {
                    $q->where('isAdmin', true)
                        ->orWhere('isSuperAdmin', true);
                });
                break;
            case 'verified':
                $query->whereNotNull('email_verified_at');
                break;
            case 'unverified':
                $query->whereNull('email_verified_at');
                break;
            case 'banned':
                $query->where('is_banned', true);
                break;
            case 'temporarily_banned':
                $query->where('is_temporarily_banned', true);
                break;
            case 'all':
                // No additional filters for 'all'
                break;
        }

        // Apply search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Apply sorting
        $query->orderBy('created_at', $direction);

        $perPage = request()->get('per_page', 12);
        $users = $query->paginate($perPage);

        return view('admin.users', compact('users'));
    }

    public function auditTrail(Request $request)
    {
        // Only SuperAdmin can access audit trail
        if (!Auth::user()->isSuperAdmin) {
            abort(403, 'Unauthorized action.');
        }

        $baseQuery = AuditTrail::with('user');

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;

            $baseQuery->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('username', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Apply date range filter (timezone-correct)
        if ($request->filled('start_date')) {
            $start = Carbon::parse($request->start_date, config('app.timezone'))
                ->startOfDay()
                ->timezone('UTC');

            $baseQuery->where('created_at', '>=', $start);
        }

        if ($request->filled('end_date')) {
            $end = Carbon::parse($request->end_date, config('app.timezone'))
                ->endOfDay()
                ->timezone('UTC');

            $baseQuery->where('created_at', '<=', $end);
        }

        // Date range stats
        $dateStats = (clone $baseQuery)
            ->selectRaw('MIN(created_at) as oldest, MAX(created_at) as newest')
            ->first();

        // Paginate last
        $auditTrails = $baseQuery->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.audit-trail', compact('auditTrails'));
    }

    /**
     * Download audit trail as CSV
     */
    public function downloadAuditTrail(Request $request)
    {
        // Only SuperAdmin can download audit trail
        if (!Auth::user()->isSuperAdmin) {
            abort(403, 'Unauthorized action.');
        }

        $query = AuditTrail::with('user')
            ->orderBy('created_at', 'desc');

        // Apply search filter if provided
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('username', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Apply date range filter if provided
        if ($request->has('start_date') && !empty($request->start_date)) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && !empty($request->end_date)) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $auditTrails = $query->get();

        $filename = 'audit-trail-' . Carbon::now()->format('Y-m-d_H-i-s') . '.csv';

        // Create temporary file
        $tempFile = tempnam(sys_get_temp_dir(), 'audit_');
        $file = fopen($tempFile, 'w');

        // Add BOM for Excel compatibility
        fwrite($file, "\xEF\xBB\xBF");

        // Write headers
        fputcsv($file, [
            'Timestamp',
            'Admin Username',
            'Admin Email',
            'Action',
            'Description',
            'IP Address',
            'Additional Data'
        ]);

        // Write data
        foreach ($auditTrails as $audit) {
            fputcsv($file, [
                $audit->created_at->format('Y-m-d H:i:s'),
                $audit->user->username ?? 'System',
                $audit->user->email ?? 'system@example.com',
                $audit->action,
                $audit->description,
                $audit->ip_address ?? 'N/A',
                $audit->data ? json_encode($audit->data) : 'None'
            ]);
        }

        fclose($file);

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
            'Content-Length' => filesize($tempFile)
        ];

        $response = Response::download($tempFile, $filename, $headers);

        // Delete temporary file after download
        $response->deleteFileAfterSend(true);

        return $response;
    }

    /**
     * Get audit trails for the users page (keep this for backward compatibility)
     */
    private function getAuditTrails(Request $request)
    {
        $query = AuditTrail::with('user')
            ->orderBy('created_at', 'desc');

        // Apply search filter if provided
        if ($request->has('audit_search') && !empty($request->audit_search)) {
            $search = $request->audit_search;
            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('username', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Apply date filter if provided
        if ($request->has('audit_date') && !empty($request->audit_date)) {
            $query->whereDate('created_at', $request->audit_date);
        }

        return $query->paginate(10, ['*'], 'audit_page');
    }

    public function show(Request $request)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // If user is not banned (either permanently or temporarily), redirect to home
        if (!$user->banned_at && !$user->is_temporarily_banned) {
            return redirect('/');
        }

        // If temporary ban has expired, redirect to home
        if ($user->is_temporarily_banned && $user->temporary_ban_expires_at && $user->temporary_ban_expires_at->isPast()) {
            return redirect('/');
        }

        return view('auth.banned-notice');
    }

    public function ban(Request $request, User $user)
    {
        $request->validate([
            'ban_reason' => 'required|string|max:500'
        ]);

        // Start a database transaction
        DB::beginTransaction();

        try {
            // Update user ban status
            $user->update([
                'is_banned' => true,
                'ban_reason' => $request->ban_reason,
                'banned_at' => now()
            ]);

            // Prepare rejection reason
            $rejectReason = "User account banned. Reason: {$request->ban_reason}";

            // Reject all pending adoption applications
            $adoptionApps = $user->adoptionApplications()
                ->whereIn('status', ['to be confirmed', 'confirmed', 'to be scheduled', 'adoption on-going', 'to be picked up'])
                ->get();

            foreach ($adoptionApps as $app) {
                $app->update([
                    'status' => 'rejected',
                    'reject_reason' => $rejectReason
                ]);
            }

            // Reject all pending surrender applications
            $surrenderApps = $user->surrenderApplications()
                ->whereIn('status', ['to be confirmed', 'confirmed', 'to be scheduled', 'surrender on-going'])
                ->get();

            foreach ($surrenderApps as $app) {
                $app->update([
                    'status' => 'rejected',
                    'reject_reason' => $rejectReason
                ]);
            }

            // Reject all pending animal abuse reports
            $abuseReports = $user->animalAbuseReports()
                ->whereIn('status', ['pending'])
                ->get();

            foreach ($abuseReports as $report) {
                $report->update([
                    'status' => 'rejected',
                    'reject_reason' => $rejectReason
                ]);
            }

            // Reject all pending missing pet reports
            $missingReports = $user->missingPetReports()
                ->whereIn('status', ['pending'])
                ->get();

            foreach ($missingReports as $report) {
                $report->update([
                    'status' => 'rejected',
                    'reject_reason' => $rejectReason
                ]);
            }

            // Send ban notification
            $user->notify(new UserBannedNotification($user));

            // Record audit trail with transaction counts
            $this->recordAuditTrail(
                'ban_user',
                "Banned user: {$user->username} ({$user->email}) - Reason: {$request->ban_reason}. " .
                    "Rejected {$adoptionApps->count()} adoption apps, {$surrenderApps->count()} surrender apps, " .
                    "{$abuseReports->count()} abuse reports, {$missingReports->count()} missing pet reports.",
                [
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'ban_reason' => $request->ban_reason,
                    'rejected_adoptions' => $adoptionApps->count(),
                    'rejected_surrenders' => $surrenderApps->count(),
                    'rejected_abuse_reports' => $abuseReports->count(),
                    'rejected_missing_reports' => $missingReports->count()
                ],
                $request
            );

            DB::commit();

            $totalRejected = $adoptionApps->count() + $surrenderApps->count() +
                $abuseReports->count() + $missingReports->count();

            $message = "User has been banned successfully.";
            if ($totalRejected > 0) {
                $message .= " {$totalRejected} pending transaction(s) have been rejected.";
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to ban user. Please try again.');
        }
    }

    public function temporaryBan(Request $request, User $user)
    {
        $validated = $request->validate([
            'temporary_ban_reason' => 'required|string|max:255',
            'temporary_ban_expires_at' => 'required|date|after:now'
        ]);

        // Start a database transaction
        DB::beginTransaction();

        try {
            // Update user temporary ban status
            $user->update([
                'is_temporarily_banned' => true,
                'temporary_ban_reason' => $validated['temporary_ban_reason'],
                'temporarily_banned_at' => now(),
                'temporary_ban_expires_at' => $validated['temporary_ban_expires_at']
            ]);

            $expires_at = \Carbon\Carbon::parse($validated['temporary_ban_expires_at'])->format('M d, Y');

            // Prepare rejection reason
            $rejectReason = "User account temporarily banned until {$expires_at}. Reason: {$validated['temporary_ban_reason']}";

            // Reject all pending adoption applications
            $adoptionApps = $user->adoptionApplications()
                ->whereIn('status', ['to be confirmed', 'confirmed', 'to be scheduled', 'adoption on-going', 'to be picked up'])
                ->get();

            foreach ($adoptionApps as $app) {
                $app->update([
                    'status' => 'rejected',
                    'reject_reason' => $rejectReason
                ]);
            }

            // Reject all pending surrender applications
            $surrenderApps = $user->surrenderApplications()
                ->whereIn('status', ['to be confirmed', 'confirmed', 'to be scheduled', 'surrender on-going'])
                ->get();

            foreach ($surrenderApps as $app) {
                $app->update([
                    'status' => 'rejected',
                    'reject_reason' => $rejectReason
                ]);
            }

            // Reject all pending animal abuse reports
            $abuseReports = $user->animalAbuseReports()
                ->whereIn('status', ['pending'])
                ->get();

            foreach ($abuseReports as $report) {
                $report->update([
                    'status' => 'rejected',
                    'reject_reason' => $rejectReason
                ]);
            }

            // Reject all pending missing pet reports
            $missingReports = $user->missingPetReports()
                ->whereIn('status', ['active', 'pending'])
                ->get();

            foreach ($missingReports as $report) {
                $report->update([
                    'status' => 'rejected',
                    'reject_reason' => $rejectReason
                ]);
            }

            // Send notification
            $user->notify(new UserTemporarilyBannedNotification($user));

            // Record audit trail with transaction counts
            $this->recordAuditTrail(
                'temporary_ban_user',
                "Temporarily banned user: {$user->username} ({$user->email}) until {$request->temporary_ban_expires_at}. " .
                    "Rejected {$adoptionApps->count()} adoption apps, {$surrenderApps->count()} surrender apps, " .
                    "{$abuseReports->count()} abuse reports, {$missingReports->count()} missing pet reports.",
                [
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'ban_reason' => $request->temporary_ban_reason,
                    'expires_at' => $request->temporary_ban_expires_at,
                    'rejected_adoptions' => $adoptionApps->count(),
                    'rejected_surrenders' => $surrenderApps->count(),
                    'rejected_abuse_reports' => $abuseReports->count(),
                    'rejected_missing_reports' => $missingReports->count()
                ],
                $request
            );

            DB::commit();

            $totalRejected = $adoptionApps->count() + $surrenderApps->count() +
                $abuseReports->count() + $missingReports->count();

            $message = "User has been temporarily banned.";
            if ($totalRejected > 0) {
                $message .= " {$totalRejected} pending transaction(s) have been rejected.";
            }

            // FIX: Use back() instead of redirect()->back() to maintain session flash data
            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            // FIX: Use back() here as well for consistency
            return back()->with('error', 'Failed to temporarily ban user. Please try again.');
        }
    }

    public function unban(User $user)
    {
        $wasTemporarilyBanned = $user->is_temporarily_banned;

        // Clear all ban-related fields and set unbanned_at timestamp
        $user->update([
            'is_banned' => false,
            'ban_reason' => null,
            'banned_at' => null,
            'is_temporarily_banned' => false,
            'temporary_ban_reason' => null,
            'temporarily_banned_at' => null,
            'temporary_ban_expires_at' => null,
            'unbanned_at' => now() // This is the key addition for our auto-ban logic
        ]);

        $user->notify(new UserUnbannedNotification($user));

        // Record audit trail
        $this->recordAuditTrail(
            'unban_user',
            "Unbanned user: {$user->username} ({$user->email})",
            [
                'user_id' => $user->id,
                'username' => $user->username,
                'email' => $user->email
            ]
        );

        $message = $wasTemporarilyBanned ? 'Temporary ban has been lifted successfully.' : 'User has been unbanned successfully.';
        return back()->with('success', $message);
    }

    public function showDetails(User $user)
    {
        // Load user's related data
        $user->load([
            'adoptionApplications' => function ($query) {
                $query->latest();
            },
            'surrenderApplications' => function ($query) {
                $query->latest();
            },
            'animalAbuseReports' => function ($query) {
                $query->latest();
            },
            'missingPetReports' => function ($query) {
                $query->latest();
            }
        ]);

        return view('admin.user-details-modal', compact('user'));
    }

    /**
     * Send a password reset email to a specific user (admin action).
     */
    public function sendPasswordReset(User $user)
    {
        // Generate and send reset link using the same notification used elsewhere
        $status = Password::sendResetLink(
            ['email' => $user->email],
            function ($notifiable, $token) {
                $notifiable->notify(new PasswordResetNotification($token));
            }
        );

        // Record audit trail
        $this->recordAuditTrail(
            'send_password_reset',
            "Sent password reset email to user: {$user->username} ({$user->email})",
            [
                'user_id' => $user->id,
                'username' => $user->username,
                'email' => $user->email
            ]
        );

        return back()->with(
            $status === Password::RESET_LINK_SENT ? 'success' : 'error',
            $status === Password::RESET_LINK_SENT ? 'Password reset email sent.' : __($status)
        );
    }

    /**
     * Delete an unverified user (SuperAdmin only).
     */
    public function destroy(User $user)
    {
        // Only SuperAdmin can delete users
        if (!Auth::user()->isSuperAdmin) {
            return back()->with('error', 'Unauthorized action.');
        }

        // Cannot delete SuperAdmin accounts
        if ($user->isSuperAdmin) {
            return back()->with('error', 'Cannot delete SuperAdmin accounts.');
        }

        // Cannot delete admin accounts
        if ($user->isAdmin) {
            return back()->with('error', 'Cannot delete admin accounts. Revoke admin privileges first.');
        }

        // Only allow deletion of unverified users
        if ($user->email_verified_at) {
            return back()->with('error', 'Only unverified users can be deleted. Consider banning verified users instead.');
        }

        // Store user info before deletion for audit trail
        $username = $user->username;
        $email = $user->email;
        $userId = $user->id;

        // Delete the user
        $user->delete();

        // Record audit trail
        $this->recordAuditTrail(
            'delete_user',
            "Deleted unverified user: {$username} ({$email})",
            [
                'user_id' => $userId,
                'username' => $username,
                'email' => $email,
                'reason' => 'Unverified account deletion'
            ]
        );

        return back()->with('success', 'Unverified user account has been permanently deleted.');
    }

    /**
     * Grant admin privileges to a user (SuperAdmin only).
     */
    public function grantAdmin(User $user)
    {
        // Only SuperAdmin can grant admin privileges
        if (!Auth::user()->isSuperAdmin) {
            return back()->with('error', 'Unauthorized action.');
        }

        // Check if user is verified and not banned
        if (!$user->email_verified_at) {
            return back()->with('error', 'User must be verified before granting admin privileges.');
        }

        if ($user->is_banned || $user->is_temporarily_banned) {
            return back()->with('error', 'Cannot grant admin privileges to banned users.');
        }

        // Check if user is already an admin or superadmin
        if ($user->isAdmin || $user->isSuperAdmin) {
            return back()->with('error', 'User already has admin privileges.');
        }

        $user->update([
            'isAdmin' => true
        ]);

        // Record audit trail
        $this->recordAuditTrail(
            'grant_admin',
            "Granted admin privileges to user: {$user->username} ({$user->email})",
            [
                'user_id' => $user->id,
                'username' => $user->username,
                'email' => $user->email
            ]
        );

        return back()->with('success', 'Admin privileges granted successfully. The user can now access the admin dashboard.');
    }

    /**
     * Revoke admin privileges from a user (SuperAdmin only).
     */
    public function revokeAdmin(User $user)
    {
        // Only SuperAdmin can revoke admin privileges
        if (!Auth::user()->isSuperAdmin) {
            return back()->with('error', 'Unauthorized action.');
        }

        // Cannot revoke SuperAdmin privileges
        if ($user->isSuperAdmin) {
            return back()->with('error', 'Cannot revoke SuperAdmin privileges.');
        }

        // Check if user is actually an admin
        if (!$user->isAdmin) {
            return back()->with('error', 'User does not have admin privileges.');
        }

        $user->update([
            'isAdmin' => false
        ]);

        // Record audit trail
        $this->recordAuditTrail(
            'revoke_admin',
            "Revoked admin privileges from user: {$user->username} ({$user->email})",
            [
                'user_id' => $user->id,
                'username' => $user->username,
                'email' => $user->email
            ]
        );

        return back()->with('success', 'Admin privileges revoked successfully. The user no longer has access to the admin dashboard.');
    }
}
