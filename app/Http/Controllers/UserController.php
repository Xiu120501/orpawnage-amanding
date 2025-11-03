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
                $query->where('is_banned', true)
                    ->where('isAdmin', false);
                break;
            case 'temporarily_banned':
                $query->where('is_temporarily_banned', true)
                    ->where('isAdmin', false);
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

        $users = $query->paginate(15);

        // Get audit trails for superadmin (only if user is superadmin)
        $auditTrails = collect();
        if (Auth::check() && Auth::user()->isSuperAdmin) {
            $auditTrails = $this->getAuditTrails($request);
        }

        return view('admin.users', compact('users', 'auditTrails'));
    }

    /**
     * Get audit trails for the audit trail section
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

        $user->update([
            'is_banned' => true,
            'ban_reason' => $request->ban_reason,
            'banned_at' => now()
        ]);

        $user->notify(new UserBannedNotification($user));

        $this->recordAuditTrail(
            'ban_user',
            "Banned user: {$user->username} ({$user->email}) - Reason: {$request->ban_reason}",
            [
                'user_id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'ban_reason' => $request->ban_reason
            ],
            $request
        );

        return back()->with('success', 'User has been banned successfully.');
    }

    public function temporaryBan(Request $request, User $user)
    {
        $validated = $request->validate([
            'temporary_ban_reason' => 'required|string|max:255',
            'temporary_ban_expires_at' => 'required|date|after:now'
        ]);

        $user->update([
            'is_temporarily_banned' => true,
            'temporary_ban_reason' => $validated['temporary_ban_reason'],
            'temporarily_banned_at' => now(),
            'temporary_ban_expires_at' => $validated['temporary_ban_expires_at']
        ]);

        // Send notification
        $user->notify(new UserTemporarilyBannedNotification($user));

        // Record audit trail
        $this->recordAuditTrail(
            'temporary_ban_user',
            "Temporarily banned user: {$user->username} ({$user->email}) until {$request->temporary_ban_expires_at}",
            [
                'user_id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'ban_reason' => $request->temporary_ban_reason,
                'expires_at' => $request->temporary_ban_expires_at
            ],
            $request
        );

        return redirect()->back()->with('success', 'User has been temporarily banned.');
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
